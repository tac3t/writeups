#!/usr/bin/env python3
"""Measure how long PHP will keep parsing a slow multipart body.

Two regimes matter for the 128M producer:
  * Apache mod_reqtimeout (Debian default body=20,MinRate=500) aborts a body
    that averages below 500 B/s (observed cut around 20-30 s for an 8 B/10 s
    trickle);
  * PHP max_input_time is -1 with compiled defaults, but 60 with
    php.ini-development.  A keep-rate upload lasting >60 s distinguishes them.

This tool uploads a multipart body at --rate B/s for --duration seconds,
sends the final boundary, and reports the response.  A 200 page arriving
after >60 s means input parsing was not capped at 60 s (and the rate was
above mod_reqtimeout's floor).

Authorized labs only.
"""
import argparse
import socket
import ssl
import sys
import threading
import time
import urllib.parse

BND = b"RATEBND"


class Target:
    def __init__(self, url, timeout):
        u = urllib.parse.urlsplit(url)
        if u.scheme not in ("http", "https") or not u.hostname:
            raise ValueError("URL must be http(s)://host[:port]/path")
        self.host = u.hostname
        self.port = u.port or (443 if u.scheme == "https" else 80)
        self.tls = u.scheme == "https"
        self.path = u.path or "/"
        default_port = 443 if self.tls else 80
        self.host_hdr = self.host if self.port == default_port else (
            "%s:%d" % (self.host, self.port))
        self.timeout = timeout

    def connect(self, timeout=None):
        s = socket.create_connection((self.host, self.port),
                                     timeout=timeout or self.timeout)
        if self.tls:
            s = ssl.create_default_context().wrap_socket(
                s, server_hostname=self.host)
        s.settimeout(timeout or self.timeout)
        return s


def main():
    ap = argparse.ArgumentParser(description=__doc__,
                                 formatter_class=argparse.RawDescriptionHelpFormatter)
    ap.add_argument("--url", required=True)
    ap.add_argument("--allow-remote", action="store_true")
    ap.add_argument("--duration", type=float, default=75.0)
    ap.add_argument("--rate", type=float, default=1024.0,
                    help="bytes/sec (must be > 500 to satisfy mod_reqtimeout)")
    ap.add_argument("--post-wait", type=float, default=30.0)
    ap.add_argument("--timeout", type=float, default=180.0)
    args = ap.parse_args()

    target = Target(args.url, args.timeout)
    if target.host not in ("127.0.0.1", "localhost", "::1") and not args.allow_remote:
        ap.error("refusing non-loopback target without --allow-remote")

    sock = target.connect(args.timeout)
    sock.settimeout(1.0)
    out = bytearray()
    stop = threading.Event()
    first_byte = [None]
    closed = [None]

    def reader():
        while not stop.is_set():
            try:
                c = sock.recv(65536)
            except socket.timeout:
                continue
            except OSError:
                closed[0] = time.time()
                break
            if not c:
                closed[0] = time.time()
                break
            if first_byte[0] is None:
                first_byte[0] = time.time()
            out.extend(c)

    th = threading.Thread(target=reader, daemon=True)
    th.start()
    sock.sendall(("POST %s HTTP/1.1\r\nHost: %s\r\n"
                  "Content-Type: multipart/form-data; boundary=%s\r\n"
                  "Transfer-Encoding: chunked\r\nConnection: close\r\n\r\n"
                  % (target.path, target.host_hdr, BND.decode())).encode())
    first = (b"--" + BND + b'\r\nContent-Disposition: form-data; '
             b'name="slow"\r\n\r\n')
    sock.sendall(b"%X\r\n" % len(first) + first + b"\r\n")
    t0 = time.time()
    block = b"A" * 128
    sent = 0
    while time.time() - t0 < args.duration:
        try:
            sock.sendall(b"%X\r\n" % len(block) + block + b"\r\n")
        except OSError as exc:
            print("send failed at t=%.1fs: %r" % (time.time() - t0, exc))
            break
        sent += len(block)
        wait = t0 + sent / args.rate - time.time()
        if wait > 0:
            time.sleep(wait)
    try:
        tail = b"\r\n--" + BND + b"--\r\n"
        sock.sendall(b"%X\r\n" % len(tail) + tail + b"\r\n0\r\n\r\n")
        print("uploaded %d bytes in %.1fs (%.0f B/s); final boundary sent"
              % (sent, time.time() - t0, sent / max(0.001, time.time() - t0)))
    except OSError as exc:
        print("final send failed: %r" % (exc,))
    end = time.time() + args.post_wait
    while time.time() < end and not out:
        time.sleep(0.2)
    stop.set()
    line = bytes(out).split(b"\r\n", 1)[0].decode("latin1", "replace") if out else "NO RESPONSE"
    print("RESULT status=%s bytes=%d elapsed=%.1fs first_byte=%s closed=%s" % (
        line, len(out), time.time() - t0,
        "%.1f" % (first_byte[0] - t0) if first_byte[0] else "none",
        "%.1f" % (closed[0] - t0) if closed[0] else "none"))
    if out and args.duration > 60:
        print("=> input parsing survived past 60s (max_input_time is not 60)")


if __name__ == "__main__":
    sys.exit(main())

# Dark Embargo target profile

Every value below was observed on the live lab or follows directly from the
official image the lab Dockerfile uses.  The distinction matters: the public
php2shell lab (and most published PoCs) assume a deliberately weakened
`php.ini` (`memory_limit=16M`, `post_max_size=32M`).  Dark Embargo did **not**
weaken PHP, which is why the usual Chain D exploit is not applicable as-is.

## 1. What the lab is

The lab source (`lab/Dockerfile`) is:

```dockerfile
FROM php:8.4.26-apache

# The Compose version bind-mounted this static landing page at runtime.
COPY --chown=www-data:www-data index.php /var/www/html/index.php

# Lab flag for the Phase D exercise (contents come from ./flag.txt).
COPY flag.txt /flag.txt
RUN chmod 0777 /flag.txt

EXPOSE 80
```

`index.php` is 17,778 bytes of static HTML (no `<?php` at all).  The comment
"Phase D exercise" is a strong hint that the intended chain is Chain D, the
mod_php OOM chain, rather than the session/LFI chains.

The official `php:8.4.26-apache` image supplies the runtime:

| Image fact | Source line (docker-library/php, 8.4 apache Dockerfile) |
|---|---|
| `a2dismod mpm_event && a2enmod mpm_prefork` | line 93 |
| `chown www-data:www-data /var/www/html` | line 48 |
| `cp -v php.ini-* "$PHP_INI_DIR/"` (copies examples, does **not** install `php.ini`) | line 262 |
| `WORKDIR /var/www/html` | line 302 |
| `CMD ["apache2-foreground"]` | line 305 |

Because no `php.ini` is installed, PHP runs with **compiled defaults**.  The
`php.ini-development` / `php.ini-production` files are present in
`/usr/local/etc/php/` but are not loaded.

## 2. Observed values

### Banner

```http
HTTP/1.1 200 OK
Server: Apache/2.4.69 (Debian)
X-Powered-By: PHP/8.4.26
Content-Type: text/html; charset=UTF-8
```

The static page is titled "Embargo Freight Solutions".  Path discovery
(SecLists common.txt + raft-small, `.php/.txt/.bak/.old/.zip`, page-derived
names) found only `index.php`.  Apache returns 403 for `.htaccess` and
`server-status` and a fixed 318-byte 404 for everything else.  None of the
public repo's lab endpoints (`/vuln.php`, `/nosession.php`, `/session_oom.php`,
`/app/upload.php`, `/api/endpoint.php`) exist.

### `display_errors = On`

A 9,437,257-byte multipart POST with a Content-Length produced the warning
in the HTTP body:

```
Warning: PHP Request Startup: POST Content-Length of 9437257 bytes exceeds
the limit of 8388608 bytes in Unknown on line 0
```

The same warning gives `post_max_size = 8388608` (8M), the compiled default.

### `memory_limit = 134217728` (128M)

A single multipart part whose header block contains 470,000 duplicate
`x:` lines (~1.41 MB of wire, ~148 MB of parser heap at ~314 B/line) aborted
one prefork child with:

```
Fatal error: Allowed memory size of 134217728 bytes exhausted
(tried to allocate 4096 bytes) in Unknown on line 0
```

`134217728` = 128 MiB, exactly the compiled default.  With
`display_errors=On`, the fatal is rendered in-band.

### `session.upload_progress.enabled = On` and software/session defaults

The handler is active (the A-stage below only works through it).  The
vendor scanner's "upload_progress not reachable" result is a false negative:
the RFC1867 handler starts the session itself and sets `PS(send_cookie)=0`
for that request (`ext/session/session.c`, `php_session_rfc1867_callback`),
so a probe that only sends `PHP_SESSION_UPLOAD_PROGRESS` cannot expect a
`Set-Cookie`; and its session-fixation probe omits the `PHPSESSID` form
field that the handler requires to arm (`progress->sid`).  The handler
accepts a `PHPSESSID` from the POST body regardless of
`session.use_only_cookies` (CVE-2026-109619's fixation arm).

### Prefork pool

Apache prefork is the SAPI (`a2enmod mpm_prefork` in the image).  Holding
slow chunked requests and probing with a GET showed a free worker even with
149 holders, matching the Debian/stock `MaxRequestWorkers 150` pool:

```
holders=  1 errors=0 get=HTTP/1.1 200 OK
holders= 10 errors=0 get=HTTP/1.1 200 OK
holders= 60 errors=0 get=HTTP/1.1 200 OK
holders=120 errors=0 get=HTTP/1.1 200 OK
holders=149 errors=0 get=HTTP/1.1 200 OK
```

This is informational only.  The exploit does **not** need to occupy the
pool: producer and consumer are pinned on one keep-alive connection.

### Input-parsing limits

* Apache `mod_reqtimeout` on Debian defaults to
  `RequestReadTimeout header=20-40,MinRate=500 body=20,MinRate=500`.
  A trickle below 500 B/s is aborted around 20-30 s
  (`BrokenPipeError` at t=30 s for 8 B every 10 s).
* PHP `max_input_time` with compiled defaults is `-1` (no limit);
  `php.ini-development` would set 60.  A 75-second, ~1 KB/s multipart upload
  completed normally and returned the landing page at t=75.2 s, proving the
  compiled default: input parsing is not capped at 60 s.
* A continuous upload above 500 B/s is therefore viable for the ~65 MB
  producer, even on a slow link.

### Working directory and docroot ownership

The official image runs Apache from the Docker `WORKDIR`, `/var/www/html`,
and Apache's `server/main.c` contains no `chdir()` — the daemon keeps the
container working directory.  The image also `chown`s `/var/www/html` to
`www-data`, so the web user can create `flag.txt` there (used for exfil).

## 3. Consequences for chain selection

| Chain | Requirement | Present? |
|---|---|---|
| A: session injection + LFI | an LFI sink | **No** — static page, no app endpoints |
| B: var_destroy UAF | controlled `unserialize()` | **No** |
| C: handler mismatch | FPM + two serialize handlers | **No** — mod_php, no FPM |
| D: mod_php OOM → stale state | mod_php + multipart parser | **Yes** — stock mod_php 8.4.26 |
| E: FPM stale BG | FPM | **No** |

Dark Embargo is a pure Chain D target.  Its only deviation from "default
php:8.4.26-apache" is the flag file and the intended flag readability
(mode 0777).

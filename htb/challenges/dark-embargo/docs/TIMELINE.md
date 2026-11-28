# Timeline and lessons

All times are 2026-11-25 UTC (target `Date` headers / local session order).

## Before this session

The user's shell history shows the initial attempts:

* `php2shell -u http://154.57.164.67:35729/` (tal7aouy scanner) — a
  version-based hit with a false-negative upload-progress probe.
* `python3 exploit/chain_a_session_lfi.py --host … --port …` in several
  forms — Chain A needs an LFI sink that this app does not have.
* Manual requests to `/vuln.php`, `/nosession.php`, `/session_oom.php`,
  `/app/upload.php`, `/api/endpoint.php` (the paths from the public repo's
  own Docker lab) — all 404 on Dark Embargo.

## 20:52–20:57 — enumeration

* First request: `Server: Apache/2.4.69 (Debian)`,
  `X-Powered-By: PHP/8.4.26`; page is "Embargo Freight Solutions".
* Path brute force (common.txt, focused lab words, raft-small) finds only
  `index.php`; `.htaccess`/`server-status` are 403; everything else is the
  318-byte 404.  No vhost difference for `embargo.htb`, `portal…`, etc.
* The page is 17,778 bytes of static HTML: no forms, no JS endpoints.
* The vendor scanner reports `VULNERABLE (MEDIUM)` by version and
  "upload_progress: not reachable".  Reading PHP 8.4.26 `session.c` shows
  why the probe is wrong: the RFC1867 handler sets `PS(send_cookie)=0` and
  needs a `PHPSESSID` **form field** before the file part; the scanner's
  probes omit one or the other.

## 21:00–21:10 — configuration fingerprinting and a bandwidth surprise

* A 9 MB Content-Length POST is rejected before parsing:
  `POST Content-Length of 9437257 bytes exceeds the limit of 8388608` —
  `post_max_size=8M` and `display_errors=On`.
* Large-body probes appeared to hang; the cause was the slow uplink
  (~30–70 KB/s measured against external endpoints), not the server.
* 470,000 duplicate `x:` part headers (1.41 MB of wire) abort a 128M
  parser:

  ```
  Fatal error: Allowed memory size of 134217728 bytes exhausted
  (tried to allocate 4096 bytes) in Unknown on line 0
  ```

  `memory_limit` is the compiled default 128M.  The child survives.

## 21:15–21:40 — identifying the intended chain

* `~/Downloads/web_dark_embargo/` contains the lab source: a static
  `index.php`, a `Dockerfile` with `FROM php:8.4.26-apache`, `/flag.txt`
  mode 0777, and the comment "Lab flag for the Phase D exercise".
* That rules out Chains A/B/C/E (no LFI, no unserialize, mod_php not FPM),
  and confirms Chain D.
* The public repo's Chain D exploit (alvarodh5) is calibrated for a
  `php.ini` lab (`memory_limit=16M`, `post_max_size=32M`) and cannot reach
  this stock 128M target.
* Later public research ("stock-config" chain) shows the same image
  defaults and the 128M geometry; its wire shapes are reimplemented in
  `exploit/chain_d_stock.py`.

## 21:40–21:55 — de-risking the two unknown behaviours

* Worker pool: slow chunked holders + GET showed a free worker at 149
  holders, i.e. the stock 150-worker pool.  (Saturating it is possible but
  was deliberately avoided.)
* Keep-alive across the OOM: a parser-bomb request returned
  `Connection: Keep-Alive` and a follow-up GET on the same socket returned
  the page — the child survives and the connection can be reused.
* A-stage calibration (`--s 64 --n 427458 --nlen 8 --flen 8 --live64 63`,
  ~2.58 MB): the OOM lands exactly at `php_url_encode` with
  `tried to allocate 4096 bytes`, no Set-Cookie, and the follow-up GET on
  the same socket succeeds.
* Input limits: 8 B/10 s is aborted (~30 s, mod_reqtimeout MinRate=500);
  1 KB/s for 75 s completes (`200` at t=75.2 s), proving `max_input_time=-1`
  rather than the 60 s of `php.ini-development`.  The ~65 MB producer is
  therefore time-feasible on the slow link.

## 22:00–22:18 — leak and fire

* Leak (one attempt): producer OOM at 128M/4096; consumer returns a
  600,000-byte cookie with 2,307 pointers:

  ```
  LEAK heap=0x7fcd57c00000 libphp=0x7fcd59862000
  ```

* Fire (one attempt): producer OOM; consumer returns no HTTP response (the
  worker dies after the command); `/flag.txt` returns HTTP 200 with 37
  bytes.
* 22:19 direct fetch confirms the flag.

## Lessons

1. **A version-only scanner is not proof.**  Understand the handler's
   conditions; here the upload-progress cookie suppression produced a
   false negative.
2. **Lab configs are not interchangeable.**  16M/32M PoC settings do not
   apply to the stock 128M/8M image; the OOM site, fill size, and offsets
   all change.
3. **The app source is often the strongest hint.**  The Dockerfile's
   "Phase D exercise" comment and the static page immediately selected the
   chain.
4. **Measure the network and server limits.**  The slow uplink and
   `mod_reqtimeout` shaped the entire approach; a 30 s "timeout" was really
   the 500 B/s minimum-rate check.
5. **Pin, don't flood.**  Keep-alive gives the same producer/consumer
   child without occupying the prefork pool.
6. **The OOM response is not the end of the connection.**  Verifying
   keep-alive across the exact arming OOM was the decisive de-risk before
   the 20-minute leak.

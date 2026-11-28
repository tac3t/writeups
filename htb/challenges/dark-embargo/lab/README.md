# Local reproduction lab

This is the Dark Embargo landing page packaged exactly as the engagement
target was: the **stock** official `php:8.4.26-apache` image (no `php.ini`),
with the flag at `/flag.txt`.

Files:

| File | Purpose |
|---|---|
| `Dockerfile` | `FROM php:8.4.26-apache`, copies `index.php` to `/var/www/html`, copies `flag.txt` to `/flag.txt` (mode 0777) |
| `index.php` | the static landing page from the lab (no PHP code, no LFI) |
| `flag.txt` | local placeholder flag `HTB{f4k3_fl4g_4_t3st1ng}` |
| `build_docker.sh` | build and run on port 1337 |

Build and run:

```bash
cd lab
docker build -t dark-embargo .
docker run --rm -p 1337:80 dark-embargo
```

Then from the repo root:

```bash
./solve.sh http://127.0.0.1:1337/index.php
```

Notes:

* PHP runs with compiled defaults: `memory_limit=128M`, `post_max_size=8M`,
  `display_errors=On`, `session.upload_progress.enabled=On`.  The exploit is
  calibrated for exactly this profile; do not mount a `php.ini` that changes
  those values.
* The reproduce flag is deliberately a fake.  The flag captured on the live
  lab is preserved in `../evidence/flag.txt`.
* The stock image chowns `/var/www/html` to `www-data`, which is why the
  14-byte command `cp /flag.txt .` can write the proof into the webroot.
* `index.php` is the lab's challenge artifact, included here for
  reproducibility; the exploit code and writeup are the original work.

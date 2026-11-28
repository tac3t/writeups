# Security Writeups

Writeups and working exploits for Hack The Box challenges and labs I have solved.
Each target directory is self-contained: a walkthrough, the exploit code, and,
where useful, evidence and a local reproduction lab.

**Author:** [tac3t](https://github.com/tac3t)

## Targets

| Target | Platform | Key techniques | Writeup | Exploit |
| --- | --- | --- | --- | --- |
| **Nomad Notes** | HTB challenge · Web · Medium | `String.replace` replacement-string injection, nonce-CSP bypass, forged loopback `/report`, `unsafe-url` Referer exfiltration | [README](htb/challenges/nomad-notes/README.md) · [styled HTML](htb/challenges/nomad-notes/writeup.html) | [`solve.py`](htb/challenges/nomad-notes/solve.py) |
| **Dark Embargo** | HTB · Web | mod_php multipart OOM, stale session globals, `zif_system` call, keep-alive pinning | [README](htb/challenges/dark-embargo/README.md) | [`solve.sh`](htb/challenges/dark-embargo/solve.sh) · [`chain_d_stock.py`](htb/challenges/dark-embargo/exploit/chain_d_stock.py) |

## Layout

```text
security-writeups/
├── htb/
│   └── challenges/
│       ├── nomad-notes/
│       │   ├── README.md          # full writeup
│       │   ├── solve.py           # configurable exploit (TARGET, WEBHOOK)
│       │   └── writeup.html       # styled version of the writeup
│       └── dark-embargo/
│           ├── README.md          # full writeup
│           ├── solve.sh           # end-to-end exploit driver
│           ├── exploit/
│           ├── tools/
│           ├── docs/
│           ├── tests/
│           ├── evidence/
│           ├── lab/               # local reproduction target
│           └── LICENSE
├── templates/
│   └── writeup.md
└── README.md
```

## Adding a target

1. Pick a path: `htb/challenges/<slug>/`, `htb/machines/<slug>/`, or `ctf/<event>/<slug>/`.
2. Copy `templates/writeup.md` into it as `README.md`.
3. Keep the exploit beside the writeup and make it runnable with documented environment variables.
4. Add a row to the target table.
5. Redact flags if the challenge is still active.

## Conventions

- One directory per target; `README.md` is always the writeup.
- Code stays next to the writeup, with evidence in `evidence/` when it supports the story.
- No challenge source is included unless it ships with the challenge or was rebuilt for local reproduction.
- Every claim in a writeup should be reproducible from the included code or evidence.

## Disclaimer

Everything here was performed against authorized labs and challenge instances.
Running these techniques against systems you do not own or have written permission
to test is illegal. Flags belong to Hack The Box; if a challenge is still active,
redact the flag before publishing a writeup.

Each target keeps its own credits and license. The Dark Embargo package includes
an MIT license in its directory.

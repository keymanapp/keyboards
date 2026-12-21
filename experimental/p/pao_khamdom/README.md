# Pa-O — Keyman Keyboard

Experimental Gboard-style keyboard (`pao_khamdom`) for Khamdom Pa-O script on desktop, web, iOS, and Android, built with Keyman 18 (`kmc`).

## Features
- **Mobile Touch (iOS & Android):** 5-row Gboard-style layout (`Default`, `Shift` with auto-return, 3x4 `Pa-O Number Pad`, `Numeric`, `English Numbers`, `Symbols`, and 3-tab `Emoji` panel) with leading `ေ` typing rules
- **Desktop & Web:** Direct Pa-O Kham Dom layout (no reordering rules) with official Pa-O digits (`U+116D0–U+116D9`) and `AltGr` Latin access (`KhamThaton-Exp` font can be installed separately)

## Build
```bash
kmc build .
```
Output package is generated in `build/pao_khamdom.kmp`.

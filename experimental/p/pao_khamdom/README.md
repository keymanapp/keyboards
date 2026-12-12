# Khamdom Pa-O (Experimental) — Keyman Keyboard

Experimental Gboard-style keyboard (`pao_khamdom`) for Khamdom Pa-O script on iOS and Android, built with Keyman 18 (`kmc`).

## Features
- 5-row Gboard-style mobile touch layout (`Default`, `Shift` with auto-return, `Numeric`, `English Numbers`, and `Symbols`)
- SIL Myanmar3 style typing (`ေ` can be typed before consonants)
- Automatic UTN #11 canonical Unicode reordering and duplicate-mark prevention

## Build
```bash
kmc build .
```
Output package is generated in `build/pao_khamdom.kmp`.

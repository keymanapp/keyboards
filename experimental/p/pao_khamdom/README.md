# Khamdom Pa-O (Experimental) — Keyman Keyboard

Experimental Gboard-style keyboard (`pao_khamdom`) for Khamdom Pa-O script on desktop, web, iOS, and Android, built with Keyman 18 (`kmc`).

## Features
- 5-row Gboard-style mobile touch layout (`Default`, `Shift` with auto-return, `Numeric`, `English Numbers`, and `Symbols`)
- SIL Myanmar3 style typing (`ေ` can be typed before consonants)
- Automatic UTN #11 / leading ေ typing rules on mobile touch (`iOS` & `Android`), and direct Pa-O Kham Dom layout on desktop and web (`KhamThaton-Exp` font can be installed separately)

## Build
```bash
kmc build .
```
Output package is generated in `build/pao_khamdom.kmp`.

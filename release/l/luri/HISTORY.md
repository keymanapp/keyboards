# Change History — Luri Keyboard (Southern Luri)

## 1.2.0 — 2026-12-28

- Updated mobile touch layout (`.keyman-touch-layout`) to a 5-row layout with `pad: 35` on row 2 and `P` moved to the end of row 3.
- Expanded `numeric` layer with superscripts, punctuation, math/currency sub-keys, and 38 emoji sub-keys (`😊` and `❤️` groups).
- Added corresponding Unicode/touch rules and updated `layerControl` transitions in `luri.kmn`.
- Fixed `K_E` in `luri.kvks` (`RA`/`RSA`) to output `ė`/`Ė` instead of `ê`/`Ê`.
- Updated `welcome.htm`, `readme.htm`, and `luri.keyboard_info` for version `1.2.0`.

## 1.1.0 — 2026-12-28

- Replaced desktop and touch `ê`/`Ê` with `ė`/`Ė`.
- Added a dedicated mobile row for `â ä ė ž š đ ǧ ṅ ü ö`.
- Set the third mobile row punctuation key to comma normally and double quote on Shift/Caps.
- Matched Backspace width to Shift and slightly increased Space width.
- Updated usage documentation for the new layout and version.

## 1.0.8

- Updated documentation to use "Southern Luri" (ISO 639-3: `luz`, BCP 47: `luz-Latn`).
- Fixed KVKS: corrected RALT+SHIFT layer (`shift=""` → `shift="RSA"`), filled empty `<kbdname>`.
- Fixed `K_LBRKT`/`K_RBRKT` mismatch between KMN and touch layout (parentheses now handled via `U_0028`/`U_0029`).
- Added missing `K_BKSLASH`, shifted number keys, `SHIFT K_COMMA`, `SHIFT K_PERIOD` rules to KMN.
- Added `.gitignore`.

## 1.0.7

- Restructured to standard Keyman project layout.
- Standardized desktop punctuation to match US keyboard layout.
- Added shifted punctuation rules for desktop.
- Added desktop backtick/tilde keys.
- Fixed K_COLON / U_003A conflict between desktop and touch.
- Removed redundant 0x4 / 0x5 layers from KVKS.

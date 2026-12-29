# Luri Keyboard

A Keyman keyboard for Southern Luri (ISO 639-3: `luz`, BCP 47: `luz-Latn`). Version **1.1.0**.

Supports desktop (Windows, macOS, Linux) and mobile (Android, iOS).

## Layout

- **Desktop**: Standard QWERTY with Right Alt combinations for Luri-specific characters and math/quote symbols. Right Alt+E produces `ė` (`Ė` with Shift), replacing `ê`/`Ê`.
- **Touch**: 5-row mobile layout with a `35`-unit left pad on row 2, `P` placed at the end of row 3, and quick-access diacritic keys (`â ä ė ž š ǧ ü`) alongside `ö/Ö`. Long-press (`sk`) menus remain available on letters and punctuation (including `"` under `Shift` on the period/punctuation key).
- **Touch numeric & emojis**: Expanded `numeric` layer with superscripts, typography/math/currency sub-keys, and 38 emojis grouped under `😊` and `❤️`.
- **Touch controls**: `123` and `Enter` are balanced at width `115`; `Shift` and `Backspace` are balanced at width `100`; `Space` is set to `480`. Auto-capitalization activates on new context and after `.`, `?`, or `!` followed by a space.


## Building

```sh
kmc build luri.kpj
```

Output is written to the `build/` directory.

## License

MIT

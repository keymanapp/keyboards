# Luri Keyboard

A Keyman keyboard for Southern Luri (ISO 639-3: `luz`, BCP 47: `luz-Latn`). Version **1.1.0**.

Supports desktop (Windows, macOS, Linux) and mobile (Android, iOS).

## Layout

- **Desktop**: Standard QWERTY with Right Alt combinations for Luri-specific characters. Right Alt+E produces `ė` (`Ė` with Shift), replacing `ê`/`Ê`.
- **Touch**: Long-press menus remain available; a dedicated row provides `â ä ė ž š đ ǧ ṅ ü ö`. The punctuation key on the third row types a comma normally and a double quote on Shift/Caps.
- **Touch controls**: Backspace matches Shift in width; Space is slightly wider.

## Building

```sh
kmc build luri.kpj
```

Output is written to the `build/` directory.

## License

MIT

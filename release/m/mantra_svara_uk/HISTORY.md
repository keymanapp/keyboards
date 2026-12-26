# Mantra Svara (Ukrainian) change history

## 1.8.0 (2026-12-24)

* New: touch layouts for phones and tablets on all five keyboards, for Keyman on Android, iPhone and iPad. The typing rules are the same as on a desktop keyboard. The letters are where a phone has them; above them is a row of signs with `` ` ``, `~`, the daṇḍa and the three svara keys. The `123` key opens the digits, the other signs and the accents of right Alt.
* The package now includes the web keyboards, which the mobile apps use.
* Manuals: installing on a phone and where the keys are there.

## 1.7.0 (2026-12-24)

* New keyboards: Hindi (`mantra_svara_hi`) types Devanagari and Bengali (`mantra_svara_bn`) types Bengali script. The keys are those of the Latin keyboard and the svara marks are those of the transliteration: `sva\sti` puts the caron of svǎsti on स्व and স্ব.
* New fonts, in the package and in the `fonts` folder: Mantra Svara Devanagari and Mantra Svara Bengali, which are Noto Serif Devanagari and Noto Serif Bengali with these svara marks added. Keyman installs them with the keyboards.
* Manuals in Hindi and Bengali.

## 1.5.0 (2026-12-19)

* New on all three keyboards: the line that mantra books draw above several gāna syllables. `*(` before the first letter under the line and `*)` after the last give ˹ and ˺: `to*(yaa*)2i` gives to˹yā˺2i.
* New font in the `fonts` folder: Mantra Svara, which is Gentium Plus that draws a gāna note number above its letter and the line above the letters between ˹ and ˺.

## 1.4.1 (2026-12-18)

* The keys of the numeric keypad now work like the main keys on all three keyboards: `a/` with the keypad slash gives â, and the keypad `*` and digits type note numbers and kampa. Before, they typed plain characters.
* Omarchy: the fcitx5 module passes the keypad slash to the keyboards, and leaves the keypad digits alone when Num Lock is off.

## 1.4.0 (2026-12-17)

* New on all three keyboards: the note numbers of Sāma Veda gāna as raised digits after the letter: `o*4` gives o⁴, `aa*20` gives ā²⁰.

## 1.3.2 (2026-12-17)

* Manuals: the example is now the beginning of Ṛg Veda 1.89.6, with the correct pūṣā.

## 1.3.1 (2026-12-17)

* Corrected the spelling of the author's name.

## 1.3.0 (2026-12-17)

* First public release: Latin (IAST), Russian and Ukrainian keyboards with the svara marks of Vedic mantra books, and the same typing rules on all three.
* Manuals in English, Russian and Ukrainian.
* Install script for Omarchy (fcitx5).

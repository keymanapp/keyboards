# Native Mac and mobile acceptance checks

Status: **not yet performed**. Automated engine-profile results are separate.
Record the device, OS, Keyman version, app/browser, date, and observed result.
Use the 2.0.0 package built from the same commit as the automated test run.

## Mac

Install `build/nyiakeng_puachue_hmong.kmp` in Keyman for macOS and activate
Nyiakeng Puachue Hmong. Use the physical positions on a US QWERTY keyboard.
Run the following checks in TextEdit and a Safari text field.

| Check | Keys | Expected Unicode text |
| --- | --- | --- |
| Normal letter | A | 𞄤 (U+1E124) |
| Committee tone-B assignment | E | 𞄰 (U+1E130) |
| Shifted tone-J assignment | Shift+E | 𞄲 (U+1E132) |
| Sun | N H E U | 𞄅𞄄𞄰𞄧 |
| History | K Shift+U E K W Shift+I | 𞄎𞄫𞄰𞄎𞄬𞄱 |
| Pond | P A F D Shift+W Shift+E | 𞄚𞄤𞄴𞄏𞄪𞄲 |
| Digits | 0 1 2 3 4 5 6 7 8 9 | 𞅀𞅁𞅂𞅃𞅄𞅅𞅆𞅇𞅈𞅉 |
| Tone editing | A E, then Backspace twice | First 𞄤, then empty; no broken character |
| Middle insertion | Type A U, move caret between them, type E | 𞄤𞄰𞄧 |
| Selection replacement | Select tone 𞄰 in 𞄤𞄰𞄧, type F | 𞄤𞄴𞄧 |
| Copy/paste | Copy a completed word to another app and back | Same characters and code points |

Also check Cmd+C/Cmd+V, switching back to an English keyboard, and the normal
and Shift visual keyboard labels. If updating an installed 1.0 release, verify
that installing 2.0.0 updates the existing keyboard ID and selects the committee
assignments without creating a second differently named keyboard.

## iPhone, iPad, Android phone, Android tablet

Install the same package in the current Keyman app. Repeat the normal/Shift
letter, word, tone editing, selection, and copy/paste checks above using the
corresponding on-screen positions. Test inside Keyman and in another app using
the system keyboard extension where available.

| Check | Action | Expected |
| --- | --- | --- |
| Shift | Tap Shift, then the E position; tap Shift again, then E | 𞄲𞄰 |
| Numeric layer | Tap 123, then all ten number positions | Hmong digits; no Latin digit substitution |
| Phone @ repair | On the numeric layer, tap @ | A single ASCII @ (U+0040) |
| Tablet @ | On the numeric layer, tap @ | A single ASCII @ (U+0040) |
| Numeric modifier override | On the numeric layer, tap + | ASCII + (U+002B) |
| Return to letters | Tap abc, then A | Normal-layer 𞄤 |
| Whitespace | A, space, A, Enter, A | Three letters separated by space and newline |
| Orientation | Repeat in portrait and landscape | Legible labels; accessible keys; no clipped rows |
| Font display | Inspect labels and typed text | Hmong glyphs rather than empty boxes |

For each platform, record Pass/Fail and any app-specific behavior. Do not mark
an untested device as passed based on a matching simulated engine profile.

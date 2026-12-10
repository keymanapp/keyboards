# Nyiakeng Puachue Hmong

The official Nyiakeng Puachue Hmong layout provided by the Nyiakeng Puachue Mhong Committee.
Author credit: Rev. Cher Vang. Copyright © 2023 by Nyiakeng Puachue Mhong Committee.

Version 2.0.0 updates the existing `nyiakeng_puachue_hmong` keyboard to the committee's
authoritative assignments. The keyboard ID and normal display name are retained so the
existing catalog keyboard can be updated. The committee identifies the earlier public
layout as provisional; this update supplies its correct default layout.

## Build

Node.js 20 or later is required. From this project folder, on macOS, Linux, or Windows:

```sh
npx --yes --package=@keymanapp/kmc@18 kmc build --for-publishing .
```

Output: `build/nyiakeng_puachue_hmong.kmp`. On macOS, drag the package into Keyman
Configuration to install it. No Windows environment is required to build the keyboard.

## Source and verification

The committee supplied a compiled version 1.01 package rather than editable development
files. The editable source here was reconstructed from that package and checked against
all 94 compiled desktop and web/mobile physical-key output rules. All 94 original desktop
visual labels and the phone/tablet arrangements are retained, apart from the documented
key-label font update and phone numeric @-key repair.

All 71 assigned Nyiakeng characters, including seven tone marks and ten digits, are reachable.
The shared Noto Serif NP Hmong font is identical to the one in the supplied package.

## Changes

- Apply the committee's correct default assignments while retaining the existing keyboard ID.
- Preserve the supplied committee package's 94 physical-key rules.
- Set key-label fonts to the bundled/shared Noto Serif NP Hmong font.
- Repair the phone numeric @ key to use direct Unicode U_0040, as already used on the tablet.
- Add complete normal/Shift charts and typing instructions.
- Use valid release version 2.0.0; the historical committee package version remains 1.01.

## Licensing and attribution

The committee authorized MIT release of the keyboard code on December 10, 2026.
See LICENSE.md. Prior public-release history and applicable SIL International notices are
retained. The Noto font remains under its separate SIL Open Font License in
`release/shared/fonts/noto/Hmnp/OFL.txt`.

## Supported targets and validation scope

Desktop targets: Windows, macOS, Linux, and web. Touch targets: iPhone/iPad and Android
phone/tablet. In addition to compiler/file verification, the project includes 948
typing regression tests using the official KeymanWeb engine with Mac and mobile
device profiles. See [test instructions](extras/typing-tests/README.md).

Physical macOS, iOS, and Android installation/typing checks remain unperformed.
Engine-profile tests do not establish native-app, browser, font, or app compatibility.
The [device acceptance checklist](extras/typing-tests/MANUAL_TESTS.md) records that scope.

## Links

- Catalog: https://keyman.com/keyboards/nyiakeng_puachue_hmong
- Compiler: https://help.keyman.com/developer/18.0/reference/kmc/cli/get-started
- Submission: https://help.keyman.com/developer/keyboards/github/
- Website supplied in the original package: https://www.mhongilc.com

# Mac and mobile typing regression tests

These tests run the compiled keyboard through the **official KeymanWeb 18.0.252
engine**, with a textarea supplied by JSDOM. No keyboard matching, output,
backspace, or touch-layer implementation is substituted. The engine download is
pinned by version and SHA-256; npm dependencies are locked.

The five simulated engine profiles are Mac/Safari, iPhone, iPad, Android phone,
and Android tablet. A profile sets Keyman's device metadata; it does **not** turn
JSDOM into Safari or run a native app. macOS CI additionally verifies that the
build and test tools work on a Mac host.

## Run on macOS, Linux, or Windows

Install Node.js 20.16 or later. From the keyboard's project directory:

```sh
npx --yes --package=@keymanapp/kmc@18.0.255 kmc build --for-publishing .
cd extras/typing-tests
npm ci
npm test
```

The first test run downloads the official engine from `s.keyman.com`. A missing
build, unavailable download, or checksum mismatch fails the run. It never falls
back to a mock engine. Later runs reuse the checksum-verified local cache.

## Coverage

The suite contains 948 assertions registered as individual tests:

- All 94 physical-key rules in each of the five engine profiles.
- All 97 printable/space/Enter touch targets in each of the four mobile profiles,
  including modifier overrides on the numeric layer.
- Shift, 123, and abc layer transitions; the repaired phone @ key and the
  existing tablet @ key; shifted numeric punctuation.
- Seven base-plus-tone sequences, ten Hmong digits, and the committee sequences
  for sun, history, and pond.
- Backspace, selection replacement, and insertion in supplementary Unicode text,
  including checks for unpaired UTF-16 surrogates.

`fixtures.json` freezes physical outputs recovered from the committee's supplied
version 1.01 binary. Touch expectations use those independent outputs, with
direct Unicode keys and standard whitespace spelled out. Do not regenerate the
expected results from the reconstructed source or compiled keyboard under test.

These are engine regression tests. They do not verify native macOS input-method
integration, Safari rendering, iOS/Android keyboard extensions, touch gestures,
font rendering, app compatibility, installation, or upgrades. Run the device
checks in [MANUAL_TESTS.md](MANUAL_TESTS.md) before claiming those results.

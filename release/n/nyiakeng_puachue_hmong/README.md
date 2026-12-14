# Nyiakeng Puachue Hmong

The Nyiakeng Puachue Mhong Committee maintains this official keyboard layout
for the Nyiakeng Puachue Hmong script. Rev. Cher Vang is the original author.

The keyboard uses US QWERTY key positions on Windows, macOS, Linux, and the web.
Phones and tablets running iOS or Android share one touch layout. Type a tone
mark after the letter it belongs to. The [welcome page](source/welcome/welcome.htm)
shows the normal and Shift keys and explains how to type each tone.

## Build and test

Install Node.js and run the following command from this directory.

```sh
npx --yes --package=@keymanapp/kmc kmc build --for-publishing .
```

On macOS, drag `build/nyiakeng_puachue_hmong.kmp` into Keyman Configuration.

The editable source was reconstructed from the committee's compiled package.
The [typing tests](extras/typing-tests/README.md) check the original physical
key assignments and touch input using KeymanWeb. See the
[device checklist](extras/typing-tests/MANUAL_TESTS.md) for tests on a Mac,
iPhone, iPad, or Android device.

## License

The [MIT license](LICENSE.md) covers the keyboard code. The bundled Noto Serif
NP Hmong font uses the [SIL Open Font License](../../shared/fonts/noto/Hmnp/OFL.txt).

## Links

- [Keyman keyboard page](https://keyman.com/keyboards/nyiakeng_puachue_hmong)
- [Committee website](https://www.mhongilc.com)
- [Release history](HISTORY.md)

import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import { JSDOM, VirtualConsole } from 'jsdom';
import { enginePath, engineURL, prepareEngine } from './prepare-engine.mjs';

export const profiles = [
  { name: 'Mac Safari', OS: 'MacOSX', browser: 'safari', formFactor: 'desktop', touchable: false },
  { name: 'iPhone', OS: 'iOS', browser: 'safari', formFactor: 'phone', touchable: true },
  { name: 'iPad', OS: 'iOS', browser: 'safari', formFactor: 'tablet', touchable: true },
  { name: 'Android phone', OS: 'Android', browser: 'chrome', formFactor: 'phone', touchable: true },
  { name: 'Android tablet', OS: 'Android', browser: 'chrome', formFactor: 'tablet', touchable: true }
];

export async function createHarness(profile) {
  await prepareEngine();
  const errors = [];
  const console = new VirtualConsole();
  console.on('error', message => errors.push(String(message)));
  console.on('jsdomError', error => errors.push(error.message));
  const dom = new JSDOM(`<!doctype html><html><head><script src="${engineURL}"></script></head>
    <body><textarea id="typing"></textarea></body></html>`, {
    url: 'https://keyman-typing.test/', runScripts: 'outside-only',
    pretendToBeVisual: true, virtualConsole: console
  });
  const window = dom.window;
  // No resource loading: all typing uses the downloaded, hash-checked engine and
  // the local compiler output. JSDOM supplies only the textarea/selection API.
  window.eval(await readFile(enginePath, 'utf8'));
  const keyman = window.keyman;
  await keyman.init({ attachType: 'manual', root: new URL('.', engineURL).href, setActiveOnRegister: false });
  const input = window.document.getElementById('typing');
  keyman.attachToControl(input);
  keyman.setActiveElement(input);
  const compiled = new URL('../../build/nyiakeng_puachue_hmong.js', import.meta.url);
  window.eval(await readFile(compiled, 'utf8'));
  const keyboard = keyman.core.keyboardInterface.loadedKeyboard;
  assert.equal(keyboard.id, 'Keyboard_nyiakeng_puachue_hmong');
  assert.equal(keyboard.version, '2.0.0');
  keyman.core.activeKeyboard = keyboard;
  const device = { ...profile };
  keyman.core.contextDevice = device;
  const processor = keyman.core.keyboardProcessor;
  processor.contextDevice = device;
  const target = input._kmwAttachment.interface;

  function checkErrors() {
    assert.deepEqual(errors, [], 'Keyman or DOM reported an error');
    assert.ok(input.value.isWellFormed(), 'Output contains an unpaired UTF-16 surrogate');
  }
  function reset(text = '') {
    input.value = text;
    input.setSelectionRange(text.length, text.length);
    keyman.core.resetContext();
    processor.layerId = 'default';
    checkErrors();
  }
  function process(event) {
    keyman.core.processKeyEvent(event, target);
    checkErrors();
    return input.value;
  }
  function physical(key, code, shift = false) {
    const event = keyboard.constructNullKeyEvent(device, processor.stateKeys);
    Object.assign(event, {
      Lcode: code, Lmodifiers: shift ? 16 : 0, LisVirtualKey: true,
      kName: key, isSynthetic: true
    });
    return process(event);
  }
  function tap(keyId) {
    const layout = keyboard.layout(device.formFactor);
    const layer = layout.getLayer(processor.layerId);
    const key = layer.getKey(keyId);
    assert.ok(key, `${profile.name}: missing ${processor.layerId}/${keyId}`);
    const event = keyboard.constructKeyEvent(key, device, processor.stateKeys);
    return process(event);
  }
  return {
    reset, physical, tap,
    get value() { return input.value; },
    get layer() { return processor.layerId; },
    set layer(id) { processor.layerId = id; },
    select(start, end) { input.setSelectionRange(start, end); keyman.core.resetContext(); },
    close() { checkErrors(); keyman.shutdown(); window.close(); }
  };
}

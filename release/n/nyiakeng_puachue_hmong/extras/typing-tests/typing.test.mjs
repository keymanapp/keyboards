import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import { after, before, beforeEach, describe, it } from 'node:test';
import { createHarness, profiles } from './engine-harness.mjs';

const fixtures = JSON.parse(await readFile(new URL('fixtures.json', import.meta.url), 'utf8'));
const byKey = new Map(fixtures.physical.map(rule => [`${rule.shift ? 'shift' : 'default'}/${rule.key}`, rule]));
const tones = [ ['K_E', false, '\u{1E130}'], ['K_I', true, '\u{1E131}'],
  ['K_E', true, '\u{1E132}'], ['K_I', false, '\u{1E133}'],
  ['K_F', false, '\u{1E134}'], ['K_F', true, '\u{1E135}'], ['K_RBRKT', false, '\u{1E136}'] ];
const words = [
  { name: 'sun', keys: ['K_N','K_H','K_E','K_U'], expected: '\u{1E105}\u{1E104}\u{1E130}\u{1E127}' },
  { name: 'history', keys: ['K_K','shift/K_U','K_E','K_K','K_W','shift/K_I'],
    expected: '\u{1E10E}\u{1E12B}\u{1E130}\u{1E10E}\u{1E12C}\u{1E131}' },
  { name: 'pond', keys: ['K_P','K_A','K_F','K_D','shift/K_W','shift/K_E'],
    expected: '\u{1E11A}\u{1E124}\u{1E134}\u{1E10F}\u{1E12A}\u{1E132}' }
];

assert.equal(fixtures.physical.length, 94);
assert.equal(fixtures.touch.phone.length, 97);
assert.equal(new Set(fixtures.physical.map(rule => `${rule.key}/${rule.shift}`)).size, 94);

for (const profile of profiles) {
  describe(`${profile.name} engine profile`, { concurrency: false }, () => {
    let h;
    before(async () => { h = await createHarness(profile); });
    after(() => h?.close());
    beforeEach(() => h.reset());
    function type(key, shift = false) {
      const rule = byKey.get(`${shift ? 'shift' : 'default'}/${key}`);
      assert.ok(rule, `No independent fixture for ${key}`);
      if (profile.formFactor === 'desktop') h.physical(key, rule.code, shift);
      else {
        if (h.layer !== (shift ? 'shift' : 'default')) h.tap('K_SHIFT');
        h.tap(key);
      }
    }

    // Frozen expectations came from the committee's supplied binary, not from
    // the reconstructed .kmn or the .js being tested.
    for (const rule of fixtures.physical) {
      it(`physical ${rule.shift ? 'Shift+' : ''}${rule.key} -> ${rule.codepoint}`, () => {
        assert.equal(h.physical(rule.key, rule.code, rule.shift), rule.expected);
      });
    }

    if (profile.formFactor !== 'desktop') {
      // Tablets use Keyman's fallback to the phone layout. Keep the real device
      // profile and check every touch target against the same expected output.
      for (const [layer, key, expected] of fixtures.touch.phone) {
        it(`touch ${layer}/${key}`, () => {
          h.layer = layer;
          assert.equal(h.tap(key), expected);
        });
      }
      it('Shift toggles both ways without inserting a character', () => {
        h.tap('K_SHIFT'); assert.equal(h.layer, 'shift'); assert.equal(h.value, '');
        h.tap('K_E'); assert.equal(h.value, '\u{1E132}');
        h.tap('K_SHIFT'); assert.equal(h.layer, 'default');
        assert.equal(h.tap('K_E'), '\u{1E132}\u{1E130}');
      });
      it('123, @, shifted punctuation, and abc round-trip through actual touch keys', () => {
        h.tap('K_NUMLOCK'); assert.equal(h.layer, 'numeric');
        h.tap('K_1');
        h.tap('U_0040');
        h.tap('K_EQUAL+shift');
        assert.equal(h.value, '\u{1E141}@+'); assert.equal(h.layer, 'numeric');
        h.tap('K_LOWER'); assert.equal(h.layer, 'default');
        assert.equal(h.tap('K_A'), '\u{1E141}@+\u{1E124}');
      });
      it('Shift-to-123-to-abc returns to the normal layer', () => {
        h.tap('K_SHIFT'); h.tap('K_NUMLOCK');
        assert.equal(h.layer, 'numeric'); h.tap('K_LOWER');
        assert.equal(h.layer, 'default'); assert.equal(h.value, '');
      });
      it('phone/tablet space and Enter preserve the surrounding Hmong text', () => {
        h.tap('K_A'); h.tap('K_SPACE'); h.tap('K_A'); h.tap('K_ENTER'); h.tap('K_A');
        assert.equal(h.value, '\u{1E124} \u{1E124}\n\u{1E124}');
      });
      it('touch Backspace deletes a supplementary character without leaving half a surrogate', () => {
        h.tap('K_A'); h.tap('K_E'); h.tap('K_BKSP');
        assert.equal(h.value, '\u{1E124}'); h.tap('K_BKSP');
        assert.equal(h.value, '');
      });
    }

    for (const [key, shift, expected] of tones) {
      it(`base + tone ${expected.codePointAt(0).toString(16)} stays in typed Unicode order`, () => {
        type('K_A'); type(key, shift);
        assert.equal(h.value, `\u{1E124}${expected}`);
        assert.equal([...h.value].length, 2);
      });
    }
    for (const word of words) {
      it(`types the committee sequence for ${word.name}`, () => {
        for (const key of word.keys) {
          const shifted = key.startsWith('shift/');
          type(shifted ? key.slice(6) : key, shifted);
        }
        assert.equal(h.value, word.expected);
      });
    }
    it('backspace removes tone, then base, as complete Unicode characters', () => {
      type('K_A'); type('K_E');
      h.physical('K_BKSP', 8); assert.equal(h.value, '\u{1E124}');
      h.physical('K_BKSP', 8); assert.equal(h.value, '');
      h.physical('K_BKSP', 8); assert.equal(h.value, '');
    });
    it('replaces a selected supplementary character without corrupting its neighbors', () => {
      h.reset('\u{1E124}\u{1E130}\u{1E127}');
      h.select(2, 4); type('K_F');
      assert.equal(h.value, '\u{1E124}\u{1E134}\u{1E127}');
    });
    it('inserts at a caret in the middle of supplementary text', () => {
      h.reset('\u{1E124}\u{1E127}'); h.select(2, 2); type('K_E');
      assert.equal(h.value, '\u{1E124}\u{1E130}\u{1E127}');
    });
    it('types all ten Hmong digits in order', () => {
      for (let i = 0; i < 10; i++) h.physical(`K_${i}`, 48 + i);
      assert.equal(h.value, '\u{1E140}\u{1E141}\u{1E142}\u{1E143}\u{1E144}\u{1E145}\u{1E146}\u{1E147}\u{1E148}\u{1E149}');
    });
  });
}

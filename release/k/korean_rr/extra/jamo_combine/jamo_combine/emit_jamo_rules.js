/*
 * Keyman is copyright (C) SIL Global. MIT License.
 *
 * Created by mcdurdin on 2026-11-30
 *
 * Emit a set of Keyman groups and rules for combining decomposed Korean
 * syllables into a single codepoint.
 *
 * A Korean syllable is made up of 2-4 components:
 *  - Choseong - Syllable-initial consonants (one character) - U+1100 - U+115F.
 *    Only U+1100-U+1112 are composable (19 chars).
 *  - Jungseong - Vowels (one character) - U+1160 - U+11A7. Only U+1161-U+1175
 *    are composable (21 chars)
 *  - Jongseong - Syllable-final consonants (optional, one character) - U+11A8 -
 *    U+11FF. Only U+11A8-U+11C2 (28 chars) are composable.
 *
 * The range of composed syllable codepoints is U+AC00-U+D7AF. This compositor
 * constructs codepoints with the following formula
 *
 *   codepoint = 0xAC00 + 588*Ch + 28*Ju + Jo
 *
 * Note that some input methods may use multiple keystrokes to construct each
 * component. This does not change the codepoints emitted.
 *
 * The output is designed to reduce the group sizes for optimal search within
 * a Keyman rule. For example, with:
 *   L=U+1100 (ᄀ), V=U+1161 (ᅡ), T=U+11A8 (ᆨ), (각, 3 codepoints)
 * this corresponds to the composed codepoint U+AC01 (각, 1 codepoint). This
 * example is reduced to two groups and two rules, as follows (annotated):
 *
 * ```
 *   store(JV)  U+1161 ...
 *   store(JT)  U+11a7 ...
 *   store(JLVS1100)  U+ac00 ...
 *   store(JLVTS1100_1161)  U+ac00 U+ac01 ...
 *
 *   group(jamo_combine)
 *     c match and delete U+1100, continue on to group JV1100:
 *     U+1100 any(JV) > context(2) use(JV1100)
 *
 *   group(JV1100)
 *     c match U+1161 and U+11A7, delete and replace with U+AC01:
 *     U+1161 any(JT) > index(JLVTS1100_1161, 2)
 * ```
 */

// Korean Unicode range constants
const SBase = 0xAC00;
const LBase = 0x1100;
const VBase = 0x1161;
const TBase = 0x11A7;	// Note, this is down by one to simplify for open syllables
const SCount = 11172;
const LCount = 19;
const VCount = 21;
const TCount = 28;
const NCount = (VCount * TCount);

/**
 * return the formatted Unicode codepoint (U+XXXX) for value v
 */
function uni(v) {
	return `U+` + v.toString(16).padStart(4, '0');
}

/**
 * return the 4 digit hex value of v
 */
function hex(v) {
	return v.toString(16).padStart(4, '0');
}

const lines = [];

emit_store('JV', VBase, VCount, 1);
emit_store('JT', TBase, TCount, 1);

for(let LIndex = 0; LIndex < LCount; LIndex++) {
	// Write out a store that lists corresponding codepoints for open syllables
	// which start with U+1100+LIndex

	emit_store(`JLVS${hex(LIndex + LBase)}`, SBase + (LIndex * VCount) * TCount, VCount, TCount);
	for(let VIndex = 0; VIndex < VCount; VIndex++) {
		// Write out a store that lists corresponding codepoints for open syllables
		// which start with U+1100+LIndex U+1161+VIndex
		emit_store(`JLVTS${hex(LIndex + LBase)}_${hex(VIndex + VBase)}`, SBase + (LIndex * VCount + VIndex) * TCount, TCount, 1);
	}
}

/**
 * Write out a Keyman store with incrementing characters, starting at `base`,
 * `count` times, incrementing by `inc`
 */
function emit_store(name, base, count, inc) {
	let line = `store(${name}) `;
	let pad = ''.padStart(line.length);

	for(let i = 0; i < count; i++) {
		line += ' ' + uni(base + i * inc);
	}
	if(line != pad) {
		lines.push(line);
	}
}

lines.push(``);
lines.push(`group(jamo_combine)`);

for(let LIndex = 0; LIndex < LCount; LIndex++) {
	// for a match on an open syllable, delete the initial code point and continue
	// to the appropriate combining group
	lines.push(`  ${uni(LIndex + LBase)} any(JV)         > context(2) use(JV${hex(LIndex+LBase)})`);

	// Do the same for a closed syllable
	lines.push(`  ${uni(LIndex + LBase)} any(JV) any(JT) > context(2) context(3) use(JV${hex(LIndex+LBase)})`);
}

// If we don't get a match, then we will emit a space
lines.push(`  nomatch > ' '`);
lines.push(``);

for(let LIndex = 0; LIndex < LCount; LIndex++) {
	// For each initial choseong (JL), we have a group that does the combining
	lines.push(``);
	lines.push(`group(JV${hex(LIndex + LBase)})`);

	// emit a rule that matches a [JL +] JV open syllable and combine it
	lines.push(`  any(JV) > index(JLVS${hex(LIndex + LBase)}, 1)`);
	for(let VIndex = 0; VIndex < VCount; VIndex++) {
		// for each vowel, emit a rule that matches a [JL +] JV + JT closed syllable and combines it
		lines.push(`  ${uni(VIndex + VBase)} any(JT) > index(JLVTS${hex(LIndex + LBase)}_${hex(VIndex + VBase)}, 2)`);
	}
	lines.push(`  match > dk(space)`);
}

console.log(lines.join('\n'));

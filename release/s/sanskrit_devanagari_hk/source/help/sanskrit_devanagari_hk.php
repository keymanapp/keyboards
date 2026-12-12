<?php
  $pagename = 'Sanskrit Devanāgarī (HK) Keyboard Help';
  $pagetitle = $pagename;
  require_once('header.php');
?>

<p>A phonetic keyboard for writing Sanskrit in Devanāgarī script, based on the
<strong>Harvard-Kyoto</strong> input scheme. Capital letters are used for characters
that have no Latin counterpart. On desktop the keyboard is mnemonic, so it works with any Latin
keyboard layout. On touch devices there is a QWERTY and a QWERTZ variant.
On touch keyboards, long-press a letter to get its capital (HK) form, e.g. long-press <kbd>a</kbd> for आ.</p>

<p>The package includes the Siddhanta font by Mihail Bayaryn, which supports Vedic signs. Other suitable fonts are Sanskrit 2020, Sanskrit 2003 and Chandas.</p>

<h2>Vowels</h2>
<table>
<tr><th>Devanāgarī</th><td>अ</td><td>आ ा</td><td>इ ि</td><td>ई ी</td><td>उ ु</td><td>ऊ ू</td><td>ऋ ृ</td><td>ॠ ॄ</td><td>ऌ ॢ</td><td>ॡ ॣ</td><td>ए े</td><td>ऐ ै</td><td>ओ ो</td><td>औ ौ</td></tr>
<tr><th>Input</th><td>a</td><td>A / aa</td><td>i</td><td>I / ii</td><td>u</td><td>U / uu</td><td>R</td><td>RR</td><td>L</td><td>LL</td><td>e</td><td>ai</td><td>o</td><td>au</td></tr>
</table>
<p>To get a vowel sign (mātrā) on its own, type <kbd>^</kbd> before the vowel, e.g. <kbd>^</kbd><kbd>u</kbd> → ु.
To keep two vowels separate (e.g. अअ instead of आ), press <kbd>Esc</kbd> between them
(on touch: the <em>ESC</em> key, long-press on ्).</p>

<h2>Consonants</h2>
<table>
<tr><th></th><th colspan="5">Devanāgarī / Input</th></tr>
<tr><th>Gutturals</th><td>क k</td><td>ख kh</td><td>ग g</td><td>घ gh</td><td>ङ G</td></tr>
<tr><th>Palatals</th><td>च c</td><td>छ ch</td><td>ज j</td><td>झ jh</td><td>ञ J</td></tr>
<tr><th>Cerebrals</th><td>ट T</td><td>ठ Th</td><td>ड D</td><td>ढ Dh</td><td>ण N</td></tr>
<tr><th>Dentals</th><td>त t</td><td>थ th</td><td>द d</td><td>ध dh</td><td>न n</td></tr>
<tr><th>Labials</th><td>प p</td><td>फ ph</td><td>ब b</td><td>भ bh</td><td>म m</td></tr>
<tr><th>Semivowels</th><td>य y</td><td>र r</td><td>ल l</td><td>व v</td><td>ळ x</td></tr>
<tr><th>Sibilants</th><td>श z / sh</td><td>ष S</td><td>स s</td><td>ह h</td><td></td></tr>
</table>
<p>Consonants are typed with virāma; a following vowel replaces it: <kbd>rAma</kbd> → राम, <kbd>kSa</kbd> → क्ष.
To avoid an aspirate, press <kbd>Esc</kbd> between the letters: <kbd>k</kbd><kbd>Esc</kbd><kbd>h</kbd> → क्ह्.
To keep a visible virāma (no conjunct), type <kbd>^</kbd> between consonants (zero width non-joiner).
For a half form, type <kbd>°</kbd> on desktop or use the <em>ZWJ</em> key on touch (zero width joiner).</p>

<h2>Anusvāra, visarga and related signs</h2>
<table>
<tr><th>Devanāgarī</th><td>ं anusvāra</td><td>ँ candrabindu</td><td>ꣳ candrabindu with virāma</td><td>ः visarga</td><td>ᳵ jihvāmūlīya</td><td>ᳶ upadhmānīya</td><td>ग्ं (Taittirīya)</td></tr>
<tr><th>Input</th><td>M</td><td>MM</td><td>MM^</td><td>H</td><td>HX</td><td>f</td><td>gM</td></tr>
</table>

<h2>Numbers and punctuation</h2>
<table>
<tr><th>Devanāgarī</th><td>१२३…०</td><td>। daṇḍa</td><td>॥ double daṇḍa</td><td>. period</td><td>ऽ avagraha</td><td>॰ abbreviation</td><td>√ root</td><td>ॐ</td><td>– dash</td></tr>
<tr><th>Input</th><td>1 2 3 … 0</td><td>.</td><td>..</td><td>.Q</td><td>'</td><td>° (touch: ॰ key)</td><td>V</td><td>O</td><td>--^</td></tr>
</table>
<p>Western digits: type the digit, then <kbd>=</kbd>. Latin words: type <kbd>=</kbd>, then the word;
the keyboard returns to Devanāgarī after <kbd>Space</kbd>.</p>

<h2>Vedic accents</h2>
<table>
<tr><th>Sign</th><td>॑ svarita / udātta (U+0951)</td><td>᳚ double svarita (U+1CDA)</td><td>॒ anudātta (U+0952)</td></tr>
<tr><th>Input</th><td># or "</td><td>## or ""</td><td>_</td></tr>
</table>
<p>Alternative accent styles: <kbd>Q</kbd><kbd>1</kbd> combining Latin accent marks (U+030D, U+030E, U+0331);
<kbd>Q</kbd><kbd>2</kbd> as Q1 with U+0304 for the double svarita;
<kbd>Q</kbd><kbd>3</kbd> Private Use Area accents for the Sanskrit 2003 font only.
<kbd>Q</kbd><kbd>0</kbd> returns to the Unicode Devanāgarī accents. <kbd>HH</kbd> also outputs a
Sanskrit 2003 Private Use Area character (non-combining visarga).</p>

<h2>Contact</h2>
<p>Questions and suggestions: <a href="mailto:saarthaka.sanskrit@gmail.com">saarthaka.sanskrit@gmail.com</a></p>

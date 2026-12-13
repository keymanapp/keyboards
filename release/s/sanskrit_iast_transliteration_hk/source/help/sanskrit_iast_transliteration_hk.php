<?php
  $pagename = 'Sanskrit IAST Transliteration (HK) Keyboard Help';
  $pagetitle = $pagename;
  $pagestyle = <<<END

.hk-help h1 { color:#262626; border-bottom:1px solid #ED7D31; padding-bottom:2px; }
.hk-help h2, .hk-help h3 { color:#C45911; }
table.hk { border-collapse:collapse; margin:.4em 0 1em; }
table.hk th, table.hk td { border:1px solid #000; padding:.2em .6em; text-align:center; vertical-align:middle; }
table.hk tr.deva td, table.hk tr.deva th { background:#FBE4D5; }
table.hk .d { font-family:"URW Palladio ITU","Charis SIL","Gentium Plus","Noto Serif",serif; font-size:1.4em; }
table.hk .dv { font-family:Siddhanta,"Sanskrit 2003","Sanskrit 2020","Noto Sans Devanagari",sans-serif; font-size:1.1em; }
table.hk small { font-size:.8em; }
table.hk th { font-weight:normal; text-align:left; }
END;

  require_once('header.php');
?>
<div class="hk-help">

<p>A phonetic keyboard for writing Sanskrit in IAST transliteration (International Alphabet of Sanskrit Transliteration),
based on the <strong>Harvard-Kyoto</strong> input scheme. Instead of typing diacritics, capital letters are used for
characters without a Latin counterpart. On desktop the keyboard is mnemonic, so it works with any Latin keyboard layout.</p>
<p>Any modern Unicode font shows IAST correctly. For Vedic accents a font such as URW Palladio ITU, Charis SIL or Gentium is recommended.
Companion keyboard: <strong>Sanskrit Devanāgarī (HK)</strong> (sanskrit_devanagari_hk) with the same input scheme.</p>

<h2>Vowels</h2>
<table class="hk">
<tr class="deva"><th rowspan="3">Vowels</th><td><span class="d">a</span></td><td><span class="d">ā</span></td><td><span class="d">i</span></td><td><span class="d">ī</span></td><td><span class="d">u</span></td><td><span class="d">ū</span></td><td><span class="d">ṛ</span></td><td><span class="d">ṝ</span></td><td><span class="d">ḷ</span></td><td><span class="d">ḹ</span></td></tr>
<tr><td><span class="dv">अ</span></td><td><span class="dv">आ</span></td><td><span class="dv">इ</span></td><td><span class="dv">ई</span></td><td><span class="dv">उ</span></td><td><span class="dv">ऊ</span></td><td><span class="dv">ऋ</span></td><td><span class="dv">ॠ</span></td><td><span class="dv">ऌ</span></td><td><span class="dv">ॡ</span></td></tr>
<tr><td>a</td><td>A / aa</td><td>i</td><td>I / ii</td><td>u</td><td>U / uu</td><td>R</td><td>RR</td><td>L</td><td>LL</td></tr>
<tr class="deva"><th rowspan="3">Diphthongs</th><td><span class="d">e</span></td><td><span class="d">ai</span></td><td><span class="d">o</span></td><td><span class="d">au</span></td></tr>
<tr><td><span class="dv">ए</span></td><td><span class="dv">ऐ</span></td><td><span class="dv">ओ</span></td><td><span class="dv">औ</span></td></tr>
<tr><td>e</td><td>ai</td><td>o</td><td>au</td></tr>
</table>
<p>To keep two vowels separate (e.g. aa instead of ā), press <kbd>Esc</kbd> between them.</p>

<h2>Consonants</h2>
<table class="hk">
<tr class="deva"><th rowspan="3">Gutturals / kaṇṭhyāḥ</th><td><span class="d">k</span></td><td><span class="d">kh</span></td><td><span class="d">g</span></td><td><span class="d">gh</span></td><td><span class="d">ṅ</span></td></tr>
<tr><td><span class="dv">क्</span></td><td><span class="dv">ख्</span></td><td><span class="dv">ग्</span></td><td><span class="dv">घ्</span></td><td><span class="dv">ङ्</span></td></tr>
<tr><td>k</td><td>kh</td><td>g</td><td>gh</td><td>G</td></tr>
<tr class="deva"><th rowspan="3">Palatals / tālavyāḥ</th><td><span class="d">c</span></td><td><span class="d">ch</span></td><td><span class="d">j</span></td><td><span class="d">jh</span></td><td><span class="d">ñ</span></td></tr>
<tr><td><span class="dv">च्</span></td><td><span class="dv">छ्</span></td><td><span class="dv">ज्</span></td><td><span class="dv">झ्</span></td><td><span class="dv">ञ्</span></td></tr>
<tr><td>c</td><td>ch</td><td>j</td><td>jh</td><td>J</td></tr>
<tr class="deva"><th rowspan="3">Cerebrals / mūrdhanyāḥ</th><td><span class="d">ṭ</span></td><td><span class="d">ṭh</span></td><td><span class="d">ḍ</span></td><td><span class="d">ḍh</span></td><td><span class="d">ṇ</span></td></tr>
<tr><td><span class="dv">ट्</span></td><td><span class="dv">ठ्</span></td><td><span class="dv">ड्</span></td><td><span class="dv">ढ्</span></td><td><span class="dv">ण्</span></td></tr>
<tr><td>T</td><td>Th</td><td>D</td><td>Dh</td><td>N</td></tr>
<tr class="deva"><th rowspan="3">Dentals / dantyāḥ</th><td><span class="d">t</span></td><td><span class="d">th</span></td><td><span class="d">d</span></td><td><span class="d">dh</span></td><td><span class="d">n</span></td></tr>
<tr><td><span class="dv">त्</span></td><td><span class="dv">थ्</span></td><td><span class="dv">द्</span></td><td><span class="dv">ध्</span></td><td><span class="dv">न्</span></td></tr>
<tr><td>t</td><td>th</td><td>d</td><td>dh</td><td>n</td></tr>
<tr class="deva"><th rowspan="3">Labials / oṣṭhyāḥ</th><td><span class="d">p</span></td><td><span class="d">ph</span></td><td><span class="d">b</span></td><td><span class="d">bh</span></td><td><span class="d">m</span></td></tr>
<tr><td><span class="dv">प्</span></td><td><span class="dv">फ्</span></td><td><span class="dv">ब्</span></td><td><span class="dv">भ्</span></td><td><span class="dv">म्</span></td></tr>
<tr><td>p</td><td>ph</td><td>b</td><td>bh</td><td>m</td></tr>
<tr class="deva"><th rowspan="3">Semivowels / antasthāḥ</th><td><span class="d">y</span></td><td><span class="d">r</span></td><td><span class="d">l</span></td><td><span class="d">v</span></td><td><span class="d">ḻ</span></td></tr>
<tr><td><span class="dv">य्</span></td><td><span class="dv">र्</span></td><td><span class="dv">ल्</span></td><td><span class="dv">व्</span></td><td><span class="dv">ळ्</span></td></tr>
<tr><td>y</td><td>r</td><td>l</td><td>v</td><td>x</td></tr>
<tr class="deva"><th rowspan="3">Sibilants and h / ūṣmāṇaḥ</th><td><span class="d">ś</span></td><td><span class="d">ṣ</span></td><td><span class="d">s</span></td><td><span class="d">h</span></td></tr>
<tr><td><span class="dv">श्</span></td><td><span class="dv">ष्</span></td><td><span class="dv">स्</span></td><td><span class="dv">ह्</span></td></tr>
<tr><td>Z / sh</td><td>S</td><td>s</td><td>h</td></tr>
</table>

<h2>Anusvāra, visarga and candrabindu</h2>
<table class="hk">
<tr class="deva"><th rowspan="3">Allophones</th><td><span class="d">ḥ</span></td><td><span class="d">ṃ</span></td><td><span class="d">m̐</span></td><td><span class="d">◌̐</span></td></tr>
<tr><td><span class="dv">ः</span></td><td><span class="dv">ं</span></td><td><span class="dv">ँ</span></td><td><span class="dv">ँ</span></td></tr>
<tr><td>H</td><td>M</td><td>MM / mM</td><td>~</td></tr>
</table>
<p><kbd>MMM</kbd> gives a plain capital M. <kbd>~</kbd> is a combining candrabindu that can follow any letter; <kbd>~~</kbd> gives a tilde.</p>

<h2>Capital letters</h2>
<p>Type <kbd>=</kbd> after a transliterated letter to make it uppercase: <kbd>U</kbd><kbd>=</kbd> → Ū, <kbd>T</kbd><kbd>=</kbd> → Ṭ.
For a plain capital, press the capital key twice: <kbd>A</kbd><kbd>A</kbd> → A, <kbd>T</kbd><kbd>T</kbd> → T.
To get a doubled transliterated consonant, press <kbd>Esc</kbd> between them: <kbd>Z</kbd><kbd>Esc</kbd><kbd>Z</kbd> → śś.</p>

<h2>Vedic accents</h2>
<table class="hk">
<tr class="deva"><th rowspan="2">Vedic accents</th><td><span class="d">◌̍</span></td><td><span class="d">◌̎</span></td><td><span class="d">◌̱</span></td></tr>
<tr><td># or "</td><td>## or ""</td><td>_</td></tr>
</table>
<p>Pressing the key again after a double svarita or anudātta gives the plain character (<kbd>###</kbd> → #, <kbd>__</kbd> → _).</p>

<h2>Special characters</h2>
<table class="hk">
<tr class="deva"><th rowspan="2">Special characters</th><td><span class="d">–</span></td><td><span class="d">√</span></td></tr>
<tr><td>--^</td><td>VV</td></tr>
</table>

<h2>Contact</h2>
<p>Questions and suggestions: <a href="mailto:saarthaka.sanskrit@gmail.com">saarthaka.sanskrit@gmail.com</a></p>

</div>

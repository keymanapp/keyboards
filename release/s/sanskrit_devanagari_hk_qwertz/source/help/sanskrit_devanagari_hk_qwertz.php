<?php
  $pagename = 'Sanskrit Devanāgarī (HK, QWERTZ) Keyboard Help';
  $pagetitle = $pagename;
  $pagestyle = <<<END

.hk-help h1 { color:#262626; border-bottom:1px solid #ED7D31; padding-bottom:2px; }
.hk-help h2, .hk-help h3 { color:#C45911; }
table.hk { border-collapse:collapse; margin:.4em 0 1em; }
table.hk th, table.hk td { border:1px solid #000; padding:.2em .6em; text-align:center; vertical-align:middle; }
table.hk tr.deva td, table.hk tr.deva th { background:#FBE4D5; }
table.hk .d { font-family:Siddhanta,"Sanskrit 2003","Sanskrit 2020","Noto Sans Devanagari",sans-serif; font-size:1.4em; }
table.hk small { font-size:.8em; }
table.hk th { font-weight:normal; text-align:left; }
END;

  require_once('header.php');
?>
<div class="hk-help">

<p>A phonetic keyboard for writing Sanskrit in Devanāgarī script, based on the
<strong>Harvard-Kyoto</strong> input scheme. Capital letters are used for characters
that have no Latin counterpart. On desktop the keyboard is mnemonic, so it works with any Latin
keyboard layout. This variant has a QWERTZ touch layout for phones and tablets; on desktop it is the same mnemonic keyboard. A QWERTY touch layout is available as <em>Sanskrit Devanāgarī (HK)</em> (sanskrit_devanagari_hk).
On touch keyboards, long-press a letter to get its capital (HK) form, e.g. long-press <kbd>a</kbd> for आ.</p>

<p>The package includes the Siddhanta font by Mihail Bayaryn, which supports Vedic signs. Other suitable fonts are Sanskrit 2020, Sanskrit 2003 and Chandas.</p>

<h2>Vowels</h2>
<table class="hk">
<tr class="deva"><th>Devanāgarī</th><td><span class="d">अ</span></td><td><span class="d">आ ा</span></td><td><span class="d">इ ि</span></td><td><span class="d">ई ी</span></td><td><span class="d">उ ु</span></td><td><span class="d">ऊ ू</span></td><td><span class="d">ऋ ृ</span></td><td><span class="d">ॠ ॄ</span></td><td><span class="d">ऌ ॢ</span></td><td><span class="d">ॡ ॣ</span></td><td><span class="d">ए े</span></td><td><span class="d">ऐ ै</span></td><td><span class="d">ओ ो</span></td><td><span class="d">औ ौ</span></td></tr>
<tr><th>Input</th><td>a</td><td>A / aa</td><td>i</td><td>I / ii</td><td>u</td><td>U / uu</td><td>R</td><td>RR</td><td>L</td><td>LL</td><td>e</td><td>ai</td><td>o</td><td>au</td></tr>
</table>
<p>To get a vowel sign (mātrā) on its own, type <kbd>^</kbd> before the vowel, e.g. <kbd>^</kbd><kbd>u</kbd> → ु.
To keep two vowels separate, press <kbd>Esc</kbd> after the first one, e.g. <kbd>a</kbd><kbd>Esc</kbd><kbd>a</kbd> → अअ instead of आ
(on touch: the <em>ESC</em> key, long-press on ्).</p>

<h2>Consonants</h2>
<table class="hk">
<tr class="deva"><th rowspan="2">Gutturals / kaṇṭhyāḥ</th><td><span class="d">क्</span></td><td><span class="d">ख्</span></td><td><span class="d">ग्</span></td><td><span class="d">घ्</span></td><td><span class="d">ङ्</span></td></tr>
<tr><td>k</td><td>kh</td><td>g</td><td>gh</td><td>G</td></tr>
<tr class="deva"><th rowspan="2">Palatals / tālavyāḥ</th><td><span class="d">च्</span></td><td><span class="d">छ्</span></td><td><span class="d">ज्</span></td><td><span class="d">झ्</span></td><td><span class="d">ञ्</span></td></tr>
<tr><td>c</td><td>ch</td><td>j</td><td>jh</td><td>J</td></tr>
<tr class="deva"><th rowspan="2">Cerebrals / mūrdhanyāḥ</th><td><span class="d">ट्</span></td><td><span class="d">ठ्</span></td><td><span class="d">ड्</span></td><td><span class="d">ढ्</span></td><td><span class="d">ण्</span></td></tr>
<tr><td>T</td><td>Th</td><td>D</td><td>Dh</td><td>N</td></tr>
<tr class="deva"><th rowspan="2">Dentals / dantyāḥ</th><td><span class="d">त्</span></td><td><span class="d">थ्</span></td><td><span class="d">द्</span></td><td><span class="d">ध्</span></td><td><span class="d">न्</span></td></tr>
<tr><td>t</td><td>th</td><td>d</td><td>dh</td><td>n</td></tr>
<tr class="deva"><th rowspan="2">Labials / oṣṭhyāḥ</th><td><span class="d">प्</span></td><td><span class="d">फ्</span></td><td><span class="d">ब्</span></td><td><span class="d">भ्</span></td><td><span class="d">म्</span></td></tr>
<tr><td>p</td><td>ph</td><td>b</td><td>bh</td><td>m</td></tr>
<tr class="deva"><th rowspan="2">Semivowels / antasthāḥ</th><td><span class="d">य्</span></td><td><span class="d">र्</span></td><td><span class="d">ल्</span></td><td><span class="d">व्</span></td><td><span class="d">ळ्</span></td></tr>
<tr><td>y</td><td>r</td><td>l</td><td>v</td><td>x</td></tr>
<tr class="deva"><th rowspan="2">Sibilants and h / ūṣmāṇaḥ</th><td><span class="d">श्</span></td><td><span class="d">ष्</span></td><td><span class="d">स्</span></td><td><span class="d">ह्</span></td><td></td></tr>
<tr><td>Z / sh</td><td>S</td><td>s</td><td>h</td><td></td></tr>
</table>
<p>Consonants are typed with virāma; a following vowel replaces it: <kbd>rAma</kbd> → राम, <kbd>kSa</kbd> → क्ष.
To avoid an aspirate, press <kbd>Esc</kbd> between the letters: <kbd>k</kbd><kbd>Esc</kbd><kbd>h</kbd> → क्ह्.
To keep the virāma visible between two consonants and avoid a conjunct, type <kbd>^</kbd> between them (zero width non-joiner, U+200C), e.g. <kbd>j</kbd><kbd>^</kbd><kbd>J</kbd> → ज्‌ञ् instead of ज्ञ्.
To make the first consonant drop its vertical line (half form, only if it has one), type <kbd>&amp;</kbd> between them (zero width joiner, U+200D; on touch: the <em>ZWJ</em> key), e.g. <kbd>j</kbd><kbd>&amp;</kbd><kbd>J</kbd> → ज्‍ञ्, <kbd>k</kbd><kbd>&amp;</kbd><kbd>k</kbd><kbd>a</kbd> → क्‍क instead of क्क.</p>

<h2>Anusvāra, visarga and related signs</h2>
<table class="hk">
<tr class="deva"><th>Devanāgarī</th><td><span class="d">ं</span><br><small>anusvāra</small></td><td><span class="d">ँ</span><br><small>candrabindu</small></td><td><span class="d">ꣳ</span><br><small>candrabindu with virāma</small></td><td><span class="d">ः</span><br><small>visarga</small></td><td><span class="d">ᳵ</span><br><small>jihvāmūlīya</small></td><td><span class="d">ᳶ</span><br><small>upadhmānīya</small></td><td><span class="d">ग्ं</span><br><small>Taittirīya</small></td></tr>
<tr><th>Input</th><td>M</td><td>MM</td><td>MM^</td><td>H</td><td>HX</td><td>f</td><td>gM</td></tr>
</table>

<h2>Numbers and punctuation</h2>
<table class="hk">
<tr class="deva"><th>Devanāgarī</th><td><span class="d">१२३…०</span></td><td><span class="d">।</span><br><small>daṇḍa</small></td><td><span class="d">॥</span><br><small>double daṇḍa</small></td><td><span class="d">.</span><br><small>period</small></td><td><span class="d">ऽ</span><br><small>avagraha</small></td><td><span class="d">॰</span><br><small>abbreviation</small></td><td><span class="d">√</span><br><small>root</small></td><td><span class="d">ॐ</span></td><td><span class="d">–</span><br><small>dash</small></td></tr>
<tr><th>Input</th><td>1 2 3 … 0</td><td>.</td><td>..</td><td>.Q</td><td>'</td><td>*</td><td>V</td><td>O</td><td>--^</td></tr>
</table>
<p>Western digits: type the digit, then <kbd>=</kbd>. Latin words: type <kbd>=</kbd>, then the word;
the keyboard returns to Devanāgarī after <kbd>Space</kbd>. Other Latin letters typed by mistake (e.g. <kbd>w</kbd>, <kbd>q</kbd>) do not switch the keyboard to Latin.</p>

<h2>Vedic accents</h2>
<table class="hk">
<tr class="deva"><th>Sign</th><td><span class="d">◌॑</span><br><small>svarita / udātta (U+0951)</small></td><td><span class="d">◌᳚</span><br><small>double svarita (U+1CDA)</small></td><td><span class="d">◌॒</span><br><small>anudātta (U+0952)</small></td></tr>
<tr><th>Input</th><td># or "</td><td>## or ""</td><td>_</td></tr>
</table>
<p>Alternative accent styles: <kbd>Q</kbd><kbd>1</kbd> combining Latin accent marks (U+030D, U+030E, U+0331);
<kbd>Q</kbd><kbd>2</kbd> as Q1 with U+0304 for the double svarita;
<kbd>Q</kbd><kbd>3</kbd> Private Use Area accents for the Sanskrit 2003 font only.
<kbd>Q</kbd><kbd>0</kbd> returns to the Unicode Devanāgarī accents. <kbd>HH</kbd> also outputs a
Sanskrit 2003 Private Use Area character (non-combining visarga).</p>

<h2>Contact</h2>
<p>Questions and suggestions: <a href="mailto:saarthaka.sanskrit@gmail.com">saarthaka.sanskrit@gmail.com</a></p>
</div>

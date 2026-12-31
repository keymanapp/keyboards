<?php
  $pagetitle = 'ilo Puliku';
  $pagestyle = <<<END
p, li, table { font: 11pt sans-serif; }
th, td { padding: 2px 1em 2px 0; text-align: left; }
.sp { font-family: "nasin-nanpa", sans-serif; font-size: 1.4em; }
END;
  require_once('header.php');
?>
<p>A flick keyboard for toki pona, modeled on the Japanese 12-key flick pad.
One tap or one flick types one whole word, in Latin letters (sitelen Lasina) or as a sitelen pona character (UCSUR).</p>
<ul>
<li>Tap a key for the word in the middle; flick left, up, right or down for the words around it.
The small glyphs around each key show its flicks.</li>
<li>Related words share a key, and most words sit in the direction their glyph points
(mi ↓, sina ↑, ona ←, lili ← / suli →).</li>
<li>Left column: ABC (letters for names; flick it to switch the output) · layer 2 · layer 3 · next keyboard.
Tap layer 2 or 3 for one word, then the keyboard goes back to layer 1; flick the key to keep the layer open.</li>
<li>Right column: backspace · space (flick ↓ to delete the last word; ←, ↑ or → for a colon) ·
punctuation (tap for a full stop; ← comma, ↑ question mark, ↓ exclamation mark) · enter.</li>
<li>Flick the ABC key any way to switch between Latin letters and sitelen pona.
The name of the other script shows above the key: <span class="sp">󱥠󱥔</span> (sitelen pona) or lasina.
A new text field opens in the output you used last.</li>
<li>ABC has two layouts: sronhatie from Thumb-Key (the common letters are taps), and ABC DEF … as on the Japanese
kana keyboard. Flick the top left key on the ABC layer to switch; the keyboard remembers your choice.</li>
</ul>
<h2>sitelen pona</h2>
<p>sitelen pona text uses the UCSUR encoding, and needs a font that supports it to appear correctly.
This package includes nasin nanpa (UCSUR version) for the text: the Keyman app shows its text in it,
and can install it on the device for other apps. Words are written without spaces.</p>
<ul>
<li>Space key: tap for the ideographic space (a wide space); flick ← <b>[</b> to start a cartouche (for a name)
and ↑ <b>]</b> to end it; ↓ deletes the last character.</li>
<li>Punctuation key: tap for the sitelen pona middle dot; flick ← <b>「</b> and ↑ <b>」</b> for quotes,
↓ for the sitelen pona colon. The middle dot and the colon keep a cartouche going around them.</li>
<li>Long glyphs: the bottom row of layer 3 has <b>(</b> <b>{</b> <b>[</b>; tap to start, flick → for <b>)</b> <b>}</b> <b>]</b> to end.
Flick its first two keys ↑ for <b>?</b> and <b>!</b>.</li>
<li>Tap <b>(</b> after a glyph to start its long form, and <b>)</b> after the words under it.
This works with pi, a, alasa, anu, awen, kama, ken, kepeken, lon, nanpa, open, pini, sona, tawa, wile and n
in nasin nanpa. Example: pi ( lukin pona ). Other fonts have other long glyphs:
sitelen seli kiwen, for example, also stretches ala, forward, back or both ways ({ wile } ala ( wile )).</li>
<li>Tap <b>{</b> to start the reverse long form, and <b>}</b> before la.
Example: { tenpo ni } la.</li>
</ul>
<p>Source and the web version: <a href="https://github.com/shakessalmon/nasin-Luka-Pona">github.com/shakessalmon/nasin-Luka-Pona</a>.
Made by jan Sake and ilo Claude. Font: nasin nanpa by jan Itan (MIT License).</p>
<h2>Layout</h2>
<h3>Layer 1 · common words</h3>
<table>
<tr><th>Key</th><th>tap</th><th>←</th><th>↑</th><th>→</th><th>↓</th></tr>
<tr><td>Pronouns</td><td><span class="sp">󱥁</span> ni</td><td><span class="sp">󱥆</span> ona</td><td><span class="sp">󱥞</span> sina</td><td><span class="sp">󱤑</span> jan</td><td><span class="sp">󱤴</span> mi</td></tr>
<tr><td>Grammar</td><td><span class="sp">󱤧</span> li</td><td><span class="sp">󱤡</span> la</td><td><span class="sp">󱥄</span> o</td><td><span class="sp">󱤉</span> e</td><td><span class="sp">󱥍</span> pi</td></tr>
<tr><td>Prepositions</td><td><span class="sp">󱤬</span> lon</td><td><span class="sp">󱥧</span> tan</td><td><span class="sp">󱥖</span> sama</td><td><span class="sp">󱥩</span> tawa</td><td><span class="sp">󱤙</span> kepeken</td></tr>
<tr><td>Negation &amp; logic</td><td><span class="sp">󱤂</span> ala</td><td><span class="sp">󱤇</span> anu</td><td><span class="sp">󱥙</span> seme</td><td><span class="sp">󱥨</span> taso</td><td><span class="sp">󱤊</span> en</td></tr>
<tr><td>Language</td><td><span class="sp">󱥬</span> toki</td><td><span class="sp">󱥂</span> nimi</td><td><span class="sp">󱥠</span> sitelen</td><td><span class="sp">󱤪</span> lipu</td><td><span class="sp">󱤻</span> musi</td></tr>
<tr><td>Mind &amp; will</td><td><span class="sp">󱥷</span> wile</td><td><span class="sp">󱤘</span> ken</td><td><span class="sp">󱤖</span> kama</td><td><span class="sp">󱥡</span> sona</td><td><span class="sp">󱥎</span> pilin</td></tr>
<tr><td>Actions</td><td><span class="sp">󱥌</span> pana</td><td><span class="sp">󱥉</span> pali</td><td><span class="sp">󱤓</span> jo</td><td><span class="sp">󱤮</span> lukin</td><td><span class="sp">󱤆</span> ante</td></tr>
<tr><td>Qualities</td><td><span class="sp">󱥔</span> pona</td><td><span class="sp">󱤨</span> lili</td><td><span class="sp">󱥵</span> wawa</td><td><span class="sp">󱥣</span> suli</td><td><span class="sp">󱤍</span> ike</td></tr>
<tr><td>Numbers</td><td><span class="sp">󱤼</span> mute</td><td><span class="sp">󱥳</span> wan</td><td><span class="sp">󱥮</span> tu</td><td><span class="sp">󱤄</span> ale</td><td><span class="sp">󱤽</span> nanpa</td></tr>
<tr><td>Time &amp; place</td><td><span class="sp">󱥫</span> tenpo</td><td><span class="sp">󱤰</span> ma</td><td><span class="sp">󱥭</span> tomo</td><td><span class="sp">󱤿</span> nasin</td><td></td></tr>
<tr><td>Things &amp; life</td><td><span class="sp">󱤢</span> lape</td><td><span class="sp">󱤎</span> ilo</td><td><span class="sp">󱤶</span> moku</td><td><span class="sp">󱤌</span> ijo</td><td></td></tr>
<tr><td>Interjections</td><td><span class="sp">󱤀</span> a</td><td><span class="sp">󱦆</span> n</td><td><span class="sp">󱤹</span> mu</td><td><span class="sp">󱥹</span> kin</td><td></td></tr>
</table>
<h3>Layer 2 · nature, body, people</h3>
<table>
<tr><th>Key</th><th>tap</th><th>←</th><th>↑</th><th>→</th><th>↓</th></tr>
<tr><td>Animals</td><td><span class="sp">󱥢</span> soweli</td><td><span class="sp">󱤔</span> kala</td><td><span class="sp">󱥴</span> waso</td><td><span class="sp">󱥑</span> pipi</td><td><span class="sp">󱤁</span> akesi</td></tr>
<tr><td>Plants &amp; food</td><td><span class="sp">󱤗</span> kasi</td><td><span class="sp">󱤚</span> kili</td><td><span class="sp">󱥋</span> pan</td><td><span class="sp">󱦁</span> soko</td><td><span class="sp">󱦀</span> kijetesantakalu</td></tr>
<tr><td>Sky &amp; light</td><td><span class="sp">󱥤</span> suno</td><td><span class="sp">󱤺</span> mun</td><td><span class="sp">󱥚</span> sewi</td><td><span class="sp">󱥏</span> pimeja</td><td></td></tr>
<tr><td>Matter</td><td><span class="sp">󱥪</span> telo</td><td><span class="sp">󱤜</span> ko</td><td><span class="sp">󱤝</span> kon</td><td><span class="sp">󱤛</span> kiwen</td><td></td></tr>
<tr><td>Colors</td><td><span class="sp">󱤞</span> kule</td><td><span class="sp">󱤫</span> loje</td><td><span class="sp">󱤒</span> jelo</td><td><span class="sp">󱤣</span> laso</td><td><span class="sp">󱥲</span> walo</td></tr>
<tr><td>Body</td><td><span class="sp">󱥛</span> sijelo</td><td><span class="sp">󱥰</span> uta</td><td><span class="sp">󱤤</span> lawa</td><td><span class="sp">󱤭</span> luka</td><td><span class="sp">󱥃</span> noka</td></tr>
<tr><td>People</td><td><span class="sp">󱤟</span> kulupu</td><td><span class="sp">󱤱</span> mama</td><td><span class="sp">󱤳</span> meli</td><td><span class="sp">󱤵</span> mije</td><td><span class="sp">󱥾</span> tonsi</td></tr>
<tr><td>Feelings</td><td><span class="sp">󱥅</span> olin</td><td><span class="sp">󱥦</span> suwi</td><td><span class="sp">󱥽</span> monsuta</td><td><span class="sp">󱤐</span> jaki</td><td><span class="sp">󱤾</span> nasa</td></tr>
<tr><td>Surfaces &amp; holes</td><td><span class="sp">󱥘</span> selo</td><td></td><td><span class="sp">󱥀</span> nena</td><td></td><td><span class="sp">󱤯</span> lupa</td></tr>
<tr><td>Senses</td><td><span class="sp">󱤕</span> kalama</td><td><span class="sp">󱤠</span> kute</td><td></td><td><span class="sp">󱥺</span> oko</td><td></td></tr>
<tr><td>Life &amp; death</td><td><span class="sp">󱤷</span> moli</td><td><span class="sp">󱥯</span> unpa</td><td><span class="sp">󱦇</span> misikeke</td><td></td><td></td></tr>
<tr><td>Heat</td><td><span class="sp">󱥗</span> seli</td><td><span class="sp">󱤦</span> lete</td><td></td><td></td><td></td></tr>
</table>
<h3>Layer 3 · position, objects</h3>
<table>
<tr><th>Key</th><th>tap</th><th>←</th><th>↑</th><th>→</th><th>↓</th></tr>
<tr><td>Position</td><td><span class="sp">󱤏</span> insa</td><td><span class="sp">󱤸</span> monsi</td><td><span class="sp">󱥒</span> poka</td><td><span class="sp">󱥟</span> sinpin</td><td><span class="sp">󱤅</span> anpa</td></tr>
<tr><td>Box, open &amp; close</td><td><span class="sp">󱥓</span> poki</td><td><span class="sp">󱥇</span> open</td><td><span class="sp">󱤈</span> awen</td><td><span class="sp">󱥐</span> pini</td><td><span class="sp">󱥶</span> weka</td></tr>
<tr><td>Conflict</td><td><span class="sp">󱥱</span> utala</td><td><span class="sp">󱤃</span> alasa</td><td><span class="sp">󱥈</span> pakala</td><td><span class="sp">󱥻</span> kipisi</td><td></td></tr>
<tr><td>Objects</td><td><span class="sp">󱤥</span> len</td><td><span class="sp">󱥊</span> palisa</td><td></td><td><span class="sp">󱥥</span> supa</td><td></td></tr>
<tr><td>Shapes</td><td><span class="sp">󱥜</span> sike</td><td><span class="sp">󱥼</span> leko</td><td><span class="sp">󱤩</span> linja</td><td></td><td></td></tr>
<tr><td>Trade</td><td><span class="sp">󱤋</span> esun</td><td><span class="sp">󱤲</span> mani</td><td><span class="sp">󱦅</span> lanpan</td><td></td><td></td></tr>
<tr><td>New &amp; extra</td><td><span class="sp">󱥝</span> sin</td><td><span class="sp">󱥸</span> namako</td><td><span class="sp">󱦃</span> epiku</td><td></td><td></td></tr>
<tr><td>About toki pona</td><td><span class="sp">󱥕</span> pu</td><td><span class="sp">󱦈</span> ku</td><td><span class="sp">󱦄</span> kokosila</td><td></td><td></td></tr>
<tr><td>Middle &amp; mirror</td><td><span class="sp">󱦂</span> meso</td><td></td><td></td><td><span class="sp">󱥿</span> jasima</td><td></td></tr>
</table>

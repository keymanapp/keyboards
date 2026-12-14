<?php
  $pagename = 'BEKL (Bulgarian Enhanced) Keyboard Help';
  $pagetitle = $pagename;
  require_once('header.php');
?>

<p>BEKL (Bulgarian Enhanced Keyboard Layout) is based on the Bulgarian BDS arrangement and supports modern and historic Bulgarian Cyrillic letters.</p>
<h2>Physical keyboard</h2>
<p>The desktop layout follows BEKL 3.0. Use the physical positions of the keys, shown here by their US QWERTY labels. Shift produces the upper keycap character. Caps Lock changes case for ordinary letter pairs. AltGr means the right Alt key.</p>
<table>
  <thead><tr><th>Character</th><th>Lowercase</th><th>Uppercase</th></tr></thead>
  <tbody>
    <tr><td>ѣ / Ѣ (Yat)</td><td><kbd>V</kbd></td><td><kbd>Shift</kbd> + <kbd>V</kbd></td></tr>
    <tr><td>ѫ / Ѫ (Big Yus)</td><td><kbd>Shift</kbd> + <kbd>Q</kbd></td><td><kbd>AltGr</kbd> + <kbd>Shift</kbd> + <kbd>Q</kbd></td></tr>
    <tr><td>ѭ / Ѭ (Iotated Big Yus)</td><td><kbd>AltGr</kbd> + <kbd>X</kbd></td><td><kbd>AltGr</kbd> + <kbd>Shift</kbd> + <kbd>X</kbd></td></tr>
    <tr><td>ѝ / Ѝ (I with grave)</td><td><kbd>Shift</kbd> + <kbd>A</kbd></td><td><kbd>AltGr</kbd> + <kbd>Shift</kbd> + <kbd>A</kbd></td></tr>
    <tr><td>ь / Ь (Soft sign)</td><td><kbd>A</kbd></td><td><kbd>AltGr</kbd> + <kbd>A</kbd></td></tr>
  </tbody>
</table>
<p>These combinations assume Caps Lock is off. On ISO keyboards, the extra key immediately to the right of left Shift also produces ѝ / Ѝ. Type @ with <kbd>AltGr</kbd> + <kbd>2</kbd> and € with <kbd>Shift</kbd> + <kbd>=</kbd>. The physical slash key produces б / Б. The physical equals key produces a period or the euro sign.</p>
<h2>Touch keyboard</h2>
<p>Tap Shift for uppercase. Press and hold и, й or ъ to reveal ѝ, ѭ or ѫ respectively; the shifted layer offers their uppercase counterparts. The letter ѣ has its own key. Press and hold other keys to access digits, punctuation and special symbols. Tap the numbers key for the numeric layer and the symbols key for more symbols.</p>
<p>Project website: <a href="https://bekl.org">bekl.org</a>.</p>

<h2>Desktop Keyboard Layout</h2>
<div id='osk' data-states='default shift rightalt rightalt-shift'></div>

<h2>Phone Keyboard Layout</h2>
<div id='osk-phone' data-states='default shift numeric symbol'></div>

<h2>Tablet Keyboard Layout</h2>
<div id='osk-tablet' data-states='default shift numeric symbol'></div>

<?php
  $pagename = 'Mon Hybrid MOTML Order Keyboard Help';
  $pagetitle = $pagename;
  require_once('header.php');
?>

<p>
  Mon Hybrid MOTML Order is a Mon (SIL) Unicode keyboard supporting MOTML / A1 visual typing order, including pre-posed <b>ေ</b> (E-vowel) and <b>ြ</b> (Medial Ra) reordering as well as automatic switching between round <b>ာ</b> and tall <b>ါ</b>.
</p>

<h2>Desktop Keyboard Layout</h2>
<div id='osk' data-states='default shift'>
</div>

<h2>Mobile/Tablet Keyboard Layout</h2>
<div id='osk-phone' data-states='default shift numeric'>
</div>

<h2>Special Typing Order Rules</h2>
<ul>
  <li><b>Pre-posed ေ (E) &amp; ြ (Shift+R):</b> Type <b>ေ</b> or <b>ြ</b> before the consonant (in either order), and the keyboard automatically reorders them to valid Unicode order.</li>
  <li><b>Medials &amp; Stacked Consonants:</b> Medials (<b>ျ ြ ွ ှ ၞ ၟ ၠ</b>) and virama stacks (<b>္</b> + consonant) typed after <b>ေ</b> are automatically reordered into proper visual sequence.</li>
  <li><b>Auto Tall/Round AA:</b> Typing <b>.</b> (<b>ာ</b>) automatically converts to tall <b>ါ</b> after unstacked <b>ခ ဂ င ဒ ပ ဝ</b> (without medials), and stays round <b>ာ</b> everywhere else (including <b>ၚာ</b>).</li>
</ul>

<h2>MOTML / A1 Typing Examples</h2>
<table>
  <thead>
    <tr>
      <th>You Type</th>
      <th>Keys</th>
      <th>Output</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>Pre-posed ေ</td>
      <td><code>E</code> + <code>K</code></td>
      <td>ကေ</td>
    </tr>
    <tr>
      <td>Pre-posed ြ</td>
      <td><code>Shift+R</code> + <code>K</code></td>
      <td>ကြ</td>
    </tr>
    <tr>
      <td>ေ + ြ (either order)</td>
      <td><code>E</code> + <code>Shift+R</code> + <code>K</code></td>
      <td>ကြေ</td>
    </tr>
    <tr>
      <td>Tall ါ auto-adjust</td>
      <td><code>Shift+K</code> + <code>.</code></td>
      <td>ခါ</td>
    </tr>
    <tr>
      <td>Round ာ auto-adjust</td>
      <td><code>K</code> + <code>.</code> / <code>Shift+C</code> + <code>.</code></td>
      <td>ကာ / ၚာ</td>
    </tr>
    <tr>
      <td>Medial after ေ</td>
      <td><code>E</code> + <code>Shift+K</code> + <code>Shift+Y</code> + <code>.</code></td>
      <td>ချော</td>
    </tr>
  </tbody>
</table>

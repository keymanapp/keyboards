<?php
  $pagename = 'Complete Standard Sundanese Keyboard Help';
  $pagetitle = $pagename;
  require_once('header.php');
?>

<p>
This keyboard lets you type the Sundanese script (aksara Sunda) in Unicode. It is based on the
Sunda Baku keyboard by Ilham Nurwansah and adds every character it was missing, so all 72 characters
of the Unicode Sundanese and Sundanese Supplement blocks can be typed. All original Sunda Baku keys
are unchanged.
</p>

<h2>Desktop Keyboard Layout</h2>
<div id='osk' data-states='default shift rightalt'>
</div>

<h2>Additional characters</h2>
<table>
<tr><th>Key</th><th>Character</th><th>Name</th></tr>
<tr><td>Shift + K</td><td>ᮮ</td><td>kha</td></tr>
<tr><td>Shift + S</td><td>ᮯ</td><td>sya</td></tr>
<tr><td>Shift + M</td><td>ᮬ</td><td>subjoined ma (Old Sundanese)</td></tr>
<tr><td>Shift + W</td><td>ᮭ</td><td>subjoined wa (Old Sundanese)</td></tr>
<tr><td>Right Alt + R</td><td>ᮻ</td><td>reu</td></tr>
<tr><td>Right Alt + L</td><td>ᮼ</td><td>leu</td></tr>
<tr><td>Right Alt + B</td><td>ᮽ</td><td>bha</td></tr>
<tr><td>Right Alt + K</td><td>ᮾ</td><td>final k</td></tr>
<tr><td>Right Alt + M</td><td>ᮿ</td><td>final m</td></tr>
<tr><td>Right Alt + A</td><td>ᮺ</td><td>avagraha</td></tr>
<tr><td>Right Alt + 1 … 8</td><td>᳀ ᳁ ᳂ ᳃ ᳄ ᳅ ᳆ ᳇</td><td>bindu</td></tr>
</table>
<p>Right Alt is also labelled AltGr on some keyboards. On a Mac, use the right Option key.</p>

<h2>Pasangan or pamaéh</h2>
<p>A consonant without a vowel can be written in two ways. Type the consonant, then
<kbd>;</kbd> for pamaéh (raksa: <kbd>r k ; s</kbd> → ᮛᮊ᮪ᮞ) or
<kbd>\</kbd> for pasangan (<kbd>r k \ s</kbd> → ᮛᮊ᮫ᮞ). Pasangan displays correctly with the
included Sunda Pasangan font.</p>

<h2>Touch Keyboard Layout</h2>
<p>On phones, the Shift layer holds the less common letters, the independent vowels and the final signs
ᮀ ᮁ ᮂ. Long-press a letter for related characters, e.g. long-press ᮊ for ᮮ and ᮾ, ᮛ for ᮢ ᮁ ᮻ,
or a digit for the bindu.</p>
<div id='osk-phone' data-states='default shift numeric symbol'>
</div>

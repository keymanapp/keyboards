<?php
  $pagename = 'Mon Hybrid Keyboard Help';
  $pagetitle = $pagename;
  $pagestyle = <<<END
    kbd { background: #f4f4f4; border: 1px solid #ccc; border-radius: 3px; padding: 1px 5px; font-family: monospace; }
    .mon { font-family: 'Padauk', 'Noto Sans Myanmar', 'Myanmar Text', sans-serif; font-size: 1.15em; }
END;
  require_once('header.php');
?>

<p>
  This Mon Hybrid keyboard is based on the classic Mon A1 / MOTML layout, modified to support modern Mon Unicode mapping. Its purpose is to make it easier for Mon people who are familiar with traditional legacy layouts to transition to Mon Unicode typing.
</p>

<h2>Typing Features</h2>
<ul>
  <li><strong>Legacy Visual Typing Order:</strong> Type pre-posed <kbd>e</kbd> (<span class="mon">ေ</span>) and <kbd>R</kbd> (<span class="mon">ြ</span>) before the consonant (for example, <kbd>e</kbd> + <kbd>R</kbd> + <kbd>k</kbd> + <kbd>i</kbd> produces <span class="mon">ကြေိ</span>).</li>
  <li><strong>Automatic Tall/Round Aa:</strong> Pressing <kbd>.</kbd> automatically outputs tall <span class="mon">ါ</span> after <span class="mon">ခ ဂ င ဒ ပ ဝ</span> (and <span class="mon">ေါ</span> with <span class="mon">ေ</span>), and round <span class="mon">ာ</span> after all other consonants (including <span class="mon">ၚာ</span>) or medials.</li>
  <li><strong>Consonant Stacking:</strong> Press <kbd>Shift</kbd>+<kbd>F</kbd> (<span class="mon">္</span>) between consonants to form stacked clusters.</li>
</ul>

<h2>Keyboard Layout Guide</h2>
<p>
  <a href="mon_hybrid_layout.pdf" target="_blank" rel="noopener noreferrer">Mon Hybrid Keyboard Layout Guide (PDF)</a>
</p>

<h2>Desktop Keyboard Layout</h2>
<div id='osk' data-states='default shift'></div>

<h2>Phone Keyboard Layout</h2>
<div id='osk-phone' data-states='default shift numeric'></div>

<h2>Tablet Keyboard Layout</h2>
<div id='osk-tablet' data-states='default shift numeric'></div>

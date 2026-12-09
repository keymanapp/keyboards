<?php 
  $pagename = 'Colville-Okanagan Keyboard Help';
  $pagetitle = $pagename;
  $pagestyle = <<<END
    table { border-collapse: collapse }
    td { border: solid 1px #c0c0c0; font: 1.2em Charis; width: 1.5em; text-align: center; cursor: default }
    th { border: solid 1px #c0c0c0; font: bold 1.2em Charis; width: 1.5em; background: #c0c0c0 }
END;
  require_once('header.php');
?>

<p>This package installs the cvok keyboard on your computer.
It also installs the Charis font, a font that has all the characters needed for Colville-Okanagan.
A Windows font that has almost all the needed characters is Lucida Sans Unicode.
Select one of these fonts when entering data in your word processor.</p>
<p>This page explains how to:</p>
 <a href="#single">Type a reassigned key</a><br>
 <a href="#restore">Restore a reassigned key</a><br>
 <a href="#stressV">Type stressed vowels</a><br>
 <a href="#glott">Type glottalized or laryngealized consonants</a><br>
 <a href="#bull">Type • (bullet), ḥ (sub-dot h), and x̌ (x-wedge)<br>
 <a href="#rounded">Type rounded consonants</a><br>
 <a href="#rdglott">Type rounded and glottalized consonants</a><p>
 
 <p><a name="single">When the Colville-Okanagan keyboard is selected, the keys shown in the grey row are reassigned to Okanagan letter symbols as shown in the white row:</a></p>
<table><tbody>
  <tr><th>4</th></th><th>6</th><th>7</th><th>8</th><th>v</th><th>|</th>&nbsp;</th></tr>
  <tr><td>ƛ̓</td></td><td>ʕ</td><td>ʔ</td><td>ɣ</td><td>ə</td><td>ɬ</td></tr>
   </tbody></table>
<br>

<p>The following keys are also reassigned to punctuation or other non-letter symbols as follows:</p>

<table><tbody>
  <tr><th>Q</th><th>W</th><th>:</th><th>=</th><th>_</th></tr>
  <tr><td>√</td><td>ʷ</td></td><td>ˑ</td><td></td><td>‿</td></tr>
   </tbody></table>

<p>Note: the short double hyphen shows correctly in the Charis SIL font, but may not in other Unicode fonts.
<br /><br />
<p><a name="restore">To restore any of the reassigned keys without exiting the OkanaganU keyboard, type a zero (0) followed by the wanted key:</a></p>

<table><tbody>
  <tr><th>00</th><th>04</th></th><th>06</th><th>07</th><th>08</th><th>0|</th><th>0Q</th><th>0W</th><th>0:</th><th>0=</th><th>0_</th></tr>
  <tr><td>0</td><td>4</td></td><td>6</td><td>7</td><td>8</td><td>|</td><td>Q</td><td>W</td><td>:</td><td>=</td><td>_</td></tr>
   </tbody></table>
<br>

<p><a name="stressV">To obtain an accented vowel, type the vowel as shown in the gray row followed by / or \ to get the acute or grave vowel shown in the white row:         ></th><th>e</th><th>i</th><th>o</th><th>u</th>&nbsp;</th></tr>
  <tr><td>á</td></td><td>é</td><td>í</td><td>ó</td><td>ú</td><th>/</th></tr>
  <tr><td>à</td><td>è</td><td>ì</td><td>ò</td><td>ù</td><th>\</th></tr>
 </tbody></table>
<p>Note: e is not an Okanagan vowel. The symbols are provided for convenience.</p>
 <br>


<p><a name="glott">Glottalized or laryngealized consonant are obtained typing the consonant key followed by the apostrophe:</a></p>

<br />
<table>
<tr><th>p</th><th>t</th><th>c</th><th>k</th><th>q</th><th>m</th><th>n</th><th>l</th><th>r</th><th>y</th><th>8</th><th>w</th><th>6</th></tr>
<tr><td>p̓</td><td>t̓</td><td>c̓</td><td>k̓</td><td>q̓</td><td>m̓</td><td>n̓</td><td>l̕</td><td>r̓</td><td>y̓</td><td>ɣ̓</td><td>w̓</td><td>ʕ̓</td><th>'</th></tr>
</table>
                            
<br />

<p><a name="bull">A bullet (•) is obtained by typing H (capital H) followed by : (colon):</a></p>
<table><tbody>
  <tr><th>H:</th></tr>
  <tr><td>•</td></tr>
   </tbody></table>
<br>

<p><a name="bull">ḥ is obtained by typing . (period) followed by the letter as shown:</a></p>
<table><tbody>
  <tr><td>.</td><th>h</th></tr>
     </tbody></table>
<br>
<p> <a name="bull">x̌ is obtained by typing H (capital H) followed by x</p>
 <table><tbody>
  <tr><td>H</td><th>x</th></tr>
     </tbody></table>
<br>
 
<p><a name="rounded">Rounded consonants are obtained typing the consonant key followed by W (capital W):</a></p>
<table>
<tr><th>k</th><th>q</th><th>x</th><th>.x</th><th>6</th><td></td></tr>
<tr><td>kʷ</td><td>qʷ</td><td>xʷ</td><td>x̌ʷ</td><td>ʕʷ</td><th>W</th></tr>
</table>

<br />

<p><a name="rdglott">Glottalized and rounded consonants are obtained typing the consonant followed by the apostrophe and the capital W:</a></p>
<table>
<tr><th>k'W</th><th>q'W</th><th>6'W</th></tr>
<tr><td>k̓ʷ</td><td>q̓ʷ</td><td>ʕ̓ʷ</td></tr>
</table>

<br />

<p>Note: When the cursor is over any of the symbols (or symbol sequences) in the white rows, their Unicode values are displayed.<p> </p>
      

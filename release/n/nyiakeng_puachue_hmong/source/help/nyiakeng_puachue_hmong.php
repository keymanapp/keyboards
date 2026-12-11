<?php
  $pagename = 'Nyiakeng Puachue Hmong Keyboard Help';
  $pagetitle = $pagename;
  require_once('header.php');
?>
<p>Official Nyiakeng Puachue Hmong layout, version 2.0.0. Author credit: Rev. Cher Vang and the Nyiakeng Puachue Mhong Committee.</p>
<p>Type on the physical positions shown in the on-screen keyboard. E = tone-B; Shift+I = tone-M; Shift+E = tone-J; I = tone-V; F = tone-S; Shift+F = tone-G; ] = tone-D.</p>
<p>Type a tone mark after the character it should attach to. Dotted circles in a chart are illustrative and are not inserted.</p>
<h2>Desktop layout</h2>
<div id="osk-container"></div>
<script>
  buildKeyboard('osk-container');
</script>
<h2>Touch layout</h2>
<div id="osk-phone"></div>
<script>
  buildKeyboard('osk-phone', 'phone');
</script>

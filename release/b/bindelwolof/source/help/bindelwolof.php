<?php
  $pagename = 'BindelWolof Keyboard Help';
  $pagetitle = $pagename;
  $pagestyle = <<<END

    @font-face { font-family: 'SenBishri'; src: local('SenBishri'); }
    body { font: 10pt Tahoma, sans-serif; }
    h1 { font: bold 16pt Tahoma, sans-serif; color: #4444cc; margin-bottom: 2px; }
    h2 { font: bold 12pt Tahoma, sans-serif; color: #4444cc; margin-top: 1.4em; }
    .wo { font-family: 'SenBishri', 'Scheherazade New', 'Noto Naskh Arabic', serif; font-size: 18pt;
          line-height: 1.9; direction: rtl; text-align: right; }
    .wo p { margin: 0.3em 0; }
    h2.wo { font-size: 16pt; color: #4444cc; }
    .lang { color: #777; font-size: 8pt; text-transform: uppercase; margin-bottom: 0; }
    table { border-collapse: collapse; margin: 0.5em 0; }
    th, td { border: 1px solid #bbb; padding: 3px 8px; text-align: center; }
    th { background: #eef; }
    td.aj { font-family: 'SenBishri', 'Scheherazade New', 'Noto Naskh Arabic', serif; font-size: 20pt; }
    img { max-width: 100%; height: auto; }

END;
  require_once('header.php');
?>

<p class="wo" dir="rtl">بِسْمِ اللّٰهِ الرَّحْمَـٰنِ الرَّحِيمِ</p>

<h2>About this keyboard / À propos du clavier</h2>
<p>BindelWolof is a keyboard for writing Wolof in Ajami (Wolofal), the Qur'anic script adapted to African languages, following the Mafatihul Bishri orthography. It can also be used to type qasidas and other Senegalese national languages. It covers all the consonants, vowels and diacritics in common use and produces standard Unicode text.</p>
<p>Le clavier BindelWolof permet d'écrire le wolof en Ajami (wolofal), c'est-à-dire avec les caractères coraniques adaptés aux langues africaines, selon la méthode Mafatihul Bishri. Il sert aussi à la saisie des qasidas et des autres langues nationales sénégalaises. Il prend en charge toutes les consonnes, voyelles et signes diacritiques de l'usage majoritaire, en conformité avec le standard Unicode.</p>
<h2 class="wo" lang="wo-Arab" dir="rtl">.1اُبْبِتۭ څِهْ دٜݣُبْ بِندۨ͏ْ ؤلٔڢْ:</h2>
<div class="wo" lang="wo-Arab" dir="rtl"><p>دٜݣُ بِندۨ͏ْ بِي کُرۭيلُݣْٰ مَڢَاتِحُ الْبِشْرِ ݣَارَلْ، مُهْ دِهْ جُمْتُکَايُ خَرَلَ ݣُهْ مَنَ بِندۨ͏ْ فَصِيدَ اَکْ لَٓکْکُ ؤلٔڢْ څِهْ اَجَمِيُ، اَجَمِيُ نَکْ مٔويْ حَرَڢِ اَلْفُرْءَانْ يِهْ جؐ͏ُهْ جٜٓکۨ͏ْکۨ͏َلْ بٔولٜ څِهْ اَيْ څٔمْبۢ͏َجؐ͏ْ اَکْ خَمْتُ يِهْ مَݣْ جؐ͏ِهْ دَانْ جٚڢٚدۨ͏ِکٗو؞ ݣۭنْنۭ نَهْ جؐ͏ُهْ څِهْ بَاتْ يِهْ اَکْ مَاسْکَ يِهْ لَٓککْ وِهْ سٔخْلَؤو کۨ͏ِرْ اَارْ سُنُ څٔسَانْ اَکْ اَکْ سُنُ دِينۭ وَايٜ اِتَمْ يٜيسَلْ بِنْدۨ͏ِينُ اَجَمِيُ څِهْ رۭيوْ مِهْ اَکْ بِتِمْ رۭيوْ؞</p></div>

<h2>Keyboard layout / Disposition du clavier</h2>
<p>The keyboard is positional: each Ajami character stays on the same physical key, whether your computer uses an AZERTY (French) or QWERTY (English) layout. On the pictures, the blue label is the AZERTY key and the grey label is the QWERTY key.</p>
<p>Le clavier est positionnel : chaque caractère Ajami reste sur la même touche physique, que l'ordinateur soit en AZERTY (français) ou en QWERTY (anglais). Sur les images, l'étiquette bleue est la touche AZERTY et l'étiquette grise la touche QWERTY.</p>
<div id='osk' data-states='default shift rightalt'></div>

<h2>Wolof consonants / Consonnes du wolof</h2>
<table><tr><th>Latin</th><th>Ajami</th><th>AZERTY</th><th>QWERTY</th></tr><tr><td>p</td><td class="aj">ݑ</td><td>P</td><td>P</td></tr><tr><td>c</td><td class="aj">څ</td><td>C</td><td>C</td></tr><tr><td>g</td><td class="aj">ݣ</td><td>G</td><td>G</td></tr><tr><td>ñ</td><td class="aj">جؐ</td><td>Maj + N</td><td>Shift + N</td></tr><tr><td>ŋ</td><td class="aj">کؐ</td><td>Maj + G</td><td>Shift + G</td></tr><tr><td>mb</td><td class="aj">بۢ</td><td>Maj + B</td><td>Shift + B</td></tr><tr><td>nd</td><td class="aj">دۨ</td><td>V</td><td>V</td></tr><tr><td>nj</td><td class="aj">جۨ</td><td>Z</td><td>W</td></tr><tr><td>ng</td><td class="aj">کۨ</td><td>Maj + K</td><td>Shift + K</td></tr><tr><td>nq</td><td class="aj">خۨ</td><td>Maj + X</td><td>Shift + X</td></tr><tr><td>q</td><td class="aj">ڧ</td><td>A</td><td>Q</td></tr><tr><td>f</td><td class="aj">ڢ</td><td>F</td><td>F</td></tr><tr><td>v</td><td class="aj">ڨ</td><td>Maj + V</td><td>Shift + V</td></tr><tr><td>x</td><td class="aj">خ</td><td>X</td><td>X</td></tr><tr><td>w</td><td class="aj">و</td><td>W</td><td>Z</td></tr><tr><td>m</td><td class="aj">م</td><td>M</td><td>;</td></tr><tr><td>a / alif</td><td class="aj">ا</td><td>*</td><td>\</td></tr></table>

<h2>Vowels and signs / Voyelles et signes</h2>
<p>Type the consonant first, then its vowel sign. / Tapez d'abord la consonne, puis son signe vocalique.</p>
<table><tr><th>Latin</th><th>Ajami</th><th>AZERTY</th><th>QWERTY</th><th>Téléphone / Phone<br><small>(… = appui long / long press)</small></th></tr><tr><td>a</td><td class="aj">◌َ</td><td>A</td><td>Q</td><td class="aj">◌َ</td></tr><tr><td>i</td><td class="aj">◌ِ</td><td>I</td><td>I</td><td class="aj">◌ِ</td></tr><tr><td>u</td><td class="aj">◌ُ</td><td>U</td><td>U</td><td class="aj">◌ُ</td></tr><tr><td>o</td><td class="aj">◌ٔ</td><td>O</td><td>O</td><td class="aj">◌ࣽ</td></tr><tr><td>ó</td><td class="aj">◌ٗ</td><td>ù</td><td>'</td><td class="aj">◌ُ …</td></tr><tr><td>ë</td><td class="aj">◌ٚ</td><td>à</td><td>0</td><td class="aj">◌َ …</td></tr><tr><td>é</td><td class="aj">◌ٜ</td><td>é</td><td>2</td><td class="aj">◌ْ …</td></tr><tr><td>ei (jigéen)</td><td class="aj">◌ۭ</td><td>è</td><td>7</td><td class="aj">◌ِ …</td></tr><tr><td>sukun</td><td class="aj">◌ْ</td><td>E</td><td>E</td><td class="aj">◌ْ</td></tr><tr><td>madda</td><td class="aj">◌ٓ</td><td>^</td><td>[</td><td class="aj">◌َ …</td></tr><tr><td>alif suspendu / superscript alef</td><td class="aj">◌ٰ</td><td>&amp;</td><td>1</td><td class="aj">ا ×2</td></tr><tr><td>chadda (mots arabes / Arabic words)</td><td class="aj">◌ّ</td><td>Maj + E</td><td>Shift + E</td><td class="aj">◌ّ</td></tr></table>


<h2>Qur'anic signs / Signes coraniques</h2>
<p>For typing the text of the mushaf. On a computer, hold AltGr (right Alt); on a phone, keep the key pressed. / Pour saisir le texte du mushaf. Sur ordinateur, maintenez AltGr (Alt de droite) ; sur téléphone, gardez la touche appuyée.</p>
<table><tr><th>Signe / Sign</th><th>Ajami</th><th>AZERTY</th><th>QWERTY</th><th>Téléphone / Phone</th></tr><tr><td>alif wasla</td><td class="aj">ٱ</td><td>AltGr + *</td><td>AltGr + \</td><td class="aj">ا …</td></tr><tr><td>petit wâw / small waw</td><td class="aj">ۥ</td><td>AltGr + W</td><td>AltGr + Z</td><td class="aj">و …</td></tr><tr><td>petit yâ' / small yeh</td><td class="aj">ۦ</td><td>AltGr + Y</td><td>AltGr + Y</td><td class="aj">ي …</td></tr><tr><td>zéro rond / rounded zero</td><td class="aj">◌۟</td><td>AltGr + E</td><td>AltGr + E</td><td class="aj">◌ْ …</td></tr><tr><td>prosternation / sajdah</td><td class="aj">۩</td><td>AltGr + D</td><td>AltGr + D</td><td class="aj">۞ …</td></tr><tr><td>pause : sala</td><td class="aj">◌ۖ</td><td>AltGr + &amp;</td><td>AltGr + 1</td><td class="aj">؞ (123) …</td></tr><tr><td>pause : qala</td><td class="aj">◌ۗ</td><td>AltGr + é</td><td>AltGr + 2</td><td class="aj">؞ (123) …</td></tr><tr><td>pause : jîm</td><td class="aj">◌ۚ</td><td>AltGr + "</td><td>AltGr + 3</td><td class="aj">؞ (123) …</td></tr><tr><td>pause : trois points / three dots</td><td class="aj">◌ۛ</td><td>AltGr + '</td><td>AltGr + 4</td><td class="aj">؞ (123) …</td></tr><tr><td>pause obligatoire : mîm</td><td class="aj">◌ۘ</td><td>AltGr + (</td><td>AltGr + 5</td><td class="aj">؞ (123) …</td></tr><tr><td>pause interdite : lâ</td><td class="aj">◌ۙ</td><td>AltGr + -</td><td>AltGr + 6</td><td class="aj">؞ (123) …</td></tr></table>

<h2>Phones and tablets / Téléphones et tablettes</h2>
<p>On Android and iOS, keep a key pressed to see more characters (shown in red on the picture). The vowels ë, é, ó and ei are on long press of the fatha, sukun, damma and kasra keys; the madda is on long press of the fatha. Tap the alif twice for the superscript alef, three times for the madda.</p>
<p>Sur Android et iOS, gardez une touche appuyée pour voir d'autres caractères (en rouge sur l'image). Les voyelles ë, é, ó et ei s'obtiennent par appui long sur les touches fatha, sukun, damma et kasra ; la madda par appui long sur la fatha. Touchez deux fois l'alif pour l'alif suspendu, trois fois pour la madda.</p>
<div id='osk-phone' data-states='default shift numeric'></div>

<h2>Typing tips / Conseils de saisie</h2>
<ul>
  <li>A consonant without a vowel takes a sukun (key E). / Une consonne sans voyelle prend un sukun (touche E).</li>
  <li>A doubled Wolof consonant is written by typing the letter twice; the chadda is used only in Arabic words. / Une consonne doublée du wolof s'écrit en tapant deux fois la lettre ; la chadda ne sert que dans les mots arabes.</li>
  <li>Use Shift for the second-level characters; Caps Lock has no effect. / Utilisez Maj pour les caractères du deuxième niveau ; Verr. Maj n'a aucun effet.</li>
  <li>Shift + Space inserts a right-to-left mark (RLM, U+200F). / Maj + Espace insère une marque droite-à-gauche (RLM, U+200F).</li>
</ul>
<h2 class="wo" lang="wo-Arab" dir="rtl">.5جٚڢٚدۨ͏ِکُوِينْ وِهْ:</h2>
<div class="wo" lang="wo-Arab" dir="rtl"><p>●بَسْ حَرَڢْ يِهْ څِهْ دٜݣُ بِهْ،</p><p>●دٔلْلِ څِهْ مَاسْکَ ݣِهْ،</p><p>●سُهْ کٔهْ دٜڢٜي خَمْتُ يِهْ دَهْ جؐ͏ُيْ تَبْبُ څِهْ سَاهْ سِهْ؛</p><p>●مَنْ نَهْ جؐ͏ٔوهْ جٚڢٚدۨ͏ِکٗو (Shift)کۨ͏ِرْ اَمْ يٜننْ خَمْتُ يِهْ؛</p></div>

<h2>Goals / Objectifs</h2>
<ul>
  <li>Make it easy to type Wolof and qasidas in Ajami. / Faciliter la saisie du wolof et des qasidas en écriture Ajami.</li>
  <li>Provide a practical tool for teaching, research, culture and communication. / Offrir un outil pratique pour l'enseignement, la recherche, la culture et la communication.</li>
  <li>Promote Ajami writing and linguistic and cultural diversity. / Contribuer à la promotion de l'écriture Ajami et à la diversité linguistique et culturelle.</li>
</ul>
<h2 class="wo" lang="wo-Arab" dir="rtl">.3جُبْلُݣْ دٜݣُ بِندۨ͏ْ بِهْ:</h2>
<div class="wo" lang="wo-Arab" dir="rtl"><p>٭يۭوۭنٚلْ اَکْ يَاتَلْ بۢ͏ِنْدۨ͏ُمْ ؤلٔڢْ څِهْ اَجَمِيُ</p><p>٭تَخَوَلْ لُݣٚتٗو ݣُهْ سَخْ دَٓککْ څِهْ حَرَڢْ يِهْ اَکْ خَمْتُ يِهْ؛</p><p>٭جۭبْبٚلٜ جُمْتُکَايْ ݣُهْ جؐ͏ۭݑݑْ مَنَ جٚڢٚدۨ͏ِکٗو؛</p><p>٭وٗورْلُ وَجؐ͏ْجؐ͏َاتُݣْ بۢ͏ِندۨ͏ْ مِهْ اَکْ تُڅْڅُتُ ݣُهْ لٜيرْ؞</p></div>

<h2>Features / Fonctionnalités</h2>
<ul>
  <li>Right-to-left typing. / Saisie de droite à gauche.</li>
  <li>All Wolof letters, vowel signs and diacritics in Ajami. / Toutes les lettres, voyelles et signes diacritiques du wolof en Ajami.</li>
  <li>Works with Keyman on Windows, macOS, Linux, the web, Android and iOS, in Word, Google Docs, LibreOffice and other programs. / Fonctionne avec Keyman sous Windows, macOS, Linux, sur le web, Android et iOS, dans Word, Google Docs, LibreOffice et d'autres logiciels.</li>
  <li>The SenBishri font is installed with the keyboard. / La police SenBishri est installée avec le clavier.</li>
</ul>
<h2 class="wo" lang="wo-Arab" dir="rtl">.4دٔخِينَمْ يِهْ ݣٚنٚ رَٓجؐ͏ْجؐ͏ِکُ:</h2>
<div class="wo" lang="wo-Arab" dir="rtl"><p>◄ بٔکْکُ نَهْ څِهْ بِندۨ͏ْ بُهْ بَٓيْيِکٔو دۨ͏ٜيْجٔورْ جٚمْ څَامٔوجؐ͏ْ(RTL)؛</p><p>◄حَرَڢْ يِهْ اَکْ مَاسْکَ يِهْ اَکْ خَمْتُ يِهْ لۭݑݑْ دِهْ اَجَمِيُ؛</p><p>◄حَرَڢِ تٔݣْݣَلٜييْ بَاتْ اَکِيْٰ خَمْتُ؛</p><p>◄دٚݑْݑٗو نَهْ اَکْ Keyman Desktop اَکْ Mobileاَکْ Web</p></div>
<h2 class="wo" lang="wo-Arab" dir="rtl">.7دۭيݣِ خَرَلَ يِهْ مُهْ دۭٓݣْݣٗولْ:</h2>
<div class="wo" lang="wo-Arab" dir="rtl"><p>(Word, Google, LibreOffice…) Web ؛ iOS؛ Android ؛Windows</p></div>

<h2>More in Wolofal / Compléments en wolofal</h2>
<h2 class="wo" lang="wo-Arab" dir="rtl">.2 ݣِسْݣِسْ بِهْ اَکْ لَيْ يِهْ:</h2>
<div class="wo" lang="wo-Arab" dir="rtl"><p>لُهْ اٚݑݑْ ڢُکْکِ خَرْنُ اَکْ جؐ͏َارَ کۨ͏ِهْ نِي ئوهْ خَمْ نٜهْ بۢ͏ِنْدۨ͏ُمْ اَجَمِيُ مٔوهْ اٚݑْݑٔنْ اَبْ تَخَوَايْ څِهْ جَٓلْلَلٜ خَمْخَمْ اَکْ دِينۭ څِهْ سُنُ رۭيوْ يِي؞ بَهْ تَخْ دٜݣُبْ بِندۨ͏ْ ؤلٔڢْ بِهْ دَيْ سَاڢَرَ جۨ͏َٓمْبۢ͏َتْلُهْ يَٓݣݣْ لُهْ جٚمْ څِهْ جُمْتَکَايُ خَرَلَاݣْ نُمٜرِکْ ݣُهْ مَنٜ اَکْ Windows ، Web،iOS، Androidبَهْ نٔݑْݑِ نَکْ دٚݑْݑٗوکْ Unicode کۨ͏َهْ خَمْ نٜهْ دۭيݣُبْ خَرَلَ بُهْ جۭلْلُمْ رۭيوْ لَهْ تٜهْ آَدْدُنٚ سۭݑݑْ بٔکْکُ کٔهْ؞</p></div>
<h2 class="wo" lang="wo-Arab" dir="rtl">.6دۨ͏ۭکؐ͏ْکَانْ يُهْ اَمْ جۨ͏َرِجؐ͏ْ:</h2>
<div class="wo" lang="wo-Arab" dir="rtl"><p>۞ بِهْ څِهْ جۨ͏ٚککْ مٔويْ بِندۨ͏ْ اَوْ لَٓککْ دَهْ ڢَهْ لَاجْ دۭݣْݣٗو اَکُݣْ مَٓکؐ͏ْکٔو دۨ͏َخْ جؐ͏ِهْ کٔهْ دٜڢْ دَهْ جؐ͏ٔوهْ اَمْ يۭينۭ رٜککٜ بَهْ تَخْ بُهْ جؐ͏ُهْ کٔهْ ڢٔٓکؐ͏ْکٜي، لُهْ څِهْ جَرَ سٔݑْݑِ مَنٜيسْ کٔو آَندۨ͏ْ سُݑْݑِ؛</p><p>۞ دَهْ ڢَهْ مٜلْ نِهْ کۨ͏ِرْ ئمْبۢ͏َلْ مٔکْکَلْ ݣِهْ دِهْ نَهْ جَرْ ڢُتْتِکُ څِݣْ نَارْ لٔولُ مٔويْ جؐ͏ُهْ بَجؐ͏َ دٚݣٚرْ څِهْ لُيْ يٜيخَلْ سُنُݣْٰ دۭݣݣْ؛</p><p>۞جؐ͏َتْتٜيلْ بِهْ مٔويْ بَاتْ بٔوي بِندۨ͏ْ رٜککْ دَيْ اٚݑݑْ وٜننْ حَرَڢْ، لُهْ بَاتْ ݣَٓتتْ ݣَٓتتْ مَتْ جؐ͏َارِ حَرَڢْ؛</p><p>۞جؐ͏ٜينْتٜيلْ بِهْ مٔويْ بُهْ جؐ͏َارِ مَاسْکَ نۭيݣْ وَرٜي جِيتْلٜ دَهْ جؐ͏ُيْ ڢَرْ ݣُهْ جۨ͏ٚککْ ݣِهْ؛</p><p>۞جُرٗومۭيلْ بِهْ مٔويْ، تٜهْ مٔوهْ وَرٔنَ جِيتُ مُيْ ڢٜخٜ بَهْ بَاتْ يِهْ جؐ͏ُيْ بِندۨ͏ْ دٔݣُ، بَاتْ بُهْ نٜککْ جؐ͏ُهْ خَمْ ڢُهْ مُهْ وَرَ يٜمْ جؐ͏ُهْ يَمَلٜ کٔهْ ڢَهْ؞</p></div>
<h2 class="wo" lang="wo-Arab" dir="rtl">.8 حَٓففْ څِهْ جٚڢٚدۨ͏ِکُ ݣِهْ:</h2>
<div class="wo" lang="wo-Arab" dir="rtl"><p>مَڢَاتُحُ الْبِشْرِ مٔوهْ کٔهْ جۭبْبٚلۭ کۨ͏ِرْ جَٓݑْݑُلٜ جۨ͏َٓکۨ͏ْکۨ͏َلٜ مِهْ اَکْ جَٓلْلَلٜ خَمْخَمْ بِهْ اَکْ ݣٚسْتُ بِهْ څِهْ دِينۭ اَکْ څَادَ، کۭݑݑْ کُهْ کٔيْ جٚڢٚدۨ͏ٔکٔو بُلْ ڢَٓتْتٜ جؐ͏ِهْ کٔهْ سٔسْ، جؐ͏َانَلْ لۭينْ کۨ͏ٚرٚمُلْ يَٓلْلَهْ؞</p></div>

<h2>Contact</h2>
<p>Serigne Mbacké Madina Gueye (Mafaatihul Bishri), Touba Darou Khadim ; Pikine Guinaw Rail, Dakar — <a href="mailto:taaluboromadina@gmail.com">taaluboromadina@gmail.com</a><br>
Tel. / Tél. : +221 33 877 89 22 / +221 77 544 30 55 / +221 70 556 88 52</p>
<h2 class="wo" lang="wo-Arab" dir="rtl">.9جٔکْکٔو اَکْ جٔلْلَسُ:</h2>
<div class="wo" lang="wo-Arab" dir="rtl"><p>۞ مَڢَاتِحُ الْبِشْرِ طُوبَۍٰ دَارُ خَدِيمْ، ݑِکِنْ ݣِنَاوْ رَايْ دَکَارْ</p></div>
<p class="wo" lang="wo-Arab" dir="rtl">جٚرٚجٚڢْ بٔرٔومْ مَٓدْدِنٚ</p>

<p>Keyboard: MIT License (see LICENSE.md). SenBishri font: SIL Open Font License 1.1.<br>
Clavier : licence MIT (voir LICENSE.md). Police SenBishri : SIL Open Font License 1.1.</p>


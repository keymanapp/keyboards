<?php
  $pagename = 'Mantra Svara (Russian) Keyboard Help';
  $pagetitle = $pagename;
  $pagestyle = '<style>.mantra-svara kbd { white-space: nowrap; } .mantra-svara .big { font-size: 1.35em; }</style>';
  require_once('header.php');
?>
<div class="mantra-svara" lang="ru">
<h2>Установка и переключение</h2>
<p><b>Windows.</b> Установите Keyman с сайта keyman.com/windows. Дважды щёлкните файл <b>mantra_svara_ru.kmp</b> и нажмите Install. Раскладки переключаются левым <kbd>Alt</kbd> + <kbd>Shift</kbd> или через значок Keyman возле часов. Там же открывается экранная клавиатура (On Screen Keyboard).</p>
<p><b>macOS.</b> Установите Keyman с сайта keyman.com/mac и разрешите ему доступ: System Settings → Privacy &amp; Security → Accessibility. Дважды щёлкните <b>mantra_svara_ru.kmp</b> и нажмите Yes. Раскладка выбирается в меню ввода, в разделе Keyman. Вместо правого Alt нажимайте правый <kbd>Option</kbd>.</p>
<p><b>Linux.</b> Установите Keyman с сайта keyman.com/linux. Запустите <kbd>km-config</kbd>, нажмите Install и выберите <b>mantra_svara_ru.kmp</b>. Раскладки переключаются клавишами <kbd>Super</kbd> + <kbd>Пробел</kbd>.</p>
<p><b>Android, iPhone, iPad.</b> Установите Keyman из Google Play или App Store. Скачайте <b>mantra_svara_ru.kmp</b> на устройство и откройте его в Keyman; или в настройках Keyman выберите Install Keyboard or Dictionary (Android) либо Install From File (iPhone, iPad). Чтобы набирать в других приложениях, сделайте Keyman клавиатурой системы. Android: в меню Keyman выберите Get Started → Enable Keyman as system-wide keyboard. iPhone, iPad: Settings → General → Keyboard → Keyboards → Add New Keyboard → Keyman, затем включите Allow Full Access. Раскладки переключает клавиша с глобусом; удерживайте её, чтобы увидеть список.</p>
<p><b>На телефоне</b> правила набора те же, только клавиши стоят иначе. Буквы на привычных для телефона местах. Над ними ряд знаков: <kbd>`</kbd> <kbd>~</kbd> <kbd>_</kbd> <kbd>'</kbd> <kbd>-</kbd> <kbd>+</kbd>, данда и три клавиши свар с пометками ◌̂ ◌̌ ◌̍. Клавиша <kbd>123</kbd> открывает цифры и остальные знаки. Shift действует на одну букву; двойное нажатие включает заглавные.</p>

<h2>Свары</h2>
<p>Сначала наберите букву, потом нажмите клавишу свары.</p>
<table>
<tr><th>Свара</th><th>Клавиши, рус.</th><th>Результат</th></tr>
<tr><td>удатта, высокий тон</td><td><kbd>а/</kbd> <kbd>аа/</kbd> <kbd>.р/</kbd></td><td class=big>а̂&nbsp; а̄̂&nbsp; р̣̂</td></tr>
<tr><td>дирга-удатта</td><td><kbd>аа//</kbd> <kbd>о//</kbd> <kbd>м//</kbd></td><td class=big>а̄̂̂&nbsp; о̂̂&nbsp; м̂̂</td></tr>
<tr><td>анудатта, низкий тон</td><td><kbd>а\</kbd> <kbd>аа\</kbd> <kbd>.р\</kbd></td><td class=big>а̌&nbsp; а̄̌&nbsp; р̣̌</td></tr>
<tr><td>атинича, ещё ниже</td><td><kbd>а\\</kbd> <kbd>аа\\</kbd></td><td class=big>а̌̌&nbsp; а̄̌̌</td></tr>
<tr><td>прачая (Ригведа, только краткие гласные)</td><td><kbd>а!</kbd> <kbd>и!</kbd> <kbd>.р!</kbd></td><td class=big>а̍&nbsp; и̍&nbsp; р̣̍</td></tr>
<tr><td>кампа</td><td><kbd>1\</kbd> <kbd>3\</kbd></td><td class=big>1̱̍&nbsp; 3̱̍</td></tr>
<tr><td>сварита, ровный тон</td><td>без знака</td><td class=big>а</td></tr>
</table>
<p>Клавиша над Enter даёт <kbd>\</kbd> без Shift и <kbd>/</kbd> с Shift. Для <kbd>!</kbd> нажмите Shift + 1. На цифровом блоке тоже работают /, * и цифры.</p>
<ul>
<li><b>Поставили не ту свару?</b> Нажмите нужную клавишу свары, и она заменит знак. Backspace убирает знак, а буква остаётся.</li>
<li><b>Нужен обычный знак после буквы?</b> Нажмите клавишу ещё раз сверх числа свар: <kbd>а///</kbd> → а/, <kbd>а\\\</kbd> → а\, <kbd>а!!</kbd> → а!.</li>
<li>Свары ставятся на гласные и на х̣, м̇, м̣, м, н, м̐. Для остальных букв есть правый Alt, см. ниже.</li>
<li>В сочетаниях аи и ау ставьте свару на ту букву, к которой она относится: <kbd>на/у</kbd> → на̂у.</li>
</ul>

<h2>Знаки мантр</h2>
<table>
<tr><th>Знак</th><th>Клавиши</th><th>Результат</th></tr>
<tr><td>ом</td><td><kbd>ОМ</kbd> (<kbd>ОММ</kbd>: просто буквы ОМ)</td><td class=big>ॐ</td></tr>
<tr><td>данда, двойная данда</td><td>после пробела: <kbd>\</kbd> <kbd>\\</kbd><br>в любом месте: правый Alt + <kbd>\</kbd>, один или два раза</td><td class=big>।&nbsp; ॥</td></tr>
<tr><td>чандрабинду</td><td><kbd>г~м</kbd> <kbd>г(~м)</kbd></td><td class=big>гм̐&nbsp; г(м̐)</td></tr>
<tr><td>аваграха</td><td><kbd>``сйа</kbd></td><td class=big>'сйа</td></tr>
<tr><td>номер ноты в гане (Сама-веда)</td><td><kbd>о*4</kbd> <kbd>аа*20</kbd></td><td class=big>о⁴&nbsp; а̄²⁰</td></tr>
<tr><td>черта над буквами в гане (Сама-веда)</td><td><kbd>то*(йаа*)2и</kbd></td><td class=big>то˹йа̄˺2и</td></tr>
</table>

<h2>Транслитерация: русская раскладка</h2>
<p>Буквы стоят на привычных местах. Переехала только ё: на её клавише теперь знаки <kbd>`</kbd> и <kbd>~</kbd>. ṣ набирается как <kbd>.ш</kbd>, то есть ш̣; если вы пишете её без точки, нажимайте просто ш. Правый Alt + э ставит апостроф, правый Alt + х и ъ ставит [ и ]. На телефоне ъ находится под ь: удерживайте клавишу.</p>
<table>
<tr><th>Группа</th><th>Клавиши</th><th>Результат</th></tr>
<tr><td>Долгие гласные</td><td><kbd>аа</kbd> <kbd>ии</kbd> <kbd>уу</kbd></td><td class=big>а̄&nbsp; ӣ&nbsp; ӯ</td></tr>
<tr><td>Слоговые р, л</td><td><kbd>.р</kbd> <kbd>.рр</kbd> <kbd>.л</kbd> <kbd>.лл</kbd></td><td class=big>р̣&nbsp; р̣̄&nbsp; л̣&nbsp; л̣̄</td></tr>
<tr><td>Анусвара, висарга</td><td><kbd>`м</kbd> <kbd>.м</kbd> <kbd>.х</kbd></td><td class=big>м̇&nbsp; м̣&nbsp; х̣</td></tr>
<tr><td>Носовые</td><td><kbd>`н</kbd> <kbd>~н</kbd> <kbd>.н</kbd></td><td class=big>н̇&nbsp; н̃&nbsp; н̣</td></tr>
<tr><td>Церебральные</td><td><kbd>.т</kbd> <kbd>.д</kbd></td><td class=big>т̣&nbsp; д̣</td></tr>
<tr><td>Шипящие</td><td><kbd>`ш</kbd> <kbd>.ш</kbd></td><td class=big>ш́&nbsp; ш̣</td></tr>
<tr><td>С чертой снизу</td><td><kbd>_л</kbd> <kbd>_р</kbd> <kbd>_д</kbd> <kbd>_к</kbd> <kbd>_кх</kbd></td><td class=big>л̱&nbsp; р̱&nbsp; р̱&nbsp; к̲&nbsp; к̲х̲</td></tr>
<tr><td>Прочие</td><td><kbd>_г</kbd> <kbd>н+г</kbd> <kbd>*а</kbd></td><td class=big>г̇&nbsp; ӈ&nbsp; ª</td></tr>
<tr><td>Краткие е, о</td><td><kbd>.е</kbd> <kbd>.о</kbd></td><td class=big>ӗ&nbsp; о̆</td></tr>
<tr><td>Носовая гласная</td><td><kbd>а~~</kbd></td><td class=big>а̃</td></tr>
<tr><td>Две краткие гласные</td><td><kbd>а+а</kbd> <kbd>и+и</kbd> <kbd>иии</kbd></td><td class=big>аа&nbsp; ии&nbsp; ии</td></tr>
<tr><td>Точка, за ней буква</td><td><kbd>т.+д.</kbd> <kbd>т.+е.</kbd></td><td class=big>т.д.&nbsp; т.е.</td></tr>
<tr><td>Кавычки</td><td><kbd>""</kbd> <kbd>"""</kbd> <kbd>""""</kbd> <kbd>"""""</kbd></td><td class=big>«&nbsp; »&nbsp; „&nbsp; “</td></tr>
<tr><td>Тире</td><td><kbd>--</kbd> <kbd>---</kbd></td><td class=big>–&nbsp; —</td></tr>
<tr><td>Буква ё</td><td><kbd>`е</kbd> <kbd>`Е</kbd></td><td class=big>ё&nbsp; Ё</td></tr>
<tr><td>Апостроф, аваграха</td><td><kbd>``</kbd></td><td class=big>'</td></tr>
</table>
<p>Заглавные буквы набираются так же: <kbd>.Р</kbd> → Р̣, <kbd>`Ш</kbd> → Ш́, <kbd>Аа</kbd> → А̄, <kbd>АА</kbd> → А̄.</p>

<h2>Правый Alt: знак над любой буквой</h2>
<p>Наберите букву, затем, удерживая правый Alt, нажмите клавишу. Клавиши названы по латинским надписям, на русской раскладке они на тех же местах. На телефоне у этих знаков свои клавиши: нажмите <kbd>123</kbd>, затем клавишу над <kbd>abc</kbd>.</p>
<table>
<tr><th>Знак</th><th>Правый Alt +</th><th>Знак</th><th>Правый Alt +</th></tr>
<tr><td>циркумфлекс (удатта)</td><td><kbd>6</kbd></td><td>гачек (анудатта)</td><td><kbd>V</kbd></td></tr>
<tr><td>черта сверху (прачая)</td><td><kbd>1</kbd></td><td>чандрабинду</td><td><kbd>Shift</kbd> + <kbd>C</kbd></td></tr>
<tr><td>акут, ударение; двойной акут</td><td><kbd>/</kbd>; дважды</td><td>гравис; тильда</td><td><kbd>`</kbd>; <kbd>~</kbd></td></tr>
<tr><td>макрон; черта снизу</td><td><kbd>-</kbd>; дважды</td><td>бревис; бревис снизу</td><td><kbd>U</kbd>; дважды</td></tr>
<tr><td>две точки; снизу</td><td><kbd>;</kbd>; дважды</td><td>кружок; кружок снизу</td><td><kbd>O</kbd>; дважды</td></tr>
<tr><td>точка сверху</td><td><kbd>N</kbd> или <kbd>M</kbd></td><td>точка снизу</td><td><kbd>.</kbd></td></tr>
<tr><td>седиль; огонэк</td><td><kbd>,</kbd>; <kbd>(</kbd></td><td>полукольца ʿ ʾ</td><td><kbd>9</kbd>; <kbd>0</kbd></td></tr>
</table>

<h2>Пример</h2>
<p class="big">ॐ сва̌сти на̌ индро̂̂ вр̣̌ддхаш́ра̍ва̄х̣ । сва̌сти на̂х̣ пӯ̌ш̣а̄ ви̌ш́ваве̂̂да̄х̣ ।</p>
<p class="keys">Клавиши: <kbd>ОМ</kbd> <kbd>сва\сти</kbd> <kbd>на\</kbd> <kbd>индро//</kbd> <kbd>в.р\ддха`шра!ваа.х</kbd> <kbd>\</kbd> <kbd>сва\сти</kbd> <kbd>на/.х</kbd> <kbd>пуу\.шаа</kbd> <kbd>ви\`шваве//даа.х</kbd> <kbd>\</kbd></p>

<h2>Шрифты</h2>
<p>Свары набираются обычными символами Юникода, поэтому текст можно копировать, искать и пересылать. Насколько ровно встанут знаки, зависит от шрифта. <b>Gentium Plus</b> и <b>Charis SIL</b> (бесплатные, software.sil.org) ставят все знаки правильно. Noto Serif и Noto Sans тоже, кроме цифр кампы. Во многих других шрифтах двойные знаки встают рядом, а не друг над другом. Старые шрифты со своей кодировкой (Balaram, ScaTimes, ScaGoudy и подобные) не подходят: в них нет свар и кириллицы, а ñ выглядит как ṣ. Красный цвет ॐ и данд в книгах мантр задаётся в текстовом редакторе, клавиатура его не набирает.</p>
<p>Для ган Сама-веды есть шрифт <a href="https://github.com/popovoleksandr/keyman-mantra-svara/tree/main/fonts">Mantra Svara</a>. Это Gentium Plus, который рисует номер ноты над буквой, а над буквами между ˹ и ˺ проводит черту. В других шрифтах видно о⁴ и то˹йа̄˺2и.</p>

<p>Автор: Oleksandr Popov (Ananta Rāma dāsa)</p>
</div>

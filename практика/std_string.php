<h1>Стандартные функции для строк</h1>
<h2>strlen</h2>
<?php
$str = 'Hello, world';
$strR = 'привет,мир';
echo'длинна str - ' . strlen($str) . 'символов', '<br>';
echo'Длинна strR - ' . mb_strlen($strR) . 'символов';
?>
<h2>Поиск символа - strpos и md_strpos<h2>
    <?php
echo "Позиция world - $strTemp", '<br>';
$strTemp = mb_strpos($strR, 'мир');
echo "Позиция мир - $strTemp", '<br>';
?>
<h2>Изменение регистра - strtolower и mb_strtolower</h2>
<?php
$strLow = $strtolower($str);
echo "Строка в нижнем регистре - $strLow";
?>
echo substr ($str, 7, 3), '<br>'
?>
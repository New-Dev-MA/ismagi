<?php
$a = 15;
$b = 8;
$nbmin = 0;

$nbmin = ($a < $b) ? $a : $b;

echo "La valeur minimale est : " . $nbmin;

echo "<br>";
function palindrome($chaine) {
    $chaine1 = "";

    for ($i = strlen($chaine) - 1; $i >= 0; $i--) {
        $chaine1 = $chaine1 . substr($chaine, $i, 1);
    }
    return $chaine == $chaine1;
}

$s = "colloc";

if (palindrome($s))
    echo $s . " est un palindrome";
else
    echo $s . " n'est pas un palindrome";
?>
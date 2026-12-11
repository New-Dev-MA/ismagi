<!DOCTYPE html>
<html lang="fr">
<head>
 <meta charset="UTF-8">
 <title>Hello World</title>
</head>
<body>
<?php
// Écrivons le script php le plus simple au monde
/* On pourra remarquer que le code php est mélangé avec le code html */
echo "Hello world ";
echo "<br>";
$var = "En français: ";
echo $var;
$var2 = "Bonjour tout <strong>le monde</strong> <br/>";
echo $var2;
echo "La version de php installee sur Etudiant est " . phpversion() . "<br />";
$t_var = gettype($var);
printf("var est de type %s<br />", $t_var);
$var = "5";
if (is_string($var)) {
 printf("var est toujours de type chaine de caractères<br />");
}
$var = 3;
printf("ici var est de type %s, son double est égal a %d", gettype($var), $var * 2);
?>
</body>
</html>
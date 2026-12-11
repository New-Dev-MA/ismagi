<?php

class Robot
{
    public string $nom;
    private string $codeSecret;

    public function __construct(string $nom, string $codeSecret)
    {
        $this->nom = $nom;
        $this->codeSecret = $codeSecret;
    }
    public function getcodesecret (): string
    {
        return $this->codeSecret;
    }
    public function setcodesecret (string $code)
    {
        $this->codeSecret = $code;
    }
}

// 4. Test (Main)
$robot = new Robot("Stewie", "1234");

// Afficher : "Je suis le robot [Nom]"
echo "Je suis le robot " . $robot->nom . PHP_EOL;
echo "<br>";
// Essayer d'afficher son code secret directement
echo $robot->getcodesecret();
$robot->nom="ali maroc";
echo $robot->nom;
$robot->setcodesecret("123456");
echo "Je suis le robot " . $robot->nom . PHP_EOL;
echo "<br>";
// Essayer d'afficher son code secret directement
echo $robot->getcodesecret();
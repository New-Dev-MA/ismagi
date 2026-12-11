<?php
$id = mysqli_connect("localhost", "root", "","testismagi");

if ($id) {
    echo "Succès de connexion.";
    /* Code du script */
} else {
    die("Échec de connexion au serveur de base de données.");
}
?>
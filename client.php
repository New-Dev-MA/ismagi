
<?php
include "config.php";

$sql = "INSERT INTO client (cin, nom)
        VALUES ('AB12388856', 'Taha')";

if (mysqli_query($id, $sql)) {
    echo "Insertion réussie.";
} else {
    echo "Erreur d'insertion.";
}

$sql = "SELECT * FROM client";
$result = mysqli_query($id, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo "CIN : " . $row["cin"] . "<br>";
    echo "Nom : " . $row["nom"] . "<br>";
}
$nom ='ali';
$sql = "update client set nom='$nom' where cin='AB12388856'";
$up = mysqli_query($id, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo "CIN : " . $row["cin"] . "<br>";
    echo "Nom : " . $row["nom"] . "<br>";
}
?>
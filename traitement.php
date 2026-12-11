<?php

if (isset($_POST['ENVOI'])) {
    if (
        !empty($_POST['nom']) AND
        !empty($_POST['prenom']) AND
        !empty($_POST['adresse']) AND
        !empty($_POST['ville']) AND
        !empty($_POST['code'])
    ) {
        echo "<table border='1'>";
        echo "<caption><b>Confirmation de vos coordonnées</b></caption>";

        foreach ($_POST as $cle => $val) {
            echo "<tr><td>$cle : </td><td>"
                . stripslashes($val)
                . "</td></tr>";
        }

        echo "</table>";
    } else {
        echo "<script>
                alert('Le formulaire est incomplet');
              </script>";
    }
}

?>
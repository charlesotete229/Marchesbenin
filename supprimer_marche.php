<?php
include 'connexion.php';

// Récupération sécurisée de l'ID passé en paramètre GET
$id_marche = (int) $_GET['id'];

if ($id_marche > 0) {
    $requete = "DELETE FROM marche WHERE id_marche = $id_marche";
    $execution = mysqli_query($connexion, $requete);

    if ($execution) {
        header("location: index.php?delete=1");
    } else {
        header("location: index.php?error=1");
    }
} else {
    header("location: index.php");
}
?>
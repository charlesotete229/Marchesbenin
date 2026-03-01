<?php
include 'connexion.php';

  


if (isset($_POST['submit'])) {

    // Récupération et sécurisation des données du formulaire
    $nom_ville = mysqli_real_escape_string($connexion, trim($_POST['nom_ville']));
    
    // Vérification que les champs ne sont pas vides
    if (!empty($nom_ville)) {

        // Insertion avec statut "en_attente" par défaut
        $requete = "INSERT INTO ville (nom_ville)
                    VALUES ('$nom_ville')";
        $execution = mysqli_query($connexion, $requete);

        if (!$execution) {
          die(mysqli_error($connexion));
        }

        if ($execution) {
            // Redirection avec message de succes
            header("location: create_ville.php?success=1");
        } else {
            header("location: create_ville.php?error=1");
        }

    } else {
        header("location: create_ville.php?error=1");
    }

} else {
    header("location: create_ville.php");
}
?>
<?php
include 'connexion.php';

if (isset($_POST['modifier'])) {
    $id = $_POST['id_ville'];
    $nom = mysqli_real_escape_string($connexion, $_POST['nom_ville']);
    

    echo "ID de la ville : " . $id . "<br>";
    echo "Nom de la ville : " . $nom . "<br>";
    
    
    
     $sql = "UPDATE ville SET nom_ville='$nom' WHERE id_ville=$id";

    if (mysqli_query($connexion, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
}
?>
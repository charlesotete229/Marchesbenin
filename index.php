<?php
include 'connexion.php';

$req = "SELECT * FROM marche ORDER BY id_marche DESC";
$result = mysqli_query($connexion, $req);

// Vérifier si la requête a réussi
if (!$result) {
    die("Erreur dans la requête : " . mysqli_error($connexion));
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des marchés</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

    <div class="fixed-top mb-3">
        <?php include('menu.php'); ?>
    </div><br>

    <div class="container mt-5">
        <h3 class="text-primary fw-bold mb-4">Liste des Marchés</h3>

        <div class="row">

            <?php 
            // Vérifier s'il y a des résultats
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) { 
            ?>

                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <?php
                        // Correction de l'affichage de l'image
                        $imagePath = $row['image'];
                        if (!empty($imagePath) && file_exists(__DIR__ . '/' . $imagePath)) {
                            echo '<img src="' . htmlspecialchars($imagePath) . '" alt="Image marché" class="card-img-top" style="height:200px; object-fit:cover;">';
                        } else {
                            // Image par défaut si l'image n'existe pas
                            echo '<div class="bg-light d-flex align-items-center justify-content-center" style="height:200px;">Aucune image</div>';
                        }
                        ?>

                        <div class="card-body">
                            <h5 class="card-title fw-bold">
                                <?php echo htmlspecialchars($row['nom_marche']); ?>
                            </h5>

                            <p class="card-text">
                                <?php echo htmlspecialchars($row['description']); ?>
                            </p>

                            <p class="mb-1"><strong>Capacité :</strong>
                                <?php echo htmlspecialchars($row['capacite']); ?>
                            </p>

                            <p class="mb-1"><strong>Adresse :</strong>
                                <?php echo htmlspecialchars($row['adresse']); ?>
                            </p>

                            <p class="mb-0"><strong>Téléphone :</strong>
                                <?php echo htmlspecialchars($row['telephone']); ?>
                            </p><br>

                            <div class="d-flex justify-content-center gap-2">
                                <a href="modifier_marche.php?id=<?php echo $row['id_marche']; ?>"
                                class="btn btn-warning btn-sm">
                                    Modifier
                                </a>
                                <a href="supprimer_marche.php?id=<?php echo $row['id_marche']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Voulez-vous supprimer ce marché ?')">
                                    Supprimer
                                </a>
                           </div>
                        </div>

                    </div>
                </div>

            <?php 
                } // Fin du while
            } else {
                // Message si aucun marché trouvé
                echo '<div class="col-12"><div class="alert alert-info">Aucun marché trouvé.</div></div>';
            }
            ?>

        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
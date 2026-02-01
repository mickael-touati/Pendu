<?php
session_start();

//lire les mot du fichier
$mots = file("mots.txt");
if (!$mots) {
    $mots = [];
}

//si on envoie un mot
if (isset($_POST['nouveau_mot'])) {
    $nouveau_mot = $_POST['nouveau_mot'];

    if ($nouveau_mot == '') {
        //si c vide on fait rien
    } else {
    //verifie si le  mot existe deja
    $existe = false;
    for ($i = 0; $i < count($mots); $i++) {
        if ($mots[$i] == $nouveau_mot) {
            $existe = true;
        }
    }

    if (!$existe) {
        //si existe on l'ajoute a la liste en sautant la ligne
        file_put_contents("mots.txt", "\n" . $nouveau_mot, FILE_APPEND);
    }
    }
}

//pour la liste a afficher
$liste = "";
for ($i = 0; $i < count($mots); $i++) {
    $liste .= "<li>" . ($mots[$i]) . "</li>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jeu du pendu : liste de mots</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="formulaire_cadre">
 
    <h3>Nouveau mot</h3>

    <form method="POST" action="admin.php">
        <input type="text" name="nouveau_mot" id="nouveau_mot" placeholder="Entrez un mot">
        <button type="submit" class="bouton">
            <span class="Ajouter_mot">Ajouter un mot</span>
        </button>
    </form>
    <h4>Mots disponibles :</h4>
    <ul><?= $liste ?></ul>
</main>

</body>
</html>
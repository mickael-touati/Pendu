<?php
session_start();

//lire les mot du fichier
$mots = file("mots.txt", FILE_IGNORE_NEW_LINES);//sert a ignorer les doublons de mot:
if (!$mots) {
    $mots = [];
}

//si on ajoute un mot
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
        //si existe pas on l'ajoute a la liste en sautant la ligne
        file_put_contents("mots.txt", "\n" . $nouveau_mot, FILE_APPEND);
        $mots[] = $nouveau_mot;
    }
    }
}

//supprimer un mot
if (isset($_POST['supprimer'])) {
    $mot_a_supprimer = $_POST['supprimer'];
    $mots_propres = [];
    
    //lire et nettoyer les mots
    foreach ($mots as $mot) {
        $nettoye = trim($mot);//trim pour enlever espace et retour de ligne
        if ($nettoye !== '' && $nettoye !== $mot_a_supprimer) {//si c'est ni vide ni le mot a supp on garde
        $mots_propres[] = $nettoye;
        }
    }
    
    //reafficher le fichier
    file_put_contents("mots.txt", implode("\n", $mots_propres));
    $mots = $mots_propres; //maj liste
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
    <title>Jeu du pendu</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

    <img src="./images/arrire plan bob.jpg" alt="fond bob" class="image_pendu">

     <?php
            require_once 'navbar.html'
        ?>

    <div class="titre_admin">
            <h1 >Jeu du pendu : liste de mots</h1>

    </div>



<main class="formulaire_cadre">

    <div class="col-droite">
    <h3>Nouveau mot</h3>

    <form method="POST">
        <input type="text" name="nouveau_mot" placeholder="Entrez un mot" required>
        <button type="submit" class="bouton">Ajouter un mot</button>
    </form>
    <h3>Supprimer un mot</h3>

    <form method="POST">
        <input type="text" name="supprimer" placeholder="Mot à supprimer" required>
        <button  type="submit" class="bouton">Supprimer</button>
    </form>
    </div>

    <div class="col-gauche">
    <h4>Mots disponibles :</h4>
    <ul><?= $liste ?></ul>
    </div>
</main>

</body>
</html>
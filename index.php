<?php
session_start();

function secrityInput($nameInput) {
    return trim(htmlspecialchars($nameInput));
}

function my_strlen($string) {
    for ($i = 0; isset($string[$i]); $i++);
    return $i;
}

$tab = array(
    "bonjour",
    "bonsoir",
    "mourtalla"
);


if (!isset($_SESSION['mot_actuel']) || isset($_POST['nouveau_mot'])) {
    $_SESSION['mot_actuel'] = $tab[array_rand($tab)];
    $_SESSION['tentatives'] = 3;
    $_SESSION['gagne'] = false;
}

$motActuel = $_SESSION['mot_actuel'];

if (isset($_POST['submit'])) {
    $motTotal = secrityInput($_POST['ajouter']);
    
    
    if (in_array($motTotal, $tab) && $motTotal == $motActuel) {
        echo  " Bravo ! Le mot est : $motTotal";
        $_SESSION['gagne'] = true;
    } else {
        $_SESSION['tentatives'];
        
        if ($_SESSION['tentatives'] > 0) {
            echo "Mauvais mot ! Il vous reste " . $_SESSION['tentatives'] . " tentative ";
        } else {
            echo " Vous avez perdu ! Le mot était : $motActue</p>";
        }
    }
}

$nombreLettresAffichees = 2;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jeu pendu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section>
        <h1>Devinez un mot</h1>
        
        
        <div >
            <?php
            for ($i = 0; $i < my_strlen($motActuel); $i++) {
                $lettre = $motActuel[$i];
                
                if ($i < $nombreLettresAffichees) {
                    echo $lettre . " ";
                } else {
                    echo "_ ";
                }
            }
            ?>
        </div>
        
        
        <?php if ($_SESSION['tentatives'] > 0 && !$_SESSION['gagne']): ?>
            <form method="POST" action="">
                <input type="text" name="ajouter" required>
                <br/><br/>
                <input class="btn" type="submit" name="submit" value="Envoyer">
            </form>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input class="btn" type="submit" name="nouveau_mot" value="Nouveau mot">
        </form>
    </section>
</body>
</html>
<?php
session_start();

function secrityInput($nameInput) {
    return trim(htmlspecialchars($nameInput));
}

function my_strlen($string) {
    $i = 0;
    while (isset($string[$i])) {
        $i++;
    }
    return $i;
}


$tab = explode("\n", file_get_contents('mots.txt'));

if (isset($_POST['recommencer'])) {
    session_destroy();
    $_POST = [];
    $_GET = [];
}

function annonymiser($arg){
    $temp = "";
    for ($i=0; isset($arg[$i]) ; $i++) { 
        if($i === 0){
            $temp = $temp .$arg[$i];
        }else {
            $temp = $temp ."_";
        }
    }
    return $temp;
}

$nombreLettresAffichees = 2;

if (!isset($_SESSION['mot_actuel']) || isset($_POST['nouveau_mot'])) {
    $_SESSION['mot_actuel'] = secrityInput($tab[array_rand($tab)]);
    $_SESSION['mot_anonymiser'] = annonymiser($_SESSION['mot_actuel']); // égal au résultat de l'anonymisation de mot actuel 
    $_SESSION['tentatives'] = 3;
    $_SESSION['gagne'] = false;


     // Faire une fonction qui prend le mot actuel et l'anonymise en gardant la premiere lettre
    // affichée, les autres caracteres doivent etre des _
    // Tout ça doit etre fait en SESSION pour garder les mise a jour entre les rechargement de page
    // Il faut donc commencer avec un mot anonymisé qui sera mis a jour avec les lettres trouvées par 
    // l'utilisateur
}


$motActuel = $_SESSION['mot_actuel'];

if (isset($_POST['submit'])) {
    $lettre = secrityInput($_POST['ajouter']);
    
    $motActuel = $_SESSION['mot_actuel'];
    $mot_anonymiser = $_SESSION['mot_anonymiser'];
    
        // for ($i=0; isset($motActuel[$i]) ; $i++) { 
    for ($i=0; $i < my_strlen($motActuel) ; $i++) { 
        if ($motActuel[$i] === $lettre ) {
            $mot_anonymiser[$i] = $lettre;
        }
    }
    
    $_SESSION['mot_anonymiser'] = $mot_anonymiser;
    
    if (str_contains($motActuel, $lettre)) {
        if ($_SESSION['mot_anonymiser'] === $motActuel) {
            $_SESSION['gagne'] = true;
            echo  " Bravo ! Le mot est : $motActuel";
        }
    } else {
        $_SESSION['tentatives']--;
        if ($_SESSION['tentatives'] > 0) {
            echo "Mauvais mot ! Il vous reste " . $_SESSION['tentatives'] . " tentative ";
        } else {
            echo " Vous avez perdu ! Le mot était : $motActuel</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Jeu pendu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
        <img src="./images/arrire plan bob.jpg" alt="fond bob" class="image_pendu">
        <?php
            require_once 'navbar.html'
        ?>
        <h1>Devinez un mot</h1>
    <section>
        <div>
            <?php
            for ($i=0; isset($_SESSION['mot_anonymiser'][$i]) ; $i++) { 
                echo $_SESSION['mot_anonymiser'][$i] . " ";
            }
            ?>
        </div>
        
        <?php if ($_SESSION['tentatives'] > 0 && !$_SESSION['gagne']): ?>
            <form method="POST" action="">
                <input type="text" name="ajouter" maxlength="1" required>
                <br/><br/>

                
                <input class="btn" type="submit" name="submit" value="Envoyer">
            </form>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input class="btn" type="submit" name="nouveau_mot" value="Nouveau mot">
            <input class="btn" type="submit" name="recommencer" value="recommencer">
        </form>
    </section>
</body>
</html>
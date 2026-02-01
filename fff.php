<?php
session_start();

function secrityInput($nameInput) {
    return trim(htmlspecialchars($nameInput));
}

function my_strlen($string) {
    for ($i = 0; isset($string[$i]); $i++);
    return $i;
}
// $tab = file_get_contents('mots.txt');

$tab = array(
    "bonjour",
    "bonsoir",
    "mourtalla"
);

if (isset($_POST['recommencer'])) {
    session_destroy();
    $_POST = [];
    $_GET = [];
}
function annonymiser($argument){
    $temp = "";

    for ($i = 0; isset($argument[$i]); $i++) { 
        if ($i === 0) {
            $temp = $temp .$argument[$i]; 
        } else {
            $temp = $temp ."_ ";      
        }
    }

    return $temp;
}


$nombreLettresAffichees = 2;

if (!isset($_SESSION['mot_actuel']) || isset($_POST['nouveau_mot'])) {
    $_SESSION['mot_actuel'] = $tab[array_rand($tab)];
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
    var_dump($lettre);
    var_dump($motActuel);
    var_dump(($motActuel[2]));

    // for ($i=0; isset($motActuel[$i]) ; $i++) { 
    for ($i=0; $i < strlen($motActuel) ; $i++) { 
        if ($motActuel[$i] === $lettre ) {
            $_SESSION['mot_anonymiser'][$i] = $lettre;
        }else{
            echo "_ "; // problem
        }
        echo $motActuel[$i] . '<br/>';
        echo $i;
    }

    // Comment comparer lettre avec mot actuel ? 
    // function compareLettre($char, $mot) {
    //     if($char )
    // }

    // if ($_SESSION['mot_anonymiser'] == $lettre) {
    //     echo  " Bravo ! Le mot est : $motActuel";
    //     $_SESSION['gagne'] = true;
    // } else {
    //     $_SESSION['tentatives']--; //une fosi que tu es sur qu'il n'y aucune correspondance, il faut que tu enleve une vie 
        
    //     if ($_SESSION['tentatives'] > 0) {
    //         echo "Mauvais mot ! Il vous reste " . $_SESSION['tentatives'] . " tentative ";
    //     } else {
    //         echo " Vous avez perdu ! Le mot était : $motActuel</p>";
    //     }
    // }





}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jeu pendu</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <section>
        <h1>Devinez un mot</h1>
        
        
        <div >
            <?php
           
            
            // for ($i = 0; $i < my_strlen($motActuel); $i++) {
            //     $lettre = $motActuel[$i];
                
            //     if ($i < $nombreLettresAffichees) {
            //         echo $_SESSION[$i];
            //         // Ici, afficher la SESSION
            //     } else {
            //         echo $_SESSION[$i];
            //         // ici , afficher la SESSION
            //     }
            // }
            for ($i=0; isset($_SESSION['mot_anonymiser'][$i]) ; $i++) { 
               echo $_SESSION['mot_anonymiser'][$i] ;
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
            <input class="btn" type="submit" name="recommencer" value="recommencer">

        </form>
    </section>
</body>
</html>
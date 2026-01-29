
<?php
session_start();
function secrityInput($nameInput) {
    return trim(htmlspecialchars($nameInput));
}
$tab = array(
     "bonjour",
    "bonsoir",
    "mourtalla"
);

   
$motTotal = " ";

    if (isset($_POST['submit'])) {
        $motTotal = secrityInput($_POST['ajouter']);
    }
        //comparer lettre avec un mot 
        if (in_array($motTotal, $tab)) {
        echo"Bravo ! le mot est $motTotal";
        }else{
        echo "vous avez perdu !";
    }

var_dump(strlen($motTotal));

$nombreLettresAffichees = 2;

if (!isset($_SESSION['mot_actuel']) || isset($_POST['nouveau_mot'])) {
    $_SESSION['mot_actuel'] = $tab[array_rand($tab)];
}

$motActuel = $_SESSION['mot_actuel'];

  for ($i = 0; $i < strlen($motActuel); $i++) {
    $lettre = $motActuel[$i];
    
    if ($i < $nombreLettresAffichees) {
        echo $lettre . " ";
    } else {
        echo "_ ";
    }
}
echo "<br/>";

// foreach ($tab as $value) {
//     for ($i=0; $i < strlen($value); $i++) { 
//         echo "x";   
//     }
//     echo "</br>";
// }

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
        <?php
            for ($i = 0; $i < strlen($motActuel); $i++) {
                $lettre = $motActuel[$i];
                
                if ($i < $nombreLettresAffichees) {
                    echo $lettre . " ";
                } else {
                    echo "_ ";
                }
            }
            echo "<br/>";
        ?>
        <h1>Devinez un mot</h1>
        <form method="POST" action="">
            <input type="text" name="ajouter">
                    <br/>
            <input class="btn" type="submit" name="submit" value="envoyer">
             <input type="submit" name="nouveau_mot" >Nouveau mot</button>
        </form>
    </section>
</body>
</html>
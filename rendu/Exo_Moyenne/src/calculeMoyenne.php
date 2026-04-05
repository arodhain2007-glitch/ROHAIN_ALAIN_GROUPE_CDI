<?php

function number($nb, $mult){
    return $nb * $nb *$mult;
}
echo number(5, 3);

function carre($a){
    $resultat = $a ** 2;
    return $resultat;
}
echo carre(8);
echo "<br>";

function calculeMoyenne($a, $b, $c){
    return ($a + $b + $c)/3;
}

function afficherResultat($nom, $moyenne){
    if ($moyenne<= 10){
        echo $nom, "a une moyenne de : ", $moyenne, "insuffisantE";
    }
    else if($moyenne>= 10){
        echo $nom, "a une moyenne de : ", $moyenne, "suffisantE";
    }
}
$moyenne = calculeMoyenne(12, 13, 8);
afficherResultat("Alice", $moyenne );

?>
<?php
"<h2> LE TERNAIRE </h2>";
$pourcentage = -100;
$decision =(($pourcentage<50) ? "ajournee":(($pourcentage < 70)? "satisfaction":(($pourcentage < 80)? "distinction":(($pourcentage<90)?
"GD" : (($pourcentage<100)? "PGD":(($pourcentage==100)? "ELITE":"INVALIDE"))))));
echo $decision;
?>
<?php
/*fonction*/
function somme($a,$b,$c){
    $somme = $a+$b+$c;
    return $somme;
}

echo somme (2, 44, 3453745)."<br>";


/* tableau*/ 
$etudiant = array(
    'et1'=>"rodrigue",
    'et2'=>"bapini");
    foreach($etudiant as $caption=>$value){
        echo $caption.":".$value."<br/>";
    }

/*recherche dans le tableau*/

/*array_key_exists : tableau assosciatif*/
if(array_key_exists('et', $etudiant)){
    echo "Il existe dans le tableau";
}else{
    echo "Il n'existe pas".'<br>';
}

/*in_array*/
if (in_array('bapini',$etudiant)){
    echo "L'element existe".'<br>';
}
else{
    echo "L'element n'existe pas".'<br>';
    };

$fruit = ['banane','frese'];
if(in_array('banan',$fruit)){
    $resultat = "L'element existe";
}
else{
    $resultat = 'l\'element n\'existe pas';
}

/*array_search*/
    $position = array_search('banane',$etudiant);
    echo "La banane se trouve a la position". $position+1;

    for($i=0;$i<=10;$i++){
        echo $i.'<br>';
    }

    $i=1;
    while($i<=10){
        echo $i. ',';
        $i+=1;
    }





?>

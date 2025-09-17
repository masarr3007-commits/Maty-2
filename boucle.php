

<?php
$nombre=0;
if($nombre>0) {
    echo"le nombre est positif!";
    }elseif ($nombre<0){
    echo"le nombre est négatif";
    }else{
    echo"le nombre est nul.<br>";
    }
    


?>

<?php
echo "table de multiplication de 5 :<br>";
for($i=1 ; $i<=10 ; $i++){
echo"5 *$i  = ".(5*$i)."<br>";
}
?>

<?php
    //Afficher leur nom et leur note
    $Etudiant = [
        "Alice" => 15,
        "Bob" => 12,
        "Charle" => 16,
    ];
    foreach ($Etudiant as $nom => $note){
        echo"$nom a obtenu $note/20.<br>";
    }
    
?>
<?php
function saluer($nom): void{
    echo"Bonjour, $nom !<br>";
}
saluer("Abdou");
saluer("Modou");
saluer("Awa");"<br>"


?>

<?php
function direBonjour($nom= "Visiteur"): void{
    echo"Bonjour, $nom !<br>";
}

?>


<?php 
$a =18;
$b =12;

echo "Addition:".($a + $b)."<br>";
echo "Soustraction:".($a - $b)."<br>";
echo "Multiplication:".($a * $b)."<br>";
echo "Division:".($a / $b)."<br>";
echo "Modulo:".($a % $b)."<br>";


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

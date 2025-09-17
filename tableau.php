<?php
 //Afficher leur nom et leur age et ville
 $personne = ["nom"=>"Jean", "age"=>"20","ville"=>"Paris"];
 foreach ($personne as $cle=> $valeur) {
    echo "$cle : $valeur <br>";
}
?>


<?php
//tableau permettant d'afficher les note d' etudiants et la moyen
$notes= [10,13,14,17,18,19,20];
$moyenne = array_sum($notes) / count($notes);
echo "moyenne : ".$moyenne;  
    
?>

<?php
 $produit = [
     ["nom"=> "ordinateur", "prix" => 8000, "quantité" => 19],
     ["nom"=> "téléphone", "prix" => 3000, "quantité" => 5],
     ["nom"=> "télévision", "prix" => 18000, "quantité" => 18]
 ];
 foreach ($produit as $produit){
    echo "Produit : " . $produit["nom"] . " Prix : " . $produit["prix"] . " Quantité : " . $produit["quantité"] . "<br>";
 }

?>




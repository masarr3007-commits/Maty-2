<?php
if (isset ($_POST["nom"])) {
    echo "nom :". htmlspeclalchars(string: $_POST["nom"]);
}else{
    echo "Veuillez entrez un nom.";
}

?>


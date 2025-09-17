

<?php
$notes= [10,13,14,17,18,19,20,8,9,11] ;
Echo "$notes[5]"."<br>" ;
Echo "$notes[6]". "<br>";
Echo "$notes[7]". "<br>";
Echo "$notes[8]". "<br>";
Echo "$notes[9]". "<br>";

$jours="Mardi";
Switch($jours){
    Case"lundi" :
    echo "Debut de la semaine";
    break ;
    Case "dimanche" :
    echo "C'est le Weekend!";
    break ;
    default :
    echo "Un jour comme les autres";
    }
    
    
?>

<?php
$age=20;
if($age<=18) {
    echo"Vous etes mineur!";
    }elseif ($age>=18 && $age<60){
    echo"Vous etes adulte!";
    }else{
    echo"Vous etes senior!";
    }
    




?>
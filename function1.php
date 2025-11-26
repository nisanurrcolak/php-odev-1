<?php
$ucgen = function($sayi){
    for($i=1; $i<=$sayi; $i++){
        for($j=1; $j<=$i; $j++){
            echo "O";
        }
        echo "\n";
    }
};

$ucgen(15);


?>
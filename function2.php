<?php

$planets = 
["Mercury", "Venus", "Earth", "Mars", "Jupiter", "Saturn", "Uranus", "Neptune", "", "", NULL];

function func($array, $value){
$filteredarray = array_filter($array);
$randarray = array_rand($filteredarray, $value);
$result = array_map(function($index) use ($filteredarray) {
    return $filteredarray[$index];
}, $randarray);
return $result;
}


print_r(func($planets, 2));
print_r(func($planets, 3));
print_r(func($planets, 2));
print_r(func($planets, 4));
print_r(func($planets, 5));




?>
<?php
//create user-defined function
function greetUser($name){
    return "Hello, $name! Welcome to PHP. ";

}

echo greetUser("Sara");

//function with multiple arguments
function calculateArea($length, $width) {
    return $length * $width;
}

echo "Area: " . calculateArea(10, 4);

// Variable Scope
$globalVar = "I am global";
function displayGlobalVar() {
    global $globalVar;
    return $globalVar;
}
 echo displayGlobalVar();

//String Functions
 $note= 'Full Stack Development with PHP';
 echo strlen($note);
 echo str_word_count($note);
 echo strrev($note);
 echo strpos($note, 'PHP');
 echo str_replace('PHP', 'JavaScript', $note);

//explode and implode
 $fruits = "Apple, Banana, Grape, Orange";
 $fruitArray = explode(", ", $fruits);
 print_r($fruitArray);

 $joinedFruits = implode(" | ", $fruitArray);
 echo $joinedFruits;

//string security
$userInput = "<script>alert('hack');</script> Welcome";
$safeInput = htmlspecialchars($userInput, ENT_QUOTES, 'UTF-8');
$raw = "  Hello World  ";
echo "Before trim: [" . $raw . "]<br>";
$trimmed = trim($raw);
echo "After trim: [" . $trimmed . "]<br>";

?>
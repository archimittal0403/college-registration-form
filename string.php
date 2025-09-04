<?php
// now add the string in our php
$str="this is a string";
echo $str;
// now we can calculate the length in the string in our php by using the method that is "strlen".

$str1="this is is an another";
$lenn= strlen($str1);
echo $lenn;

// now we can join our string our string by using string concatination by using the "."
echo "<br>";
$strr2="This is an another string";
echo $strr2 .  "now we will do the connactionation in our string";

//now we can able to count thenumber of the words present in our string used in our php.
echo "<br>";
$strr2="This is an another string";
echo str_word_count($strr2);

// Now in this we can able to reverse our string by using the method that is "strrev".
echo "<br>";
echo strrev($str);

// Now we ca replace our word in our string 

echo "<br>";
$arg="this";
echo str_replace("is", "at", $arg);
?>
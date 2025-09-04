<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <!-- In this we are adding some of the styling in our site by using some css property. -->
     <style> 
    .container{
max-width:70%;
background-color:green;
margin:auto;
padding:21px;
    }
    </style>
  <div class="container">
    <h2> It is an another php tuotorail</h2>
    <?php
    // In this we are adding our if statement as we see that if the value of age variable is greater than the 18 the we will directly print the our if statement 
    //but if the value is less than the 18 now we will check our else if condition that this condition is satisfied or not if the condition is fullfilled then print the else if sttement 
    //at the lasst if any of the condition does not saatisfied than we will print the else statement.
$age=7;
if($age>18){
echo "you can attend the party";
}
else if($age==7)
echo "yoau are just 7 year old";
else{
  echo "you cannot attend the party";
}

// in we can add the array in our php for the collection 
echo "<br>";
$lanhuage= array("mango","banana","litchi","grapes");
echo "the first name of the fruit is";
echo $lanhuage[0];

// count the element in our array
echo "<br>";
$lanhuage= array("mango","banana","litchi","grapes");
echo "the number of the fruits are";
echo count($lanhuage);
//looping in php

echo "<br>";
$arr=1;
while($arr < 10)
{
  echo "<br>the vlue of the a is";
  echo $arr;
++$arr;
}

//iterate in array by using php by using while
echo "<br>";
$a=0;
while($a < count($lanhuage)){
  echo "<br> the fruits is as";
  echo  $lanhuage[$a];
  ++$a;
}

//for loops
echo "<br>";
for ($a=2; $a<10; $a++)
{
  echo "<br> the fruits is as";
  echo  $a;
}

//for each
//as it is very important in which we will save the value of our lanhuage in our value and now if we want to print the value of the lanhuage then we can print the value
foreach($lanhuage as $value){
  echo "<br> the value of the for each is";
  echo $value;
}

//function: as the functions in our php is of two types that is build in function and our user define function and the as our var-dump()
function print9(){
 echo "five";
}
print9();

//user define 
function print_number($number){
  echo "<br> the number is";
  echo $number;
}
print_number(43);


 ?>
  </div>  
</body>
</html>
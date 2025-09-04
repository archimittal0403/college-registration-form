<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</head>
<body>
    <div class="container">
        This is my first website
        <?php
        define('pi',3.14);
              echo "hello world this is the one by which we can printed our php";
            // Asign the varable in our PHP
            $variable1=23;
            $variable2=44;
            echo $variable1;
            echo $variable2;

            // Add the our two varables
            //NOTE:
            //as ou php is not an case sensitive language where it will does have in problem wheathre we writte our php in our sma
            ECHO $variable1+$variable2;

// operators in our php
//Arithematic operators
echo "<br>";
echo "the value of variable1+variable2 is";
echo  $variable1+$variable2;


echo "<br>";
echo "the value of variable1+variable2 is";
echo  $variable1-$variable2;


echo "<br>";
echo "the value of variable1+variable2 is";
echo  $variable1*$variable2;


echo "<br>";
echo "the value of variable1+variable2 is";
echo  $variable1/$variable2;

//ASSIGNMENT OPERATORs

echo "<br>";
$newval=$variable1;
echo "the newval value is";
echo $newval;


//COMPARISON OPERATOR
echo "<br>";
echo "is our 1==4 is";
echo var_dump(4==4);

echo "<br>";
echo "is our 1!=4 is";
echo var_dump(4!=4);


echo "<br>";
echo "is our 1>=4 is";
echo var_dump(4>=4);

echo "<br>";
echo "is our 1<=4 is";
echo var_dump(4<=4);

//INCREMENT AND DECREMENT OPERATORS
echo "<br>";
echo $variable1++;
echo "<br>";
echo $variable1;

echo "<br>";
echo $variable1--;
echo "<br>";
echo $variable1;

echo "<br>";
echo ++$variable1;
echo "<br>";
echo $variable1;

echo "<br>";
echo --$variable1;
echo "<br>";
echo $variable1;

//logical operators
// echo "<br>";
// $myvar = (true) and (true);
// echo var_dump($myvar);

echo "<br>";
$myvar = (false and false);
echo var_dump($myvar);

echo "<br>";
$myvar = (false or true);
echo var_dump($myvar);

echo "<br>";
$myvar = (true xor false);
echo var_dump($myvar);

echo "<br>";
$myvar = !(true);
echo var_dump($myvar);

//DATATYPES
echo "<br>";
$var="this is my first string";
echo var_dump($var);

echo "<br>";
$var=0.09;
echo var_dump($var);

echo "<br>";
$var=true;
echo var_dump($var);

echo "<br>";
$var='a' ;
echo var_dump($var);

echo"<br>";
echo 'pi';
      ?>



</div>
</body>
</html>
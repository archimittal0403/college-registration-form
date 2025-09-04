<?php
$insert=false;
 if(isset($_POST['name'])){
$server ="localhost";
$username ="root";
$password ="";

$con = mysqli_connect($server, $username, $password);

if(!$con){
    die("connection to the database failed due to" . mysqli_connect_error());
}
//echo "success connecting to our db";

$name = $_POST['name'];
$gender = $_POST['gender'];
$age = $_POST['age'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$desc = $_POST['desc'];
$sql= "INSERT INTO `trip`.`trip` ( `name`, `age`, `gender`, `email`, `phone`, `other`, `dt`) VALUES ('$name',
 '$gender',  '$age', '$email', '$phone', '$desc', current_timestamp());";
//  echo $sql;

if($con->query($sql)==true){
    //echo "suceesfully connected";
    $insert=true;
}
else{
    echo "ERROR: $sql <br> $con->error";

}
$con->close();
 }
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>first php project</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <img class="bg"src="college image.jpeg" alt="an background image">
    <div class="container">
        <h1>WELCOME to the AKGEC COLLEGE</h1>
        <br>
        <h3> Registration for the trip to USA </h3>
        <br>
<p> please enshure your registration so that your seat will be finished </p>
<?php
if($insert == true){
 echo "<p class='submitmsg'> Thanks for submitting your form.Congratulation, you are the part of our trip to USA.</p>";
}
?>
<form action="index.php" method="post">
    <
 <input type="text" name="name" id="name" placeholder="Enter your name"> 
<input type="text" name="age" id="age" placeholder="Enter your age">
<input type="text" name="gender" id="gender" placeholder="Enter your gender">
<input type="email" name="email" id="email" placeholder="Enter your Email-id">
<input type="phone" name="phone" id="phone" placeholder="Enter your phone number">
<textarea name="desc" id="desc" cols="10" rows="10" placeholder="Enter your information"></textarea>

<button class="btn-1">Submit</button>
</form>
    </div>
    <script src="index.js"></script>
</body>
</html
?>
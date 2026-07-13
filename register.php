<?php

include "config.php";

//  echo "<pre>";
//  print_r($_POST);
//  echo "</pre>";

$firstname = $_POST['FirstName'];
$lastname = $_POST['LastName'];

$username = $firstname . " " . $lastname;

$email = $_POST['Email'];
$password = $_POST['Password'];


$sql = "INSERT INTO users(username,email,password)
VALUES('$username','$email','$password')";


$result = mysqli_query($connect,$sql);


if($result){

    echo "Register Successfully";

}
else{

    echo "Error";

}

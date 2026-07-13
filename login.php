<?php

include "config.php";


$email = $_POST['Email'];
$password = $_POST['Password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";

$result = mysqli_query($connect,$sql);


if(mysqli_num_rows($result) > 0){

    echo "login Successfully";

}
else{

    echo "Error";

}

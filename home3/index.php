<?php
require "conn.php";
$error=null;
$success=null;
if($_SERVER["REQUEST_METHOD"] === "POST"):
if(isset($_POST["name"])):
$name=$_POST["name"]??"";
$username=$_POST["username"]??"";
$email=$_POST["email"]??" ";
$address=$_POST["address"] ?? "";
if($name=="" && $username == "" && $email=="" && $address ==""){
$error="all input is reqored";
}else{
    $insert=mysqli_query($conn,"INSERT INTO `name` (`name`,username,email,`address`)
     VALUES('$name','$username','$email','$address') ");
if($insert){
    $success="send the data and insert";
}
}








endif;
endif;




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="parent">
        <div class="mes">
            <p class="error"><?php if(isset($error)) echo $error;?></p>
            <p class="success"><?php if(isset($success)) echo $success;?></p>
        </div>
<div class="form">
<form action="" method="post">
<div class="name">
    <label for="name">place enter your name</label>
    <input type="text" name="name" id="name">
</div>
<div class="username">
    <label for="username">place enter your username</label>
    <input type="text" name="username" id="username">
</div>
<div class="email">
    <label for="email">place enter your email</label>
    <input type="email" name="email" id="email">
</div>
<div class="address">
    <label for="address">place enter your address</label>
    <input type="text" name="address" id="address">
</div>
<div class="button">
    <input class="btn" type="submit" value="send" name="send">
    <input class="btn" type="reset" value="reset"> 
<button class="btn" type="button" onclick="window.location.href='display.php'">all data</button>
</div>

</form>

</div>


    </div>
</body>
</html>
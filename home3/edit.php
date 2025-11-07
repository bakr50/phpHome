<?php 
include "conn.php";
if($_SERVER["REQUEST_METHOD"] === "GET"){
    if(isset($_GET["id"])):
$id=$_GET["id"];
$data=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `name` WHERE id=$id"));


    endif;
}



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
<form action="update.php" method="post">
    <div class="id">
        <input type="hidden" name="id" value="<?php echo $data["id"]?>">
    </div>
<div class="name">
    <label for="name">place enter your name</label>
    <input type="text" name="name" id="name" value="<?php echo $data["name"]?>">
</div>
<div class="username">
    <label for="username">place enter your username</label>
    <input type="text" name="username" id="username" value="<?php echo $data["username"]?>">
</div>
<div class="email">
    <label for="email">place enter your email</label>
    <input type="email" name="email" id="email" value="<?php echo $data["email"]?>">
</div>
<div class="address">
    <label for="address">place enter your address</label>
    <input type="text" name="address" id="address" value="<?php echo $data["address"]?>">
</div>
<div class="button">
    <input class="btn" type="submit" value="send" name="send" >
    <input class="btn" type="reset" value="reset"> 
<button class="btn" type="button" onclick="window.location.href='display.php'">all data</button>
</div>

</form>

</div>


    </div>
</body>
</html>
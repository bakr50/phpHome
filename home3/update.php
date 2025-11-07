<?php 
require "conn.php";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    if(isset($_POST["send"])){
$id=$_POST["id"];
$name=$_POST["name"];
$username=$_POST["username"];
$email=$_POST["email"];
$address=$_POST["address"];

$update=mysqli_query($conn, "UPDATE `name` set `name`='$name',
username='$username', email='$email', `address`='$address' WHERE id='$id'");

if($update){
    header("Location:display.php");
}
    }
}

?>
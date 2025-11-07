<?php 
include "conn.php";
if($_SERVER["REQUEST_METHOD"] === "GET"){
    if(isset($_GET["id"])){
$id=$_GET["id"];
$del=mysqli_query($conn,"DELETE FROM `name` where id=$id");

if($del){
    header("Location:display.php");
    exit;
}

    }
}
?>
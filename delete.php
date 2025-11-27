<?php

$conn = new mysqli("localhost", "root", "", "medicine");

$id = $_GET['id'];

$req = "delete from patient where ID = '$id'";
mysqli_query($conn,$req);


echo("the patient with the id ".$id." is deleted");
echo("<br><a href='check.php'>return to database</a>")
?>
<?php
$conn = new mysqli("localhost", "root", "", "medicine");

$name = $_POST['name'];
$age = $_POST['age'];
$disease = $_POST['disease'];
$date = $_POST['date'];


$req = "INSERT INTO `patient` (`ID`, `name`, `age`, `disease`, `administrationdate`) VALUES (NULL, '$name', '$age', '$disease', '$date')";
mysqli_query($conn,$req);

echo("patient succesfully added");

echo("<br><a href='index.html'>return to home page</a>")


?>
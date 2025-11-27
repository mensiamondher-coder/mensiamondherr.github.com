<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="style.css">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Patient Database</title>
</head>
<body>
<h1>Patient Database</h1>
<nav>
<a href="index.html">Home</a> |
<a href="add.html">Add New Patient</a>
</nav>


<table border="1" cellpadding="8">
<thead>
<tr>
	<th>ID</th>
	<th>Name</th>
	<th>Age</th>
	<th>Disease</th>
	<th>Date</th>
	<th>possible solutions</th>
	<th>remove patient</th>
	
</tr>
</thead>
<tbody>

<?php
$conn = mysqli_connect('localhost','root','','medicine');
$req = "select * from patient";
$data = mysqli_query($conn,$req);

while ($row = mysqli_fetch_assoc($data)){ 
    echo "<tr>";
    echo "<td>".$row['ID']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['age']."</td>";
    echo "<td>".$row['disease']."</td>";
    echo "<td>".$row['administrationdate']."</td>";
    echo "<td><a class='ai-btn' href='ai.php?id=".$row['ID']."'>Ask AI</a></td>";
    echo "<td>
            <a class='action-btn' href='delete.php?id=".$row['ID']."' onclick=\"return confirm('Are you sure?');\">
                Delete
            </a>
          </td>";
    
    echo "</tr>";
}
?>



</tbody>
</table>


</body>
</html>
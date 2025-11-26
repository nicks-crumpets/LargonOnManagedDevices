<!DOCTYPE html>
<html lang = "en">
<head>
    <meta charset = "utf-8">
    <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
    <link rel = "stylesheet" type = "text/css" href = "style.css">
    <title>Doccument</title>
</head>
<body>
<?php

$servername = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($servername, $username, $password, "testdata");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);

}
echo "Connected successfully";

$query = "INSERT INTO pets (name, age, type) VALUES (?,?,?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("sss", $_POST['name'], $_POST['age'], $_POST['type']);
$stmt->execute();

echo "You added the name: " . $_POST['name'] . "<br>";
?>
</body>
</html>
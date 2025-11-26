<?php

$servername = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($servername, $username, $password, "testdata");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully";

$sql = "SELECT * FROM pets WHERE id=?;";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_GET['$id']);
$row = $stmt->execute();
$result = $stmt->get_result();
$pet = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang = "en">
<head>
    <link rel = "stylesheet" type = "text/css" href = "style.css">
</head>
<body>

    <h1>Edit <?php $pet['name'] ?> </h1>
<form action = "edit-action.php" method = "POST">
    <p>
        Name:
        <input type = "text" name = "name" value = "<?php $pet["name"] ?>">
    </p>

    <p>
        Age:
        <input type = "text" name = "age" value = "<?php $pet["age"] ?>">
    </p>

    <p>
        Type:
        <input type = "text" name = "type" value = "<?php $pet["type"] ?>">
    </p>
    <p>
        <input type = "submit" value = "update">
    </p>
    <input type = "hidden" name = "id" value="<?php $pet["id"] ?>">

</form>
</body>
</html>

<?php
    //
        $result -> free_result();
        $conn -> close();
?>
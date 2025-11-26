<?php

$servername = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($servername, $username, $password, "testdata");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully";
?>


<head>
    <title></title>
    <link type = "text/css" href="pet-style.css" rel = "stylesheet" />
</head>

<body>
<h1>Registered pets</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Type</th>
        <th>#</th>
    </tr>

    <?php

    $sql = "SELECT * FROM pets";
    $result = $conn->query($sql);

    ?>

    <?php while ($row = $result->fetch_array(MYSQLI_ASSOC)): ?>
    <tr>
        <td><?=$row['id']?></td>
        <td><?=$row['name']?></td>
        <td><?=$row['age']?></td>
        <td><?=$row['type']?></td>
        <td><a href="edit.php?id=<?= $row["id"] ?>">edit</a></td>
    <tr>
    <?php endwhile; ?>
</table>
</body>
<!-- Screw you jetbrains this is valid, it's the end of a file you pleb !-->
</html>
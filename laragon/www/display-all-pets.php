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


<html lang="">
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

    while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
        echo "<tr>";
        echo "<td>{$row["id"]}</td>";
        echo "<td>{$row["name"]}</td>";
        echo "<td>{$row["age"]}</td>";
        echo "<td>{$row["type"]}</td>";
        echo "</tr>";
    }

    $result -> close();

    $conn->close();
    ?>
    </table>
</body>
</html>

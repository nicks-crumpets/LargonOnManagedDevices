<?php
// Details for the server login
$serverame = "localhost";
$username = "root";
$password = "";

// Attempts to logon
try {
    //connects to the database with the credentials previously defined earlier in the code
    $conn = new mysqli($serverame, $username, $password, "phpmyadmin");
}
// Displays an error message if the connection fails
catch(mysqli_sql_exception $e) {
    // If the connection dies, print this message
    die("Connection failed: " . $e->getMessage());

}

// This displays if the connection is successful, as it's at the end of the script, any failures are caught earlier
echo "<p>Connected successfully</p>";

?>


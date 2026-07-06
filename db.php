<?php
// YAHAN 'localhost' KI JAGAH 'db' HONA CHAHIYE
$servername = "db"; 
$username = "root"; 
$password = "secretpassword";
$dbname = "FoodDeliveryDB";  // lowercase
// Connection establish karna
$conn = new mysqli($servername, $username, $password, $dbname);

// Connection check karna
if ($conn->connect_error) {
    die("Connection fail ho gaya bhai: " . $conn->connect_error);
}
?>
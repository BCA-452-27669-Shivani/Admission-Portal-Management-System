<?php
// Error Reporting Turn On
ini_set('error_reporting', E_ALL);

// Setting up the time zone
//date_default_timezone_set('America/Los_Angeles');

// Host Name
$dbhost = 'localhost:3306';

// Database Name
$dbname = 'siit';

// Database Username
$dbuser = 'root';

// Database Password
$dbpass = '';

// Create a new MySQLi connection
$conn = new mysqli($dbhost, $dbuser, $dbpass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["faq_id"];
    $email = $_POST["faq_title"];
    $message = $_POST["faq_content"];

    // Insert data into the database
    $sql = "INSERT INTO tbl_faq (faq_id, faq_title, faq_content) VALUES ('$faq_id', '$faq_title', '$faq_content')";

    if ($conn->query($sql) === TRUE) {
        echo "Data inserted successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close the database connection
$conn->close();
?>

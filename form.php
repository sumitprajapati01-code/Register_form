<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "registrationdb";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['enroll']) && !empty($_POST['name']) && !empty($_POST['contact'])) {
        $enroll = $_POST['enroll'];
        $name = $_POST['name'];
        $contact = $_POST['contact'];

        $sql = "INSERT INTO student (enroll, name, contact) VALUES ('$enroll', '$name', '$contact')";
        
        if ($conn->query($sql) === TRUE) {       
            echo "Data submitted successfully!";
            header("Location: result.php");
            exit;
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "⚠ Please fill out all fields.";
    }
}

$conn->close();
?>

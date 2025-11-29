<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registrationdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT enroll, name, contact FROM student ORDER BY enroll ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
        button {border: 2px solid black;
            border-radius: 10px; 
            height: 40px; width: 80px; 
            background-color: blue; 
            color: white; 
            margin-left: 48%;
            margin-top: 20px;
            text-decoration: none;}
    </style>
</head>
<body>
    <h1>Student Data</h1>
    <table>
        <tr>
            <th>Enrollment</th>
            <th>Student Name</th>
            <th>Contact</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['enroll']) . "</td>";
                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['contact']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='2'>No records found</td></tr>";
        }
        $conn->close();
        ?>
    </table>
    <button onclick="window.location.href = 'index.html'">Home</button>
</body>
</html>
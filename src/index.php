<?php

$host = "db-server";
$user = "app_user";        // ต้องตรงกับ MARIADB_USER
$password = "mysecret123"; // ต้องตรงกับ .db_user_pass.txt
$database = "studentdb";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM students");

echo "<h1>Student Registration List</h1>";
echo "<table border='1' cellpadding='8'>";
echo "<tr>
        <th>ID</th>
        <th>Student ID</th>
        <th>Full Name</th>
        <th>Username</th>
        <th>Email</th>
        <th>Status</th>
        <th>Submitted At</th>
      </tr>";

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['student_id']}</td>
                <td>{$row['full_name']}</td>
                <td>{$row['username']}</td>
                <td>{$row['email']}</td>
                <td>{$row['status']}</td>
                <td>{$row['submitted_at']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='7'>No data found</td></tr>";
}

echo "</table>";

$conn->close();
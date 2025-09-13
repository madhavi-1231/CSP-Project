<?php
// 1. Connect to MySQL
$servername = "localhost";   // change if needed
$username = "root";          // default XAMPP user
$password = "";              // default XAMPP password
$dbname = "student-portal";      // your database

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// 2. Collect form data
$taskName = $_POST['taskName'];
$studentName = $_POST['studentName'];
$studentEmail = $_POST['studentEmail'];
$skills = $_POST['skills'];

// 3. Handle CV file (optional)
$cvPath = NULL;
if (isset($_FILES['cv']) && $_FILES['cv']['error'] === 0) {
    $cvPath = "uploads/" . basename($_FILES['cv']['name']);
    move_uploaded_file($_FILES['cv']['tmp_name'], $cvPath);
}

// 4. Insert into database table
$sql = "INSERT INTO applications (taskName, studentName, studentEmail, skills, cv)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $taskName, $studentName, $studentEmail, $skills, $cvPath);

if ($stmt->execute()) {
    // echo "<h2>✅ Application Submitted Successfully</h2>";
    // echo "<a href='internship.html'>Back to Internships</a>";
     echo "<script>
        alert('✅ Application Submitted Successfully');
        window.location.href = 'internship.html';
      </script>";

} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

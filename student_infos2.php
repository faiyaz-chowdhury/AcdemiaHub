<?php
session_start();

// Database connection
$hostName = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "Educational_Management_System";
$conn = new mysqli($hostName, $dbUser, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to fetch student data by email
function getStudentDataByEmail($email, $conn) {
    $stmt = $conn->prepare("SELECT * FROM Student WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Handle login request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = $_POST['email'];
    //$password = $_POST['password']; // Assuming password is being handled

    // Example: validate login credentials (validation logic not shown)
    // If login is successful, store the email in the session
    session_unset(); // Clear any old session data
    session_destroy(); // Destroy old session
    session_start(); // Start new session
    $_SESSION['S_ID'] = $email;

    // Redirect to display student information
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle logout request
if (isset($_GET['logout'])) {
    session_unset(); // Unset all session variables
    session_destroy(); // Destroy the session
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch student data if the user is logged in
$studentData = null;
if (isset($_SESSION['S_ID'])) {
    $studentData = getStudentDataByEmail($_SESSION['S_ID'], $conn);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information</title>
    <link rel="stylesheet" href="info_style.css">
</head>
<body>
    <div class="container">
        <h1>Student Information</h1>

        <!-- If user is not logged in, show login form -->
        <?php if (!isset($_SESSION['S_ID'])): ?>
            <form method="POST" action="">
                <label for="email">Enter Email:</label>
                <input type="email" name="email" id="email" required>
                <label for="password">Enter Password:</label>
                <input type="password" name="password" id="password" required>
                <button type="submit" name="login">Login</button>
            </form>
        <?php else: ?>

            <!-- If student data is available, display it -->
            <?php if ($studentData): ?>
                <table border="1">
                    <tr>
                        <th>S_ID</th>
                        <th>Major</th>
                        <th>Email</th>
                        <th>Phone_no</th>
                        <th>Address</th>
                        <th>First_Name</th>
                        <th>Last_Name</th>
                        <th>Date_of_birth</th>
                    </tr>
                    <tr>
                        <td><?= htmlspecialchars($studentData['S_ID']) ?></td>
                        <td><?= htmlspecialchars($studentData['Major']) ?></td>
                        <td><?= htmlspecialchars($studentData['Email']) ?></td>
                        <td><?= htmlspecialchars($studentData['Phone_no']) ?></td>
                        <td><?= htmlspecialchars($studentData['Address']) ?></td>
                        <td><?= htmlspecialchars($studentData['First_Name']) ?></td>
                        <td><?= htmlspecialchars($studentData['Last_Name']) ?></td>
                        <td><?= htmlspecialchars($studentData['Date_of_birth']) ?></td>
                    </tr>
                </table>
                <!-- Logout link -->
                <a href="?logout=true">Logout</a>
            <?php else: ?>
                <p>No information found for email: <?= htmlspecialchars($_SESSION['S_ID']) ?>.</p>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</body>
</html>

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

// Function to fetch faculty data by email
function getFacultyDataByEmail($email, $conn) {
    $stmt = $conn->prepare("SELECT * FROM Faculty WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = $_POST['email'];

    session_unset(); // Clear any old session data
    session_destroy(); // Destroy old session
    session_start(); // Start new session
    $_SESSION['F_ID'] = $email;

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (isset($_GET['logout'])) {
    session_unset(); // Unset all session variables
    session_destroy(); // Destroy the session
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$facultyData = null;
if (isset($_SESSION['F_ID'])) {
    $facultyData = getFacultyDataByEmail($_SESSION['F_ID'], $conn); // Correct variable name
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Information</title>
    <link rel="stylesheet" href="info_style.css">
</head>
<body>
    <div class="container">
        <h1>Faculty Information</h1>

        <!-- If user is not logged in, show login form -->
        <?php if (!isset($_SESSION['F_ID'])): ?>
            <form method="POST" action="">
                <label for="email">Enter Email:</label>
                <input type="email" name="email" id="email" required>
                <label for="password">Enter Password:</label>
                <input type="password" name="password" id="password" required>
                <button type="submit" name="login">Login</button>
            </form>
        <?php else: ?>

            <!-- If faculty data is available, display it -->
            <?php if ($facultyData): ?>
                <table border="1">
                    <tr>
                        <th>F_ID</th>
                        <th>Email</th>
                        <th>Phone_no</th>
                        <th>Address</th>
                        <th>First_Name</th>
                        <th>Last_Name</th>
                        <th>Department</th>
                        <th>Date_of_birth</th>
                    </tr>
                    <tr>
                        <td><?= htmlspecialchars($facultyData['F_ID']) ?></td>
                        <td><?= htmlspecialchars($facultyData['Email']) ?></td>
                        <td><?= htmlspecialchars($facultyData['Phone_no']) ?></td>
                        <td><?= htmlspecialchars($facultyData['Address']) ?></td>
                        <td><?= htmlspecialchars($facultyData['First_Name']) ?></td>
                        <td><?= htmlspecialchars($facultyData['Last_Name']) ?></td>
                        <td><?= htmlspecialchars($facultyData['Department']) ?></td>
                        <td><?= htmlspecialchars($facultyData['Date_of_birth']) ?></td>
                    </tr>
                </table>
                <!-- Logout link -->
                <a href="?logout=true">Logout</a>
            <?php else: ?>
                <p>No information found for email: <?= htmlspecialchars($_SESSION['F_ID']) ?>.</p>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</body>
</html>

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
function getAdminDataByEmail($email, $conn) {
    $stmt = $conn->prepare("SELECT * FROM Admin WHERE Email = ?");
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
    $_SESSION['Id'] = $email;

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
if (isset($_GET['logout'])) {
    session_unset(); // Unset all session variables
    session_destroy(); // Destroy the session
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
$adminData = null;
if (isset($_SESSION['Id'])) {
    $adminData = getAdminDataByEmail($_SESSION['Id'], $conn); // Correct variable name
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Information</title>
    <link rel="stylesheet" href="info_style.css">
</head>
<body>
    <div class="container">
        <h1>Admin Information</h1>

        <?php if (!isset($_SESSION['Id'])): ?>
            <form method="POST" action="">
                <label for="email">Enter Email:</label>
                <input type="email" name="email" id="email" required>
                <label for="password">Enter Password:</label>
                <input type="password" name="password" id="password" required>
                <button type="submit" name="login">Login</button>
            </form>
        <?php else: ?>
            <?php if ($adminData): ?>
                <table border="1">
                    <tr>
                        <th>Id</th>
                        <th>Email</th>
                        <th>Phone_no</th>
                        <th>Address</th>
                        <th>First_Name</th>
                        <th>Last_Name</th>
                        <th>Position</th>
                        <th>Date_of_birth</th>
                    </tr>
                    <tr>
                        <td><?= htmlspecialchars($adminData['Id']) ?></td>
                        <td><?= htmlspecialchars($adminData['Email']) ?></td>
                        <td><?= htmlspecialchars($adminData['Phone_no']) ?></td>
                        <td><?= htmlspecialchars($adminData['Address']) ?></td>
                        <td><?= htmlspecialchars($adminData['First_Name']) ?></td>
                        <td><?= htmlspecialchars($adminData['Last_Name']) ?></td>
                        <td><?= htmlspecialchars($adminData['Position']) ?></td>
                        <td><?= htmlspecialchars($adminData['Date_of_birth']) ?></td>
                    </tr>
                </table>
                <!-- Logout link -->
                <a href="?logout=true">Logout</a>
            <?php else: ?>
                <p>No information found for email: <?= htmlspecialchars($_SESSION['A_ID']) ?>.</p>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</body>
</html>

            

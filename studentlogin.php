

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php
        
        if (isset($_POST["login"])) {
           $Email = $_POST["Email"];
           $Password = $_POST["Password"];
            require_once "database.php";
            $sql = "SELECT * FROM Student WHERE Email = '$Email'";
            $result = mysqli_query($conn, $sql);
            $user = mysqli_fetch_array($result, MYSQLI_ASSOC);
            if ($user) {
                if ($user["Verification"] == "Approved") {
                    if (password_verify($Password, $user["Password"])) {
                        $_SESSION["user"] = "yes";
                        header("Location: studenthome.php");
                        die();
                    } else {
                        echo "<div class='alert alert-danger'>Password does not match</div>";
                    }
                } else {
                    if ($user["Verification"] == "Pending") {
                        echo "<div class='alert alert-info'>Your registration request is pending.</div>";
                    } elseif ($user["Verification"] == "Rejected") {
                        echo "<div class='alert alert-danger'>Your registration request has been rejected.</div>";
                    }
                }
            } else {
                echo "<div class='alert alert-danger'>Email does not match</div>";
            }
        }
        ?>
     
      <form action="studentlogin.php" method="post">
        <h1 id="heading">Student Login Form</h1>
        <div class="form-group">
            <input type="email" placeholder="Enter Email:" name="Email" class="form-control">
        </div>
        <div class="form-group">
            <input type="password" placeholder="Enter Password:" name="Password" class="form-control">
        </div>
        <div class="form-btn">
            <input type="submit" value="Student Login" name="login" class="btn btn-primary">
        </div>
      </form>
     <div><p>Not registered yet <a href="registration.php">Register Here</a></p></div>
    </div>
</body>
</html>
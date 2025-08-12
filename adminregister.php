
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css"
        integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="styleadmin.css">
</head>

<body>
    <div class="container">
        <?php
        if (isset($_POST["submit"])) {
           $Email = $_POST["Email"];
           $Phone_no = $_POST["Phone_no"];
           $First_Name = $_POST["First_Name"];
           $Last_Name = $_POST["Last_Name"];
           $Address= $_POST["Address"];
           $Position = $_POST["Position"];
           $Date_of_birth = $_POST["Date_of_birth"];
           $Password = $_POST["Password"];
           $passwordRepeat = $_POST["repeat_password"];
           
           $passwordHash = password_hash($Password, PASSWORD_DEFAULT);

           $errors = array();
           
        if (empty($Email) OR empty($Phone_no) OR empty($First_Name) OR empty($Last_Name) OR empty($Position) OR empty($Date_of_birth) OR empty($Password ) OR empty($passwordRepeat)) {
        array_push($errors,"All fields are required");
         }  
        if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        array_push($errors, "Email is not valid");
        }
        if (strlen($Password)<8) {
        array_push($errors,"Password must be at least 8 characters long");
        }
        if ($Password!==$passwordRepeat) {
        array_push($errors,"Password does not match");
        }
        require_once "database.php";
        $sql = "SELECT * FROM Admin WHERE Email = '$Email'";
        $result = mysqli_query($conn, $sql);
        $rowCount = mysqli_num_rows($result);
        if ($rowCount>0) {
        array_push($errors,"Email already exists!");
        }
           if (count($errors)>0) {
            foreach ($errors as  $error) {
                echo "<div class='alert alert-danger'>$error</div>";
            }
           }else{
            
            $sql = "INSERT INTO Admin (Email, Phone_no, Address, First_Name, Last_Name, Position, Date_of_birth, Password, Verification) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, 'Pending' )";
            $stmt = mysqli_stmt_init($conn);
            $prepareStmt = mysqli_stmt_prepare($stmt,$sql);
            if ($prepareStmt) {
                mysqli_stmt_bind_param($stmt,"ssssssss", $Email, $Phone_no, $Address, $First_Name, $Last_Name, $Position, $Date_of_birth, $passwordHash);
                mysqli_stmt_execute($stmt);
                echo "<div class='alert alert-success'>You are registered successfully.</div>";
            }else{
                die("Something went wrong");
            }
           }
          

        }
        ?>
        <form action="adminregister.php" method="post">
            <h1 id="heading">Admin Registration</h1>
            <div class="form-group">
                <input type="email" class="form-control" name="Email" placeholder="Email:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="Phone_no" placeholder="Phone Number:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="Address" placeholder="Address:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="First_Name" placeholder="First Name:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="Last_Name" placeholder="Last Name:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="Position" placeholder="Position:">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="Date_of_birth" placeholder="Date of birth:  (DD-MM-YYYY)">
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="Password" placeholder="Password:">
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="repeat_password" placeholder="Repeat Password:">
            </div>
            <div class="form-btn">
                <input type="submit" class="btn btn-primary" value="Register" name="submit">
            </div>
        </form>
        <div>
            <div>
                <p>Already Registered <a href="mainlogin.php">Login Here</a></p>
            </div>
        </div>
    </div>
</body>

</html>
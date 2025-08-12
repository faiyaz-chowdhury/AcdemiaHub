
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css"
        integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Registration</h1>
        <div>
            <p> <a href="adminregister.php"><div class="form-btn">
                <input type="submit" class="btn btn-primary" value="Admin" name="submit">
            </div></a></p>
        </div>
        <div>
            <p> <a href="facultyregister.php"><div class="form-btn">
                <input type="submit" class="btn btn-primary" value="Faculty" name="submit">
        </div></a></p>
        </div>
        <div>
            <p> <a href="studentregister.php"><div class="form-btn">
                <input type="submit" class="btn btn-primary" value="Student" name="submit">
            </div></a></p>
        </div>
        <div>
                <p>Already Registered <a href="mainlogin.php">Login Here</a></p>
        </div>
        </div>
    </div>
</body>
</html>
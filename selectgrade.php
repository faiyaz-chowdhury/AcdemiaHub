<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advising</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container my-5">
        <h2>Grading</h2>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course</th>
                    <th>Section</th>
                    <th>Grade</th> 
                </tr>
            </thead> 
            <tbody>
                <?php
                $servername = "localhost";
                $username = "root";
                $password = "";
                $database = "Educational_Management_Sytem";

                // Database connection
                $connection = new mysqli($servername, $username, $password, $database);
                if ($connection->connect_error) {
                    die("Connection failed: " . $connection->connect_error);
                }

                // Get the faculty_id from the URL (passed via link)
                $faculty_id = isset($_GET['faculty_id']) ? $_GET['faculty_id'] : '';

                // Check if faculty_id is present
                if (!empty($faculty_id)) {
                    $faculty_id = $_SESSION["faculty_id"];
                    // Query to select rows from student_grade that match the faculty_id in facultysectionset
                    $sql = "
                        SELECT sg.id, sg.course, sg.section, sg.grade 
                        FROM student_grade sg
                        INNER JOIN facultysectionset fs 
                        ON sg.course = fs.course AND sg.section = fs.section
                        WHERE fs.faculty_id = '$faculty_id'
                    ";

                    $result = $connection->query($sql);
                    if (!$result) {
                        die("Invalid query: " . $connection->error);
                    }

                    // Fetch and display each row that matches the faculty_id
                    while ($row = $result->fetch_assoc()) {
                        echo "
                        <tr>
                            <td>{$row['id']}</td>
                            <td>{$row['course']}</td>
                            <td>{$row['section']}</td>
                            <td>{$row['grade']}</td>
                            <td>
                                <a class='btn btn-primary btn-sm' href='addgrade.php?id={$row['id']}'>Grade</a>
                            </td>
                        </tr>
                        ";
                    }
                } else {
                    echo "<tr><td colspan='4'>No faculty ID provided or no matching records found.</td></tr>";
                }

                $connection->close();
                ?>
            </tbody>  
        </table>  
    </div>
</body>
</html>

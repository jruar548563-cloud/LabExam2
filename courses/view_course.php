<?php
include '../database.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Courses</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #007BFF, #ffffff);
            padding: 40px;
        }
        h2 {
            color: #003366;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f0f8ff;
        }
        a.button {
            padding: 6px 12px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a.button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<h2>Course List</h2>
<a class="button" href="courses/add_course.php">Add New Course</a>
<table>
    <tr><th>Course Name</th><th>Actions</th></tr>
    <?php
    $stmt = $conn->query("SELECT * FROM courses");
    foreach ($stmt as $row) {
        echo "<tr>
                <td>{$row['course_name']}</td>
                <td>
                    <a class='button' href='edit_course.php?id={$row['course_id']}'>Edit</a>
                    <a class='button' href='delete_course.php?id={$row['course_id']}'>Delete</a>
                </td>
              </tr>";
    }
    ?>
</table>

</body>
</html>

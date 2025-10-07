<?php
include 'database.php';

$sql = "SELECT students.*, courses.course_name FROM students 
        LEFT JOIN courses ON students.course_id = courses.course_id";
$students = $conn->query($sql);

echo "<table border='1'>";
echo "<tr><th>Name</th><th>Email</th><th>Course</th><th>Actions</th></tr>";
foreach ($students as $student) {
    echo "<tr>
            <td>{$student['full_name']}</td>
            <td>{$student['email']}</td>
            <td>{$student['course_name']}</td>
            <td>
                <a href='edit_student.php?id={$student['student_id']}'>Edit</a> |
                <a href='delete_student.php?id={$student['student_id']}'>Delete</a>
            </td>
          </tr>";
}
echo "</table>";
?>

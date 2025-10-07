<?php
include 'database.php';
$pageTitle = "Dashboard";
include 'design.php';
?>

<?php
if (isset($_GET['added_student'])) {
    echo "<p class='success'>Student added successfully.</p>";
}
if (isset($_GET['edited_student'])) {
    echo "<p class='success'>Student updated successfully.</p>";
}
if (isset($_GET['deleted_student'])) {
    echo "<p class='success'>Student deleted successfully.</p>";
}
if (isset($_GET['added_course'])) {
    echo "<p class='success'>Course added successfully.</p>";
}
if (isset($_GET['edited_course'])) {
    echo "<p class='success'>Course updated successfully.</p>";
}
if (isset($_GET['deleted_course'])) {
    echo "<p class='success'>Course deleted successfully.</p>";
}
?>

<h1>TechSkills Institute</h1>

<h2>Students</h2>
<a class="button" href="students/add_students.php">Add Student</a>
<table>
    <tr><th>Name</th><th>Email</th><th>Course</th><th>Actions</th></tr>
    <?php
    $stmt = $conn->query("SELECT students.*, courses.course_name FROM students LEFT JOIN courses ON students.course_id = courses.course_id");
    foreach ($stmt as $row) {
        echo "<tr>
                <td>{$row['full_name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['course_name']}</td>
                <td>
                    <div class='action-buttons'>
                        <a class='edit-btn' href='students/edit_students.php?id={$row['student_id']}'>Edit</a>
                        <a class='delete-btn' href='students/delete_students.php?id={$row['student_id']}'>Delete</a>
                    </div>
                </td>
              </tr>";
    }
    ?>
</table>

<h2>Courses</h2>
<a class="button" href="courses/add_course.php">Add Course</a>
<table>
    <tr><th>Course Name</th><th>Actions</th></tr>
    <?php
    $stmt = $conn->query("SELECT * FROM courses");
    foreach ($stmt as $row) {
        echo "<tr>
                <td>{$row['course_name']}</td>
                <td>
                    <div class='action-buttons'>
                        <a class='edit-btn' href='courses/edit_course.php?id={$row['course_id']}'>Edit</a>
                        <a class='delete-btn' href='courses/delete_course.php?id={$row['course_id']}'>Delete</a>
                    </div>
                </td>
              </tr>";
    }
    ?>
</table>

</div>
</body>
</html>

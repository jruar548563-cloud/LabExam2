<?php
include '../database.php';
$pageTitle = "Add Course";
include '../design.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_name = $_POST['course_name'];

    if (empty($course_name)) {
        $error = "Course name is required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO courses (course_name) VALUES (?)");
        $stmt->execute([$course_name]);
       header("Location: ../index.php?added_course=1");


        exit;
    }
}
?>

<h2>Add Course</h2>
<?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
<form method="post">
    <label>Course Name:</label>
    <input type="text" name="course_name">

    <button class="submit-btn" type="submit">Add Course</button>
</form>



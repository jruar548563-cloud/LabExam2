<?php
include '../database.php';
$pageTitle = "Add Student";


include '../design.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $course_id = $_POST['course_id'] ?? '';

    if (empty($name) || empty($email)) {
        $error = "Name and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (full_name, email, course_id) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $course_id]);
        header("Location: ../index.php?added_student=1");

        exit;
    }
}
?>

<h2>Add Student</h2>
<?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
<form method="post">
    <label>Name:</label>
    <input type="text" name="full_name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Course:</label>
    <select name="course_id" required>
        <option value="">-- Select a course --</option>
        <?php
        $courses = $conn->query("SELECT * FROM courses");
        foreach ($courses as $course) {
            echo "<option value='{$course['course_id']}'>{$course['course_name']}</option>";
        }
        ?>
    </select>

    <button class="submit-btn" type="submit">Add Student</button>
</form>


</div>
</body>
</html>

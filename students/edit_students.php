<?php
include '../database.php';
$pageTitle = "Edit Student";
include '../design.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<p class='error'>No student ID provided.</p>";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    echo "<p class='error'>Student not found.</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $course_id = $_POST['course_id'] ?? '';

    if (empty($name) || empty($email)) {
        $error = "Name and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        $stmt = $conn->prepare("UPDATE students SET full_name = ?, email = ?, course_id = ? WHERE student_id = ?");
        $stmt->execute([$name, $email, $course_id, $id]);
        header("Location: ../index.php?edited_student=1");
        exit;
    }
}
?>

<h2>Edit Student</h2>
<?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
<form method="post">
    <label>Name:</label>
    <input type="text" name="full_name" value="<?= htmlspecialchars($student['full_name']) ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>

    <label>Course:</label>
    <select name="course_id" required>
        <?php
        $courses = $conn->query("SELECT * FROM courses");
        foreach ($courses as $course) {
            $selected = $course['course_id'] == $student['course_id'] ? 'selected' : '';
            echo "<option value='{$course['course_id']}' $selected>{$course['course_name']}</option>";
        }
        ?>
    </select>

    <button class="submit-btn" type="submit">Update Student</button>
</form>

</div>
</body>
</html>

<?php
include '../database.php';
$pageTitle = "Edit Course";
include '../design.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<p class='error'>No course ID provided.</p>";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM courses WHERE course_id = ?");
$stmt->execute([$id]);
$course = $stmt->fetch();

if (!$course) {
    echo "<p class='error'>Course not found.</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['course_name'] ?? '';

    if (empty($name)) {
        $error = "Course name is required.";
    } else {
        $stmt = $conn->prepare("UPDATE courses SET course_name = ? WHERE course_id = ?");
        $stmt->execute([$name, $id]);
        header("Location: ../index.php?edited_course=1");
        exit;
    }
}
?>

<h2>Edit Course</h2>
<?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
<form method="post">
    <label>Course Name:</label>
    <input type="text" name="course_name" value="<?= htmlspecialchars($course['course_name']) ?>" required>
    <button class="submit-btn" type="submit">Update Course</button>
</form>

</div>
</body>
</html>

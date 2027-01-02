<?php

require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// Validate course ID
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Fetch course details
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, MainImage FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    exit('Course not found.');
}

$error = '';

// Handle course deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        removeCourseImage($record['MainImage']);

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted.';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Course | StudySpace</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

 
    <!-- Header -->
    <header class="header">

        <a class="logo logo-link" href="index.php">

            <div class="logo-icon">S</div>

            <div>
                <h1>StudySpace</h1>
                <p>Learn. Explore. Grow.</p>
            </div>

        </a>

        <nav class="navbar">

    <a href="index.php">Home</a>
    <a href="index.php#courses">Courses</a>
    <a href="logout.php">Logout</a>

</nav>

    </header>


    <!-- Main Content -->
    <main class="form-container">

        <span class="tag">STUDYSPACE COURSES</span>
        <h2>Delete Course</h2>

        <?php if ($error !== ''): ?>
            <p class="errors"><?= h($error) ?></p>
        <?php endif; ?>

        <p>
            Are you sure you want to delete
            <strong><?= h($record['CourseName']) ?></strong>?
        </p>

        <p class="warning-text">
            This action cannot be undone.
        </p>

        <form method="post">
            <div class="form-actions">
                <button class="danger-btn" type="submit">Yes, Delete</button>
                <a class="cancel-link" href="index.php">Cancel</a>
            </div>
        </form>

    </main>

    <!-- Footer -->
    <footer class="footer">
        <p class="copyright">© <?= date('Y') ?> StudySpace.</p>
    </footer>

</body>
</html>
<?php

require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$title = '';
$description = '';
$level = '';
$duration = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $duration = trim($_POST['duration'] ?? '');

    // Validate course name
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Course name is required and must be 150 characters or fewer.';
    }

    // Validate description
    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    // Validate course level
    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Please select a valid course level.';
    }

    // Validate duration
    $validDuration = filter_var($duration, FILTER_VALIDATE_INT);

    if ($validDuration === false || $validDuration < 1) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    // Save course image
    $imageFile = null;

    if (!$errors) {
        $imageFile = saveCourseImage($errors);
    }

    // Insert course into database
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO Course
                (CourseName, Description, Level, DurationWeeks, MainImage)
                VALUES
                (:title, :description, :level, :duration, :image)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'duration' => $validDuration,
                'image' => $imageFile
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            removeCourseImage($imageFile);

            error_log($e->getMessage());

            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Add Course | StudySpace</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- Website Header -->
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


    <!-- Add Course Form -->
    <main class="form-container">

        <span class="tag">STUDYSPACE COURSES</span>

        <h2>Add New Course</h2>

        <?php if ($errors): ?>

            <ul class="errors">

                <?php foreach ($errors as $error): ?>

                    <li><?= h($error) ?></li>

                <?php endforeach; ?>

            </ul>

        <?php endif; ?>


        <form method="post" enctype="multipart/form-data">

            <label for="title">Course Name</label>

            <input
                id="title"
                name="title"
                maxlength="150"
                value="<?= h($title) ?>"
                required
            >


            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
                required
            ><?= h($description) ?></textarea>


            <label for="level">Course Level</label>

            <select id="level" name="level" required>

                <option value="">Select Level</option>

                <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $v): ?>

                    <option
                        value="<?= h($v) ?>"
                        <?= $level === $v ? 'selected' : '' ?>
                    >
                        <?= h($v) ?>
                    </option>

                <?php endforeach; ?>

            </select>


            <label for="duration">Duration (Weeks)</label>

            <input
                type="number"
                id="duration"
                name="duration"
                min="1"
                value="<?= h($duration) ?>"
                required
            >


            <label for="file">
                Image (JPG, PNG or WEBP, maximum 2 MB)
            </label>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >


            <div class="form-actions">

                <button class="primary-btn" type="submit">
                    Add Course
                </button>

                <a class="cancel-link" href="index.php">
                    Cancel
                </a>

            </div>

        </form>

    </main>


    <!-- Website Footer -->
    <footer class="footer">

        <p class="copyright">
            © <?= date('Y') ?> StudySpace.
        </p>

    </footer>

</body>
</html>

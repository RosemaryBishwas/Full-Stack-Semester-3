<?php

require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM Course WHERE CourseID=:id');
$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    exit('Course not found.');
}


$title = $record['CourseName'];
$description = $record['Description'] ?? '';
$level = $record['Level'];
$duration = (string)$record['DurationWeeks'];

$errors = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $duration = trim($_POST['duration'] ?? '');


    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Course name is required and must be 150 characters or fewer.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Please select a valid course level.';
    }


    $validDuration = filter_var($duration, FILTER_VALIDATE_INT);

    if ($validDuration === false || $validDuration < 1) {
        $errors[] = 'Duration must be a positive whole number.';
    }


    $newImage = null;

    if (!$errors) {
        $newImage = saveCourseImage($errors);
    }


    if (!$errors) {

        try {

            $update = $pdo->prepare(
                'UPDATE Course SET CourseName=:title, Description=:description, Level=:level, DurationWeeks=:duration, MainImage=COALESCE(:image,MainImage) WHERE CourseID=:id'
            );

            $update->execute([
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'duration' => $validDuration,
                'image' => $newImage,
                'id' => $id
            ]);


            if ($newImage !== null && !empty($record['MainImage'])) {
                removeCourseImage($record['MainImage']);
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            removeCourseImage($newImage);

            error_log($e->getMessage());

            $errors[] = 'The course could not be updated. Please try again.';
        }
    }
}


$currentImage = !empty($record['MainImage'])
    ? 'uploads/' . rawurlencode($record['MainImage'])
    : ($record['ImageURL'] ?? '');

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Course | StudySpace</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- HEADER -->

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


    <!-- EDIT COURSE FORM -->

    <main class="form-container">

        <span class="tag">STUDYSPACE COURSES</span>

        <h2>Edit Course</h2>


        <?php if ($currentImage !== ''): ?>

            <p class="current-image-label">Current image</p>

            <img
                class="current-image"
                src="<?=h($currentImage)?>"
                alt="<?=h($record['ImageAlt'] ?: $record['CourseName'])?>"
            >

        <?php endif; ?>


        <!-- ERROR MESSAGES -->

        <?php if ($errors): ?>

            <ul class="errors">

                <?php foreach ($errors as $error): ?>

                    <li><?=h($error)?></li>

                <?php endforeach; ?>

            </ul>

        <?php endif; ?>


        <!-- FORM FIELDS -->

        <form method="post" enctype="multipart/form-data">

            <label for="title">Course Name</label>

            <input
                id="title"
                name="title"
                maxlength="150"
                value="<?=h($title)?>"
                required
            >


            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
                required
            ><?=h($description)?></textarea>


            <label for="level">Course Level</label>

            <select id="level" name="level" required>

                <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $v): ?>

                    <option
                        value="<?=h($v)?>"
                        <?=$level === $v ? 'selected' : ''?>
                    >
                        <?=h($v)?>
                    </option>

                <?php endforeach; ?>

            </select>


            <label for="duration">Duration (Weeks)</label>

            <input
                type="number"
                id="duration"
                name="duration"
                min="1"
                value="<?=h($duration)?>"
                required
            >


            <label for="file">
                Change Image (JPG, PNG or WEBP, maximum 2 MB)
            </label>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >


            <div class="form-actions">

                <button class="primary-btn" type="submit">
                    Save Changes
                </button>

                <a class="cancel-link" href="index.php">Cancel</a>

            </div>

        </form>

    </main>


    <!-- FOOTER -->

    <footer class="footer">

        <p class="copyright">
            © <?=date('Y')?> StudySpace.
        </p>

    </footer>

</body>

</html>
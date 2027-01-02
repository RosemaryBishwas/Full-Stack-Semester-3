<?php

require 'session_config.php';
require 'connect.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } elseif (mb_strlen($username) > 50) {

        $error = 'Username must be 50 characters or fewer.';

    } else {

        // Check whether username already exists
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            // Hash the password before saving
            $hash = password_hash($password, PASSWORD_DEFAULT);

            try {

                $stmt = $pdo->prepare(
                    'INSERT INTO users (username, password) VALUES (?, ?)'
                );

                $stmt->execute([$username, $hash]);

                header('Location: login.php');
                exit;

            } catch (PDOException $e) {

                error_log($e->getMessage());
                $error = 'Registration failed. Please try again.';

            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Register | StudySpace</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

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
        <a href="login.php">Login</a>
    </nav>

</header>

<main class="form-container">

    <span class="tag">STUDYSPACE ACCOUNT</span>

    <h2>Create an Account</h2>

    <?php if ($error): ?>

        <ul class="errors">
            <li><?= htmlspecialchars($error) ?></li>
        </ul>

    <?php endif; ?>

    <form method="post">

        <label for="username">Username</label>

        <input
            type="text"
            id="username"
            name="username"
            maxlength="50"
            value="<?= htmlspecialchars($username) ?>"
            placeholder="Enter your username"
            required
        >

        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            required
        >

        <div class="form-actions">

            <button class="primary-btn" type="submit">
                Register
            </button>

            <a class="cancel-link" href="login.php">
                Already have an account? Login
            </a>

        </div>

    </form>

</main>

<footer class="footer">

    <p class="copyright">
        © <?= date('Y') ?> StudySpace.
    </p>

</footer>

</body>
</html>

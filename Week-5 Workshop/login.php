<?php

require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';
$username = '';

// Redirect users who are already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Process login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = 'Please enter your username and password.';

    } else {

        // Find the user in the database
        $stmt = $pdo->prepare(
            'SELECT id, username, password
             FROM users
             WHERE username = :username'
        );

        $stmt->execute([
            'username' => $username
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify the entered password
        if ($user && password_verify($password, $user['password'])) {

            // Create a new session ID
            session_regenerate_id(true);

            // Store user information in the session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            // Redirect to homepage
            header('Location: index.php');
            exit;

        } else {

            $error = 'Incorrect username or password.';

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | StudySpace</title>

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
        </nav>

    </header>


    <!-- Login Form -->
    <main class="form-container">

        <span class="tag">STUDYSPACE ACCOUNT</span>

        <h2>Welcome Back</h2>

        <p>Log in to continue your learning journey.</p>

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

                <button type="submit" class="primary-btn">
                    Login
                </button>

                <a class="cancel-link" href="register.php">
                    Create an account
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

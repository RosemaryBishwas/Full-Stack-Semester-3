<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));

$perPage = 10;

$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];

if ($filter !== '' && !in_array($filter, $allowedLevels, true)) {
    $filter = '';
}

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare('SELECT COUNT(*) FROM Course' . $whereSql);
$count->execute($params);

$totalRecords = (int)$count->fetchColumn();

$totalPages = max(1, (int)ceil($totalRecords / $perPage));
$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

$sql = 'SELECT CourseID, CourseName, Description, Level, DurationWeeks, ImageURL, ImageAlt, MainImage FROM Course' . $whereSql . ' ORDER BY CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$courses = $stmt->fetchAll();

$totalWeeks = (int)$pdo->query('SELECT COALESCE(SUM(DurationWeeks),0) FROM Course')->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudySpace | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->

    <header class="header" id="home">

        <div class="logo">
            <div class="logo-icon">S</div>

            <div>
                <h1>StudySpace</h1>
                <p>Learn. Explore. Grow.</p>
            </div>
        </div>

        <nav class="navbar">
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
            <a href="add.php">Add Course</a>
        </nav>

        <a href="#courses" class="header-btn">Start Learning</a>

    </header>


    <main>

        <!-- HERO SECTION -->

        <section class="hero">

            <div class="hero-text">

                <span class="tag">YOUR LEARNING JOURNEY</span>

                <h2>
                    Learn something<br>
                    new <span>every day.</span>
                </h2>

                <p>
                    Explore helpful learning resources, discover new skills, and make your learning journey easier with StudySpace.
                </p>

                <a href="#courses" class="primary-btn">Explore Courses →</a>

            </div>

            <div class="hero-image">

                <img
                    src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&amp;fit=crop&amp;w=1000&amp;q=80"
                    alt="Students studying together"
                >

            </div>

        </section>


        <!-- COURSES SECTION -->

        <section class="section" id="courses">

            <div class="section-heading">

                <span class="tag">LEARN &amp; IMPROVE</span>

                <h2>Explore Learning Categories</h2>

                <p>Choose a subject and start building your knowledge.</p>

            </div>


            <!-- SEARCH AND FILTER -->

            <form method="get" action="index.php" class="search-form">

                <input
                    type="search"
                    name="q"
                    placeholder="Search courses..."
                    value="<?=h($search)?>"
                    aria-label="Search courses"
                >

                <select name="filter" aria-label="Filter by course level">

                    <option value="">All Levels</option>

                    <?php foreach ($allowedLevels as $level): ?>

                        <option
                            value="<?=h($level)?>"
                            <?=$filter === $level ? 'selected' : ''?>
                        >
                            <?=h($level)?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <button type="submit" class="primary-btn">Search</button>

                <a href="index.php" class="reset-link">Reset</a>

            </form>


            <p class="results-count">
                Showing <?=count($courses)?> of <?=$totalRecords?> course(s)
            </p>


            <?php if (!$courses): ?>

                <p class="empty-message">No records found.</p>

            <?php endif; ?>


            <!-- COURSE CARDS -->

            <div class="course-grid">

                <?php foreach ($courses as $course): ?>

                    <?php

                    $image = !empty($course['MainImage'])
                        ? 'uploads/' . rawurlencode($course['MainImage'])
                        : ($course['ImageURL'] ?? '');

                    $alt = $course['ImageAlt'] ?: $course['CourseName'];

                    ?>

                    <article class="course-card">

                        <?php if ($image !== ''): ?>

                            <img
                                src="<?=h($image)?>"
                                alt="<?=h($alt)?>"
                            >

                        <?php else: ?>

                            <div class="image-placeholder">StudySpace</div>

                        <?php endif; ?>


                        <div class="card-content">

                            <span class="course-label">
                                <?=h($course['Level'])?>
                            </span>

                            <h3><?=h($course['CourseName'])?></h3>

                            <p><?=h($course['Description'])?></p>

                            <p class="duration">
                                Duration: <?=formatDuration((int)$course['DurationWeeks'])?>
                            </p>

                            <div class="card-actions">

                                <a href="edit.php?id=<?=(int)$course['CourseID']?>">Edit</a>

                                <a href="delete.php?id=<?=(int)$course['CourseID']?>">Delete</a>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>


            <!-- PAGINATION -->

            <?php if ($totalPages > 1): ?>

                <nav class="pagination" aria-label="Course pages">

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                        <?php

                        $linkParams = ['page' => $i];

                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }

                        if ($filter !== '') {
                            $linkParams['filter'] = $filter;
                        }

                        $url = 'index.php?' . http_build_query($linkParams);

                        ?>

                        <a
                            href="<?=h($url)?>"
                            class="<?=$page === $i ? 'active' : ''?>"
                            <?=$page === $i ? 'aria-current="page"' : ''?>
                        >
                            <?=$i?>
                        </a>

                    <?php endfor; ?>

                </nav>

            <?php endif; ?>

        </section>


        <!-- COURSE SUMMARY -->

        <section class="section glance-section">

            <div class="section-heading">

                <span class="tag">COURSE AT A GLANCE</span>

                <h2>Check the duration of each available course.</h2>

            </div>

            <div class="glance-card">

                <span>Total Study Time</span>

                <strong><?=$totalWeeks?> weeks</strong>

            </div>

        </section>


        <!-- RESOURCES SECTION -->

        <section class="section resources-section" id="resources">

            <div class="section-heading">

                <span class="tag">STUDY MATERIALS</span>

                <h2>Useful Learning Resources</h2>

                <p>Explore materials to help you learn and practice.</p>

            </div>


            <div class="resource-grid">

                <article class="resource-card">

                    <div class="resource-icon purple">📘</div>

                    <h3>HTML Notes</h3>

                    <p>Learn the structure and elements of HTML webpages.</p>

                    <a
                        href="https://developer.mozilla.org/en-US/docs/Web/HTML"
                        target="_blank"
                        rel="noopener"
                    >
                        Read HTML Guide →
                    </a>

                </article>


                <article class="resource-card">

                    <div class="resource-icon blue">🎨</div>

                    <h3>CSS Guide</h3>

                    <p>Understand styling, layouts, colors and responsive design.</p>

                    <a
                        href="https://developer.mozilla.org/en-US/docs/Web/CSS"
                        target="_blank"
                        rel="noopener"
                    >
                        Read CSS Guide →
                    </a>

                </article>


                <article class="resource-card">

                    <div class="resource-icon orange">💻</div>

                    <h3>Programming</h3>

                    <p>Practice programming concepts and develop logical thinking.</p>

                    <a
                        href="https://www.w3schools.com/"
                        target="_blank"
                        rel="noopener"
                    >
                        Start Practicing →
                    </a>

                </article>


                <article class="resource-card">

                    <div class="resource-icon green">📚</div>

                    <h3>Study Tips</h3>

                    <p>Discover effective ways to organize your study routine.</p>

                    <a
                        href="https://www.khanacademy.org/"
                        target="_blank"
                        rel="noopener"
                    >
                        Explore Learning →
                    </a>

                </article>

            </div>

        </section>


        <!-- MEDIA SECTION -->

        <section class="section" id="media">

            <div class="section-heading">

                <span class="tag">MULTIMEDIA LEARNING</span>

                <h2>Learn Through Media</h2>

                <p>Use video and audio to make learning more interesting.</p>

            </div>


            <div class="media-grid">

                <article class="media-card">

                    <h3>Learning Video</h3>

                    <p>Watch a video to explore educational content.</p>

                    <div class="media-placeholder">
                        Students collaborating and sharing knowledge
                    </div>

                </article>


                <article class="media-card">

                    <h3>Audio Learning</h3>

                    <p>Listen to audio while studying or relaxing.</p>

                    <audio controls>

                        <source src="media/study-audio.mp3" type="audio/mpeg">

                        Your browser does not support the audio element.

                    </audio>

                    <p class="media-caption">
                        Add your own audio file to the media folder.
                    </p>

                </article>

            </div>

        </section>


        <!-- ABOUT AND SIDEBAR -->

        <section class="sidebar" id="about">

            <div class="sidebar-box">

                <h2>💡 Learning Tips</h2>

                <ul>
                    <li>Set realistic daily study goals.</li>
                    <li>Take short breaks between study sessions.</li>
                    <li>Practice what you learn regularly.</li>
                    <li>Ask questions whenever you are confused.</li>
                    <li>Stay curious and keep learning.</li>
                </ul>

            </div>


            <div class="sidebar-box quick-links">

                <h2>📌 Quick Links</h2>

                <ul>

                    <li>
                        <a href="https://www.w3schools.com/" target="_blank" rel="noopener">
                            W3Schools
                        </a>
                    </li>

                    <li>
                        <a href="https://developer.mozilla.org/" target="_blank" rel="noopener">
                            MDN Web Docs
                        </a>
                    </li>

                    <li>
                        <a href="https://www.khanacademy.org/" target="_blank" rel="noopener">
                            Khan Academy
                        </a>
                    </li>

                    <li>
                        <a href="https://www.coursera.org/" target="_blank" rel="noopener">
                            Coursera
                        </a>
                    </li>

                </ul>

            </div>

        </section>

    </main>


    <!-- FOOTER -->

    <footer class="footer">

        <div class="footer-content">

            <div>

                <h2>StudySpace</h2>

                <p>Your companion for learning and growth.</p>

            </div>


            <nav class="footer-links">

                <a href="#home">Home</a>
                <a href="#courses">Courses</a>
                <a href="#resources">Resources</a>
                <a href="#media">Media</a>

            </nav>

        </div>


        <p class="copyright">
            © <?=date('Y')?> StudySpace. Created for educational purposes.
        </p>

    </footer>

</body>

</html>
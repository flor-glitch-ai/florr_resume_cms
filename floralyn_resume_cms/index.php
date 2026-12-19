<?php
require_once __DIR__ . '/database.php';

$db = (new Database())->connect();

$res = $db->query("SELECT * FROM resume ORDER BY id LIMIT 1")->fetch();
$skills = $db->query("SELECT * FROM skills ORDER BY sort_order, id")->fetchAll();
$projects = $db->query("SELECT * FROM projects ORDER BY sort_order, id")->fetchAll();
$experiences = $db->query("SELECT * FROM experiences ORDER BY sort_order, id")->fetchAll();
$activities = $db->query("SELECT * FROM activities ORDER BY sort_order, id")->fetchAll();

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$photo = trim($res['photo'] ?? '');

$photoExists = false;

if ($photo !== '') {
    $photoFile = __DIR__ . '/' . ltrim($photo, '/');
    $photoExists = file_exists($photoFile);
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($res['full_name']) ?> | Resume</title>
<link rel="stylesheet" href="assets/style.css?v=2">
</head>

<body>

<nav class="nav">
    <div class="container nav-inner">
        <div class="brand"><?= e($res['full_name']) ?></div>

        <div class="nav-links">
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#experience">Experience</a>
            <a href="#contact">Contact</a>
        </div>
    </div>
</nav>

<header class="hero">
    <div class="container hero-grid">

        <div class="hero-content">
            <div class="eyebrow">
                Western Mindanao State University
            </div>

            <h1>
                Hi, I'm <span>Floralyn.</span>
            </h1>

            <p class="objective">
                <?= e($res['objective']) ?>
            </p>

            <div class="buttons">
                <a class="btn primary" href="#projects">View Portfolio</a>
                <a class="btn secondary" href="#contact">Contact Me</a>
            </div>
        </div>

        <div class="photo-wrap">
            <?php if ($photoExists): ?>
                <img
                    class="photo"
                    src="<?= e($photo) ?>"
                    alt="<?= e($res['full_name']) ?> profile picture"
                >
            <?php else: ?>
                <div class="photo-placeholder">
                    <span>FB</span>
                </div>
            <?php endif; ?>
        </div>

    </div>
</header>

<section class="section" id="about">
    <div class="container">

        <h2 class="section-title">About Me</h2>
        <p class="section-sub">
            Resume profile and professional background.
        </p>

        <div class="about-grid">

            <div class="card">
                <h3>Education</h3>

                <p>
                    <strong>Bachelor of Science in Computer Science</strong><br>
                    Western Mindanao State University<br>
                    Zamboanga City, Philippines<br>
                    Expected Graduation: June 2028
                </p>
            </div>

            <div class="card">
                <h3>Coursework</h3>

                <p>
                    Web Development & Mobile Application Development<br>
                    Database Systems & Management<br>
                    Data Structures & Algorithms<br>
                    IT Infrastructure & Networking<br>
                    AI and Machine Learning Concepts
                </p>
            </div>

        </div>
    </div>
</section>

<section class="section" id="skills">
    <div class="container">

        <h2 class="section-title">Skills & Proficiencies</h2>

        <p class="section-sub">
            Technical and professional competencies.
        </p>

        <div class="skill-grid">

            <?php foreach ($skills as $s): ?>

                <div class="card skill-card">

                    <h3><?= e($s['category']) ?></h3>

                    <p>
                        <?= e($s['skills']) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>
    </div>
</section>

<section class="section" id="projects">
    <div class="container">

        <h2 class="section-title">Academic & Technical Projects</h2>

        <p class="section-sub">
            Selected projects from my academic portfolio.
        </p>

        <div class="project-grid">

            <?php foreach ($projects as $p): ?>

                <article class="card project-card">

                    <h3><?= e($p['title']) ?></h3>

                    <div class="meta">
                        <?= e($p['period']) ?>
                    </div>

                    <p>
                        <?= e($p['description']) ?>
                    </p>

                    <div class="tech">
                        <?= e($p['technologies']) ?>
                    </div>

                    
<?php if (!empty($p['link'])): ?>
    <div class="project-actions">
        <a
            href="<?= e($p['link']) ?>"
            class="github-btn"
            target="_blank"
            rel="noopener noreferrer"
        >
            View on GitHub ↗
        </a>
    </div>
<?php endif; ?>


                </article>

            <?php endforeach; ?>

        </div>
    </div>
</section>

<section class="section" id="experience">
    <div class="container">

        <h2 class="section-title">Experience & Leadership</h2>

        <p class="section-sub">
            Work immersion and extracurricular activities.
        </p>

        <div class="timeline">

            <?php foreach ($experiences as $x): ?>

                <div class="timeline-item">

                    <h3><?= e($x['title']) ?></h3>

                    <div class="meta">
                        <?= e($x['organization']) ?> · <?= e($x['period']) ?>
                    </div>

                    <p>
                        <?= e($x['description']) ?>
                    </p>

                </div>

            <?php endforeach; ?>

            <?php foreach ($activities as $x): ?>

                <div class="timeline-item">

                    <h3><?= e($x['title']) ?></h3>

                    <div class="meta">
                        <?= e($x['role']) ?> · <?= e($x['period']) ?>
                    </div>

                    <p>
                        <?= e($x['description']) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>
    </div>
</section>

<section class="section contact" id="contact">

    <div class="container">

        <h2 class="section-title">Let's Connect</h2>

        <p class="section-sub contact-sub">
            Open to OJT opportunities and technical projects.
        </p>

        <p>
            <?= e($res['location']) ?>
        </p>

        <p>
            <a href="tel:<?= e($res['phone']) ?>">
                <?= e($res['phone']) ?>
            </a>
            ·
            <a href="mailto:<?= e($res['email']) ?>">
                <?= e($res['email']) ?>
            </a>
        </p>

        <p class="socials">
            GitHub:
            <?= e($res['github']) ?>
            ·
            LinkedIn:
            <?= e($res['linkedin']) ?>
        </p>

    </div>

</section>

<footer class="footer">
    © <?= date('Y') ?> Floralyn H. Bernardo · Resume Portfolio
</footer>

<a class="admin-link" href="login.php">
    Admin Login
</a>

</body>
</html>
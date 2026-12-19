<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/database.php';

$db = (new Database())->connect();

$res = $db->query("SELECT * FROM resume ORDER BY id LIMIT 1")->fetch();
$skills = $db->query("SELECT * FROM skills ORDER BY sort_order, id")->fetchAll();
$projects = $db->query("SELECT * FROM projects ORDER BY sort_order, id")->fetchAll();

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$photo = trim($res['photo'] ?? '');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Resume CMS</title>
<link rel="stylesheet" href="assets/admin.css?v=2">
</head>

<body>

<div class="wrap">

<header>
    <h1>Resume CMS</h1>

    <div class="header-actions">
        <a href="index.php" class="view-btn">View Portfolio</a>

        <a href="logout.php" class="logout-btn"
           onclick="return confirm('Are you sure you want to logout?');">
            Logout
        </a>
    </div>
</header>

<?php if (isset($_GET['saved'])): ?>

<div class="ok">
    Changes saved successfully.
</div>

<?php endif; ?>

<form method="post" action="save.php" enctype="multipart/form-data">

<section>

<h2>Profile</h2>

<div class="profile-preview">

<?php if ($photo !== '' && file_exists(__DIR__ . '/' . ltrim($photo, '/'))): ?>

<img
    src="<?= e($photo) ?>"
    alt="Profile Picture"
>

<?php else: ?>

<div class="profile-placeholder">
    FB
</div>

<?php endif; ?>

</div>

<div class="grid">

<label>
Full Name
<input
    type="text"
    name="full_name"
    value="<?= e($res['full_name']) ?>"
>
</label>

<label>
Location
<input
    type="text"
    name="location"
    value="<?= e($res['location']) ?>"
>
</label>

<label>
Phone
<input
    type="text"
    name="phone"
    value="<?= e($res['phone']) ?>"
>
</label>

<label>
Email
<input
    type="email"
    name="email"
    value="<?= e($res['email']) ?>"
>
</label>

<label>
GitHub
<input
    type="text"
    name="github"
    value="<?= e($res['github']) ?>"
>
</label>

<label>
LinkedIn
<input
    type="text"
    name="linkedin"
    value="<?= e($res['linkedin']) ?>"
>
</label>

</div>

<label>
Professional Objective

<textarea
    name="objective"
    rows="5"
><?= e($res['objective']) ?></textarea>

</label>

<label>
Profile Picture

<input
    type="file"
    name="photo"
    accept="image/jpeg,image/png,image/webp"
>

</label>

</section>

<section>

<h2>Skills</h2>

<?php foreach ($skills as $s): ?>

<div class="repeat">

<input
    type="text"
    name="skill_category[]"
    value="<?= e($s['category']) ?>"
>

<textarea
    name="skill_text[]"
    rows="2"
><?= e($s['skills']) ?></textarea>

</div>

<?php endforeach; ?>

</section>

<section>

<h2>Projects</h2>

<?php foreach ($projects as $p): ?>

<div class="repeat">

<input
    type="text"
    name="project_title[]"
    value="<?= e($p['title']) ?>"
>

<input
    type="text"
    name="project_period[]"
    value="<?= e($p['period']) ?>"
>

<textarea
    name="project_description[]"
    rows="3"
><?= e($p['description']) ?></textarea>

<input
    type="text"
    name="project_tech[]"
    value="<?= e($p['technologies']) ?>"
>

</div>

<?php endforeach; ?>

</section>

<button type="submit">
Save Resume
</button>

</form>

</div>

</body>
</html>
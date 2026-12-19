<?php

require_once __DIR__ . '/database.php';

$db = (new Database())->connect();

$res = $db->query("SELECT * FROM resume ORDER BY id LIMIT 1")->fetch();

if (!$res) {
    die('Resume record not found.');
}

$fullName = $_POST['full_name'] ?? '';
$location = $_POST['location'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$github = $_POST['github'] ?? '';
$linkedin = $_POST['linkedin'] ?? '';
$objective = $_POST['objective'] ?? '';

$photoPath = null;

if (
    isset($_FILES['photo']) &&
    $_FILES['photo']['error'] === UPLOAD_ERR_OK &&
    is_uploaded_file($_FILES['photo']['tmp_name'])
) {

    $uploadDir = __DIR__ . '/uploads/profile';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $mime = mime_content_type($_FILES['photo']['tmp_name']);

    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($extensions[$mime])) {
        die('Invalid image format.');
    }

    if ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
        die('Profile picture must not exceed 5MB.');
    }

    $extension = $extensions[$mime];

    $fileName = 'profile_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;

    $destination = $uploadDir . '/' . $fileName;

    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
        die('Unable to upload profile picture.');
    }

    $photoPath = 'uploads/profile/' . $fileName;
}

if ($photoPath !== null) {

    $stmt = $db->prepare("
        UPDATE resume
        SET
            full_name = ?,
            location = ?,
            phone = ?,
            email = ?,
            github = ?,
            linkedin = ?,
            objective = ?,
            photo = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $fullName,
        $location,
        $phone,
        $email,
        $github,
        $linkedin,
        $objective,
        $photoPath,
        $res['id']
    ]);

} else {

    $stmt = $db->prepare("
        UPDATE resume
        SET
            full_name = ?,
            location = ?,
            phone = ?,
            email = ?,
            github = ?,
            linkedin = ?,
            objective = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $fullName,
        $location,
        $phone,
        $email,
        $github,
        $linkedin,
        $objective,
        $res['id']
    ]);
}

$skillCategories = $_POST['skill_category'] ?? [];
$skillTexts = $_POST['skill_text'] ?? [];

$skillRows = $db
    ->query("SELECT id FROM skills ORDER BY sort_order, id")
    ->fetchAll();

$skillStmt = $db->prepare("
    UPDATE skills
    SET category = ?, skills = ?
    WHERE id = ?
");

foreach ($skillRows as $i => $row) {

    if (
        isset($skillCategories[$i]) &&
        isset($skillTexts[$i])
    ) {

        $skillStmt->execute([
            $skillCategories[$i],
            $skillTexts[$i],
            $row['id']
        ]);
    }
}

$projectTitles = $_POST['project_title'] ?? [];
$projectPeriods = $_POST['project_period'] ?? [];
$projectDescriptions = $_POST['project_description'] ?? [];
$projectTechnologies = $_POST['project_tech'] ?? [];

$projectRows = $db
    ->query("SELECT id FROM projects ORDER BY sort_order, id")
    ->fetchAll();

$projectStmt = $db->prepare("
    UPDATE projects
    SET
        title = ?,
        period = ?,
        description = ?,
        technologies = ?
    WHERE id = ?
");

foreach ($projectRows as $i => $row) {

    if (
        isset($projectTitles[$i]) &&
        isset($projectPeriods[$i]) &&
        isset($projectDescriptions[$i]) &&
        isset($projectTechnologies[$i])
    ) {

        $projectStmt->execute([
            $projectTitles[$i],
            $projectPeriods[$i],
            $projectDescriptions[$i],
            $projectTechnologies[$i],
            $row['id']
        ]);
    }
}

header('Location: admin.php?saved=1');
exit;
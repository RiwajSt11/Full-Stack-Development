<?php
require 'session_config.php';
require 'auth_check.php';
require __DIR__ . '/connect.php';
require 'blade.php';

$levels = $pdo->query('SELECT LevelID, LevelName FROM Levels ORDER BY LevelID')->fetchAll();
$validLevelIds = array_map(fn($level) => (int) $level['LevelID'], $levels);

$errors = [];
$title = '';
$description = '';
$lengthWeeks = '';
$levelId = '';
$imageUrl = '';
$imageAlt = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $lengthWeeksRaw = trim($_POST['length_weeks'] ?? '');
    $lengthWeeks = $lengthWeeksRaw;
    $levelIdRaw = trim($_POST['level_id'] ?? '');
    $levelId = $levelIdRaw;
    $imageUrl = trim($_POST['image_url'] ?? '');
    $imageAlt = trim($_POST['image_alt'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }

    if ($description === '' || mb_strlen($description) > 1000) {
        $errors[] = 'Description is required and must be 1000 characters or fewer.';
    }

    $lengthWeeksInt = filter_var($lengthWeeksRaw, FILTER_VALIDATE_INT);
    if ($lengthWeeksInt === false || $lengthWeeksInt < 1) {
        $errors[] = 'Length (weeks) must be a whole number of at least 1.';
    }

    $levelIdInt = null;
    if ($levelIdRaw !== '') {
        $parsedLevel = filter_var($levelIdRaw, FILTER_VALIDATE_INT);
        if ($parsedLevel === false || !in_array($parsedLevel, $validLevelIds, true)) {
            $errors[] = 'Please select a valid level.';
        } else {
            $levelIdInt = $parsedLevel;
        }
    }

    if ($imageUrl !== '' && mb_strlen($imageUrl) > 255) {
        $errors[] = 'Image URL must be 255 characters or fewer.';
    }

    if ($imageAlt !== '' && mb_strlen($imageAlt) > 255) {
        $errors[] = 'Image alt text must be 255 characters or fewer.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO Courses (Title, Description, LengthWeeks, LevelID, ImageURL, ImageAlt)
             VALUES (:title, :description, :length_weeks, :level_id, :image_url, :image_alt)'
        );
        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'length_weeks' => $lengthWeeksInt,
            'level_id' => $levelIdInt,
            'image_url' => $imageUrl !== '' ? $imageUrl : null,
            'image_alt' => $imageAlt !== '' ? $imageAlt : null,
        ]);
        header('Location: index.php');
        exit;
    }
}

echo $blade->run('add', [
    'errors' => $errors,
    'levels' => $levels,
    'title' => $title,
    'description' => $description,
    'lengthWeeks' => $lengthWeeks,
    'levelId' => $levelId,
    'imageUrl' => $imageUrl,
    'imageAlt' => $imageAlt,
]);

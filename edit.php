<?php
require 'session_config.php';
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, LengthWeeks, LevelID, ImageURL, ImageAlt
     FROM Courses
     WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Course not found.');
}

$levels = $pdo->query('SELECT LevelID, LevelName FROM Levels ORDER BY LevelID')->fetchAll();
$validLevelIds = array_map(fn($level) => (int) $level['LevelID'], $levels);

$title = $record['Title'];
$description = $record['Description'] ?? '';
$lengthWeeks = (string) $record['LengthWeeks'];
$levelId = $record['LevelID'] !== null ? (string) $record['LevelID'] : '';
$imageUrl = $record['ImageURL'] ?? '';
$imageAlt = $record['ImageAlt'] ?? '';
$errors = [];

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
            'UPDATE Courses
             SET Title = :title,
                 Description = :description,
                 LengthWeeks = :length_weeks,
                 LevelID = :level_id,
                 ImageURL = :image_url,
                 ImageAlt = :image_alt
             WHERE CourseID = :id'
        );
        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'length_weeks' => $lengthWeeksInt,
            'level_id' => $levelIdInt,
            'image_url' => $imageUrl !== '' ? $imageUrl : null,
            'image_alt' => $imageAlt !== '' ? $imageAlt : null,
            'id' => $id,
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Course - Padhai</title>
    <link rel="stylesheet" href="style.css" />
  </head>

  <body>
    <header>
      <div class="header-text">
        <h1 class="logo">Padhai</h1>
      </div>

      <nav>
        <ul>
          <li><a href="index.php#home">Home</a></li>
          <li><a href="index.php#courses">Courses</a></li>
          <li><a href="add.php">Add Course</a></li>
          <li><a href="index.php#notes">Notes</a></li>
          <li><a href="index.php#media">Video and Audio</a></li>
          <li><a href="index.php#contact">Contact</a></li>          
          <li><a href="logout.php">Logout</a></li>

        </ul>
      </nav>
    </header>

    <div class="page">
      <main>
        <section>
          <h2>Edit Course</h2>

          <?php if ($errors): ?>
              <ul class="errors">
              <?php foreach ($errors as $error): ?>
                  <li><?= htmlspecialchars($error) ?></li>
              <?php endforeach; ?>
              </ul>
          <?php endif; ?>

          <form method="post" class="course-form">
              <div class="form-group">
                  <label for="title">Title</label>
                  <input type="text" id="title" name="title"
                         value="<?= htmlspecialchars($title) ?>">
              </div>

              <div class="form-group">
                  <label for="description">Description</label>
                  <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>
              </div>

              <div class="form-group">
                  <label for="length_weeks">Length (weeks)</label>
                  <input type="number" id="length_weeks" name="length_weeks" min="1"
                         value="<?= htmlspecialchars($lengthWeeks) ?>">
              </div>

              <div class="form-group">
                  <label for="level_id">Level</label>
                  <select id="level_id" name="level_id">
                      <option value="">Unspecified</option>
                      <?php foreach ($levels as $level): ?>
                          <option value="<?= (int) $level['LevelID'] ?>"
                              <?= (string) $level['LevelID'] === (string) $levelId ? 'selected' : '' ?>>
                              <?= htmlspecialchars($level['LevelName']) ?>
                          </option>
                      <?php endforeach; ?>
                  </select>
              </div>

              <div class="form-group">
                  <label for="image_url">Image URL</label>
                  <input type="text" id="image_url" name="image_url"
                         value="<?= htmlspecialchars($imageUrl) ?>">
              </div>

              <div class="form-group">
                  <label for="image_alt">Image Alt Text</label>
                  <input type="text" id="image_alt" name="image_alt"
                         value="<?= htmlspecialchars($imageAlt) ?>">
              </div>

              <div class="form-actions">
                  <button type="submit" class="button">Save changes</button>
                  <a href="index.php">Cancel</a>
              </div>
          </form>
        </section>
      </main>
    </div>

    <footer id="contact">
      <p class="copy">&copy; 2026 Padhai. <a href="index.php">Back to home</a></p>
    </footer>
  </body>
</html>

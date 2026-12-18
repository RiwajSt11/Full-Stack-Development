<?php
require 'session_config.php';
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, Title FROM Courses WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Course not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Courses WHERE CourseID = :id');
        $del->execute(['id' => $id]);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted.';
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Delete Course - Padhai</title>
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
          <h2>Delete Course</h2>

          <?php if ($error): ?>
              <p class="error"><?= htmlspecialchars($error) ?></p>
          <?php endif; ?>

          <p>Are you sure you want to delete
             <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>

          <form method="post" class="form-actions">
              <button type="submit" class="button button-danger">Yes, delete</button>
              <a href="index.php">Cancel</a>
          </form>
        </section>
      </main>
    </div>

    <footer id="contact">
      <p class="copy">&copy; 2026 Padhai. <a href="index.php">Back to home</a></p>
    </footer>
  </body>
</html>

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
    } else {
        // username already taken?
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );
        $stmt->execute([$username]);
 
        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);
 
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register - Padhai</title>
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

        </ul>
      </nav>
    </header>

    <div class="page">
      <main>
        <section>
          <h2>Register</h2>

          <?php if ($error): ?>
              <ul class="errors">
                  <li><?= htmlspecialchars($error) ?></li>
              </ul>
          <?php endif; ?>

          <form method="post" class="course-form">
              <div class="form-group">
                  <label for="username">Username</label>
                  <input type="text" id="username" name="username"
                         value="<?= htmlspecialchars($username) ?>">
              </div>

              <div class="form-group">
                  <label for="password">Password</label>
                  <input type="password" id="password" name="password">
              </div>

              <div class="form-actions">
                  <button type="submit" class="button">Register</button>
                  <a href="login.php">Already have an account?</a>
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
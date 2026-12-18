<?php
require_once __DIR__ . '/functions.php';
require __DIR__ . '/connect.php';


$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'c.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Courses c LEFT JOIN Levels l ON c.LevelID = l.LevelID';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = "SELECT c.CourseID,
               c.Title AS title,
               c.Description AS description,
               c.ImageURL AS image,
               c.ImageAlt AS alt,
               COALESCE(l.LevelName, 'Unspecified') AS level,
               CONCAT(c.LengthWeeks, ' weeks') AS length"
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

$levels = $pdo->query('SELECT LevelID, LevelName FROM Levels ORDER BY LevelID')->fetchAll();

$beginnerCourses = getCoursesByLevel($courses, 'Beginner');
$courseSummaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);

function renderCourses(array $courses): void
{
    if (!$courses) {
        echo '<p>No courses found.</p>';
        return;
    }

    foreach ($courses as $course): ?>
        <article>
            <?php if (!empty($course['image'])): ?>
                <img src="<?= htmlspecialchars($course['image']) ?>" alt="<?= htmlspecialchars($course['alt'] ?? '') ?>" />
            <?php endif; ?>
            <h3><?= htmlspecialchars($course['title']) ?></h3>
            <p><?= htmlspecialchars($course['description'] ?? '') ?></p>
            <p><span><?= htmlspecialchars($course['level']) ?> · <?= htmlspecialchars($course['length']) ?></span></p>
            <p class="card-actions">
                <a href="#notes">See notes</a>
                <a class="edit" href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                <a class="delete" href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
            </p>
        </article>
    <?php endforeach;
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Padhai</title>
    <link rel="stylesheet" href="style.css" />
  </head>

  <body>
    <header>
      <div class="header-text">
        <h1 class="logo">Padhai</h1>
      </div>

      <nav>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#courses">Courses</a></li>
          <li><a href="add.php">Add Course</a></li>
          <li><a href="#notes">Notes</a></li>
          <li><a href="#media">Video and Audio</a></li>
          <li><a href="#contact">Contact</a></li>          
          <li><a href="logout.php">Logout</a></li>

        </ul>
      </nav>
    </header>

    <section id="home" class="welcome">
      <div class="welcome-text">
        <h2>Welcome to Padhai</h2>
        <p>
          A free place for students to learn. Find courses, notes, videos and
          audio lessons.
        </p>
        <a href="#courses" class="button">See Courses</a>
      </div>
      <figure>
        <img
          src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800"
          alt="A student studying at a desk"
        />
        <figcaption>Ramrari padhna lai Padhai.</figcaption>
      </figure>
    </section>

    <div class="page">
      <main>
        <section id="courses">
  <h2>Courses</h2>
  <form method="get" action="index.php" class="search-form">
      <input type="search" name="q" placeholder="Search"
             value="<?= htmlspecialchars($search) ?>">
      <select name="filter">
          <option value="">All</option>
          <?php foreach ($levels as $level): ?>
              <option value="<?= (int) $level['LevelID'] ?>"
                  <?= (string) $level['LevelID'] === $filter ? 'selected' : '' ?>>
                  <?= htmlspecialchars($level['LevelName']) ?>
              </option>
          <?php endforeach; ?>
      </select>
      <button type="submit" class="button">Search</button>
      <a href="index.php" class="reset-link">Reset</a>
  </form>
  <div class="courses">
    <?php renderCourses($courses); ?>
  </div>
  <div class="pagination">
  <?php
  for ($i = 1; $i <= $totalPages; $i++) {
      $linkParams = ['page' => $i];
      if ($search !== '') {
          $linkParams['q'] = $search;
      }
      if ($filter !== '') {
          $linkParams['filter'] = $filter;
      }
      $url = 'index.php?' . http_build_query($linkParams);
      $activeClass = $i === $page ? ' class="active"' : '';
      echo '<a' . $activeClass . ' href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
  }
  ?>
  </div>
</section>

<section id="beginner">
  <h2>Beginner Courses</h2>
  <div class="courses">
    <?php renderCourses($beginnerCourses); ?>
  </div>
</section>

        <section id="glance">
          <h2>Course at a glance</h2>
          <ul>
            <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
            <?php endforeach; ?>
          </ul>
          <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
        </section>

        <section id="notes">
          <h2>Study Notes</h2>

          <div class="notes">
            <article>
              <h3>Notes</h3>
              <ul>
                <li><a href="#notes">Algebra summary</a></li>
                <li><a href="#notes">Laws of motion</a></li>
                <li><a href="#notes">How to write an essay</a></li>
              </ul>
            </article>

            <article>
              <h3>Practice Papers</h3>
              <ul>
                <li><a href="#notes">Maths test 1</a></li>
                <li><a href="#notes">Science quiz</a></li>
                <li><a href="#notes">Grammar sheet</a></li>
              </ul>
            </article>
          </div>
        </section>

        <section id="media">
          <h2>Video and Audio</h2>

          <div class="media">
            <figure>
              <video controls>
                <source
                  src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                  type="video/mp4"
                />
                Your browser cannot play this video.
              </video>
              <figcaption>Video</figcaption>
            </figure>

            <figure>
              <audio controls>
                <source
                  src="https://samplelib.com/mp3/sample-3s.mp3"
                  type="audio/mpeg"
                />
                Your browser cannot play this audio.
              </audio>
              <figcaption>Audio</figcaption>
            </figure>
          </div>
        </section>
      </main>

      <aside>
        <section>
          <h2>Quick Links</h2>
          <ul>
            <li><a href="#courses">All courses</a></li>
            <li><a href="#notes">Download notes</a></li>
          </ul>
        </section>

        <section>
          <h2>Important Dates</h2>
          <ul>
            <li>5 Dec - Maths quiz</li>
            <li>10 Dec - Science report</li>
            <li>20 Dec - Exams start</li>
          </ul>
        </section>
      </aside>
    </div>

    <footer id="contact">
      <div class="footer-boxes">
        <section>
          <h2>Padhai</h2>
          <p>A free place for students to learn.</p>
        </section>

        <section>
          <h3>Links</h3>
          <ul>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#notes">Notes</a></li>
            <li><a href="#media">Video and Audio</a></li>
          </ul>
        </section>

        <section>
          <h3>Contact</h3>
          <p>padhai@gmail.com</p>
          <p>Kathmandu, Nepal</p>
        </section>
      </div>
      <p class="copy">&copy; 2026 Padhai. <a href="#home">Go to top</a></p>
    </footer>
  </body>
</html>
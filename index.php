<?php
require 'session_config.php';
require_once __DIR__ . '/functions.php';
require __DIR__ . '/connect.php';
require 'blade.php';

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

$paginationLinks = [];
for ($i = 1; $i <= $totalPages; $i++) {
    $linkParams = ['page' => $i];
    if ($search !== '') {
        $linkParams['q'] = $search;
    }
    if ($filter !== '') {
        $linkParams['filter'] = $filter;
    }
    $paginationLinks[] = [
        'page' => $i,
        'url' => 'index.php?' . http_build_query($linkParams),
        'active' => $i === $page,
    ];
}

echo $blade->run('index', [
    'search' => $search,
    'filter' => $filter,
    'levels' => $levels,
    'courses' => $courses,
    'beginnerCourses' => $beginnerCourses,
    'courseSummaries' => $courseSummaries,
    'totalWeeks' => $totalWeeks,
    'totalRecords' => $totalRecords,
    'paginationLinks' => $paginationLinks,
]);

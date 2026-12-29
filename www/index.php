<?php
function showPeople($title, $rows) {
    echo '<h2>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h2>';
    echo '<table><tr><th>ID</th><th>Name</th></tr>';
    foreach ($rows as $row) {
        echo '<tr><td>' . htmlspecialchars((string)$row['id'], ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td>' . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . '</td></tr>';
    }
    echo '</table>';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>MySQL и PostgreSQL</title>
    <style>body{font-family:Arial,sans-serif;margin:40px}table{border-collapse:collapse;margin-bottom:30px}td,th{border:1px solid #aaa;padding:8px 18px;text-align:left}</style>
</head>
<body>
<h1>Данные из баз данных</h1>
<?php
try {
    $mysql = new mysqli('db', 'user', 'test', 'myDb');
    $mysql->set_charset('utf8mb4');
    $result = $mysql->query('SELECT id, name FROM Person ORDER BY id');
    showPeople('MySQL', $result->fetch_all(MYSQLI_ASSOC));
    $mysql->close();
} catch (Throwable $e) {
    echo '<p>Не удалось получить данные из MySQL.</p>';
}
try {
    $postgres = new PDO('pgsql:host=postgresql;port=5432;dbname=training', 'student', 'test', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $rows = $postgres->query('SELECT id, name FROM person ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    showPeople('PostgreSQL', $rows);
} catch (Throwable $e) {
    echo '<p>Не удалось получить данные из PostgreSQL.</p>';
}
?>
</body>
</html>

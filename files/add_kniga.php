<?php
require 'db.php';
require 'auth.php';
checkAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nazvanie = trim($_POST['nazvanie'] ?? '');
    $avtor = trim($_POST['avtor'] ?? '');
    $zhanr = trim($_POST['zhanr'] ?? '');
    $kolvo_stranic = $_POST['kolvo_stranic'] ?? '';

    if ($nazvanie && $avtor && $zhanr && $kolvo_stranic) {
        $stmt = $pdo->prepare("INSERT INTO kniga (nazvanie, avtor, zhanr, kolvo_stranic) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nazvanie, $avtor, $zhanr, $kolvo_stranic]);
        header("Location: glavnaya.php");
        exit;
    } else {
        $error = 'Заполните все поля';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить запись</title>
    <style>
        body { font-family: sans-serif; margin: 30px; display: flex;
            flex-direction: column; justify-content: center; align-items: center;
            text-align: center;}
        form { max-width: 350px; display: flex; flex-direction: column; gap: 10px; }
        input, select, button { padding: 8px; }
        .error { color: red; }
    </style>
</head>
<body>
    <h2>Добавление новой записи</h2>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Название: <input type="text" name="nazvanie" required></label>
        <label>Автор: <input type="text" name="avtor" required></label>
        <label>Жанр: <input type="text" name="zhanr" required></label>
        <label>Количество страниц: <input type="number" name="kolvo_stranic" required min="1"></label>
        <button type="submit">Добавить</button>
    </form>
    <p><a href="glavnaya.php">Назад к списку</a></p>
</body>
</html>
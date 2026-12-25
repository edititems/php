<?php
require 'db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $FIO = trim($_POST['FIO'] ?? '');
    $telefon = trim($_POST['telefon'] ?? '');
    $login = trim($_POST['login'] ?? '');
    $parol = trim($_POST['parol'] ?? '');
    $parol2 = trim($_POST['parol2'] ?? '');

    if ($login && $parol && $parol2 && $FIO) {
        if ($parol !== $parol2) {
            $error = 'Пароли не совпадают';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM user WHERE login = ?");
            $stmt->execute([$login]);
            if ($stmt->fetch()) {
                $error = 'Такой логин уже занят';
            } else {
                $stmt = $pdo->prepare("INSERT INTO user (FIO, telefon, login, parol, rol) VALUES (?, ?, ?, ?, 'пользователь')");
                $stmt->execute([$FIO, $telefon ?: null, $login, $parol]);
                header("Location: login.php");
                exit;
            }
        }
    } else {
        $error = 'Заполните обязательные поля (Логин, Пароль, Повтор пароля, ФИО)';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <style>
        body { font-family: sans-serif; margin: 50px; display: flex;
            flex-direction: column; justify-content: center; align-items: center;
            text-align: center;}
        form { max-width: 330px; display: flex; flex-direction: column; gap: 10px; }
        input, button { padding: 8px; }
        .error { color: red; }
    </style>
</head>
<body>
    <h2>Регистрация клиента</h2>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>ФИО: <input type="text" name="FIO" required></label>
        <label>Телефон: <input type="text" name="telefon"></label>
        <label>Логин: <input type="text" name="login" required></label>
        <label>Пароль: <input type="password" name="parol" required></label>
        <label>Повтор пароля: <input type="password" name="parol2" required></label>
        <button type="submit">Зарегистрироваться</button>
    </form>
    <p><a href="login.php">Назад к авторизации</a></p>
</body>
</html>
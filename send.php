<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    echo "<!DOCTYPE html>
    <html lang='ru'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Заявка отправлена</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        <section class='section'>
            <div class='container'>
                <div class='card'>
                    <h2>Заявка принята</h2>
                    <p><strong>Имя:</strong> {$name}</p>
                    <p><strong>Телефон:</strong> {$phone}</p>
                    <p><strong>Сообщение:</strong> {$message}</p>
                    <br>
                    <a class='btn btn-primary' href='index.php'>Вернуться на главную</a>
                </div>
            </div>
        </section>
    </body>
    </html>";
} else {
    header('Location: index.php');
    exit;
}
?>
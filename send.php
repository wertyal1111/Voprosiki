<?php

$to = "wertyalwiu@gmail.com";
$subject = "Новая форма с сайта";

// Получаем данные
$username = $_POST['username'];
$password = $_POST['userpass'];
$race = $_POST['kosha'];
$earth = isset($_POST['asd']) ? "Да" : "Нет";
$text = $_POST['text'];
$continent = $_POST['continent'];

// Сообщение
$message = "Username: $username\n";
$message .= "Password: $password\n";
$message .= "Кто ты: $race\n";
$message .= "Родился на Земле: $earth\n";
$message .= "Описание: $text\n";
$message .= "Континент: $continent\n";

// Заголовки
$headers = "From: website@mysite.com";

// Отправка
mail($to, $subject, $message, $headers);

echo "Форма отправлена!";

?>
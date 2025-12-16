<?php

// **/ Вычислить маршрут из адресной строки**

// 1. Получаем URI запроса и удаляем параметры (всё после '?')
$host = explode('?', $_SERVER['REQUEST_URI'])[0];

// 2. Считаем количество слэшей в пути
$num = substr_count($host, '/');

// 3. Разделяем путь по слэшам и сохраняем второй элемент (Path)
//    Второй элемент будет первым сегментом после корневого '/'
$path = explode('/', $host)[$num];

// 4. Логика маршрутизации

// Маршрут по умолчанию (корневая страница)
if ($path == '' or $path == 'index' or $path == 'index.php') {
    $response = Controller::StartSite();
}

// Маршрут /all
elseif ($path == 'all') {
    $response = Controller::AllNews();
}

// Маршрут /category?id=...
elseif ($path == 'category' and isset($_GET['id'])) {
    $response = Controller::NewsByCatID($_GET['id']);
}

// Маршрут /news?id=...
elseif ($path == 'news' and isset($_GET['id'])) {
    $response = Controller::NewsByID($_GET['id']);
    } 
    
    elseif ($path == 'insertcomment' and isset($_GET['comment'],$_GET['id'])) {
    $response = Controller::InsertComment($_GET['comment'],$_GET['id']);
}

// Маршрут не найден (ошибка 404)
else {
    $response = Controller::error404();
}

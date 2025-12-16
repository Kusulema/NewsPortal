<?php

// 1. Инициализация сессии
session_start();

// 2. Подключение основных файлов
include_once 'inc/Database.php';      // Класс для работы с базой данных
require 'model/Category.php';         // Модель Category
require 'model/News.php';             // Модель News
require 'model/Comments.php';          // Модель Comment

// 3. Подключение файлов представления, контроллера и маршрутизатора
include_once 'view/news.php';         // Вид новостей (для вывода?)
include_once 'view/comments.php';
include_once 'controller/Controller.php'; // Главный контроллер
include_once 'route/routing.php';     // Файл маршрутизации

// 4. Вывод результата, полученного от маршрутизатора/контроллера
echo $response;

?>
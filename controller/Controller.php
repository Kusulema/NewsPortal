<?php
class Controller {

    // Стартовая страница: получает последние новости и загружает view/start.php
    public static function StartSite() {
        $arr = News::getLast10News();
        include_once 'view/start.php';
    }

    // Получает список всех категорий
    public static function AllCategory() {
        $arr = Category::getAllCategory();
        include_once 'view/category.php';
    }

    // Получает все новости и загружает view/allnews.php
    public static function AllNews() {
        $arr = News::getAllNews();
        include_once 'view/allnews.php';
    }

    // Получает новости по ID категории и загружает view/catnews.php
    public static function NewsByCatID($id) {
        $arr = News::getNewsByCategoryID($id);
        include_once 'view/catnews.php';
    }

    // Получает одну новость по ID и загружает view/readnews.php
    public static function NewsByID($id) {
        $n = News::getNewsByID($id);
        include_once 'view/readnews.php';
    }

    // Обработка ошибки 404
    public static function error404() {
        include_once 'view/error404.php';
    }
}
?>
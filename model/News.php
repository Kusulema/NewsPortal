<?php
class News {

    // Получает последние 3 новости
    public static function getLast10News() {
        $query = "SELECT * FROM news ORDER BY id DESC LIMIT 3"; // Примечание: в коде написано 10, но ограничение LIMIT 3
        $db = new Database();
        $arr = $db->getAll($query);
        return $arr;
    }

    // Получает все новости
    public static function getAllNews() {
        $query = "SELECT * FROM news ORDER BY id DESC";
        $db = new Database();
        $arr = $db->getAll($query);
        return $arr;
    }

    // Получает новости по ID категории
    public static function getNewsByCategoryID($id) {
        $query = "SELECT * FROM news WHERE category_id='".(string)$id."' ORDER BY id DESC";
        $db = new Database();
        $arr = $db->getAll($query);
        return $arr;
    }

    // Получает одну новость по ID
    public static function getNewsByID($id) {
        $query = "SELECT * FROM news WHERE id='".(string)$id."'";
        $db = new Database();
        $n = $db->getOne($query);
        return $n;
    }
}
?>
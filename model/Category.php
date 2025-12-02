<?php
class Category {
    
    // Получает все категории
    public static function getAllCategory() {
        $query = "SELECT * FROM category";
        $db = new Database();
        $arr = $db->getAll($query);
        return $arr;
    }
}
?>
<?php
class ViewNews {

    // Вывод списка новостей (например, на стартовой странице)
    public static function NewsByCategory($arr) {
        foreach($arr as $value) {
            echo '<img src="data:image/jpeg;base64,'.base64_encode($value['picture']).'" width=150 /><br>';
            echo "<h2>".$value['title']."</h2>";
            Controller::CommentsCount($value['id']);
            echo "<a href='news?id=".$value['id']."'>Edasi</a><br>";
        }
    }

    // Вывод списка всех новостей
    public static function AllNews($arr) {
        foreach($arr as $value) {
            echo "<li>".$value['title'];
            Controller::CommentsCount($value['id']);
            echo "<a href='news?id=".$value['id']."'>Edasi</a></li><br>";
        }
    }

    // Вывод выбранной новости для чтения
    public static function ReadNews($n) {
        echo "<h2>".$n['title']."</h2>";
        Controller::CommentsCountWithAncor($n['id']);
        echo '<br><img src="data:image/jpeg;base64,'.base64_encode($n['picture']).'" width=150 /><br>';
        echo "<p>".$n['text']."</p>";
    }


    


    // Добавить методы для других видов представлений новостей
}
?>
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

        public static function InsertComment($c, $id) {
        Comments::InsertComment($c, $id);
        //self::NewsByID($id); // Перезагрузка новости с новыми комментариями
        header('Location:news?id='.$id.'#ctable');
    }

    
// список комментариев
public static function Comments($newsid){
    $arr = Comments::getCommentByNewsID($newsid);
    ViewComments::CommentsByNews($arr);
}


//KOичECTRO комментарие K HOBOSTи
public static function CommentsCount ($newsid){
    $arr = Comments::getCommentsCountByNewsID($newsid);
    ViewComments::CommentsCount($arr);
}

// ссылка - переход к списку комментариев
public static function CommentsCountWithAncor($newsid) { 
    $arr = Comments::getCommentsCountByNewsID($newsid);
    ViewComments::CommentsCountWithAncor ($arr);
}



}
?>
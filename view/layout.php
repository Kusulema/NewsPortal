<?php
$baseUrl = '/NewsPortal/';
// PHP-код для автоматического определения базового пути к папке NewsPortal/
// Результат будет либо '/', либо '/NewsPortal/' (если вы запускаете проект в подпапке)
$base_dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
?>
<!DOCTYPE html>
<html>
<head>
    <title>NEWSPORTAL</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link href="https://fonts.googleapis.com/css?family=Noto+Serif" rel="stylesheet">
    <meta charset="utf-8">
    </head>
<body>

    <nav class="one">
        <ul class="topmenu">
            <li><a href="#">Kategooriad<i class="fa fa-angle-down"></i></a>
                <ul class="submenu">
                    <?php 
                        Controller::AllCategory();
                    ?>
                </ul>
            </li>
            <li>
                <a href="testerror">Info</a>
            </li>
            <li>
                <a href="./">Stardileht</a>
            </li>
        </ul>
    </nav>

    <section>
        <div class="divBox">
            <?php 
                if (isset($content)) {
                    echo $content;
                } else {
                    echo '<h1>Content is gone!</h1>';
                }
            ?>
        </div>
    </section>

    <footer>
        <hr>
        <p style="display:block; text-aligin:center;">JKTV24 2026 a. &copy</p>
        </body>
    </footer>

    <script src="/NewsPortal/jquery-3.1.0.min.js"></script>
    <script src="/NewsPortal/bootstrap.min.js"></script>
    <script src="/NewsPortal/ajaxupload.3.5.js"></script>
    

</html>
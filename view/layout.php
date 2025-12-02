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
    <link rel="stylesheet" href="/NewsPortal/bootstrap.min.css">
    <link rel="stylesheet" href="/NewsPortal/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="/NewsPortal/style.css">
    <link rel="stylesheet" type="text/css" href="/NewsPortal/login.css">
    </head>
<body>
    <script src="/NewsPortal/jquery-3.1.0.min.js"></script>
    <script src="/NewsPortal/bootstrap.min.js"></script>
    <script src="/NewsPortal/ajaxupload.3.5.js"></script>
</body>
<body>

    <nav class="one">
        <ul class="topmenu">
            <li>
                <a href="#">
                    **Kатегоориад** <i class="fa fa-angle-down"></i>
                </a>
                <ul class="submenu">
                    <?php 
                        // Обратите внимание: ссылки внутри Controller::AllCategory() 
                        // также должны быть абсолютными или относительными к $base_dir
                        Controller::AllCategory();
                    ?>
                </ul>
            </li>
            <li>
                <a href="testerror">**Info**</a>
            </li>
            <li>
                <a href="/">**Stardileht**</a>
            </li>
        </ul>
    </nav>

    <section class="section">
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
    </footer>

    <script src="jquery-3.1.0.min.js"></script>
    
    <script src="bootstrap.min.js"></script>
    
    <script src="ajaxupload.3.5.js"></script>
    
</body>
</html>
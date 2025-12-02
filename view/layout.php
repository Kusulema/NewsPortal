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
    
    <base href="<?php echo $base_dir; ?>">

    <link rel="stylesheet" href="bootstrap.min.css">
    
    <link rel="stylesheet" href="font-awesome.min.css">
    
    <link rel="stylesheet" type="text/css" href="style.css">
    
    <link rel="stylesheet" type="text/css" href="login.css">

    <link href="https://fonts.googleapis.com/css?family=Noto+Serif" rel="stylesheet">
</head>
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
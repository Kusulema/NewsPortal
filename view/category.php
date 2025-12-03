<?php
    echo "<li class='submenuunit'><a href='all'>ALL</a></li><br>";
    foreach($arr as $value) { // Вывод ссылки "ALL"
    echo "<li class='submenuunit'>;
    <a href='category?id=".$value['id']."'>".$value['name'].'</a></li><br>';
}
?>
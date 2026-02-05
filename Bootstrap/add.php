<!DOCTYPE html>
<?php require("init.php"); 
require("header.php"); 

$news_add = add_news($link);?>
<html>
<body>

<div class="container">
<div class="row">
                <div class="col-lg-2">
                <title style = "color: white">Добавление новости</title>
                <?php
    if(!empty($_SESSION['login']) and !empty($_SESSION['id']) and $is_admin==1) 
    { ?>
        <h2 style = "color: white">Добавление новости</h2>
        <form action="add.php?w=add" method="post">
        <p style = "color: white">Заголовок: <input type="text" name="title" size="110" style="margin-right:10"></p>
        <p style = "color: white">Анонс: <input type="text" name="anonce" size="115"></p>
        <p style = "color: white">Полный текст:<br><textarea type="text" name="text" cols="60" rows="20"></textarea></p>
        <p style = "color: white">Изображение: <input type="text" name="img"></p>
   <?php if (isset($_REQUEST['w']))
            {
                $w=$_REQUEST['w'];
            }
            else
            {
                $w="a";
            } 
            if ($w=="add") {?>
            <?=$news_add?>
            <?php }?>
            <button type="submit" class="site-btn">Отправить</button>
            </form>
        <?php }
        else
        {
            header("Location: index.php");
        } ?>



</div>
</div>
</div>
<?php require("footer.php"); ?>
</body>
</html>
<!DOCTYPE html>
<?php require("init.php"); 
require("header.php"); 

$news_add = add_news($link);?>
<html>
<body>

<div class="onenew">
<title>Добавление новости</title>

    <?php
    if(!empty($_SESSION['login']) and !empty($_SESSION['id']) and $is_admin==1) 
    { ?>
        <h3>Добавление новости</h3>
        <form action="add.php?w=add" method="post">
        <p>Заголовок: <input type="text" name="title" size="110" style="margin-right:10"></p>
        <p>Анонс: <input type="text" name="anonce" size="115"></p>
        <p>Полный текст:<br><textarea type="text" name="text" cols="60" rows="20"></textarea></p>
        <p>Изображение: <input type="text" name="img"></p>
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
            <p><input type="submit"></p>
            </form>
        <?php }
        else
        {
            header("Location: index.php");
        } ?>
    </div>
	</div>s
    <div class="footer">
<h2>© Краус А., Сорокин М.</h2>
</div>
</body>
</html>
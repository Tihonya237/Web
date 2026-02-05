<!DOCTYPE html>
<?php require("init.php");
 require("header.php"); ?>
<html>
<body>



<div class="container">
<div class="row">
                <div class="col-lg-2">
                <title>Редактирование новости</title>
                <?php
    if(!empty($_SESSION['login']) and !empty($_SESSION['id']) and $is_admin==1) 
    { 
        $id = $_GET['id'];
        $news_edit = edit_news($link, $id);
		$show_one = show_one_news($link,$id);
		$row = $show_one->fetch_assoc();?>


        <h3 style = "color: white">Редактирование новости</h3>
        <form id="editor" action="edit.php?id=<?=$id?>&w=edit" method="POST">
        <p style = "color: white">Заголовок: <input type="text" name="title" size="110" style="margin-right:10" value="<?=$row['title']?>"></p>
        <p style = "color: white">Анонс: <input type="text" name="anonce" size="110" value="<?=$row['anonce']?>"></p>
        <p style = "color: white">Полный текст:<br><textarea type="text" name="text" cols="60" rows="20"><?=$row['text'] ?></textarea></p>
        <p style = "color: white">Изображение: <input type="text" name="img" value="<?=$row['img']?>"></p>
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
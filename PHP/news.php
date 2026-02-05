<!DOCTYPE html>
<?php require("init.php"); 
require("header.php"); ?>

    <?php
    if(!array_key_exists("id", $_GET));
    $res = show_one_news($link, $_GET['id']);
    $row = $res->fetch_assoc();?>
	
	<div class="content">
   <div class="onenew">
<div class ="date"><?=$row["data"]?></div>
<div class="title"><?=$row["title"] ?></div>
<div class="onenewcontent">
<div class="imageblock">
<img class="image" src="<?=$row["img"]?>" alt="<?=$row["title"] ?>">
</div>
<div class="textcontent">
<p ><?=$row["text"]?></p>
</div>

</div>
<a href="index.php">Назад</a>
</div>
</div>
    <div class="footer"><h2>© Краус А., Сорокин М.</h2></div>
    </body>
</html>
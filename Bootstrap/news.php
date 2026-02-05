<!DOCTYPE html>
<?php require("init.php"); 
require("header.php"); ?>

<html>

   <?php
   if(!array_key_exists("id", $_GET));
   $res = show_one_news($link, $_GET['id']);
   $row = $res->fetch_assoc();?>

<div class="container">
   
   <div class="row">
   <div class="col-xl-8">
<div class="card mb-4">
<a href="#!"><img class="image" src="<?=$row["img"]?>" alt="<?=$row["title"] ?>"></a>
                                <div class="card-body">
                                    <div class="small text-muted"><?=$row['data']?></div>

                                
                                    <h2 class="card-title h4"><?=$row["title"]?></h2>
                                    <p class="card-text"><?=$row["text"]?></p>
                                    <a class="btn btn-primary" href="index.php">Назад</a>
</div>

</div></div></div>
</div>
<?php require("footer.php"); ?>
</body>
</html>
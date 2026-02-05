<!DOCTYPE html>
<?php require("init.php"); 
require("header.php"); ?>

 <?php 
  if(!isset($_GET['page'])) $page = 1; else $page = htmlspecialchars($_GET['page']);
  if(ctype_digit($page) == false) $page = 1;
  
  $count_query = $link->query("SELECT COUNT(*) FROM news");
  $count_array = $count_query->fetch_array(MYSQLI_NUM);
  $count = $count_array[0];
  $limit = 3;
  $start = ($page*$limit) - $limit;
  $length = ceil($count/$limit);
  if((int)$page > $length) $start = 0;

  $res = show_all_news($link, $start, $limit);
  while($row = $res->fetch_assoc()) {?>
   <div class = "content">
 <div class="onenew">   
<div class ="date"><?=$row['data']?></div>
      <div class="title"><?=$row["title"] ?></div>
      
      <p>
	  <div class="imageblock"><img class="image" src="<?=$row["img"]?>" alt="<?=$row["title"] ?>"></div><p>
      <p><strong><?=$row['anonce']?></strong></p>
      <div class="btn-group">
      <p><a href="news.php?page=<?=$page?>&id=<?=$row['id'] ?>" ><button> Подробнее </button></a></p>
      <?php 
      if($is_admin == 1)
      {?>
        <a href="edit.php?id=<?=$row['id'] ?>"><button> Изменить </button></a>
        <a href="delete.php?id=<?=$row['id'] ?>"><button> Удалить </button></a>
      <?php }?>
      </div>
    </div>
	</div>
  <?php } ?>
  <div id="page"><?php pagination($length, $page);?></div>
  <br></br>
  </div>

<div class="footer">
<h2>© Краус А., Сорокин М.</h2>
</div>
</body>
</html>

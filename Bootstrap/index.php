<!DOCTYPE html>
<?php require("init.php"); 
require("header.php"); ?>

<!-- Page content-->


 <?php 
  if(!isset($_GET['page'])) $page = 1; else $page = htmlspecialchars($_GET['page']);
  if(ctype_digit($page) == false) $page = 1;
  
  $count_query = $link->query("SELECT COUNT(*) FROM news");
  $count_array = $count_query->fetch_array(MYSQLI_NUM);
  $count = $count_array[0];
  $limit = 6;
  $start = ($page*$limit) - $limit;
  $length = ceil($count/$limit);
  if((int)$page > $length) $start = 0;

  $res = show_all_news($link, $start, $limit); ?>


<div class="container">
   
                    <div class="row">
                    <?php while($row = $res->fetch_assoc()) {?>
                        <div class="col-lg-6">

                        
                            <!-- Blog post-->

 
                            <div class="card mb-4">
                                <a href="news.php?page=<?=$page?>&id=<?=$row['id'] ?>"><img class="image" src="<?=$row["img"]?>" alt="<?=$row["title"] ?>"></a>
                                <div class="card-body">
                                    <div class="small text-muted"><?=$row['data']?></div>

                                
                                    <h2 class="card-title h4"><?=$row["title"]?></h2>
                                    <p class="card-text"><?=$row["anonce"]?></p>
                                    <a class="btn btn-primary" href="news.php?page=<?=$page?>&id=<?=$row['id'] ?>">Подробнее →</a>

                                    <?php 
                                    if($is_admin == 1)
                                    {?>
                                    <a class="btn btn-primary"  href="edit.php?id=<?=$row['id'] ?>"> Изменить </a>
                                    <a class="btn btn-primary"  href="delete.php?id=<?=$row['id'] ?>">Удалить </a>
                                    
                                    <?php }?>
                                    </div>

                                         
                                </div>
                                
                            </div>
                            
                            <?php } ?>  
                            
                        </div>
                  <div id="page"><?php pagination($length, $page);?></div>
                    </div> 
                                     
</div>



                        
<br>
   
<?php require("footer.php"); ?>
</body>
</html>
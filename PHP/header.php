<!DOCTYPE html>
<html>

<head>
<meta charset="utf-8">
<title>STAR NEWS</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="header.css">
</head>

<body>
<div id = "wrap">
	
<header>
<h1>STAR NEWS</h1>
</div>
<ul class = "menu">
		<nav>
      <ul>
      <?php if (empty($_SESSION['login']) or empty($_SESSION['id'])){?>
      <big><li><a href="registration.php" style="color: #FFFF00">Регистрация</a></li>
        <li><a href="login.php" style="color: #FFFF00">Вход</a></li>
        <?php } 
        else{ ?>
          <li style="color: #FFFF00"><?=$_SESSION['FIO']?></li>
          <li><a href="logout.php" style="color: #FFFF00">Выход</a></li></big>
        <?php } ?>
      </ul>
    </nav>
</ul>
</header>

<div class="headercontent">

<div class="sidemenu">
<a href="index.php" style="color: #000000">На главную</a>
<a href="about.php" style="color: #000000">Об авторах</a>
 <?php
    if($is_admin == 1)
    {?>
       <hr> 
	   <a href="add.php" style="color: #000000">Добавить новость</a>
    <?php } ?>
</div>
<div class="content">

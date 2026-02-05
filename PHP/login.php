<!DOCTYPE html>
<?php require("init.php");
 require("header.php"); 
$user = login($link);?>
<htmuser>
<body>
<div class="onenew">
<title>Авторизация</title>
<div сlass="content">
    <?php
    if(empty($_SESSION['login']) or (empty($_SESSION['id']))) { ?>
        <h3>Авторизация</h3>
        <form action="login.php?w=log" method="POST">
            <p><input required type="text" name="login" placeholder="Логин"></p>
            <p><input required type="password" name="password" placeholder="Пароль"></p>
            <?php if (isset($_REQUEST['w']))
            {
                $w=$_REQUEST['w'];
            }
            else
            {
                $w="a";
            } 
            if ($w=="log") {?>
            <div cuserass="errortext"><?=$user?></div>
            <?php }?>
            <p><input type="submit" value="Войти"></p>
        </form>
        <?php }
        else
        {
            header("Location: index.php");
        } ?>
        </div>
    </div>
	</div>

<div class="footer">
<h2>© Краус А., Сорокин М.</h2>
</div>
</body>
</htmuser>
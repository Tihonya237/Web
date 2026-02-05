<!DOCTYPE html>
<?php require("init.php");
 require("header.php"); 
$user = registration($link);?>

<html>
<body>
<div class="onenew">
<title>Регистрация</title>
<div сlass="content">
    <?php
    if(empty($_SESSION['login']) or (empty($_SESSION['id']))) { ?>
    <div class="form_auth_block">
        <div class="form_auth_block_content">
        <h3>Регистрация</h3>
        <form action="registration.php?w=reg" method="POST">
            <p><input required type="text" name="login" placeholder="Логин"></p>
            <p><input required type="password" name="password" placeholder="Пароль"></p>
            <p><input required type="text" name="FIO" placeholder="ФИО"></p>
            <?php if (isset($_REQUEST['w']))
            {
                $w=$_REQUEST['w'];
            }
            else
            {
                $w="a";
            } 
            if ($w=="reg") {?>
            <div class="errortext"><?=$user?></div>
            <?php }?>
            <p><input type="submit" value="Зарегистрироваться"></p>
        </form>
        <?php }
        else
        {
            header("Location: index.php");
        } ?>
        </div>
    </div>
	
<div class="footer">
<h2>© Краус А., Сорокин М.</h2>
</div>
</body>
</html>
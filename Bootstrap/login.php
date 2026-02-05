<!DOCTYPE html>
<?php require("init.php");
 require("header.php"); 
$user = login($link);?>
<htmuser>
<body>

   <!-- Login Section Begin -->
   <section class="login spad">
        <div class="container">
        <?php
        if(empty($_SESSION['login']) or (empty($_SESSION['id']))) { ?>
            <div class="row">
                <div class="col-lg-8" margin="0 auto">
                    <div class="login__form">
                        <h3>Login</h3>
                        <form action="login.php?w=log" method="POST">
                            <div class="input__item">
                            <input required type="text" name="login" placeholder="Логин">
                                <span class="icon_mail"></span>
                            </div>
                            <div class="input__item">
                            <input required type="password" name="password" placeholder="Пароль">
                                <span class="icon_lock"></span>
                            </div>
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


                            <button type="submit" class="site-btn">Login Now</button>
							<a href="registration.php" class="site-btn">Sign Up</a> 
                        </form>
                        <?php }
        else
        {
            header("Location: index.php");
        } ?>
                </div>
            </div>
           
        </div>
    </section>
    <!-- Login Section End -->



<?php require("footer.php"); ?>
</body>
</htmuser>
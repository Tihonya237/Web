<!DOCTYPE html>
<?php require("init.php");
 require("header.php"); 
$user = registration($link);?>

<html>
<body>

<section class="signup spad">
        <div class="container">
        <?php if(empty($_SESSION['login']) or (empty($_SESSION['id']))) { ?>
            <div class="row">
                <div class="col-lg-6">
                    <div class="login__form">
                        <h3>Sign Up</h3>
                        <form action="registration.php?w=reg" method="POST">
                            <div class="input__item">
                            <input required type="text" name="login" placeholder="Логин">
                                <span class="icon_mail"></span>
                            </div>
                            <div class="input__item">
                            <input required type="password" name="password" placeholder="Пароль">
                                <span class="icon_profile"></span>
                            </div>
                            <div class="input__item">
                            <input required type="text" name="FIO" placeholder="ФИО">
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
            if ($w=="reg") {?>
            <div class="errortext"><?=$user?></div>
            <?php }?>
                            <button type="submit" class="site-btn">Login Now</button>
                        </form>
                        <?php }
        else
        {
            header("Location: index.php");
        } ?>
                        <h5>Already have an account? <a href="login.php">Log In!</a></h5>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </section>

    
    <?php require("footer.php"); ?>
    </body>
</html>
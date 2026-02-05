<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Anime Template">
    <meta name="keywords" content="Anime, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>STAR NEWS</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@300;400;500;600;700;800;900&display=swap"
    rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/plyr.css" type="text/css">
    <link rel="stylesheet" href="css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
</head>

<body>
    <!-- Page Preloder -->
  

    <!-- Header Section Begin -->
   <header class="header">
        <div class="container">
            <div class="row">
                <div class="col-lg-2">
                    <div class="header__logo">
<big><a href="./index.html" style = "color: white" >STAR NEWS</a></big>
                       
                       
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="header__nav">
                        <nav class="header__menu mobile-menu">
                            <ul>
                                <li class="active"><a href="./index.php">Homepage</a></li>
								   <li><a href="./about.php">About</a></li>
                                
                                <li><a href="#">Account <span class="arrow_carrot-down"></span></a>
                                    <ul class="dropdown">
                                    <?php if (empty($_SESSION['login']) or empty($_SESSION['id'])){?>
                                    <li><a href="login.php">Login</a></li>
                                  <li><a href="registration.php">Sign Up</a></li>
                                  <?php }
                                  else{?>
                                    <li><a color="red" ><?=$_SESSION['FIO']?></a></li>
                                    <li><a href="logout.php">Выход</a></li>
                                  <?php }?>
                                    </ul>
                                </li>
                             <?php 
                             if ($is_admin == 1) { ?>
                               <li><a href="add.php">Добавить новость</a></li>
                               <?php } ?>


                            </ul>
                        </nav>
                    </div>
                </div>
                </div>
            </div>
            <div id="mobile-menu-wrap"></div>
        </div>
    </header>
    <br><br>
    <!-- Header End -->
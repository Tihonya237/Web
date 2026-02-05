<?php
    require("init.php");
    if(!empty($_SESSION['login']) and !empty($_SESSION['id']) and $is_admin==1)
    {
        $id=$_GET['id'];
        delete_news($link,$id);
        header("Location: index.php");
    }
    else
    {
        header("Location: index.php");
    }
?>
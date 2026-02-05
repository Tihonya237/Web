<?php
    session_start();
    $link=mysqli_connect('localhost', 'root', '', 'site');
    if ($link->connect_errno)
    {
        echo "Unable to connect to MySQL: (" . $mysqli->connect_errno . ")" . $mysqli->connect_error;
    }
    require("functions.php");
    if(!empty($_SESSION['login']) and !empty($_SESSION['id']) and $_SESSION['admin'] == 1)
  {
    $is_admin = 1;
  }
  else
  {
    $is_admin = 0;
  }
?>
<?php
    function show_all_news($link, $start, $limit)
    {
        $result = mysqli_query($link, "SELECT * FROM news ORDER BY data DESC LIMIT $start, $limit") or die("Ошибка подключения к БД" . mysqli_error($link));
        return $result;
    }

    function show_one_news($link, $id)
    {
        $result = mysqli_query($link, "SELECT * FROM news WHERE id=$id") or die("Ошибка подключения к БД" . mysqli_error($link));
        if($result->num_rows!=1){die();}
        return $result;
    }

    function login($link)
    {
        if(isset($_POST['login']))
        {
            $login = $_POST['login'];
        }
        if(isset($_POST['password']))
        {
            $password = $_POST['password'];
        }
        if(empty($password))
        {
            return "Заполнены не все поля";
            exit(1);
        }

        $stmt= $link->prepare("SELECT * FROM users WHERE login=?");
        //Связываем параметр с меткой
        $stmt->bind_param("s", $login);
        //Отсылаем запрос к БД
        $stmt->execute();

        //Связываем переменную с результатом запроса
        $result = $stmt->get_result();

        $myrow = $result->fetch_assoc();
        if(empty($myrow["login"]))
        {
            return "Введен неверный логин или пароль";
            exit(1);
        }
        else
        {
            if($myrow['password'] == $password)
            {
                $_SESSION['login'] = $myrow['login'];
                $_SESSION['id'] = $myrow['id'];
                $_SESSION['FIO'] = $myrow['FIO'];
                $_SESSION['admin'] = $myrow['admin'];
            }
            else
            {
                return "Введен неверный логин или пароль";
                exit(1);
            }
        }
    } 

    function add_news($link)
    {
        if(isset($_POST['title']))
        {
            $title = $_POST['title'];
            if($title == '')
            {
                unset($title);
            }
        }
        if(isset($_POST['anonce']))
        {
            $anonce = $_POST['anonce'];
            if($anonce == '')
            {
                unset($anonce);
            }
        }
        if(isset($_POST['text']))
        {
            $text = $_POST['text'];
            if($text == '')
            {
                unset($text);
            }
        }
        if(isset($_POST['img']))
        {
            $img = $_POST['img'];
            if($img == '')
            {
                unset($img);
            }
        }
        if(empty($title) or empty($anonce) or empty($text) or empty($img))
        {
            ?>
            <div style = "color: white">
            <?php 
            return "Заполнены не все поля";
            exit(1);
            ?>
            </div>
            <?php
        }
        else
        {
            if($stmt=$link->prepare("INSERT into news (title, anonce, text, img) VALUES (?, ?, ?, ?)"))
            {
                $stmt->bind_param("ssss", $title, $anonce, $text, $img);
                $stmt->execute();
                ?>
                <div style = "color: white">
                <?php 
                return "Новость успешно добавлена!";
                exit(0);
                ?>
                </div>
                <?php
            }
            else
            { 
                return "Ошибка запроса к БД";
                exit(1);
            }
        }
    }
    
    function edit_news($link, $id)
    {
        if(isset($_POST['title']))
        {
            $title = $_POST['title'];
            if($title == '')
            {
                unset($title);
            }
        }
        if(isset($_POST['anonce']))
        {
            $anonce = $_POST['anonce'];
            if($anonce == '')
            {
                unset($anonce);
            }
        }
        if(isset($_POST['text']))
        {
            $text = $_POST['text'];
            if($text == '')
            {
                unset($text);
            }
        }
        if(isset($_POST['img']))
        {
            $img = $_POST['img'];
            if($img == '')
            {
                unset($img);
            }
        }
        if(empty($title) and empty($data) and empty($anonce) and empty($text) and empty($img))
        {
            return "Заполните хотя бы одно поле";
            exit(1);
        }
        else
        {
            $flag = 1;
            if(!empty($title))
            {
                if($stmt = $link->prepare("UPDATE news SET title = ? WHERE id=?"))
                {
                    mysqli_stmt_bind_param($stmt, "ss", $title, $id);
                    mysqli_stmt_execute($stmt);
                }
                else $flag = 0;
            }
            if(!empty($anonce))
            {
                if($stmt = $link->prepare("UPDATE news SET anonce = ? WHERE id=?"))
                {
                    mysqli_stmt_bind_param($stmt, "ss", $anonce, $id);
                    mysqli_stmt_execute($stmt);
                }
                else $flag = 0;
            }
            if(!empty($text))
            {
                if($stmt = $link->prepare("UPDATE news SET text = ? WHERE id=?"))
                {
                    mysqli_stmt_bind_param($stmt, "ss", $text, $id);
                    mysqli_stmt_execute($stmt);
                }
                else $flag = 0;
            }
            if(!empty($img))
            {
                if($stmt = $link->prepare("UPDATE news SET img = ? WHERE id=?"))
                {
                    mysqli_stmt_bind_param($stmt, "ss", $img, $id);
                    mysqli_stmt_execute($stmt);
                }
                else $flag = 0;
            }
            if($flag==1)
            {
                return "Новость успешно обновлена!";
                exit(0);
            }
            else
            {
                return "Ошибка запроса к БД";
                exit(1);
            }
        }
    }

    function delete_news($link, $id)
    {
        $link->query("DELETE from news WHERE news.id='$id'");
    }

    function registration($link)
    {
        if(isset($_POST['login']))
        {
            $login = $_POST['login'];
            if($login == '')
            {
                unset($login);
            }
        }

        if(isset($_POST['password']))
        {
            $password = $_POST['password'];
            if($password == '')
            {
                unset($password);
            }
        }
        if(isset($_POST['FIO']))
        {
            $FIO = $_POST['FIO'];
            if($FIO == '')
            {
                unset($FIO);
            }
        }
        if(empty($login) or empty($FIO) or empty($password))
        {
            return "Заполнены не все поля";
            exit(1);
        }
        else
        {
            $result = mysqli_query($link, "SELECT * FROM users where login ='$login'");
            $myrow = mysqli_fetch_array($result);
            if($myrow==NULL)
            {
                $stmt = $link->prepare("INSERT into users(login, password, FIO) values(?,?,?)");
                $stmt->bind_param("sss", $login, $password, $FIO);
                $stmt->execute();
                login($link);
                header("Location: index.php");
                exit(0);
            }
            else
            {
                return "Пользователь с данным логином уже зарегистрирован";
                exit(1);
            }
        }
    }

    function pagination($length, $page) {
        if($length < 5) foreach(range(1, $length) as $p) echo '<a href="index.php?page='.$p.'">'.$p.' </a>';

        if($length > 4 && $page < 5) foreach(range(1, 5) as $p) echo '<a href="index.php?page='.$p.'">'.$p.' </a>';

        if($length-5 < 5 && $page > 5 && $length-5 > 0) foreach(range($length-4, $length) as $p) echo '<a href="index.php?page='.$p.'">'.$p.' </a>';

        if($length > 4 && $length-5 < 5 && $page == 5) foreach(range($page-2, $length) as $p) echo '<a href="index.php?page='.$p.'">'.$p.' </a>';

        if($length > 4 && $length-5 > 5 && $page >= 5 && $page <= $length-4) foreach(range($page-2, $page+2) as $p) echo '<a href="index.php?page='.$p.'">'.$p.' </a>';

        if($length > 4 && $length-5 > 5 && $page > $length-4) foreach(range($length-4, $length) as $p) echo '<a href="index.php?page='.$p.'">'.$p.' </a>';
    }
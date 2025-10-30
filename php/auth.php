<?php
if(
    isset($_POST['email']) && !empty($_POST['email']) &&
    isset($_POST['password']) && !empty($_POST['password'])
){
    require_once '../db/conn.php';
    $checkUser = $conn->query("SELECT * FROM users where email = '$_POST[email]'");
    $checkUser=$checkUser->fetch();
    
    if ($checkUser) {
        $pass=$checkUser['password'];
        if(password_verify($_POST['password'], $pass)){
            session_start();
            $_SESSION['id'] =$checkUser['id'];
            header('location: lk_user.php');
        } else {
            session_start();
            $_SESSION['err']= 'Неверный email или пароль!';
            header('location: authPage.php');
        }
    } else {
        session_start();
        $_SESSION['err']= 'Неверный email или пароль!';
        header('location: authPage.php');
    }
}
?>
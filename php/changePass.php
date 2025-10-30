<?php
if(
    isset($_POST['oldPass']) && !empty($_POST['oldPass']) &&
    isset($_POST['newPass']) && !empty($_POST['newPass']) &&
    isset($_POST['newRepeatPass']) && !empty($_POST['newRepeatPass']) 
){
    session_start();
    require_once '../db/conn.php';
    $getPass=$conn->prepare("select password from users where id=?");
    $getPass->execute([$_SESSION['id']]);
    $getPass=$getPass->fetch();
    if(!password_verify($_POST['oldPass'], $getPass['password'])){
        $_SESSION['errPass']='Старый пароль не совпадает';
        $location = '../php/lk_user.php';

    }
    if($_POST['newPass'] !== $_POST['newRepeatPass']){
        $_SESSION['errPass'] = 'Пароли не совпадают';
        $location = '../php/lk_user.php';
    }
    if(password_verify($_POST['oldPass'], $getPass['password']) && $_POST['newPass']
    === $_POST['newRepeatPass']){
    $newPass = password_hash($_POST['newPass'], PASSWORD_DEFAULT);
    $sendPass = $conn-> prepare("update users set password=? where id = ?");
    if($sendPass->execute($newPass, $_SESSION['id'])){
        $_SESSION['okPass']='Пароль успешно изменен';
    } else{
        $_SESSION['errPass'] = 'Ошибка изменения паролей';
    }
}
} else{
    $_SESSION['errPass'] = 'Ошибка изменения пароля';
}
header('location: ../php/lk_user.php');
?>
<?php
if (isset($_POST['fio']) && !empty($_POST['fio']) &&
    isset($_POST['phone']) && !empty($_POST['phone']) &&
    isset($_POST['email']) && !empty($_POST['email'])
) {
    session_start();
    require_once '../db/conn.php';
    $newData = $conn-> prepare("update users set fio=?, phone=?, email=?
    where id = ?");
    if ($newData-> execute([$_POST['fio'], $_POST['phone'], $_POST['email'],
    $_SESSION['id']])){
        $_SESSION['ok'] = 'Данные успешно изменены';
    } else{
        $_SESSION['error'] = 'Не удалось изменить данные';
    }
} else {
    $_SESSION['error'] = 'Некорректно отправлены данные';
}

header('location: ../php/lk_user.php');
?>
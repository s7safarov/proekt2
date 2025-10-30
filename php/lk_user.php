<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="../css/lk_user.css">
</head>

<body>
    <?php
    session_start();
    require_once '../db/conn.php';
    $userData=$conn->prepare("SELECT * FROM users where id=?");
    $userData->execute([$_SESSION['id']]);
    $userData=$userData->fetch();
    ?>
    <h2>Личный кабинет</h2>
    <?
    if (!empty($_SESSION['okPass'])) {
        echo  $_SESSION['okPass'];
        unset($_SESSION['okPass']);
    }
    if (!empty($_SESSION['errPass'])) {
        echo  $_SESSION['errPass'];
        unset($_SESSION['errPass']);
    }
    ?>
    <form action="../php/changeData.php" method="post" class="form">
        <div class="form-group">
            <label for="">ФИО</label>
            <input type="text" name="fio" value="<?=$userData["fio"];?>">
        </div>
        <div class="form-group">
            <label for="">Номер телефона</label>
            <input type="text" name="phone" value="<?= $userData["phone"];?>">
        </div>
        <div class="form-group">
            <label for="">Эл. почта</label>
            <input type="text" name="email" value="<?=$userData["email"];?>">
        </div>
        <input type="submit" value="Сохранить изменения">
    </form>



    <form action="../php/changePass.php" method="post">
        <div class="form-group">
            <label for="">Старый пароль</label>
            <input type="password" name="oldPass"
            placeholder="********">
        </div>
        <div class="form-group">
            <label for="">Новый пароль</label>
            <input type="password" name="newPass"
            placeholder="********">
        </div>
        <div class="form-group">
            <label for="">Повторите новый пароль</label>
            <input type="password" name="newRepeatPass"
            placeholder="********">
        </div>
        <input type="submit" value="Сохранить изменения" class="button">
    </form>
</body>
</html>
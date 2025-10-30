<?php
if(isset($_POST['fio']) && !empty($_POST['fio']) &&
isset($_POST['email']) && !empty($_POST['email']) &&
isset($_POST['phone']) && !empty($_POST['phone']) &&
isset($_POST['password']) && !empty($_POST['password'])
){
    require_once('../db/conn.php');

    $checkUser = $conn->query("SELECT * FROM users where email = '$_POST[email]' ");
    $checkUser = $checkUser->fetch();

    if($checkUser){
        session_start();
        $_SESSION['errEmail'] = 'Данные email уже зарегистрирован!';
        $location = 'regPage.php';
    } else{
        $password=password_hash($_POST ['password'], PASSWORD_DEFAULT);
        $user = $conn->prepare("INSERT into users (fio, email, phone, password) values (?, ?, ?, ?)");
        $user->execute(array($_POST['fio'], $_POST['email'], $_POST['phone'],$password));
        if($user){
            //id нового пользователя
            $userId = $conn->lastInsertId();
            //Папка пользователя
            $users_dir = '../users/'; 
            $user_folder = $users_dir . $userId;

            if (!file_exists($user_folder)){
                if (mkdir($user_folder)){
                    $avatar_folder = $user_folder . '/avatar';
                    $files_folder = $user_folder . '/files';

                    mkdir($avatar_folder);
                    mkdir($files_folder);
                
            } else {
                session_start();
                $_SESSION['regFail'] = 'Папка пользователя уже существует';
                $location = 'regPage.php';
            }
        } else {
                session_start();
                $_SESSION['regFail'] = 'Папка пользователя уже существует';
                $location = 'regPage.php';
            }
        }
    }
}

header('location:regPage.php');
?>
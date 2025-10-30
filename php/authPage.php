<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gorilla Gym</title>
    <link rel="stylesheet" href="../css/regPage.css">
    <link rel="icon" href="../media/favicon.png" type="image/x-icon">
</head>
<body>
    <header>
        <div class="title">
            <a href="../index.html" class="GG" onclick="ym(104316742,'reachGoal','696969')">GORILLA<br>GYM</a>
            <img src="../media/Star.png" class="logo" alt="">
        </div>
        <nav class="nav">
            <a href="../aboutus.html" onclick="ym(104316742,'reachGoal','693369')">О нас</a>
            <a href="">Информация</a>
            <a href="">Каталог</a>
            <a href="">Новости</a>
            <a href="">Услуги</a>
        </nav>
        
    </header>
    <main class="main">
        <section class="first-section">
            <div class="regform">
    <h1>Вход</h1>
    <div class="regform-box">
        <form action="auth.php" method="POST" onsubmit="ym(104316742,'reachGoal','698869')">
            <input type="text" placeholder="Email" name="email" class="str" required>
            <input type="password" placeholder="Пароль" name="password" class="str" required>
            <input type="submit" value="Войти" class="button-str"> 
            <p class="ques">Нет аккаунта ?</p> 
            <a href="regPage.php" class="but-str">Зарегистрироваться</a>
                <?php
                session_start();
                if(isset($_SESSION['err'])){
                    echo $_SESSION['err'];
                    unset($_SESSION['err']);
                }

                if (isset($_GET['regOk'])) {
                    echo $_GET['regOk'];
                    header ('location: authPage.php');
                }
            ?> 
        </form>
    </div>       
     
    </main>

   <footer class="footer">
        <div class="footer-box">
            <a href="" class="number">8 (888) 888-88-88</a>
            <div class="social">
                <a href=""><img src="../media/tg.png" alt=""></a>
                <a href=""><img src="../media/vk.png" alt=""></a>
            </div>
            <div class="god-help">
                <a href="">© Фитнес-центр “Gorilla Gym” 2025</a>
                <a href="">Бог в помощь</a>
            </div>
        </div>

    </footer>
</body>
</html>
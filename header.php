<?php
// header.php - общий заголовок сайта + шапка + подключение стилей/скриптов
// Ожидает что переменная $title определена до include.
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($title ?? 'Сайт', ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="/css/style.css"/>
    <link rel="stylesheet" href="/css/header.css"/>
    <link rel="stylesheet" href="/css/index.css"/>
    <script src="/js/header.js" defer></script>
</head>
<body>
<header class="header">
    <div class="burger">
        <svg class="logo__link-burger" width="40" height="40" viewBox="0 0 40 40" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M10 12.5556H30" stroke="#34001C" stroke-width="1.66667" stroke-linecap="round"
                stroke-linejoin="round" />
            <path d="M10 20.3333H30" stroke="#34001C" stroke-width="1.66667" stroke-linecap="round"
                stroke-linejoin="round" />
            <path d="M10 28.1111H30" stroke="#34001C" stroke-width="1.66667" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    </div>
    <a href="index.php" class="logo">DB</a>
    <nav class="menu__nav">
        <ul>
            <li><a class="theme" href="themeOne.php">Theme One</a></li>
            <li><a class="theme" href="#">Theme Two</a></li>
            <li><a class="theme" href="#">Theme Three</a></li>
        </ul>
    </nav>
</header>
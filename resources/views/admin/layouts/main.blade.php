<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AdminLTE | Блог</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Верхняя панель (оставлена только кнопка-бургер) -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Боковое меню (очищено под будущие разделы: Посты, Категории, Теги) -->
    @include('admin.includes.sidebar')

    <!-- Основной контент страницы -->
    @yield('content')

    <!-- Футер -->
    <footer class="main-footer">
        <strong>Blog</strong>
    </footer>

    <aside class="control-sidebar control-sidebar-dark"></aside>
</div>
</body>
</html>
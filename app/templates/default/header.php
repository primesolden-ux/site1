<?php
$currentUri = $_SERVER['REQUEST_URI'];
$cartCount = 0; // Будет обновляться через JavaScript

// Если есть данные корзины в сессии, используем их
if (isset($_SESSION['cart_count'])) {
    $cartCount = $_SESSION['cart_count'];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'AutoParts - Магазин автозапчастей' ?></title>
    <link rel="stylesheet" href="/assets/css/main.css">
    <style>
        /* Нотификации */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 5px;
            z-index: 10000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .notification-success { background: #27ae60; color: white; }
        .notification-error { background: #e74c3c; color: white; }
        .notification-info { background: #3498db; color: white; }
        
        /* Header */
        .header {
            background: #2c3e50;
            color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 0;
        }
        
        .logo a {
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .logo a::before {
            content: "🚗";
            font-size: 1.5rem;
        }
        
        /* Поиск и каталог */
        .search-container {
            display: flex;
            align-items: center;
            flex: 1;
            max-width: 600px;
            margin: 0 2rem;
        }
        
        .catalog-dropdown {
            position: relative;
        }
        
        .catalog-btn {
            background: #34495e;
            color: white;
            border: none;
            border-right: 1px solid #4a6572;
            border-radius: 5px 0 0 5px;
            padding: 12px 20px;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            height: 48px;
            white-space: nowrap;
            transition: background 0.3s;
        }
        
        .catalog-btn:hover {
            background: #3d566e;
        }
        
        .catalog-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            min-width: 280px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            border-radius: 5px;
            padding: 10px 0;
            display: none;
            z-index: 1000;
        }
        
        .catalog-dropdown:hover .catalog-menu {
            display: block;
        }
        
        .catalog-menu a {
            display: block;
            padding: 12px 20px;
            color: #2c3e50;
            text-decoration: none;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .catalog-menu a:hover {
            background: #3498db;
            color: white;
            transform: translateX(5px);
        }
        
        .catalog-menu a:last-child {
            border-bottom: none;
        }
        
        .search-form {
            display: flex;
            flex: 1;
        }
        
        .search-form input {
            flex: 1;
            border: none;
            border-radius: 0 5px 5px 0;
            padding: 12px 20px;
            font-size: 14px;
            height: 48px;
            background: white;
            color: #2c3e50;
        }
        
        .search-form input::placeholder {
            color: #95a5a6;
        }
        
        .search-form button {
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 0 5px 5px 0;
            padding: 12px 25px;
            cursor: pointer;
            font-size: 14px;
            height: 48px;
            transition: background 0.3s;
        }
        
        .search-form button:hover {
            background: #c0392b;
        }
        
        /* Действия в header */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .auth-links, .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .account-link, .login-link, .register-link, .cart-link {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
        }
        
        .account-link:hover, .login-link:hover, .register-link:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .cart-link {
            background: #e74c3c;
            position: relative;
        }
        
        .cart-link:hover {
            background: #c0392b;
        }
        
        .cart-count {
            background: #f39c12;
            color: white;
            border-radius: 50%;
            padding: 0.2rem 0.5rem;
            font-size: 0.75rem;
            min-width: 20px;
            text-align: center;
            font-weight: bold;
        }
        
        /* User dropdown */
        .user-dropdown {
            position: relative;
        }
        
        .user-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .user-link:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .user-menu-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            min-width: 200px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            border-radius: 5px;
            padding: 10px 0;
            display: none;
            z-index: 1000;
        }
        
        .user-dropdown:hover .user-menu-dropdown {
            display: block;
        }
        
        .user-menu-dropdown a {
            display: block;
            padding: 12px 20px;
            color: #2c3e50;
            text-decoration: none;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s;
        }
        
        .user-menu-dropdown a:hover {
            background: #3498db;
            color: white;
        }
        
        .user-menu-dropdown a:last-child {
            border-bottom: none;
            color: #e74c3c;
        }
        
        .user-menu-dropdown a:last-child:hover {
            background: #e74c3c;
            color: white;
        }
        
        /* Адаптивность */
        @media (max-width: 768px) {
            .header-top {
                flex-direction: column;
                gap: 1rem;
            }
            
            .search-container {
                margin: 0;
                width: 100%;
                max-width: none;
            }
            
            .header-actions {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-top">
                <div class="logo">
                    <a href="/">AutoParts</a>
                </div>
                
                <div class="search-container">
                    <div class="catalog-dropdown">
                        <button class="catalog-btn">
                            📁 Каталог
                        </button>
                        <div class="catalog-menu">
                            <a href="/catalog">Все товары</a>
                            <a href="/search?q=шины">Шины и диски</a>
                            <a href="/search?q=аккумуляторы">Аккумуляторы</a>
                            <a href="/search?q=масла">Масла и жидкости</a>
                            <a href="/search?q=тормозные+диски">Тормозная система</a>
                            <a href="/search?q=фильтры">Фильтры</a>
                            <a href="/search?q=свечи">Свечи зажигания</a>
                            <a href="/search?q=амортизаторы">Подвеска</a>
                        </div>
                    </div>
                    
                    <form action="/search" method="GET" class="search-form">
                        <input type="text" name="q" placeholder="Поиск по OEM, VIN или названию..." required>
                        <button type="submit">🔍 Найти</button>
                    </form>
                </div>
                
                <div class="header-actions">
                    <?php if (!empty($_SESSION['user_id'])): ?>
                        <!-- Пользователь авторизован -->
                        <div class="user-dropdown">
                            <a href="/profile" class="user-link">
                                👤 <?= htmlspecialchars($_SESSION['user_name'] ?? 'Пользователь') ?>
                            </a>
                            <div class="user-menu-dropdown">
                                <a href="/profile">Личный кабинет</a>
                                <a href="/profile/orders">Мои заказы</a>
                                <a href="/profile/settings">Настройки</a>
                                <a href="/logout">Выйти</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Гость -->
                        <div class="auth-links">
                            <a href="/login" class="login-link">👤 Войти</a>
                            <a href="/register" class="register-link">📝 Регистрация</a>
                        </div>
                    <?php endif; ?>
                    
                    <a href="/cart" class="cart-link">
                        🛒 Корзина
                        <span class="cart-count"><?= $cartCount ?></span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="main">
        <div class="container">
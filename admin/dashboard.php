<?php
    require_once '../includes/config.php';
    require_once '../includes/auth.php';

    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }

    $user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель управления | Белый Замок</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-dashboard">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="main-content">
        <header class="top-bar">
            <h1>Обзор панели управления</h1>
        </header>
        
        <main class="content-area">
            <section class="welcome-card">
                <h2>Добро пожаловать, <?php echo htmlspecialchars($user['username']); ?>!</h2>
                <p>Управляйте контентом сайта молочной продукции "Белый Замок"</p>
            </section>
            
            <section class="stats-grid">
                <article class="stat-card">
                    <span class="stat-icon">📊</span>
                    <div class="stat-info">
                        <h3>Посетители сегодня</h3>
                        <span class="stat-number">1</span>
                    </div>
                </article>
                
                <article class="stat-card">
                    <span class="stat-icon">🥛</span>
                    <div class="stat-info">
                        <h3>Всего продуктов</h3>
                        <span class="stat-number">3</span>
                    </div>
                </article>
                
                <article class="stat-card">
                    <span class="stat-icon">🎯</span>
                    <div class="stat-info">
                        <h3>Активные акции</h3>
                        <span class="stat-number">3</span>
                    </div>
                </article>
            </section>
            
            <section class="quick-actions">
                <h3>Быстрые действия</h3>
                <div class="actions-grid">
                    <a href="edit_content.php" class="action-card">
                        <span class="action-icon">✏️</span>
                        <p class="action-text">Редактировать главную страницу</p>
                    </a>
                    
                    <a href="manage_products.php" class="action-card">
                        <span class="action-icon">➕</span>
                        <p class="action-text">Добавить новый продукт</p>
                    </a>
                    
                    <a href="manage_promotions.php" class="action-card">
                        <span class="action-icon">📢</span>
                        <p class="action-text">Создать акцию</p>
                    </a>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
<?php
    if (!isset($conn)) {
        require_once '../includes/config.php';
        require_once '../includes/auth.php';
    }

    $user = getCurrentUser();
?>
<div class="sidebar">
    <div class="logo">
        <h2>Белый Замок</h2>
        <p>Панель управления</p>
    </div>
    
    <nav class="main-nav">
        <ul>
            <li><a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <span>📊</span> Обзор</a>
            </li>
            <li><a href="edit_content.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'edit_content.php' ? 'active' : ''; ?>">
                <span>✏️</span> Редактировать контент</a>
            </li>
            <li><a href="manage_products.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_products.php' ? 'active' : ''; ?>">
                <span>🥛</span> Управление продуктами</a>
            </li>
            <li><a href="manage_promotions.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_promotions.php' ? 'active' : ''; ?>">
                <span>🎯</span> Акции и новости</a>
            </li>
            <li><a href="../index.php" target="_blank">
                <span>👁️</span>Посмотреть сайт</a>
            </li>
        </ul>
    </nav>
    
    <div class="user-info">
        <p>Вы вошли как: <strong><?php echo htmlspecialchars($user['username']); ?></strong></p>
        <a href="logout.php" class="btn-logout">Выйти</a>
    </div>
</div>
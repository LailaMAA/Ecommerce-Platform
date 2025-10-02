<?php
if (!isset($_SESSION)) {
    session_start();
}

// Le cart count devrait être passé depuis le contrôleur
$cartCount = isset($cartCount) ? $cartCount : 0;
if (!isset($cartCount) && class_exists('Cart')) {
    // Fallback si Cart est déjà chargé
    try {
        if (isset($db)) {
            $cart = new Cart($db);
            $cartCount = $cart->getItemCount();
        }
    } catch (Exception $e) {
        $cartCount = 0;
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) : 'CuteShop 💖' ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <img src="logo.php?width=50&height=50" alt="CuteShop" class="logo-img">
                    CuteShop
                </a>
                <div class="search-bar">
                    <form method="GET" action="index.php">
                        <input type="text" name="search" placeholder="Chercher des produits ... " 
                               value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <a href="index.php?page=cart" class="cart-icon">
                    <i class="fas fa-shopping-bag"></i>
                    Mon Panier
                    <?php if ($cartCount > 0): ?>
                        <span class="cart-count"><?= $cartCount ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="nav">
        <div class="container">
            <div class="nav-menu">
                <a href="index.php" class="nav-link <?= (!isset($_GET['page']) || $_GET['page'] == 'home') ? 'active' : '' ?>">
                    🏠 Accueil
                </a>
                <?php if (isset($categories)): ?>
                    <?php 
                    // Reset le pointeur si c'est un PDOStatement
                    if ($categories instanceof PDOStatement) {
                        try {
                            $categories->execute();
                        } catch (Exception $e) {
                            // Ignore si déjà exécuté
                        }
                    }
                    while ($category = $categories->fetch(PDO::FETCH_ASSOC)): 
                    ?>
                        <a href="index.php?page=category&id=<?= $category['id'] ?>" 
                           class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'category' && isset($_GET['id']) && $_GET['id'] == $category['id']) ? 'active' : '' ?>">
                            <?= htmlspecialchars($category['description']) ?>
                        </a>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Messages de session -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="message success">
            <i class="fas fa-check-circle"></i>
            <?= htmlspecialchars($_SESSION['success_message']) ?>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="message error">
            <i class="fas fa-exclamation-circle"></i>
            <?= htmlspecialchars($_SESSION['error_message']) ?>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['form_errors'])): ?>
        <div class="message error">
            <i class="fas fa-exclamation-triangle"></i>
            <ul>
                <?php foreach ($_SESSION['form_errors'] as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php unset($_SESSION['form_errors']); ?>
    <?php endif; ?>
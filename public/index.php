<?php
// Démarrer la session
if (!isset($_SESSION)) {
    session_start();
}

// Inclure les fichiers nécessaires avec les bons chemins
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../controllers/HomeController.php';
require_once __DIR__ . '/../controllers/ProductController.php';
require_once __DIR__ . '/../controllers/CartController.php';
require_once __DIR__ . '/../controllers/OrderController.php';

try {
    // Initialiser la connexion à la base de données
    $database = new Database();
    $db = $database->getConnection();
    
    // Récupérer le nombre d'articles dans le panier pour le header
    $cart = new Cart($db);
    $cartCount = $cart->getItemCount();
    
    // Récupérer la page demandée
    $page = isset($_GET['page']) ? $_GET['page'] : 'home';

    // Router
    switch ($page) {
        case 'home':
            $controller = new HomeController($db);
            $controller->index();
            break;
            
        case 'product':
            $controller = new ProductController($db);
            $controller->details();
            break;
            
        case 'category':
            $controller = new ProductController($db);
            $controller->category();
            break;
            
        case 'cart':
            $controller = new CartController($db);
            $action = isset($_GET['action']) ? $_GET['action'] : 'index';
            
            if ($action === 'add') {
                $controller->add();
            } elseif ($action === 'update') {
                $controller->update();
            } elseif ($action === 'remove') {
                $controller->remove();
            } else {
                $controller->index();
            }
            break;
            
        case 'checkout':
            $controller = new OrderController($db);
            $controller->checkout();
            break;
            
        case 'process_order':
            $controller = new OrderController($db);
            $controller->processOrder();
            break;
            
        case 'confirmation':
            $controller = new OrderController($db);
            $controller->confirmation();
            break;
            
        default:
            // Page 404
            header('HTTP/1.0 404 Not Found');
            $page_title = 'Page non trouvée';
            require_once __DIR__ . '/../views/layouts/header.php';
            ?>
            <section class="products-section">
                <div class="container">
                    <div class="text-center">
                        <h2 class="section-title">Page non trouvée 😿</h2>
                        <p>Désolé, la page que vous recherchez n'existe pas.</p>
                        <a href="index.php" class="btn-primary">Retour à l'accueil</a>
                    </div>
                </div>
            </section>
            <?php
            require_once __DIR__ . '/../views/layouts/footer.php';
            break;
    }
    
} catch (Exception $e) {
    // Gérer les erreurs
    $_SESSION['error_message'] = "Une erreur s'est produite : " . $e->getMessage();
    $page_title = 'Erreur';
    require_once __DIR__ . '/../views/layouts/header.php';
    ?>
    <section class="products-section">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">Oups ! Une erreur s'est produite 😿</h2>
                <p>Quelque chose ne va pas. Veuillez réessayer plus tard ou contactez notre support.</p>
                <p style="color: #999; font-size: 0.9em; margin-top: 20px;">
                    <?= htmlspecialchars($e->getMessage()) ?>
                </p>
                <a href="index.php" class="btn-primary">Retour à l'accueil</a>
            </div>
        </div>
    </section>
    <?php
    require_once __DIR__ . '/../views/layouts/footer.php';
}
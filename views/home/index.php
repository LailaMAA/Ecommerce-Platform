
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Bienvenue dans l'univers CuteShop ! 💕</h1>
        <p>Découvrez notre collection de produits adorables et tendance pour femmes et filles</p>
        <a href="#products" class="btn-primary">Découvrir nos produits ✨</a>
    </div>
</section>

<!-- Products Section -->
<section class="products-section" id="products">
    <div class="container">
        <h2 class="section-title"><?= htmlspecialchars($page_title) ?></h2>
        
        <div class="product-grid fade-in">
            <?php if ($products->rowCount() > 0): ?>
                <?php while ($product = $products->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="product-card">
                        <div class="sparkle" style="top: <?= rand(10, 20) ?>px; right: <?= rand(10, 25) ?>px;">✨</div>
                        
                        <a href="index.php?page=product&id=<?= $product['id'] ?>" class="product-image">
                            <?php if (!empty($product['image'])): ?>
                                <img src="images/products/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['nom']) ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 15px;">
                            <?php else: ?>
                                <?php
                                $emojis = [1 => '👗', 2 => '✨', 3 => '👜', 4 => '🌙'];
                                echo $emojis[$product['categorie_id']] ?? '💖';
                                ?>
                            <?php endif; ?>
                        </a>
                        
                        <h3 class="product-name">
                            <a href="index.php?page=product&id=<?= $product['id'] ?>" style="text-decoration: none; color: inherit;">
                                <?= htmlspecialchars($product['nom']) ?>
                            </a>
                        </h3>
                        
                        <p class="product-description">
                            <?= nl2br(htmlspecialchars(substr($product['description'], 0, 100))) ?>
                            <?= strlen($product['description']) > 100 ? '...' : '' ?>
                        </p>
                        
                        <div class="product-price"><?= number_format($product['prix'], 2, ',', ' ') ?>€</div>
                        
                        <form method="POST" action="index.php?page=cart&action=add" class="add-to-cart-form">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn-add-cart">
                                <i class="fas fa-heart"></i> Ajouter au panier
                            </button>
                        </form>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align: center; grid-column: 1 / -1; padding: 40px;">
                    <h3>Aucun produit trouvé 😢</h3>
                    <p>Essayez une autre recherche ou parcourez nos catégories !</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

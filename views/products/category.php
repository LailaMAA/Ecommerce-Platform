
<section class="products-section">
    <div class="container">
        <h2 class="section-title"><?php echo htmlspecialchars($current_category['nom']); ?> ✨</h2>
        <?php if ($products->rowCount() == 0): ?>
            <div class="text-center">
                <h3>Aucun produit trouvé dans cette catégorie 😢</h3>
                <p>Explorez nos autres catégories pour trouver des produits adorables !</p>
                <a href="index.php" class="btn-primary">Retour à l'accueil</a>
            </div>
        <?php else: ?>
            <div class="product-grid fade-in">
                <?php while ($product = $products->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="product-card">
                        <div class="sparkle" style="top: <?php echo rand(10, 20); ?>px; right: <?php echo rand(10, 25); ?>px;">✨</div>
                        <a href="index.php?page=product&id=<?php echo $product['id']; ?>" class="product-image">
                            <?php if (!empty($product['image'])): ?>
                                <img src="images/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['nom']); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 15px;">
                            <?php else: ?>
                                <?php
                                $emojis = [1 => '👗', 2 => '✨', 3 => '👜', 4 => '🌙'];
                                echo $emojis[$product['categorie_id']] ?? '💖';
                                ?>
                            <?php endif; ?>
                        </a>
                        <h3 class="product-name">
                            <a href="index.php?page=product&id=<?php echo $product['id']; ?>" style="text-decoration: none; color: inherit;">
                                <?php echo htmlspecialchars($product['nom']); ?>
                            </a>
                        </h3>
                        <p class="product-description">
                            <?php echo nl2br(htmlspecialchars(substr($product['description'], 0, 100))); ?>
                            <?php echo strlen($product['description']) > 100 ? '...' : ''; ?>
                        </p>
                        <div class="product-price"><?php echo number_format($product['prix'], 2, ',', ' '); ?>€</div>
                        <form method="POST" action="index.php?page=cart&action=add" class="add-to-cart-form">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn-add-cart">
                                <i class="fas fa-heart"></i> Ajouter au panier
                            </button>
                        </form>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="products-section">
    <div class="container">
        <h2 class="section-title">Mon Panier 🛍️</h2>
        
        <?php if (!empty($cartItems)): ?>
            <div class="cart-container">
                <?php foreach ($cartItems as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <?php if (!empty($item['image'])): ?>
                                <img src="images/products/<?= htmlspecialchars($item['image']) ?>" alt="">
                            <?php else: ?>
                                💖
                            <?php endif; ?>
                        </div>
                        
                        <div class="cart-item-details">
                            <h3><?= htmlspecialchars($item['nom']) ?></h3>
                            <p class="item-price"><?= number_format($item['prix'], 2, ',', ' ') ?>€ / unité</p>
                            
                            <div class="quantity-controls">
                                <form method="POST" action="index.php?page=cart&action=update" style="display: inline;">
                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                    <input type="hidden" name="quantity" value="<?= max(1, $item['quantity'] - 1) ?>">
                                    <button type="submit" class="quantity-btn">-</button>
                                </form>
                                
                                <span class="quantity-display"><?= $item['quantity'] ?></span>
                                
                                <form method="POST" action="index.php?page=cart&action=update" style="display: inline;">
                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                    <input type="hidden" name="quantity" value="<?= $item['quantity'] + 1 ?>">
                                    <button type="submit" class="quantity-btn">+</button>
                                </form>
                            </div>
                            
                            <p class="item-total">
                                Total : <?= number_format($item['prix'] * $item['quantity'], 2, ',', ' ') ?>€
                            </p>
                        </div>
                        
                        <div class="cart-item-actions">
                            <a href="index.php?page=cart&action=remove&id=<?= $item['id'] ?>" 
                               class="btn-remove" 
                               onclick="return confirm('Supprimer cet article ?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div class="cart-total">
                    Total du panier : <?= number_format($total, 2, ',', ' ') ?>€
                </div>
                
                <div class="cart-actions">
                    <a href="index.php" class="btn-continue-shopping">
                        <i class="fas fa-arrow-left"></i> Continuer mes achats
                    </a>
                    <a href="index.php?page=checkout" class="btn-primary">
                        <i class="fas fa-credit-card"></i> Passer commande
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-cart">
                <div class="empty-cart-icon">🛍️</div>
                <h3>Votre panier est vide</h3>
                <p>Découvrez nos produits adorables et ajoutez-les à votre panier !</p>
                <a href="index.php" class="btn-primary">Commencer mes achats</a>
            </div>
        <?php endif; ?>
    </div>
</section>
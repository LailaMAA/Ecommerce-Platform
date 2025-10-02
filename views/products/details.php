
<section class="products-section">
    <div class="container">
        <div class="product-details">
            <div class="product-detail-grid">
                <div class="product-images">
                    <div class="main-image">
                        <?php if (!empty($product['image'])): ?>
                            <img src="images/products/<?= htmlspecialchars($product['image']) ?>" 
                                 alt="<?= htmlspecialchars($product['nom']) ?>" id="main-image">
                        <?php else: ?>
                            <div class="placeholder-image">
                                <?php
                                $emojis = [1 => '👗', 2 => '✨', 3 => '👜', 4 => '🌙'];
                                echo $emojis[$product['categorie_id']] ?? '💖';
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php
                    $additional_images = !empty($product['images_supplementaires']) ? json_decode($product['images_supplementaires'], true) : [];
                    if (!empty($additional_images)):
                    ?>
                        <div class="thumbnail-gallery">
                            <?php if (!empty($product['image'])): ?>
                                <img src="images/products/<?= htmlspecialchars($product['image']) ?>" 
                                     alt="Main image" 
                                     class="thumbnail active"
                                     onclick="changeMainImage('images/products/<?= htmlspecialchars($product['image']) ?>')">
                            <?php endif; ?>
                            <?php foreach ($additional_images as $img): ?>
                                <img src="images/products/<?= htmlspecialchars($img) ?>" 
                                     alt="Additional image" 
                                     class="thumbnail"
                                     onclick="changeMainImage('images/products/<?= htmlspecialchars($img) ?>')">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="product-info">
                    <h1 class="product-title"><?= htmlspecialchars($product['nom']) ?></h1>
                    <div class="product-category">
                        <i class="fas fa-tag"></i>
                        <?= htmlspecialchars($product['categorie_nom']) ?>
                    </div>
                    <div class="product-price-large"><?= number_format($product['prix'], 2, ',', ' ') ?>€</div>
                    
                    <div class="product-description-full">
                        <?= nl2br(htmlspecialchars($product['description'])) ?>
                    </div>
                    
                    <div class="product-stock">
                        <?php if ($product['stock'] > 0): ?>
                            <span class="stock-available">
                                <i class="fas fa-check-circle"></i>
                                En stock (<?= $product['stock'] ?> disponibles)
                            </span>
                        <?php else: ?>
                            <span class="stock-unavailable">
                                <i class="fas fa-times-circle"></i>
                                Rupture de stock
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($product['stock'] > 0): ?>
                        <form method="POST" action="index.php?page=cart&action=add" class="add-to-cart-form-detail">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <div class="quantity-selector">
                                <label for="quantity">Quantité :</label>
                                <div class="quantity-controls">
                                    <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">-</button>
                                    <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?= $product['stock'] ?>" class="quantity-input">
                                    <button type="button" class="quantity-btn" onclick="changeQuantity(1)">+</button>
                                </div>
                            </div>
                            <button type="submit" class="btn-add-cart-large">
                                <i class="fas fa-heart"></i> Ajouter au panier
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>


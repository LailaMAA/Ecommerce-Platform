
<section class="products-section">
    <div class="container">
        <div class="confirmation-container">
            <div class="confirmation-header">
                <div class="success-icon">🎉</div>
                <h1>Commande confirmée !</h1>
                <p>Merci pour votre commande, <?= htmlspecialchars($order['nom_client']) ?> ! 💕</p>
            </div>
            
            <div class="order-info">
                <h2>Détails de votre commande</h2>
                <div class="order-details">
                    <div class="detail-row">
                        <span class="label">Numéro de commande :</span>
                        <span class="value">#CU<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Date :</span>
                        <span class="value"><?= date('d/m/Y à H:i', strtotime($order['created_at'])) ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Email :</span>
                        <span class="value"><?= htmlspecialchars($order['email_client']) ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Statut :</span>
                        <span class="value"><?= htmlspecialchars($order['statut']) ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Total :</span>
                        <span class="value total-amount"><?= number_format($order['total'], 2, ',', ' ') ?>€</span>
                    </div>
                </div>
            </div>
            
            <div class="order-items">
                <h3>Articles commandés</h3>
                <?php foreach ($order['details'] as $item): ?>
                    <div class="confirmation-item">
                        <div class="item-image">
                            <?php if (!empty($item['image'])): ?>
                                <img src="images/products/<?= htmlspecialchars($item['image']) ?>" alt="">
                            <?php else: ?>
                                💖
                            <?php endif; ?>
                        </div>
                        <div class="item-details">
                            <h4><?= htmlspecialchars($item['produit_nom']) ?></h4>
                            <p>Quantité : <?= $item['quantite'] ?></p>
                            <p class="item-price"><?= number_format($item['prix_unitaire'], 2, ',', ' ') ?>€ / unité</p>
                        </div>
                        <div class="item-total">
                            <?= number_format($item['prix_unitaire'] * $item['quantite'], 2, ',', ' ') ?>€
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="next-steps">
                <h3>Prochaines étapes</h3>
                <div class="steps">
                    <div class="step">
                        <div class="step-icon">📧</div>
                        <div class="step-content">
                            <h4>Confirmation par email</h4>
                            <p>Un email de confirmation va être envoyé à <?= htmlspecialchars($order['email_client']) ?></p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-icon">📦</div>
                        <div class="step-content">
                            <h4>Préparation</h4>
                            <p>Votre commande sera préparée dans les 24h</p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-icon">🚚</div>
                        <div class="step-content">
                            <h4>Expédition</h4>
                            <p>Livraison gratuite sous 2-3 jours ouvrés</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="confirmation-actions">
                <a href="index.php" class="btn-primary">
                    <i class="fas fa-home"></i> Retour à l'accueil
                </a>
                <a href="index.php?page=category&id=1" class="btn-secondary">
                    <i class="fas fa-shopping-bag"></i> Continuer mes achats
                </a>
            </div>
        </div>
    </div>
</section>

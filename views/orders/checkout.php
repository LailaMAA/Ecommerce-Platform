
<section class="products-section">
    <div class="container">
        <h2 class="section-title">Finaliser ma commande 💳</h2>
        
        <div class="checkout-grid">
            <!-- Formulaire de commande -->
            <div class="checkout-form">
                <h3>Informations de livraison</h3>
                <form method="POST" action="index.php?page=process_order">
                    <div class="form-group">
                        <label for="nom_client">Nom complet *</label>
                        <input type="text" id="nom_client" name="nom_client" required 
                               value="<?= htmlspecialchars($_SESSION['form_data']['nom_client'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email_client">Email *</label>
                        <input type="email" id="email_client" name="email_client" required 
                               value="<?= htmlspecialchars($_SESSION['form_data']['email_client'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="telephone_client">Téléphone</label>
                        <input type="tel" id="telephone_client" name="telephone_client" 
                               value="<?= htmlspecialchars($_SESSION['form_data']['telephone_client'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="adresse_client">Adresse de livraison *</label>
                        <textarea id="adresse_client" name="adresse_client" rows="4" required><?= htmlspecialchars($_SESSION['form_data']['adresse_client'] ?? '') ?></textarea>
                    </div>
                    
                    <h3 style="margin-top: 30px;">Informations de paiement (simulation)</h3>
                    <p style="color: #666; font-style: italic; margin-bottom: 20px;">
                        <i class="fas fa-info-circle"></i> 
                        Ceci est une simulation - aucun paiement réel ne sera effectué
                    </p>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="type_carte">Type de carte</label>
                            <select id="type_carte" name="type_carte" required>
                                <option value="">Choisir...</option>
                                <option value="visa" <?= ($_SESSION['form_data']['type_carte'] ?? '') === 'visa' ? 'selected' : '' ?>>Visa</option>
                                <option value="mastercard" <?= ($_SESSION['form_data']['type_carte'] ?? '') === 'mastercard' ? 'selected' : '' ?>>Mastercard</option>
                                <option value="amex" <?= ($_SESSION['form_data']['type_carte'] ?? '') === 'amex' ? 'selected' : '' ?>>American Express</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="numero_carte">Numéro de carte</label>
                            <input type="text" id="numero_carte" name="numero_carte" 
                                   placeholder="1234 5678 9012 3456" 
                                   pattern="[0-9\s]{13,19}" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="expiry">Date d'expiration</label>
                            <input type="text" id="expiry" name="expiry" 
                                   placeholder="MM/AA" pattern="[0-9]{2}/[0-9]{2}" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="text" id="cvv" name="cvv" 
                                   placeholder="123" pattern="[0-9]{3,4}" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-primary btn-full-width">
                        <i class="fas fa-credit-card"></i> 
                        Confirmer ma commande (<?= number_format($total, 2, ',', ' ') ?>€)
                    </button>
                </form>
            </div>
            
            <!-- Résumé de commande -->
            <div class="order-summary">
                <h3>Résumé de commande</h3>
                <div class="summary-items">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="summary-item">
                            <span class="item-name"><?= htmlspecialchars($item['nom']) ?></span>
                            <span class="item-quantity">x<?= $item['quantity'] ?></span>
                            <span class="item-price"><?= number_format($item['prix'] * $item['quantity'], 2, ',', ' ') ?>€</span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="summary-total">
                    <div class="total-line">
                        <span>Sous-total</span>
                        <span><?= number_format($total, 2, ',', ' ') ?>€</span>
                    </div>
                    <div class="total-line">
                        <span>Livraison</span>
                        <span>Gratuite 🎉</span>
                    </div>
                    <div class="total-line final-total">
                        <span>Total</span>
                        <span><?= number_format($total, 2, ',', ' ') ?>€</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php unset($_SESSION['form_data']); ?>

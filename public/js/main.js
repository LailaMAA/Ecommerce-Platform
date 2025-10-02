// public/js/main.js - Fonctionnalités JavaScript pour CuteShop

document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

function initializeApp() {
    setupQuantityControls();
    setupFormValidation();
    setupAjaxCart();
    setupAnimations();
    setupSearchEnhancements();
    setupImageGallery();
    setupNotifications();
}

// Gestion des contrôles de quantité
function setupQuantityControls() {
    const quantityInput = document.getElementById('quantity');
    if (quantityInput) {
        window.changeQuantity = function(change) {
            const currentValue = parseInt(quantityInput.value);
            const newValue = Math.max(1, currentValue + change);
            const maxValue = parseInt(quantityInput.getAttribute('max')) || 999;

            quantityInput.value = Math.min(newValue, maxValue);
            quantityInput.style.transform = 'scale(1.1)';
            setTimeout(() => {
                quantityInput.style.transform = 'scale(1)';
            }, 200);
        };
    }

    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('input', function() {
            const value = parseInt(this.value);
            const min = parseInt(this.getAttribute('min')) || 1;
            const max = parseInt(this.getAttribute('max')) || 999;

            if (isNaN(value) || value < min) {
                this.value = min;
            } else if (value > max) {
                this.value = max;
            }
        });
    });
}

// Configuration AJAX pour le panier
function setupAjaxCart() {
    document.querySelectorAll('.add-to-cart-form, .add-to-cart-form-detail').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const button = this.querySelector('.btn-add-cart, .btn-add-cart-large');
            const originalText = button.innerHTML;
            const productId = this.querySelector('input[name="product_id"]').value;
            const quantity = this.querySelector('input[name="quantity"]').value;

            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ajout...';
            button.disabled = true;

            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', quantity);
            formData.append('ajax', '1');

            fetch('index.php?page=cart&action=add', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    button.innerHTML = '<i class="fas fa-check"></i> Ajouté !';
                    button.style.background = '#28a745';
                    updateCartCount(data.cart_count);
                    showNotification(data.message, 'success');
                    animateCartIcon();
                } else {
                    throw new Error(data.message || 'Erreur lors de l\'ajout');
                }
            })
            .catch(error => {
                button.innerHTML = '<i class="fas fa-exclamation"></i> Erreur';
                button.style.background = '#dc3545';
                showNotification('Erreur lors de l\'ajout au panier', 'error');
            })
            .finally(() => {
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.style.background = '';
                    button.disabled = false;
                }, 2000);
            });
        });
    });

    // AJAX pour les boutons de quantité dans le panier
    document.querySelectorAll('.cart-item .quantity-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            const quantityInput = form.querySelector('input[name="quantity"]');
            const quantityDisplay = form.querySelector('.quantity-display');
            const itemTotal = form.closest('.cart-item').querySelector('.item-total');

            const formData = new FormData(form);
            formData.append('ajax', '1');

            fetch(form.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const newQuantity = parseInt(quantityInput.value);
                    quantityDisplay.textContent = newQuantity;
                    updateCartCount(data.cart_count);
                    document.querySelector('.cart-total').textContent = `Total du panier : ${formatPrice(data.new_total)}€`;
                    itemTotal.textContent = `Total : ${formatPrice(data.new_total / data.cart_count)}€`; // Simplified for demo
                    showNotification('Panier mis à jour', 'success');
                    if (newQuantity === 0) {
                        form.closest('.cart-item').remove();
                        if (!document.querySelector('.cart-item')) {
                            document.querySelector('.cart-container').innerHTML = `
                                <div class="empty-cart">
                                    <div class="empty-cart-icon">🛍️</div>
                                    <h3>Votre panier est vide</h3>
                                    <p>Découvrez nos produits adorables et ajoutez-les à votre panier !</p>
                                    <a href="index.php" class="btn-primary">Commencer mes achats</a>
                                </div>`;
                        }
                    }
                } else {
                    showNotification('Erreur lors de la mise à jour', 'error');
                }
            })
            .catch(error => {
                showNotification('Erreur lors de la mise à jour', 'error');
            });
        });
    });
}

function updateCartCount(count) {
    const cartCount = document.querySelector('.cart-count');
    if (cartCount) {
        cartCount.textContent = count;
        cartCount.style.transform = 'scale(1.3)';
        cartCount.style.background = '#FF1493';
        setTimeout(() => {
            cartCount.style.transform = 'scale(1)';
            cartCount.style.background = '#FFD700';
        }, 300);
        cartCount.style.display = count > 0 ? 'flex' : 'none';
    }
}

function animateCartIcon() {
    const cartIcon = document.querySelector('.cart-icon');
    if (cartIcon) {
        cartIcon.style.transform = 'scale(1.1)';
        cartIcon.style.boxShadow = '0 8px 25px rgba(255, 105, 180, 0.5)';
        setTimeout(() => {
            cartIcon.style.transform = '';
            cartIcon.style.boxShadow = '';
        }, 300);
    }
}

function formatPrice(price) {
    return Number(price).toFixed(2).replace('.', ',');
}

function setupFormValidation() {
    const checkoutForm = document.querySelector('form[action*="process_order"]');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            if (!validateCheckoutForm(this)) {
                e.preventDefault();
            } else {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement...';
                    submitBtn.disabled = true;
                }
            }
        });
        setupRealTimeValidation(checkoutForm);
    }
}

function validateCheckoutForm(form) {
    const requiredFields = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;

    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            showFieldError(field, 'Ce champ est requis');
            isValid = false;
        } else {
            clearFieldError(field);
            if (field.type === 'email' && !isValidEmail(field.value)) {
                showFieldError(field, 'Format d\'email invalide');
                isValid = false;
            }
            if (field.name === 'numero_carte' && !isValidCardNumber(field.value)) {
                showFieldError(field, 'Numéro de carte invalide');
                isValid = false;
            }
            if (field.name === 'expiry' && !isValidExpiry(field.value)) {
                showFieldError(field, 'Date d\'expiration invalide (MM/AA)');
                isValid = false;
            }
            if (field.name === 'cvv' && !isValidCVV(field.value)) {
                showFieldError(field, 'CVV invalide');
                isValid = false;
            }
        }
    });

    return isValid;
}

function setupRealTimeValidation(form) {
    const emailField = form.querySelector('input[type="email"]');
    if (emailField) {
        emailField.addEventListener('blur', function() {
            if (this.value && !isValidEmail(this.value)) {
                showFieldError(this, 'Format d\'email invalide');
            } else {
                clearFieldError(this);
            }
        });
    }

    const cardNumberField = form.querySelector('input[name="numero_carte"]');
    if (cardNumberField) {
        cardNumberField.addEventListener('input', function() {
            let value = this.value.replace(/\s/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = '';
            for (let i = 0; i < value.length; i++) {
                if (i > 0 && i % 4 === 0) {
                    formattedValue += ' ';
                }
                formattedValue += value[i];
            }
            this.value = formattedValue;
            if (value.length >= 13 && !isValidCardNumber(value)) {
                showFieldError(this, 'Numéro de carte invalide');
            } else {
                clearFieldError(this);
            }
        });
    }

    const expiryField = form.querySelector('input[name="expiry"]');
    if (expiryField) {
        expiryField.addEventListener('input', function() {
            let value = this.value.replace(/[^0-9]/gi, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            this.value = value;
            if (value.length === 5 && !isValidExpiry(value)) {
                showFieldError(this, 'Date d\'expiration invalide (MM/AA)');
            } else {
                clearFieldError(this);
            }
        });
    }

    const cvvField = form.querySelector('input[name="cvv"]');
    if (cvvField) {
        cvvField.addEventListener('input', function() {
            if (this.value && !isValidCVV(this.value)) {
                showFieldError(this, 'CVV invalide');
            } else {
                clearFieldError(this);
            }
        });
    }
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidCardNumber(number) {
    const digits = number.replace(/\s/g, '');
    return digits.length >= 13 && digits.length <= 19 && /^\d+$/.test(digits);
}

function isValidExpiry(expiry) {
    const regex = /^(0[1-9]|1[0-2])\/[0-9]{2}$/;
    if (!regex.test(expiry)) return false;
    const [month, year] = expiry.split('/').map(Number);
    const currentYear = new Date().getFullYear() % 100;
    const currentMonth = new Date().getMonth() + 1;
    return month >= 1 && month <= 12 && year >= currentYear && (year > currentYear || month >= currentMonth);
}

function isValidCVV(cvv) {
    return /^\d{3,4}$/.test(cvv);
}

function showFieldError(field, message) {
    clearFieldError(field);
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error';
    errorDiv.textContent = message;
    errorDiv.style.color = '#dc3545';
    errorDiv.style.fontSize = '0.875rem';
    errorDiv.style.marginTop = '5px';
    field.parentNode.appendChild(errorDiv);
    field.style.borderColor = '#dc3545';
}

function clearFieldError(field) {
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
    field.style.borderColor = '';
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `message ${type}`;
    notification.textContent = message;
    notification.style.position = 'fixed';
    notification.style.top = '100px';
    notification.style.right = '20px';
    notification.style.zIndex = '10000';
    notification.style.animation = 'fadeIn 0.5s ease-out';
    document.body.appendChild(notification);
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

function setupAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '50px'
    });

    document.querySelectorAll('.product-card').forEach(card => {
        observer.observe(card);
    });

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

function setupSearchEnhancements() {
    const searchInput = document.querySelector('.search-bar input');
    if (searchInput) {
        searchInput.addEventListener('focus', function() {
            this.parentElement.style.boxShadow = '0 0 0 3px rgba(255, 105, 180, 0.3)';
        });
        searchInput.addEventListener('blur', function() {
            this.parentElement.style.boxShadow = '';
        });
    }
}

function setupImageGallery() {
    // Placeholder for future image gallery functionality
    // Could be used for product detail page with multiple images
}

function setupNotifications() {
    document.querySelectorAll('.message').forEach(message => {
        setTimeout(() => {
            message.remove();
        }, 5000);
    });
}
# CuteShop - Boutique Féminine

## Description
CuteShop is a feminine e-commerce platform designed for women and girls, featuring a cute and trendy aesthetic with products like clothing, cosmetics, accessories, and lifestyle items. Built with PHP, MySQL, and a simplified MVC architecture, it allows users to browse products, filter by category, add items to a cart, and simulate the checkout process with a girly, pastel-colored design enhanced by animations and Font Awesome icons.

## Features
- **Homepage**: Displays a hero section and a dynamic product grid with images or category-specific emojis, searchable via a search bar.
- **Category Filtering**: Filter products by categories (e.g., Mode & Vêtements, Beauté & Cosmétiques) via the navigation menu.
- **Product Details**: View detailed product information, including image, description, stock, and a quantity selector for adding to the cart.
- **Cart Management**: Add, update, or remove items in the cart with AJAX for a seamless experience, with real-time total calculation.
- **Checkout Process**: Simulated checkout with a form for customer details and payment information (card number, expiry, CVV), with real-time validation.
- **Order Confirmation**: Displays order details, including customer information, items, and delivery steps.
- **Responsive Design**: Uses a custom CSS with pastel colors (`#FF69B4`, `#FFB6C1`, `#FFF0F5`), gradients, and animations (sparkles, fade-ins).
- **AJAX Enhancements**: Cart actions (add, update) use AJAX for real-time updates without page reloads.
- **Error Handling**: Includes 404 and general error pages for invalid routes or server issues.

## Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (e.g., Apache with mod_rewrite enabled)
- Browser with JavaScript enabled

## Installation
1. Clone the repository:
   ```bash
   git clone <repository-url>
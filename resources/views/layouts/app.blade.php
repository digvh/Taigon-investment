<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Taigon Investments - IT Solutions & Hardware Store Tanzania')">
    <title>@yield('title', 'Taigon Investments')</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


   <style>
/* ============================================================
   ROOT VARIABLES & RESET
   ============================================================ */
:root {
    --primary: #0ea5e9;
    --primary-dark: #0369a1;
    --primary-light: #38bdf8;
    --primary-glow: rgba(14, 165, 233, 0.25);
    --accent: #f97316;
    --accent-glow: rgba(249, 115, 22, 0.3);
    --success: #10b981;
    --success-glow: rgba(16, 185, 129, 0.25);
    --danger: #ef4444;
    --danger-glow: rgba(239, 68, 68, 0.25);
    --warning: #f59e0b;
    --warning-glow: rgba(245, 158, 11, 0.25);
    --info: #8b5cf6;
    --info-glow: rgba(139, 92, 246, 0.25);
    --bg-dark: #0f172a;
    --bg-mid: #1e293b;
    --surface: #ffffff;
    --surface-muted: #f8fafc;
    --border: #e2e8f0;
    --text-dark: #0f172a;
    --text-mid: #475569;
    --text-light: #94a3b8;
    --radius-sm: 8px;
    --radius-md: 12px;
    --radius-lg: 16px;
    --radius-xl: 24px;
    --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
    --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1);
    --shadow-xl: 0 20px 25px -5px rgba(0,0,0,0.1);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    color: var(--text-dark);
    line-height: 1.5;
    min-height: 100vh;
}

.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 1.5rem;
}

a { text-decoration: none; }
ul { list-style: none; }

/* ============================================================
   BUTTONS
   ============================================================ */
.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.8rem 2rem;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    text-decoration: none;
    border: none;
    border-radius: 2rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px var(--primary-glow);
}
.btn-primary:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
}

.btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.8rem 2rem;
    background: var(--surface-muted);
    color: var(--text-dark);
    text-decoration: none;
    border: 1px solid var(--border);
    border-radius: 2rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}
.btn-secondary:hover {
    background: var(--border);
}

.btn-danger {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.8rem 2rem;
    background: var(--danger);
    color: white;
    text-decoration: none;
    border: none;
    border-radius: 2rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}
.btn-danger:hover {
    background: #dc2626;
}

.btn-block {
    width: 100%;
    justify-content: center;
    padding: 0.85rem;
    font-size: 1rem;
}

/* ============================================================
   ALERTS
   ============================================================ */
.alert {
    padding: 1rem;
    border-radius: var(--radius-md);
    margin-bottom: 1rem;
}
.alert-success {
    background: #d1fae5;
    color: #065f46;
    border-left: 4px solid var(--success);
}
.alert-error {
    background: #fee2e2;
    color: #991b1b;
    border-left: 4px solid var(--danger);
}
.alert-warning {
    background: #fef3c7;
    color: #92400e;
    border-left: 4px solid var(--warning);
}
.alert-info {
    background: #dbeafe;
    color: #1e40af;
    border-left: 4px solid var(--primary);
}

/* ============================================================
   TOAST NOTIFICATION
   ============================================================ */
.toast {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    background: white;
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-xl);
    padding: 1rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    z-index: 1100;
    transform: translateX(400px);
    transition: transform 0.3s ease;
    border-left: 4px solid var(--success);
}
.toast.show {
    transform: translateX(0);
}
.toast i {
    font-size: 1.2rem;
    color: var(--success);
}

/* ============================================================
   AUTHENTICATION PAGES (Login, Register, Reset)
   ============================================================ */
.auth-container {
    max-width: 460px;
    margin: 2rem auto;
}
.auth-card {
    background: white;
    border-radius: 28px;
    box-shadow: var(--shadow-xl);
    overflow: hidden;
}
.auth-header {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    padding: 2rem;
    text-align: center;
    color: white;
}
.auth-header h1 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}
.auth-header p {
    font-size: 0.85rem;
    opacity: 0.9;
}
.auth-body {
    padding: 2rem;
}
.auth-footer {
    text-align: center;
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border);
    font-size: 0.85rem;
    color: var(--text-mid);
}
.auth-footer a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
}
.auth-footer a:hover {
    text-decoration: underline;
}

/* Form Elements */
.form-group {
    margin-bottom: 1.25rem;
}
.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    font-size: 0.85rem;
    color: var(--text-dark);
}
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 0.85rem 1rem;
    border: 1.5px solid var(--border);
    border-radius: 14px;
    font-size: 0.95rem;
    font-family: inherit;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px var(--primary-glow);
}
.form-group .error {
    display: block;
    font-size: 0.8rem;
    color: var(--danger);
    margin-top: 0.25rem;
}

.form-options {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
}
.remember-me {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
    color: var(--text-mid);
    cursor: pointer;
}
.remember-me input {
    width: 16px;
    height: 16px;
    cursor: pointer;
}
.forgot-link {
    font-size: 0.85rem;
    color: var(--primary);
    text-decoration: none;
}
.forgot-link:hover {
    text-decoration: underline;
}

.two-columns {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

/* ============================================================
   PRODUCT CARDS
   ============================================================ */
.product-card {
    background: white;
    border-radius: var(--radius-lg);
    overflow: hidden;
    transition: all 0.3s;
    border: 1px solid var(--border);
    position: relative;
}
.product-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
    border-color: var(--primary-light);
}
.product-card .badge-stock {
    position: absolute;
    top: 0.75rem;
    left: 0.75rem;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 0.25rem 0.75rem;
    border-radius: 2rem;
    z-index: 2;
}
.badge-stock.low-stock {
    background: var(--accent);
    color: white;
}
.badge-stock.out-of-stock {
    background: var(--danger);
    color: white;
}
.product-card .card-image {
    height: 200px;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    padding: 1rem;
}
.product-card .card-image img {
    max-width: 85%;
    max-height: 85%;
    object-fit: contain;
    transition: transform 0.3s;
}
.product-card:hover .card-image img {
    transform: scale(1.05);
}
.product-card .card-body {
    padding: 1rem 1rem 1.25rem;
}
.product-card .card-body .category {
    font-size: 0.7rem;
    color: var(--primary);
    margin-bottom: 0.5rem;
}
.product-card .card-body .name {
    font-size: 0.9rem;
    font-weight: 600;
    line-height: 1.4;
    min-height: 2.5rem;
    overflow: hidden;
    display: -webkit-box;
    -webkit-box-orient: vertical;
}
.product-card .card-body .name a {
    text-decoration: none;
    color: var(--text-dark);
}
.product-card .card-body .price {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--primary-dark);
    margin: 0.5rem 0;
}
.product-card .card-body .stock-status {
    font-size: 0.7rem;
    margin-bottom: 0.75rem;
}
.stock-status.in-stock { color: var(--success); }
.stock-status.low-stock { color: var(--accent); }
.stock-status.out-of-stock { color: var(--danger); }
.product-card .card-body .actions {
    display: flex;
    gap: 0.5rem;
}
.product-card .card-body .actions .btn-cart {
    flex: 1;
    padding: 0.6rem 0.8rem;
    font-size: 0.8rem;
    justify-content: center;
}
.product-card .card-body .actions .btn-cart.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
.product-card .card-body .actions .btn-view {
    width: 38px;
    background: var(--surface-muted);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: var(--text-mid);
    transition: all 0.3s;
}
.product-card .card-body .actions .btn-view:hover {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1.5rem;
}
.related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 1.5rem;
}

/* ============================================================
   PRODUCT DETAIL PAGE
   ============================================================ */
.product-detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    background: white;
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    border: 1px solid var(--border);
    margin-bottom: 3rem;
}
.product-image-container {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    padding: 3rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border-right: 1px solid var(--border);
}
.product-image-container img {
    width: 100%;
    max-width: 400px;
    height: auto;
    object-fit: contain;
}
.product-info-section {
    padding: 2rem;
}
.product-category-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(14,165,233,0.1);
    color: var(--primary-dark);
    padding: 0.3rem 1rem;
    border-radius: 2rem;
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 1rem;
}
.product-title {
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
}
.product-price {
    font-size: 2rem;
    font-weight: 800;
    color: var(--primary-dark);
    margin: 1rem 0;
}
.product-description {
    color: var(--text-mid);
    line-height: 1.7;
    margin-bottom: 1.5rem;
    padding: 1rem 0;
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
}
.meta-row {
    display: flex;
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--border);
}
.meta-row:last-of-type {
    border-bottom: none;
}
.meta-label {
    width: 120px;
    font-weight: 600;
}
.stock-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.3rem 1rem;
    border-radius: 2rem;
    font-size: 0.8rem;
    font-weight: 600;
}
.stock-badge.in-stock {
    background: #d1fae5;
    color: #065f46;
}
.stock-badge.low-stock {
    background: #fed7aa;
    color: #9a3412;
}
.stock-badge.out-of-stock {
    background: #fee2e2;
    color: #991b1b;
}
.quantity-section {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-bottom: 1rem;
}
.quantity-section label {
    font-weight: 600;
}
.qty-btn {
    width: 40px;
    height: 40px;
    background: var(--surface-muted);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    font-size: 1.2rem;
    font-weight: 600;
    cursor: pointer;
}
.qty-btn:hover {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
}
.qty-input {
    width: 80px;
    height: 40px;
    text-align: center;
    font-size: 1rem;
    font-weight: 600;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-md);
}
.qty-input:focus {
    outline: none;
    border-color: var(--primary);
}
.btn-buy-now {
    width: 100%;
    background: linear-gradient(135deg, var(--success), #059669);
    justify-content: center;
}
.btn-buy-now:hover {
    box-shadow: 0 10px 20px var(--success-glow);
}
.service-info {
    background: var(--surface-muted);
    border-radius: var(--radius-lg);
    padding: 1rem;
    margin-top: 1rem;
}
.service-info p {
    font-size: 0.85rem;
    color: var(--text-mid);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
}
.service-info p i {
    color: var(--primary);
    width: 20px;
}
.service-info p:last-child {
    margin-bottom: 0;
}
.out-of-stock-btn {
    width: 100%;
    justify-content: center;
    opacity: 0.5;
    cursor: not-allowed;
}
.related-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* ============================================================
   PRODUCTS INDEX PAGE
   ============================================================ */
.layout-flex {
    display: flex;
    gap: 2rem;
}
.sidebar {
    width: 280px;
    flex-shrink: 0;
}
.card {
    background: white;
    border-radius: var(--radius-lg);
    border: 1px solid var(--border);
    overflow: hidden;
    margin-bottom: 1.5rem;
}
.card-header {
    padding: 1rem 1.25rem;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    font-weight: 600;
}
.category-list {
    list-style: none;
    padding: 0.5rem 0;
}
.category-list li a {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1.25rem;
    color: var(--text-mid);
    text-decoration: none;
    transition: all 0.2s;
}
.category-list li a:hover {
    background: rgba(14,165,233,0.05);
    color: var(--primary);
}
.category-list li a.active {
    font-weight: 600;
    color: var(--primary);
}
.category-list li a .badge {
    margin-left: auto;
    font-size: 0.7rem;
    background: var(--surface-muted);
    padding: 0.2rem 0.5rem;
    border-radius: 1rem;
    color: var(--text-light);
}
.filter-area {
    padding: 1rem 1.25rem;
}
.filter-row {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 1rem;
}
.filter-row input {
    flex: 1;
    padding: 0.5rem 1rem;
    border: 1.5px solid var(--border);
    border-radius: 12px;
}
.filter-row input:focus {
    outline: none;
    border-color: var(--primary);
}
.filter-btn {
    width: 100%;
    justify-content: center;
}
.clear-link {
    display: block;
    text-align: center;
    margin-top: 0.5rem;
    font-size: 0.8rem;
    color: var(--text-mid);
    text-decoration: none;
}
.clear-link:hover {
    color: var(--primary);
}
.filter-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding: 1rem 1.25rem;
    background: white;
    border-radius: var(--radius-lg);
    border: 1px solid var(--border);
}
.filter-bar .count {
    font-size: 0.85rem;
    color: var(--text-mid);
}
.filter-bar .count strong {
    color: var(--text-dark);
}
.sort-select {
    padding: 0.5rem 1rem;
    border: 1.5px solid var(--border);
    border-radius: 2rem;
    font-size: 0.85rem;
    background: white;
    cursor: pointer;
}
.sort-select:focus {
    outline: none;
    border-color: var(--primary);
}
.no-products {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: var(--radius-lg);
    border: 1px solid var(--border);
}
.no-products i {
    font-size: 4rem;
    color: var(--text-light);
    margin-bottom: 1rem;
}
.no-products h3 {
    font-size: 1.2rem;
}
.no-products p {
    color: var(--text-mid);
}
.pagination-wrap {
    margin-top: 2rem;
}

/* ============================================================
   CART & ORDER PAGES
   ============================================================ */
.cart-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 2rem;
}
.cart-item {
    display: grid;
    grid-template-columns: 3fr 1fr 1.5fr 0.8fr auto;
    align-items: center;
    padding: 1.2rem 1.5rem;
    border-bottom: 1px solid var(--border);
}
.cart-item:last-child {
    border-bottom: none;
}
.cart-item-product {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.cart-item-image {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.cart-item-image img {
    max-width: 80%;
    max-height: 80%;
    object-fit: contain;
}
.cart-item-info h3 {
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}
.cart-item-category {
    font-size: 0.7rem;
    color: var(--primary);
}
.cart-item-price {
    font-weight: 600;
}
.cart-item-subtotal {
    font-weight: 700;
    color: var(--primary-dark);
}
.cart-item-remove {
    color: var(--danger);
    background: none;
    border: none;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.2s;
}
.cart-item-remove:hover {
    color: #dc2626;
}

.empty-cart {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: var(--radius-xl);
    border: 1px solid var(--border);
}
.empty-cart i {
    font-size: 4rem;
    color: var(--text-light);
    margin-bottom: 1rem;
}
.empty-cart h3 {
    font-size: 1.3rem;
    margin-bottom: 0.5rem;
}
.empty-cart p {
    color: var(--text-mid);
    margin-bottom: 1.5rem;
}

.summary-card {
    background: white;
    border-radius: var(--radius-xl);
    border: 1px solid var(--border);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    height: fit-content;
    position: sticky;
    top: 100px;
}
.summary-header {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    padding: 1rem 1.5rem;
    font-weight: 700;
}
.summary-body {
    padding: 1.5rem;
}
.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border);
}
.summary-row.total {
    border-bottom: none;
    padding-top: 1rem;
    margin-top: 0.5rem;
    font-weight: 800;
    font-size: 1.2rem;
    color: var(--primary-dark);
}

/* ============================================================
   HEADER & NAVIGATION (already in header partial)
   ============================================================ */
/* Header styles are already in header.blade.php,
   but we include these here in case you want to move them */
.modern-header {
    background: rgba(255,255,255,0.98);
    backdrop-filter: blur(20px);
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 1px solid rgba(14,165,233,0.15);
    box-shadow: var(--shadow-sm);
}
.header-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    flex-wrap: wrap;
    padding-top: 0.75rem;
    padding-bottom: 0.75rem;
}
.logo-area {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-shrink: 0;
}
.logo-area img {
    height: 45px;
    width: auto;
    border-radius: var(--radius-sm);
}
.logo-text {
    font-weight: 800;
    font-size: 1.3rem;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark), var(--accent));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.main-nav {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
    width: 100%;
    justify-content: center;
    padding-top: 0.5rem;
    border-top: 1px solid var(--border);
    margin-top: 0.5rem;
}
.nav-link {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.6rem 1rem;
    color: var(--text-mid);
    text-decoration: none;
    font-weight: 500;
    font-size: 0.9rem;
    border-radius: var(--radius-md);
    transition: all 0.2s;
    white-space: nowrap;
}
.nav-link:hover,
.nav-link.active {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px var(--primary-glow);
}

.search-wrapper {
    position: relative;
    min-width: 280px;
    flex: 1;
}
.search-wrapper input {
    width: 100%;
    padding: 0.6rem 2.5rem 0.6rem 1rem;
    border: 1.5px solid var(--border);
    border-radius: 2rem;
    font-size: 0.85rem;
    background: white;
    transition: all 0.2s;
}
.search-wrapper input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px var(--primary-glow);
}
.search-wrapper button {
    position: absolute;
    right: 0.5rem;
    top: 50%;
    transform: translateY(-50%);
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    border: none;
    color: white;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.2s;
}
.search-wrapper button:hover {
    transform: translateY(-50%) scale(1.05);
}
.suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-lg);
    max-height: 300px;
    overflow-y: auto;
    z-index: 1000;
    margin-top: 0.5rem;
    display: none;
}
.suggestion-item {
    padding: 0.75rem 1rem;
    cursor: pointer;
    border-bottom: 1px solid var(--border);
}
.suggestion-item:hover {
    background: rgba(14,165,233,0.05);
}
.suggestion-item a {
    text-decoration: none;
    color: inherit;
    display: block;
}

.auth-area {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-shrink: 0;
}
.btn-auth {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.6rem 1.2rem;
    border-radius: 2rem;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.2s;
    white-space: nowrap;
}
.btn-login {
    background: transparent;
    color: var(--primary-dark);
    border: 1.5px solid rgba(14,165,233,0.3);
}
.btn-login:hover {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
}
.btn-track {
    background: linear-gradient(135deg, var(--accent), #ea580c);
    color: white;
    box-shadow: 0 2px 8px var(--accent-glow);
}
.btn-track:hover {
    transform: translateY(-2px);
}
.btn-logout {
    background: transparent;
    color: #dc2626;
    border: 1.5px solid rgba(220,38,38,0.3);
}
.btn-logout:hover {
    background: #dc2626;
    color: white;
}
.welcome-text {
    font-size: 0.85rem;
    color: var(--text-mid);
}
.cart-badge {
    position: absolute;
    top: -8px;
    right: -8px;
    background: var(--danger);
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    font-size: 0.6rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

/* ============================================================
   FOOTER
   ============================================================ */
.footer {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    color: white;
    padding: 3rem 1.5rem 1.5rem;
    margin-top: 3rem;
}
.footer a {
    color: #94a3b8;
    text-decoration: none;
    transition: color 0.3s;
}
.footer a:hover {
    color: var(--primary-light);
}
.footer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-bottom: 2rem;
}
.footer-grid h3 {
    color: var(--primary);
    margin-bottom: 1rem;
}
.footer-grid ul li {
    margin-bottom: 0.5rem;
}
.footer-bottom {
    text-align: center;
    padding-top: 1.5rem;
    border-top: 1px solid #334155;
    color: #64748b;
    font-size: 0.8rem;
}
.social-links {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}
.social-links a {
    color: #94a3b8;
    transition: color 0.3s, transform 0.3s;
    font-size: 1.2rem;
}
.social-links a:hover {
    color: var(--primary-light);
    transform: translateY(-2px);
}

/* ============================================================
   RESPONSIVE BREAKPOINTS
   ============================================================ */
@media (max-width: 1100px) {
    .header-container { flex-wrap: wrap; }
    .main-nav { order: 3; width: 100%; justify-content: center; padding-top: 0.5rem; border-top: 1px solid var(--border); margin-top: 0.5rem; }
    .search-wrapper { flex: 1; min-width: 200px; }
    .nav-link span { display: none; }
    .nav-link { padding: 0.6rem; }
    .product-detail-grid { grid-template-columns: 1fr; }
    .product-image-container { border-right: none; border-bottom: 1px solid var(--border); }
}

@media (max-width: 1024px) {
    .sidebar { width: 100%; }
    .layout-flex { flex-direction: column; }
}

@media (max-width: 900px) {
    .cart-grid { grid-template-columns: 1fr; }
    .summary-card { position: static; margin-top: 2rem; }
    .cart-item { grid-template-columns: 1fr; gap: 0.75rem; }
    .two-columns { grid-template-columns: 1fr; }
}

@media (max-width: 768px) {
    .header-container { padding: 0.75rem 1rem; }
    .logo-text { font-size: 1rem; }
    .logo-area img { height: 35px; }
    .btn-auth span { display: none; }
    .btn-auth { padding: 0.6rem; border-radius: 50%; }
    .auth-container { margin: 1rem auto; }
    .auth-body { padding: 1.5rem; }
    .filter-bar { flex-direction: column; align-items: stretch; }
    .products-grid { grid-template-columns: 1fr; }
    .related-grid { grid-template-columns: 1fr; }
    .product-detail-grid { grid-template-columns: 1fr; }
    .product-image-container { padding: 2rem; }
    .product-info-section { padding: 1.5rem; }
    .product-title { font-size: 1.4rem; }
    .product-price { font-size: 1.5rem; }
}

@media (max-width: 480px) {
    .products-grid { grid-template-columns: 1fr; }
    .auth-container { margin: 0.5rem; }
    .auth-card { border-radius: var(--radius-lg); }
    .auth-header { padding: 1.5rem; }
    .auth-body { padding: 1rem; }
    .form-options { flex-direction: column; gap: 0.75rem; align-items: flex-start; }
}

/* ============================================================
   ANIMATIONS
   ============================================================ */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(24px); }
    to { opacity: 1; transform: translateY(0); }
}
.fade-in-up {
    animation: fadeInUp 0.7s ease both;
}

@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.5; transform: scale(1.2); }
}
.pulse-dot {
    animation: pulse 1.5s infinite;
}
</style>

<!-- Inside the <head> or before closing </body> -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const lazyImages = document.querySelectorAll('.lazy');
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        observer.unobserve(img);
                    }
                });
            });
            lazyImages.forEach(img => observer.observe(img));
        } else {
            // Fallback for older browsers
            lazyImages.forEach(img => {
                img.src = img.dataset.src;
                img.classList.remove('lazy');
            });
        }
    });
</script>
    @stack('styles')
</head>
<body>
    @include('partials.header')

    <main class="container" style="min-height: 60vh; padding-top: 2rem; padding-bottom: 2rem;">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif
        @if(session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Toast Notification -->
    <div id="toast" class="toast">
        <i class="fas fa-check-circle"></i>
        <span id="toastMessage">Success!</span>
    </div>


    @stack('scripts')

    <script>
        // Toast notification
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            const icon = toast.querySelector('i');

            if (type === 'success') {
                icon.className = 'fas fa-check-circle';
                toast.style.borderLeftColor = '#10b981';
            } else if (type === 'error') {
                icon.className = 'fas fa-exclamation-circle';
                toast.style.borderLeftColor = '#ef4444';
            } else if (type === 'warning') {
                icon.className = 'fas fa-exclamation-triangle';
                toast.style.borderLeftColor = '#f59e0b';
            } else {
                icon.className = 'fas fa-info-circle';
                toast.style.borderLeftColor = '#0ea5e9';
            }

            toastMessage.textContent = message;
            toast.classList.add('show');

            clearTimeout(window.toastTimeout);
            window.toastTimeout = setTimeout(() => {
                toast.classList.remove('show');
            }, 4000);
        }

        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.alert').forEach(el => {
                setTimeout(() => {
                    el.style.transition = 'opacity 0.5s';
                    el.style.opacity = '0';
                    setTimeout(() => { el.style.display = 'none'; }, 500);
                }, 5000);
            });
        });

        // Search suggestions (if search input exists)
        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.trim();
                const suggestions = document.getElementById('suggestions');
                if (query.length < 2) {
                    suggestions.style.display = 'none';
                    return;
                }
                fetch(`/search?query=${encodeURIComponent(query)}&suggest=1`)
                    .then(res => res.json())
                    .then(data => {
                        suggestions.innerHTML = '';
                        if (data.length > 0) {
                            suggestions.style.display = 'block';
                            data.forEach(item => {
                                const div = document.createElement('div');
                                div.className = 'suggestion-item';
                                div.innerHTML = `<a href="/products/${item.id}">${item.name}</a>`;
                                suggestions.appendChild(div);
                            });
                        } else {
                            suggestions.style.display = 'none';
                        }
                    });
            });
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.search-wrapper')) {
                    document.getElementById('suggestions').style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = 'QuickPOS — Run Your Business Smarter';
$isSubPage = false;

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="hero-section" id="hero">
        <div class="container hero-grid">
            <div class="hero-content">
                <span class="hero-badge">Smart Point of Sale Software</span>
                <h1 class="hero-title">Run Your Business Smarter with QuickPOS</h1>
                <p class="hero-subtitle">
                    Manage sales, inventory, customers and business performance from one simple and powerful point of sale platform.
                </p>
                <div class="hero-actions">
                    <a href="#contact" class="btn btn-primary btn-lg">Get Started</a>
                    <a href="#features" class="btn btn-secondary btn-lg">Explore Features</a>
                </div>
                <p class="hero-note">Designed for retail stores, cafes, and growing businesses.</p>
            </div>

            <div class="hero-visual">
                <div class="dashboard-frame">
                    <img
                        src="assets/images/pos-dashboard.svg"
                        alt="QuickPOS dashboard mockup showing sample sales, orders, revenue, and inventory statistics"
                        class="dashboard-img"
                        width="720"
                        height="480"
                    >
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section section-padding" id="features">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Everything You Need to Run Your Business</h2>
                <p class="section-subtitle">Powerful tools designed to simplify your daily business operations.</p>
            </div>

            <div class="features-grid">
                <!-- Feature 1: Inventory Management -->
                <article class="feature-card">
                    <div class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                            <line x1="12" y1="22.08" x2="12" y2="12"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">Inventory Management</h3>
                    <p class="feature-description">
                        Keep track of your products, stock levels and inventory operations from one convenient place.
                    </p>
                </article>

                <!-- Feature 2: Sales Analytics -->
                <article class="feature-card">
                    <div class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="20" x2="18" y2="10"/>
                            <line x1="12" y1="20" x2="12" y2="4"/>
                            <line x1="6" y1="20" x2="6" y2="14"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">Sales Analytics</h3>
                    <p class="feature-description">
                        Understand your business performance with clear sales reports and useful business insights.
                    </p>
                </article>

                <!-- Feature 3: Customer Management -->
                <article class="feature-card">
                    <div class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">Customer Management</h3>
                    <p class="feature-description">
                        Organize customer information and build stronger relationships with your customers.
                    </p>
                </article>

                <!-- Feature 4: Easy Integrations -->
                <article class="feature-card">
                    <div class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">Easy Integrations</h3>
                    <p class="feature-description">
                        Connect your business workflows and simplify everyday operations with convenient integrations.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing-section section-padding" id="pricing">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Simple and Transparent Pricing</h2>
                <p class="section-subtitle">Choose a plan that fits your business needs.</p>
            </div>

            <div class="pricing-grid">
                <!-- Plan 1: Basic -->
                <article class="pricing-card">
                    <div class="pricing-header">
                        <h3 class="pricing-plan">Basic</h3>
                        <p class="pricing-price">
                            <span class="price-amount">$19</span><span class="price-period">/month</span>
                        </p>
                    </div>
                    <ul class="pricing-features">
                        <li>Basic sales tracking</li>
                        <li>Product management</li>
                        <li>Essential reporting</li>
                        <li>Basic support</li>
                    </ul>
                    <a href="#contact" class="btn btn-outline btn-block">Get Started</a>
                </article>

                <!-- Plan 2: Pro (Highlighted) -->
                <article class="pricing-card pricing-card-popular">
                    <span class="popular-badge">Most Popular</span>
                    <div class="pricing-header">
                        <h3 class="pricing-plan">Pro</h3>
                        <p class="pricing-price">
                            <span class="price-amount">$49</span><span class="price-period">/month</span>
                        </p>
                    </div>
                    <ul class="pricing-features">
                        <li>Advanced analytics</li>
                        <li>Inventory management</li>
                        <li>Customer management</li>
                        <li>Priority support</li>
                    </ul>
                    <a href="#contact" class="btn btn-primary btn-block">Choose Pro</a>
                </article>

                <!-- Plan 3: Enterprise -->
                <article class="pricing-card">
                    <div class="pricing-header">
                        <h3 class="pricing-plan">Enterprise</h3>
                        <p class="pricing-price">
                            <span class="price-amount">$99</span><span class="price-period">/month</span>
                        </p>
                    </div>
                    <ul class="pricing-features">
                        <li>Advanced business insights</li>
                        <li>Multi-location management</li>
                        <li>Advanced reporting</li>
                        <li>Dedicated support</li>
                    </ul>
                    <a href="#contact" class="btn btn-outline btn-block">Contact Sales</a>
                </article>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section section-padding" id="contact">
        <div class="container">
            <div class="contact-wrapper">
                <div class="section-header">
                    <h2 class="section-title">Let's Talk About Your Business</h2>
                    <p class="section-subtitle">
                        Have questions about QuickPOS? Send us a message and we will be happy to help.
                    </p>
                </div>

                <div class="contact-card">
                    <?php require __DIR__ . '/includes/contact-form.php'; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
if (!isset($pageTitle)) {
    $pageTitle = 'QuickPOS — Smart Point of Sale Software';
}
if (!isset($isSubPage)) {
    $isSubPage = false;
}
$homeHref = $isSubPage ? 'index.php' : '#top';
$featuresHref = $isSubPage ? 'index.php#features' : '#features';
$pricingHref = $isSubPage ? 'index.php#pricing' : '#pricing';
$contactHref = $isSubPage ? 'index.php#contact' : '#contact';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="QuickPOS — Manage sales, inventory, customers and business performance from one simple and powerful point of sale platform.">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body id="top">
    <header class="site-header" id="site-header">
        <div class="container header-inner">
            <a href="<?php echo htmlspecialchars($homeHref, ENT_QUOTES, 'UTF-8'); ?>" class="brand-logo" aria-label="QuickPOS Home">
                <img src="assets/images/quickpos-logo.svg" alt="QuickPOS Logo" width="150" height="34">
            </a>

            <button
                type="button"
                class="nav-toggle"
                id="nav-toggle"
                aria-label="Toggle navigation menu"
                aria-expanded="false"
                aria-controls="primary-navigation"
            >
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>

            <nav class="primary-nav" id="primary-navigation" aria-label="Primary Navigation">
                <ul class="nav-list">
                    <li><a href="<?php echo htmlspecialchars($homeHref, ENT_QUOTES, 'UTF-8'); ?>" class="nav-link">Home</a></li>
                    <li><a href="<?php echo htmlspecialchars($featuresHref, ENT_QUOTES, 'UTF-8'); ?>" class="nav-link">Features</a></li>
                    <li><a href="<?php echo htmlspecialchars($pricingHref, ENT_QUOTES, 'UTF-8'); ?>" class="nav-link">Pricing</a></li>
                    <li><a href="<?php echo htmlspecialchars($contactHref, ENT_QUOTES, 'UTF-8'); ?>" class="nav-link">Contact</a></li>
                </ul>
                <a href="<?php echo htmlspecialchars($contactHref, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary nav-cta">Sign Up</a>
            </nav>
        </div>
    </header>

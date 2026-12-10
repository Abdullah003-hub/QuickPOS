<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = 'Thank You — QuickPOS';
$isSubPage = true;

require_once __DIR__ . '/includes/header.php';
?>

<main class="thank-you-main">
    <section class="thank-you-section section-padding">
        <div class="container">
            <div class="thank-you-card">
                <div class="success-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
                <h1 class="thank-you-title">Thank You for Contacting QuickPOS!</h1>
                <p class="thank-you-message">Your message has been submitted successfully.</p>
                <p class="thank-you-note">
                    We appreciate your interest in QuickPOS. You can return to the main website to explore features and pricing plans.
                </p>
                <div class="thank-you-actions">
                    <a href="index.php" class="btn btn-primary btn-lg">Return to Home</a>
                    <a href="index.php#features" class="btn btn-secondary btn-lg">Explore Features</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

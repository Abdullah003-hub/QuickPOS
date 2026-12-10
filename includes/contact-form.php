<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$contactErrors = isset($_SESSION['contact_errors']) && is_array($_SESSION['contact_errors']) ? $_SESSION['contact_errors'] : [];
$contactOld = isset($_SESSION['contact_old']) && is_array($_SESSION['contact_old']) ? $_SESSION['contact_old'] : [];

// Clear flash data after reading so errors do not persist on manual page refresh
unset($_SESSION['contact_errors'], $_SESSION['contact_old']);

$oldName = isset($contactOld['name']) ? (string)$contactOld['name'] : '';
$oldEmail = isset($contactOld['email']) ? (string)$contactOld['email'] : '';
$oldMessage = isset($contactOld['message']) ? (string)$contactOld['message'] : '';
?>

<?php if (!empty($contactErrors)): ?>
    <div class="form-alert form-alert-error" role="alert" aria-live="polite">
        <strong>Please fix the following issues before submitting:</strong>
        <ul>
            <?php foreach ($contactErrors as $errorText): ?>
                <li><?php echo htmlspecialchars($errorText, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="process_contact.php" method="POST" class="contact-form" novalidate>
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

    <div class="form-group <?php echo isset($contactErrors['name']) ? 'has-error' : ''; ?>">
        <label for="contact-name" class="form-label">Full Name <span class="required-mark" aria-hidden="true">*</span></label>
        <input
            type="text"
            id="contact-name"
            name="name"
            class="form-control"
            placeholder="Enter your full name"
            value="<?php echo htmlspecialchars($oldName, ENT_QUOTES, 'UTF-8'); ?>"
            required
            aria-required="true"
            <?php echo isset($contactErrors['name']) ? 'aria-invalid="true" aria-describedby="name-error"' : ''; ?>
        >
        <?php if (isset($contactErrors['name'])): ?>
            <p class="field-error" id="name-error"><?php echo htmlspecialchars($contactErrors['name'], ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group <?php echo isset($contactErrors['email']) ? 'has-error' : ''; ?>">
        <label for="contact-email" class="form-label">Email Address <span class="required-mark" aria-hidden="true">*</span></label>
        <input
            type="email"
            id="contact-email"
            name="email"
            class="form-control"
            placeholder="Enter your email address"
            value="<?php echo htmlspecialchars($oldEmail, ENT_QUOTES, 'UTF-8'); ?>"
            required
            aria-required="true"
            <?php echo isset($contactErrors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : ''; ?>
        >
        <?php if (isset($contactErrors['email'])): ?>
            <p class="field-error" id="email-error"><?php echo htmlspecialchars($contactErrors['email'], ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group <?php echo isset($contactErrors['message']) ? 'has-error' : ''; ?>">
        <label for="contact-message" class="form-label">Message <span class="required-mark" aria-hidden="true">*</span></label>
        <textarea
            id="contact-message"
            name="message"
            rows="5"
            class="form-control"
            placeholder="Tell us how we can help you"
            required
            aria-required="true"
            <?php echo isset($contactErrors['message']) ? 'aria-invalid="true" aria-describedby="message-error"' : ''; ?>
        ><?php echo htmlspecialchars($oldMessage, ENT_QUOTES, 'UTF-8'); ?></textarea>
        <?php if (isset($contactErrors['message'])): ?>
            <p class="field-error" id="message-error"><?php echo htmlspecialchars($contactErrors['message'], ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
    </div>

    <button type="submit" class="btn btn-primary btn-block">Send Message</button>
</form>

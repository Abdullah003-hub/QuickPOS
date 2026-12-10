<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = 'Sign Up — QuickPOS';
$isSubPage = true;

$errors = [];
$name = '';
$email = '';
$plan = 'Pro';
$signupSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
    $plan = isset($_POST['plan']) && is_string($_POST['plan']) ? trim($_POST['plan']) : 'Pro';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $confirmPassword = isset($_POST['confirm_password']) && is_string($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    if ($name === '') {
        $errors['name'] = 'Please enter your full name or business name.';
    }

    if ($email === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($password === '') {
        $errors['password'] = 'Please create a password.';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters.';
    }

    if ($confirmPassword !== $password) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $signupSuccess = true;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="auth-main">
    <section class="auth-section section-padding">
        <div class="container">
            <div class="auth-card">
                <div class="auth-header">
                    <h1 class="auth-title">Create Your Account</h1>
                    <p class="auth-subtitle">Start managing your business smarter with QuickPOS</p>
                </div>

                <?php if ($signupSuccess): ?>
                    <div class="form-alert form-alert-success" role="status">
                        <strong>Account request received for <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>!</strong>
                        Selected plan: <strong><?php echo htmlspecialchars($plan, ENT_QUOTES, 'UTF-8'); ?></strong>.
                        (Academic demo — no database storage.)
                        <div style="margin-top: 0.75rem;">
                            <a href="login.php" class="btn btn-primary btn-block">Proceed to Login</a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="form-alert form-alert-error" role="alert">
                        <strong>Please fix the following issues:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="signup.php" method="POST" class="contact-form" novalidate>
                    <div class="form-group <?php echo isset($errors['name']) ? 'has-error' : ''; ?>">
                        <label for="signup-name" class="form-label">Full Name / Business Name <span class="required-mark">*</span></label>
                        <input
                            type="text"
                            id="signup-name"
                            name="name"
                            class="form-control"
                            placeholder="Enter your name"
                            value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                        <?php if (isset($errors['name'])): ?>
                            <p class="field-error"><?php echo htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group <?php echo isset($errors['email']) ? 'has-error' : ''; ?>">
                        <label for="signup-email" class="form-label">Email Address <span class="required-mark">*</span></label>
                        <input
                            type="email"
                            id="signup-email"
                            name="email"
                            class="form-control"
                            placeholder="Enter your email address"
                            value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                        <?php if (isset($errors['email'])): ?>
                            <p class="field-error"><?php echo htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="signup-plan" class="form-label">Select Plan</label>
                        <select id="signup-plan" name="plan" class="form-control">
                            <option value="Basic" <?php echo $plan === 'Basic' ? 'selected' : ''; ?>>Basic — $19/month</option>
                            <option value="Pro" <?php echo $plan === 'Pro' ? 'selected' : ''; ?>>Pro — $49/month (Popular)</option>
                            <option value="Enterprise" <?php echo $plan === 'Enterprise' ? 'selected' : ''; ?>>Enterprise — $99/month</option>
                        </select>
                    </div>

                    <div class="form-group <?php echo isset($errors['password']) ? 'has-error' : ''; ?>">
                        <label for="signup-password" class="form-label">Password <span class="required-mark">*</span></label>
                        <input
                            type="password"
                            id="signup-password"
                            name="password"
                            class="form-control"
                            placeholder="Minimum 6 characters"
                            required
                        >
                        <?php if (isset($errors['password'])): ?>
                            <p class="field-error"><?php echo htmlspecialchars($errors['password'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group <?php echo isset($errors['confirm_password']) ? 'has-error' : ''; ?>">
                        <label for="signup-confirm" class="form-label">Confirm Password <span class="required-mark">*</span></label>
                        <input
                            type="password"
                            id="signup-confirm"
                            name="confirm_password"
                            class="form-control"
                            placeholder="Re-enter your password"
                            required
                        >
                        <?php if (isset($errors['confirm_password'])): ?>
                            <p class="field-error"><?php echo htmlspecialchars($errors['confirm_password'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Create Account</button>
                </form>

                <p class="auth-footer-text">
                    Already have an account? <a href="login.php" class="auth-link">Sign in</a>
                </p>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

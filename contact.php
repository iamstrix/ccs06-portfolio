<?php
session_start();
require_once 'includes/data.php';
require_once 'config.php';

$page = $pages['contact'];

/* ── Generate CAPTCHA (simple arithmetic) ─────────────────── */
if (empty($_SESSION['captcha_a']) || isset($_POST['submitted'])) {
    $_SESSION['captcha_a'] = rand(1, 12);
    $_SESSION['captcha_b'] = rand(1, 12);
}
$captcha_a      = $_SESSION['captcha_a'];
$captcha_b      = $_SESSION['captcha_b'];
$captcha_answer = $captcha_a + $captcha_b;

/* ── Process form submission ──────────────────────────────── */
$alert_type    = '';
$alert_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submitted'])) {

    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $message = trim($_POST['message'] ?? '');
    $captcha = trim($_POST['captcha'] ?? '');

    if ($name === '' || $email === '' || $message === '' || $captcha === '') {
        $alert_type    = 'danger';
        $alert_message = $page['error_fields'];

    } elseif ((int)$captcha !== $captcha_answer) {
        $alert_type    = 'danger';
        $alert_message = $page['error_captcha'];

    } else {
        $db   = get_db();
        $stmt = $db->prepare(
            "INSERT INTO contacts (name, email, message, created_at) VALUES (?, ?, ?, NOW())"
        );
        $stmt->bind_param('sss', $name, $email, $message);
        $stmt->execute();
        $stmt->close();
        $db->close();

        $alert_type    = 'success';
        $alert_message = $page['success_message'];

        // Refresh CAPTCHA after successful submission
        $_SESSION['captcha_a'] = rand(1, 12);
        $_SESSION['captcha_b'] = rand(1, 12);
        $captcha_a      = $_SESSION['captcha_a'];
        $captcha_b      = $_SESSION['captcha_b'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($page['meta_description']); ?>">
    <title><?php echo htmlspecialchars($page['meta_title']); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap">
    <!-- Bootstrap CSS — used ONLY for button classes -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'includes/nav.php'; ?>

<main class="page-wrap">
    <h1><?php echo htmlspecialchars($page['heading']); ?></h1>
    <p><?php echo htmlspecialchars($page['intro']); ?></p>
    <hr class="divider">

    <?php if ($alert_message): ?>
        <div class="alert alert-<?php echo $alert_type; ?>" role="alert" id="form-alert">
            <?php echo htmlspecialchars($alert_message); ?>
        </div>
    <?php endif; ?>

    <div class="card" style="max-width:580px;">
        <form id="contact-form" method="POST" action="contact.php" novalidate>
            <input type="hidden" name="submitted" value="1">

            <!-- Name -->
            <div class="form-group">
                <label for="sender-name">
                    <?php echo htmlspecialchars($page['form']['label_name']); ?>
                </label>
                <input
                    type="text"
                    id="sender-name"
                    name="name"
                    class="form-control"
                    placeholder="<?php echo htmlspecialchars($page['form']['placeholder_name']); ?>"
                    value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                    required>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="sender-email">
                    <?php echo htmlspecialchars($page['form']['label_email']); ?>
                </label>
                <input
                    type="email"
                    id="sender-email"
                    name="email"
                    class="form-control"
                    placeholder="<?php echo htmlspecialchars($page['form']['placeholder_email']); ?>"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    required>
            </div>

            <!-- Message -->
            <div class="form-group">
                <label for="sender-message">
                    <?php echo htmlspecialchars($page['form']['label_message']); ?>
                </label>
                <textarea
                    id="sender-message"
                    name="message"
                    class="form-control"
                    placeholder="<?php echo htmlspecialchars($page['form']['placeholder_message']); ?>"
                    required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
            </div>

            <!-- CAPTCHA -->
            <div class="form-group">
                <label for="captcha-answer">
                    <?php echo htmlspecialchars($page['form']['label_captcha']); ?>
                    <span class="captcha-question">
                        <?php echo (int)$captcha_a; ?> + <?php echo (int)$captcha_b; ?> = ?
                    </span>
                </label>
                <input
                    type="number"
                    id="captcha-answer"
                    name="captcha"
                    class="form-control"
                    style="max-width:120px;"
                    placeholder="<?php echo htmlspecialchars($page['form']['placeholder_captcha']); ?>"
                    required>
            </div>

            <button type="submit" id="btn-contact-submit" class="btn btn-dark">
                <?php echo htmlspecialchars($page['form']['btn_submit']); ?>
            </button>
        </form>
    </div>
</main>

<footer class="site-footer">
    <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site['title']); ?>. All rights reserved.</p>
</footer>

</body>
</html>

<?php
require_once 'includes/data.php';
$page = $pages['about'];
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
    <hr class="divider">

    <div class="about-grid">

        <!-- Biography card -->
        <div class="card">
            <h2>Biography</h2>
            <?php foreach ($page['bio'] as $para): ?>
                <p><?php echo htmlspecialchars($para); ?></p>
            <?php endforeach; ?>
        </div>

        <!-- Details card -->
        <div class="card">
            <h2>Details</h2>
            <table class="detail-table">
                <tbody>
                    <?php foreach ($page['details'] as $detail): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($detail['label']); ?></td>
                            <td><?php echo htmlspecialchars($detail['value']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div><!-- /.about-grid -->

    <!-- Skills card (full width) -->
    <div class="card" style="margin-top:1.5rem;">
        <h2><?php echo htmlspecialchars($page['skills_heading']); ?></h2>
        <div class="skill-tags">
            <?php foreach ($page['skills'] as $skill): ?>
                <span class="skill-tag"><?php echo htmlspecialchars($skill); ?></span>
            <?php endforeach; ?>
        </div>
    </div>

    <div style="margin-top:1.5rem;">
        <a href="contact.php" id="btn-about-contact" class="btn btn-outline-secondary">
            Get in Touch
        </a>
    </div>
</main>

<footer class="site-footer">
    <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site['title']); ?>. All rights reserved.</p>
</footer>

</body>
</html>

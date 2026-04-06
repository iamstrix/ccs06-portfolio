<?php
/**
 * nav.php
 * Shared navigation bar included on every page.
 * Active page is detected by comparing the current filename.
 *
 * Requires: $site (from data.php), $active_page (string, set per page)
 */
$current_file = basename($_SERVER['PHP_SELF']);
?>
<nav class="site-nav">
    <div class="nav-inner">
        <a class="nav-brand" href="index.php"><?php echo htmlspecialchars($site['title']); ?></a>
        <ul class="nav-links">
            <?php foreach ($site['nav'] as $key => $item): ?>
                <?php $is_active = ($current_file === basename($item['href'])); ?>
                <li>
                    <a href="<?php echo htmlspecialchars($item['href']); ?>"
                       class="nav-link<?php echo $is_active ? ' active' : ''; ?>">
                        <?php echo htmlspecialchars($item['label']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</nav>

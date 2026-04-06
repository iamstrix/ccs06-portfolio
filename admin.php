<?php
require_once 'includes/data.php';
require_once 'config.php';

$page = $pages['admin'];
$db   = get_db();

/* ══════════════════════════════════════════════════════════════
   CRUD ACTIONS  (POST requests from the modal forms / delete btn)
   ══════════════════════════════════════════════════════════════ */

$action_msg  = '';
$action_type = '';

// ── DELETE ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id   = (int)$_POST['id'];
    $stmt = $db->prepare("DELETE FROM contacts WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    $action_msg  = 'Record deleted successfully.';
    $action_type = 'success';
}

// ── EDIT / UPDATE ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit') {
    $id      = (int)$_POST['id'];
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        $stmt = $db->prepare(
            "UPDATE contacts SET name=?, email=?, message=? WHERE id=?"
        );
        $stmt->bind_param('sssi', $name, $email, $message, $id);
        $stmt->execute();
        $stmt->close();
        $action_msg  = 'Record updated successfully.';
        $action_type = 'success';
    } else {
        $action_msg  = 'All fields are required.';
        $action_type = 'danger';
    }
}

// ── ADD (CREATE) ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        $stmt = $db->prepare(
            "INSERT INTO contacts (name, email, message, created_at) VALUES (?, ?, ?, NOW())"
        );
        $stmt->bind_param('sss', $name, $email, $message);
        $stmt->execute();
        $stmt->close();
        $action_msg  = 'Record added successfully.';
        $action_type = 'success';
    } else {
        $action_msg  = 'All fields are required.';
        $action_type = 'danger';
    }
}

/* ══════════════════════════════════════════════════════════════
   FETCH ALL RECORDS
   ══════════════════════════════════════════════════════════════ */
$result   = $db->query("SELECT * FROM contacts ORDER BY created_at DESC");
$contacts = [];
while ($row = $result->fetch_assoc()) {
    $contacts[] = $row;
}
$db->close();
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

    <!-- Page header + Add button -->
    <div class="page-header">
        <div>
            <h1><?php echo htmlspecialchars($page['heading']); ?></h1>
            <p style="margin:0;color:var(--text-muted);font-size:.9rem;">
                <?php echo htmlspecialchars($page['subheading']); ?>
            </p>
        </div>
        <button id="btn-open-add"
                class="btn btn-dark"
                onclick="openModal('add')">
            <?php echo htmlspecialchars($page['btn_add']); ?>
        </button>
    </div>

    <?php if ($action_msg): ?>
        <div class="alert alert-<?php echo $action_type; ?>" id="admin-alert">
            <?php echo htmlspecialchars($action_msg); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="table-wrap">
            <table class="data-table" id="contacts-table">
                <thead>
                    <tr>
                        <?php foreach ($page['table_headers'] as $header): ?>
                            <th><?php echo htmlspecialchars($header); ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($contacts)): ?>
                        <tr>
                            <td colspan="6" style="text-align:center;color:var(--text-muted);padding:2rem;">
                                <?php echo htmlspecialchars($page['empty_message']); ?>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($contacts as $i => $contact): ?>
                            <tr id="row-<?php echo (int)$contact['id']; ?>">
                                <td><?php echo $i + 1; ?></td>
                                <td><?php echo htmlspecialchars($contact['name']); ?></td>
                                <td><?php echo htmlspecialchars($contact['email']); ?></td>
                                <td class="msg-cell"><?php echo htmlspecialchars($contact['message']); ?></td>
                                <td><?php echo htmlspecialchars($contact['created_at']); ?></td>
                                <td>
                                    <div class="action-btns">
                                        <!-- Edit -->
                                        <button
                                            class="btn btn-sm btn-outline-secondary"
                                            onclick="openModal('edit',
                                                <?php echo (int)$contact['id']; ?>,
                                                <?php echo json_encode($contact['name']); ?>,
                                                <?php echo json_encode($contact['email']); ?>,
                                                <?php echo json_encode($contact['message']); ?>)">
                                            <?php echo htmlspecialchars($page['btn_edit']); ?>
                                        </button>
                                        <!-- Delete -->
                                        <form method="POST" action="admin.php" style="display:inline;"
                                              onsubmit="return confirm(<?php echo json_encode($page['confirm_delete']); ?>);">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo (int)$contact['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <?php echo htmlspecialchars($page['btn_delete']); ?>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<!-- ══════════════════════════════════════════════════════════════
     SHARED MODAL  (used for both Add and Edit)
     ══════════════════════════════════════════════════════════════ -->
<div class="modal-overlay" id="crud-modal" role="dialog" aria-modal="true">
    <div class="modal-box">
        <button class="modal-close" id="btn-modal-close" onclick="closeModal()" aria-label="Close">&times;</button>
        <h2 class="modal-title" id="modal-title"></h2>

        <form method="POST" action="admin.php" id="crud-form">
            <input type="hidden" name="action" id="modal-action" value="">
            <input type="hidden" name="id"     id="modal-id"     value="">

            <div class="form-group">
                <label for="modal-name">
                    <?php echo htmlspecialchars($pages['contact']['form']['label_name']); ?>
                </label>
                <input type="text"  id="modal-name"  name="name"  class="form-control" required>
            </div>

            <div class="form-group">
                <label for="modal-email">
                    <?php echo htmlspecialchars($pages['contact']['form']['label_email']); ?>
                </label>
                <input type="email" id="modal-email" name="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="modal-message">
                    <?php echo htmlspecialchars($pages['contact']['form']['label_message']); ?>
                </label>
                <textarea id="modal-message" name="message" class="form-control" required></textarea>
            </div>

            <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
                <button type="submit" id="btn-modal-save" class="btn btn-dark">
                    <?php echo htmlspecialchars($page['btn_save']); ?>
                </button>
                <button type="button" id="btn-modal-cancel" class="btn btn-outline-secondary" onclick="closeModal()">
                    <?php echo htmlspecialchars($page['btn_cancel']); ?>
                </button>
            </div>
        </form>
    </div>
</div>

<footer class="site-footer">
    <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site['title']); ?>. All rights reserved.</p>
</footer>

<script>
    /* ── Modal helpers ────────────────────────────────────────── */
    const modal      = document.getElementById('crud-modal');
    const modalTitle = document.getElementById('modal-title');
    const modalAct   = document.getElementById('modal-action');
    const modalId    = document.getElementById('modal-id');
    const modalName  = document.getElementById('modal-name');
    const modalEmail = document.getElementById('modal-email');
    const modalMsg   = document.getElementById('modal-message');

    const labels = {
        add:  <?php echo json_encode($page['modal']['add_title']); ?>,
        edit: <?php echo json_encode($page['modal']['edit_title']); ?>
    };

    function openModal(mode, id, name, email, message) {
        modalAct.value   = mode;
        modalTitle.textContent = labels[mode];

        if (mode === 'edit') {
            modalId.value    = id;
            modalName.value  = name;
            modalEmail.value = email;
            modalMsg.value   = message;
        } else {
            modalId.value    = '';
            modalName.value  = '';
            modalEmail.value = '';
            modalMsg.value   = '';
        }

        modal.classList.add('open');
        modalName.focus();
    }

    function closeModal() {
        modal.classList.remove('open');
    }

    // Close modal on overlay click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) closeModal();
    });

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });
</script>

</body>
</html>

<?php
session_start();
include '../db.php';
include '../functions.php';
include 'check.php';

if (isset($_POST['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM messages_contact WHERE id = ?');
    $stmt->execute([$_POST['delete']]);
    header('Location: messages.php');
    exit;
}

$messages = $pdo->query('SELECT * FROM messages_contact ORDER BY date_envoi DESC')->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<div class="container py-4" style="max-width: 900px;">
    <h1 class="fw-bold mb-4">Contact messages</h1>

    <?php if (count($messages) == 0) { ?>
        <div class="alert alert-info">No messages.</div>
    <?php } ?>

    <?php foreach ($messages as $m) { ?>
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <h5 class="card-title mb-1"><?php echo htmlspecialchars($m['objet']); ?></h5>
                    <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($m['date_envoi'])); ?></small>
                </div>
                <p class="text-muted small mb-2">
                    From <strong><?php echo htmlspecialchars($m['nom']); ?></strong> (<?php echo htmlspecialchars($m['email'] ?? ''); ?>)
                </p>
                <p class="card-text"><?php echo nl2br(htmlspecialchars($m['message'])); ?></p>
                <form method="POST" action="messages.php" class="d-inline">
                    <input type="hidden" name="delete" value="<?php echo $m['id']; ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger delete">Delete</button>
                </form>
            </div>
        </div>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>
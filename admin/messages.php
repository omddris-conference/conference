<?php
include '../db.php';
include 'check.php';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM messages_contact WHERE id = ?');
    $stmt->execute([$_GET['delete']]);
    header('Location: messages.php');
    exit;
}

$messages = $pdo->query('SELECT * FROM messages_contact ORDER BY date_envoi DESC')->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<section class="container">
    <h1>Contact messages</h1>

    <?php if (count($messages) == 0) { ?>
        <p>No messages.</p>
    <?php } ?>

    <?php foreach ($messages as $m) { ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($m['objet']); ?></h3>
            <p>
                From <strong><?php echo htmlspecialchars($m['nom']); ?></strong>
                (<?php echo htmlspecialchars($m['email']); ?>)
                on <?php echo date('d/m/Y H:i', strtotime($m['date_envoi'])); ?>
            </p>
            <p><?php echo nl2br(htmlspecialchars($m['message'])); ?></p>
            <a href="messages.php?delete=<?php echo $m['id']; ?>" class="btn btn-red delete">Delete</a>
        </div>
    <?php } ?>
</section>

<?php include 'footer.php'; ?>

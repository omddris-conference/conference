<?php
include '../db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = clean($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare('SELECT * FROM organisateurs WHERE email = ?');
    $stmt->execute([$email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['prenom'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Wrong email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizer login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<section class="container">
    <h1>Organizer login</h1>

    <?php if ($error != '') { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST" action="login.php" class="form">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn">Login</button>
    </form>

    <p><a href="../index.php">Back to the website</a></p>
</section>

</body>
</html>

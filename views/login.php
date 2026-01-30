<!DOCTYPE html>
<html>
<head>
    <title>Login - Cubic Market</title>
    <style>body{font-family:Arial; max-width:400px; margin:100px auto;}</style>
</head>
<body>
    <h2>🔐 Connexion</h2>
    <?php if (!empty(
    isset($error) ? $error : null
)): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="../public/login.php">
        <p>
            <label>Email: <input type="email" name="email" required></label>
        </p>
        <p>
            <label>Mot de passe: <input type="password" name="password" required></label>
        </p>
        <button type="submit">Se connecter</button>
    </form>
    
    <p><small>Test: admin@test.com / password</small></p>
</body>
</html>

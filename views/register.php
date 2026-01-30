<!DOCTYPE html>
<html>
<head><title>Inscription</title>
<style>body{font-family:Arial;max-width:400px;margin:100px auto;}</style>
</head>
<body>
<h2>Inscription Cubic Market</h2>
<?php if (!empty(
    isset($error) ? $error : null
)): ?>
    <p style="color:red"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="../public/register.php">
    <p><label>Pseudo: <input type="text" name="pseudo" required></label></p>
    <p><label>Email: <input type="email" name="email" required></label></p>
    <p><label>Mot de passe: <input type="password" name="password" required></label></p>
    <button>Inscription</button>
</form>
<p><a href="../public/login.php">Déjà un compte ?</a></p>
</body>
</html>

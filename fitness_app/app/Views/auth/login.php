<!DOCTYPE html>
<html>
<head>
    <title>Bejelentkezés</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
<div class="card shadow p-4" style="width: 400px;">
    <h3 class="text-center mb-4">Bejelentkezés</h3>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Sikeres regisztráció! Most lépj be.</div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/login">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jelszó</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Belépés</button>
    </form>

    <div class="text-center mt-3">
        <a href="<?= BASE_URL ?>/register">Nincs még fiókom, regisztrálok</a>
    </div>
</div>
</body>
</html>
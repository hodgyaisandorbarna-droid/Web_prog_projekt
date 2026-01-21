<!DOCTYPE html>
<html>
<head>
    <title>Regisztráció</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
<div class="card shadow p-4" style="width: 400px;">
    <h3 class="text-center mb-4">Regisztráció</h3>

    <form method="POST" action="<?= BASE_URL ?>/register">
        <div class="mb-3">
            <label>Név</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jelszó</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Regisztráció</button>
    </form>

    <div class="text-center mt-3">
        <a href="<?= BASE_URL ?>/login">Már van fiókom, belépek</a>
    </div>
</div>
</body>
</html>
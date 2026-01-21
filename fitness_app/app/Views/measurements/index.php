<!DOCTYPE html>
<html>
<head>
    <title>Testi Mérések</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <span class="navbar-brand">Fitness App </span>
        <div>
            <a href="<?= BASE_URL ?>/workouts" class="btn btn-primary">Edzések</a>
            <a href="<?= BASE_URL ?>/measurements" class="btn btn-light text-primary fw-bold">Mérések</a>
            <a href="<?= BASE_URL ?>/logout" class="btn btn-outline-light btn-sm ms-3">Kilépés</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Testi Mérések</h2>
        <a href="<?= BASE_URL ?>/measurements/create" class="btn btn-success">+ Új mérés</a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>Dátum</th>
                    <th>Súly</th>
                    <th>Magasság</th>
                    <th>Derék</th>
                    <th>Mell</th>
                    <th>Kor</th>
                    <th>Művelet</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($measurements)): ?>
                    <tr><td colspan="7" class="text-center">Nincs még rögzített adat.</td></tr>
                <?php else: ?>
                    <?php foreach ($measurements as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['date']) ?></td>
                            <td><strong><?= htmlspecialchars($m['weight']) ?> kg</strong></td>
                            <td><?= htmlspecialchars($m['height']) ?> cm</td>
                            <td><?= htmlspecialchars($m['waist']) ?> cm</td>
                            <td><?= htmlspecialchars($m['chest']) ?> cm</td>
                            <td><?= htmlspecialchars($m['age']) ?> év</td>
                            <td>
                                <a href="<?= BASE_URL ?>/measurements/delete?id=<?= $m['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Biztosan törlöd?')">Törlés</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
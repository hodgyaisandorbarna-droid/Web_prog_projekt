<!DOCTYPE html>
<html>
<head>
    <title>Edzéseim</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <span class="navbar-brand">Fitness App </span>
        <div>
            <a href="<?= BASE_URL ?>/workouts" class="btn btn-light text-primary fw-bold">Edzések</a>
            <a href="<?= BASE_URL ?>/measurements" class="btn btn-primary">Mérések</a>

            <a href="<?= BASE_URL ?>/logout" class="btn btn-outline-light btn-sm ms-3">Kilépés</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edzéseim</h2>
        <a href="<?= BASE_URL ?>/workouts/create" class="btn btn-success">+ Új Edzés</a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>Dátum</th>
                    <th>Típus</th>
                    <th>Idő (perc)</th>
                    <th>Kalória</th>
                    <th>Művelet</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($workouts)): ?>
                    <tr><td colspan="5" class="text-center">Még nincs rögzített edzésed.</td></tr>
                <?php else: ?>
                    <?php foreach ($workouts as $workout): ?>
                        <tr>
                            <td><?= htmlspecialchars($workout['date']) ?></td>
                            <td><strong><?= htmlspecialchars($workout['type']) ?></strong></td>
                            <td><?= htmlspecialchars($workout['duration']) ?> perc</td>
                            <td><?= htmlspecialchars($workout['calories']) ?> kcal</td>
                            <td>
                                <a href="<?= BASE_URL ?>/workouts/delete?id=<?= $workout['id'] ?>"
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
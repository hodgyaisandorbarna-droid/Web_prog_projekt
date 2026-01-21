<!DOCTYPE html>
<html>
<head>
    <title>Új edzés</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow mx-auto" style="max-width: 500px;">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Új edzés rögzítése</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>/workouts/create">
                <div class="mb-3">
                    <label>Edzés típusa</label>
                    <select name="type" class="form-select" required>
                        <option value="Futás">Futás</option>
                        <option value="Séta">Séta</option>
                        <option value="Kerékpár">Kerékpár</option>
                        <option value="Edzőterem">Edzőterem</option>
                        <option value="Úszás">Úszás</option>
                        <option value="Egyéb">Egyéb</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Időtartam (perc)</label>
                    <input type="number" name="duration" class="form-control" required min="1">
                </div>
                <div class="mb-3">
                    <label>Elégetett kalória (becslés)</label>
                    <input type="number" name="calories" class="form-control" required min="1">
                </div>
                <div class="mb-3">
                    <label>Dátum</label>
                    <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>

                <button type="submit" class="btn btn-success w-100">Mentés</button>
                <a href="<?= BASE_URL ?>/workouts" class="btn btn-secondary w-100 mt-2">Mégse</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
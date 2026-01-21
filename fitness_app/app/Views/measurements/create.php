<!DOCTYPE html>
<html>
<head>
    <title>Új mérés</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow mx-auto" style="max-width: 500px;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Testi adatok rögzítése</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>/measurements/create">

                <div class="row mb-3">
                    <div class="col">
                        <label>Súly (kg)</label>
                        <input type="number" step="0.1" name="weight" class="form-control" required>
                    </div>
                    <div class="col">
                        <label>Magasság (cm)</label>
                        <input type="number" name="height" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col">
                        <label>Derék (cm)</label>
                        <input type="number" name="waist" class="form-control" required>
                    </div>
                    <div class="col">
                        <label>Mellbőség (cm)</label>
                        <input type="number" name="chest" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Életkor</label>
                    <input type="number" name="age" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Dátum</label>
                    <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Mentés</button>
                <a href="<?= BASE_URL ?>/measurements" class="btn btn-secondary w-100 mt-2">Mégse</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
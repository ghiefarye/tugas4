<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Penilaian Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card { 
            border: none; 
            border-radius: 20px; 
            overflow: hidden; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .card-header {
            background: #ffffff;
            border-bottom: 1px solid #eee;
            padding: 25px;
        }
        .form-label { font-weight: 600; color: #444; }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #ddd;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(118, 75, 162, 0.2);
            border-color: #764ba2;
        }
        .btn-submit { 
            background: linear-gradient(to right, #667eea, #764ba2);
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
            transition: transform 0.2s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .hasil-box {
            animation: fadeIn 0.6s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            
            <div class="card">
                <div class="card-header text-center">
                    <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                    <h4 class="fw-bold m-0">Sistem Penilaian</h4>
                    <p class="text-muted small">Silakan masukkan data mahasiswa</p>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-user me-2"></i>Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Contoh: budi_santoso" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-lock me-2"></i>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-book me-2"></i>Mata Kuliah</label>
                            <select name="matkul" class="form-select" required>
                                <option value="" disabled selected>Pilih Mata Kuliah</option>
                                <option value="PHP">PHP Programming</option>
                                <option value="PYTHON">Python Data Science</option>
                                <option value="MySQL">MySQL Database</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><i class="fas fa-star me-2"></i>Nilai Akhir</label>
                            <input type="number" name="nilai" class="form-control" min="0" max="100" placeholder="0-100" required>
                        </div>

                        <button type="submit" name="proses" class="btn btn-primary btn-submit w-100 shadow-sm text-white">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Penilaian
                        </button>
                    </form>
                </div>
            </div>

            <?php
            if (isset($_POST['proses'])) {
                $username = htmlspecialchars($_POST['username']);
                $matkul   = $_POST['matkul'];
                $nilai    = (int)$_POST['nilai'];
                
                $isLulus = $nilai >= 70;
                $status = $isLulus ? "LULUS" : "TIDAK LULUS";
                $colorClass = $isLulus ? "success" : "danger";
                $icon = $isLulus ? "fa-check-circle" : "fa-times-circle";
            ?>
                <div class="hasil-box card mt-4 border-0">
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold mb-3 border-bottom pb-2 text-start text-secondary">Ringkasan Hasil</h5>
                        <div class="row text-start mb-3">
                            <div class="col-5 text-muted">Mahasiswa:</div>
                            <div class="col-7 fw-bold"><?= $username ?></div>
                            <div class="col-5 text-muted">Mata Kuliah:</div>
                            <div class="col-7 fw-bold"><?= $matkul ?></div>
                            <div class="col-5 text-muted">Skor Nilai:</div>
                            <div class="col-7 fw-bold"><?= $nilai ?> / 100</div>
                        </div>
                        
                        <div class="alert alert-<?= $colorClass ?> py-3 rounded-4 shadow-sm">
                            <i class="fas <?= $icon ?> fa-2x mb-2"></i>
                            <h4 class="m-0 fw-bold"><?= $status ?></h4>
                        </div>
                    </div>
                </div>
            <?php } ?>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Mahasiswa Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #224abe;
            --bg-gradient: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        body { 
            background: var(--bg-gradient);
            min-height: 100vh;
            padding: 50px 0;
            font-family: 'Poppins', sans-serif;
        }

        .card { 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            animation: slideUp 0.7s ease;
        }

        .header-section {
            background: var(--primary-color);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .form-label { 
            font-weight: 600; 
            color: #4e5e7a;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #e1e5eb;
            transition: all 0.3s;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.15);
            border-color: var(--primary-color);
        }

        .btn-daftar { 
            background: var(--primary-color);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            transition: all 0.3s;
        }

        .btn-daftar:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
        }

        /* Checkbox & Radio Styling */
        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .output-card {
            border-left: 6px solid #1cc88a;
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            
            <div class="card">
                <div class="header-section">
                    <i class="fas fa-user-graduate fa-3x mb-3"></i>
                    <h3 class="fw-bold mb-0">Registrasi Mahasiswa</h3>
                    <p class="mb-0 opacity-75">Lengkapi data diri anda di bawah ini</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form action="" method="GET">
                        <div class="mb-4">
                            <label class="form-label"><i class="fas fa-id-card me-2"></i>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama sesuai ijazah" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><i class="fas fa-fingerprint me-2"></i>Nomor Induk Mahasiswa (NIM)</label>
                            <input type="number" name="nim" class="form-control" placeholder="Contoh: 22010920" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label d-block"><i class="fas fa-venus-mars me-2"></i>Jenis Kelamin</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jk" id="laki" value="Laki-laki" required>
                                    <label class="form-check-label" for="laki">Laki-laki</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jk" id="perempuan" value="Perempuan">
                                    <label class="form-check-label" for="perempuan">Perempuan</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><i class="fas fa-university me-2"></i>Program Studi</label>
                            <select name="prodi" class="form-select">
                                <option value="PPL">PPL - Pengembangan Perangkat Lunak</option>
                                <option value="DM">DM - Digital Marketing</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label d-block"><i class="fas fa-icons me-2"></i>Hobi</label>
                            <div class="bg-light p-3 rounded-3 d-flex flex-wrap gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="hobi[]" id="h1" value="Ngoding">
                                    <label class="form-check-label" for="h1">Ngoding</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="hobi[]" id="h2" value="Desain">
                                    <label class="form-check-label" for="h2">Desain</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="hobi[]" id="h3" value="Membaca">
                                    <label class="form-check-label" for="h3">Membaca</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="form-label"><i class="fas fa-map-marker-alt me-2"></i>Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Jl. Nama Jalan No. RT/RW, Kota..."></textarea>
                        </div>

                        <button type="submit" name="daftar" class="btn btn-daftar btn-lg w-100 text-white shadow">
                            DAFTAR SEKARANG <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>

            <?php if (isset($_GET['daftar'])): ?>
                <div class="card mt-5 output-card">
                    <div class="card-header bg-white py-3 border-0">
                        <h5 class="text-success fw-bold m-0"><i class="fas fa-check-circle me-2"></i>Data Berhasil Terdaftar</h5>
                    </div>
                    <div class="card-body pt-0 px-4 pb-4">
                        <div class="table-responsive">
                            <table class="table table-sm borderless align-middle m-0">
                                <tr>
                                    <td width="35%" class="text-muted small py-2">Nama</td>
                                    <td class="fw-bold py-2">: <?= htmlspecialchars($_GET['nama']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted small py-2">NIM</td>
                                    <td class="fw-bold py-2">: <?= htmlspecialchars($_GET['nim']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted small py-2">Jenis Kelamin</td>
                                    <td class="fw-bold py-2">: <?= $_GET['jk'] ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted small py-2">Prodi</td>
                                    <td class="fw-bold py-2"><span class="badge bg-primary rounded-pill"><?= $_GET['prodi'] ?></span></td>
                                </tr>
                                <tr>
                                    <td class="text-muted small py-2">Hobi</td>
                                    <td class="fw-bold py-2">: <?= !empty($_GET['hobi']) ? implode(", ", $_GET['hobi']) : "-" ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted small py-2 align-top">Alamat</td>
                                    <td class="py-2">: <?= nl2br(htmlspecialchars($_GET['alamat'])) ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <p class="text-center text-muted mt-4 small">&copy; 2026 Portal Akademik Kampus</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
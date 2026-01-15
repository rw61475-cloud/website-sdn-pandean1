<?php 
// 1. Koneksi ke database
include '../includes/db.php'; 
include '../includes/header.php'; 

// 2. Ambil data sambutan & foto kepsek dari database
$query_beranda = mysqli_query($koneksi, "SELECT * FROM beranda_publik WHERE id = 1");
$data = mysqli_fetch_assoc($query_beranda);

// Fallback jika data database kosong
$nama_kepsek   = $data['nama_kepsek'] ?? 'Rahayu S.Pd.S';
$jabatan       = $data['jabatan_kepsek'] ?? 'Kepala SD Negeri Pandean 1';
$sambutan      = $data['sambutan_teks'] ?? 'Selamat datang di website resmi kami.';
$foto_kepsek   = (!empty($data['foto_kepsek'])) ? $data['foto_kepsek'] : 'kepala_sekolah.jpg';

// 3. Ambil data slider
$query_slider = mysqli_query($koneksi, "SELECT * FROM beranda_slider");
$sliders = mysqli_fetch_all($query_slider, MYSQLI_ASSOC);
?>

<style>
    .text-teal-custom { color: #0f766e; }
    .bg-teal-custom { background-color: #0f766e; }
    .btn-teal { background-color: #0f766e; color: white; border-radius: 8px; transition: 0.3s; }
    .btn-teal:hover { background-color: #0d5e58; color: white; transform: translateY(-2px); }
</style>

<div id="heroSlider" class="carousel slide mt-5 pt-4" data-bs-ride="carousel" data-bs-interval="4000" data-bs-pause="false">
    <div class="carousel-indicators">
        <?php if (count($sliders) > 0): ?>
            <?php foreach ($sliders as $i => $indicator): ?>
                <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="<?= $i ?>" class="<?= ($i == 0) ? 'active' : '' ?>"></button>
            <?php endforeach; ?>
        <?php else: ?>
            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="0" class="active"></button>
        <?php endif; ?>
    </div>

    <div class="carousel-inner">
        <?php if (count($sliders) > 0): ?>
            <?php foreach ($sliders as $n => $row): ?>
                <div class="carousel-item <?= ($n == 0) ? 'active' : '' ?>">
                    <img src="../assets/img/<?= $row['gambar'] ?>" class="d-block w-100" style="height:80vh; object-fit:cover;">
                    <div class="carousel-caption d-flex align-items-center h-100">
                        <div class="bg-dark bg-opacity-50 p-4 rounded mx-auto text-white shadow">
                            <h1 class="fw-bold"><?= htmlspecialchars($row['judul']); ?></h1>
                            <p><?= htmlspecialchars($row['subjudul']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="carousel-item active">
                <img src="../assets/img/slide1.jpg" class="d-block w-100" style="height:80vh; object-fit:cover;">
                <div class="carousel-caption d-flex align-items-center h-100">
                    <div class="bg-dark bg-opacity-50 p-4 rounded mx-auto text-white">
                        <h1 class="fw-bold">Selamat Datang</h1>
                        <p>SD Negeri Pandean 1</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<div class="container my-5">
    <div class="row align-items-center mt-4">
        <div class="col-md-3 text-center mb-4 mb-md-0">
            <img src="../assets/img/<?= $foto_kepsek; ?>" class="img-fluid rounded shadow-lg" style="max-width:220px; height:280px; object-fit:cover; border: 5px solid #fff;" alt="Kepala Sekolah">
            <h5 class="fw-bold mt-3 mb-0 text-teal-custom"><?= htmlspecialchars($nama_kepsek); ?></h5>
            <small class="text-muted fw-bold"><?= htmlspecialchars($jabatan); ?></small>
        </div>
        <div class="col-md-9">
            <h3 class="fw-bold text-teal-custom mb-3">Sambutan Kepala Sekolah</h3>
            <div style="text-align: justify; white-space: pre-line; line-height: 1.8; color: #334155; font-size: 1.1rem;">
                <?= nl2br(htmlspecialchars($sambutan)); ?>
            </div>
        </div>
    </div>
</div>

<div class="py-5" style="background-color:#f8fafc;">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold text-teal-custom">Lokasi Sekolah</h3>
            <p class="text-muted">Temukan alamat resmi kami melalui peta di bawah ini</p>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow border-0" style="border-radius: 20px; overflow: hidden;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15828.169123847551!2d110.36611865!3d-7.34913795!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMjAnNTYuOSJTIDExMMKwMjInMDIuMCJF!5e0!3m2!1sid!2sid!4v1700000000000" 
                        width="100%" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <div class="mt-4 text-center">
                    <div class="d-inline-block bg-white p-3 rounded shadow-sm">
                        <p class="mb-1 fw-bold"><i class="fas fa-map-marker-alt text-teal-custom me-2"></i> Dusun Pandea, Desa Pandean, Kec. Ngablak, Kab. Magelang 56194</p>
                        <p class="text-muted mb-0">
                            <i class="fas fa-phone text-teal-custom me-2"></i> +62 815-7577-8121 | 
                            <i class="fas fa-envelope text-teal-custom ms-2 me-2"></i> sdnegeripandean1@gmail.com
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
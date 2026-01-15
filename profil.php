<?php include '../includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>
:root {
    --hijau-utama: #0f766e;
    --hijau-terang: #14b8a6;
    --putih: #ffffff;
    --abu-muda: #f8fafc;
    --text-slate: #475569;
}

body {
    font-family: 'Inter', sans-serif;
    background-color: var(--abu-muda);
    color: #1e293b;
    line-height: 1.6;
}

/* 1. Hero yang Lebih Proporsional */
.hero-profil-baru {
    background: linear-gradient(135deg, var(--hijau-utama) 0%, var(--hijau-terang) 100%);
    padding: 80px 0 120px;
    color: white;
    text-align: center;
}

.hero-profil-baru h1 { 
    font-size: clamp(1.8rem, 5vw, 2.5rem); /* Ukuran teks dinamis */
    font-weight: 800; 
    margin-bottom: 12px; 
}

/* 2. Section Wrapper dengan Spasi Aman */
.section-wrapper { 
    margin-top: -80px; 
    padding-bottom: 80px; 
}

.main-card {
    background: white;
    border-radius: 24px;
    padding: clamp(20px, 4vw, 40px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
    border: none;
}

/* 3. Perbaikan Rasio Gambar */
.img-placeholder {
    width: 100%;
    aspect-ratio: 16 / 10; /* Rasio gambar konsisten */
    background: #e2e8f0;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}
.img-placeholder img { 
    width: 100%; 
    height: 100%; 
    object-fit: cover; 
}

/* 4. Visi Misi Responsif */
.box-visi {
    background: linear-gradient(135deg, var(--hijau-utama), var(--hijau-terang));
    color: white;
    padding: 35px;
    border-radius: 20px;
    height: 100%;
}

.box-misi {
    background: white;
    padding: 35px;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    height: 100%;
}

/* 5. Grid Info dengan Text-Break (Penting untuk Alamat Panjang) */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-top: 40px;
}

.info-item-box {
    background: white;
    padding: 25px;
    border-radius: 20px;
    text-align: center;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
    word-wrap: break-word; /* Mencegah teks meluber */
}

.info-item-box:hover { 
    transform: translateY(-8px); 
    border-color: var(--hijau-terang);
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
}

.info-item-box i { font-size: 24px; color: var(--hijau-utama); margin-bottom: 15px; }
.info-item-box strong { display: block; font-size: 0.75rem; color: var(--text-slate); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; }
.info-item-box span { font-size: 0.95rem; font-weight: 700; color: #1e293b; display: block; line-height: 1.4; }

@media (max-width: 768px) {
    .section-wrapper { margin-top: -60px; }
    .d-flex.gap-4 { justify-content: center; flex-wrap: wrap; }
}
</style>

<section class="hero-profil-baru mt-5">
    <div class="container">
        <h1>Profil Sekolah</h1>
        <p class="opacity-90 fw-light">SD Negeri Pandean 1 · Unggul, Berkarakter, Berbudaya Lingkungan</p>
    </div>
</section>

<div class="container section-wrapper">
    <div class="main-card mb-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div class="img-placeholder">
                    <img src="../assets/img/sekolah.jpg" onerror="this.style.display='none'" alt="SDN Pandean 1">
                    <span style="position: absolute; font-weight: 700; color: #94a3b8;">SDN Pandean 1</span>
                </div>
            </div>
            <div class="col-lg-7">
                <h3 class="fw-800 mb-3" style="color: var(--hijau-utama);">Tentang Kami</h3>
                <p class="text-muted mb-4" style="font-size: 1.05rem;">
                    SD Negeri Pandean 1 merupakan institusi pendidikan dasar negeri yang berlokasi di Kecamatan Ngablak. 
                    Kami berdedikasi menciptakan lingkungan belajar inspiratif bagi setiap siswa untuk tumbuh secara akademik maupun karakter.
                </p>
                <div class="d-flex gap-4">
                    <div class="text-center"><h4 class="fw-800 mb-0 text-primary">A</h4><small class="text-muted fw-bold">Akreditasi</small></div>
                    <div class="vr"></div>
                    <div class="text-center"><h4 class="fw-800 mb-0 text-primary">12+</h4><small class="text-muted fw-bold">Guru</small></div>
                    <div class="vr"></div>
                    <div class="text-center"><h4 class="fw-800 mb-0 text-primary">150+</h4><small class="text-muted fw-bold">Siswa</small></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-5">
            <div class="box-visi shadow-sm">
                <i class="fas fa-quote-left fa-2x mb-3 opacity-25"></i>
                <h4 class="fw-bold mb-3">Visi Sekolah</h4>
                <p class="mb-0 fw-semibold" style="font-size: 1.1rem; line-height: 1.6;">
                    "Terwujudnya peserta didik yang beriman, berakhlak mulia, cerdas, berprestasi, dan berwawasan lingkungan."
                </p>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="box-misi shadow-sm">
                <h4 class="fw-bold mb-4" style="color: var(--hijau-utama);">Misi Utama</h4>
                <ul class="list-unstyled mb-0">
                    <li class="d-flex align-items-start mb-3">
                        <i class="fas fa-check-circle mt-1 me-3 text-success"></i>
                        <span>Pembelajaran aktif, inovatif, dan menyenangkan.</span>
                    </li>
                    <li class="d-flex align-items-start mb-3">
                        <i class="fas fa-check-circle mt-1 me-3 text-success"></i>
                        <span>Penguatan pendidikan karakter dan budi pekerti.</span>
                    </li>
                    <li class="d-flex align-items-start">
                        <i class="fas fa-check-circle mt-1 me-3 text-success"></i>
                        <span>Budaya sekolah yang bersih, sehat, dan rindang.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-item-box">
            <i class="fas fa-fingerprint"></i>
            <strong>NPSN</strong>
            <span>20308017</span>
        </div>
        <div class="info-item-box">
            <i class="fas fa-map-marker-alt"></i>
            <strong>Alamat</strong>
            <span>Pandean, Kec. Ngablak, Kabupaten Magelang, Jawa Tengah 56194</span>
        </div>
        <div class="info-item-box">
            <i class="fas fa-landmark"></i>
            <strong>Status</strong>
            <span>Sekolah Negeri</span>
        </div>
        <div class="info-item-box">
            <i class="fas fa-calendar-check"></i>
            <strong>Kurikulum</strong>
            <span>Merdeka</span>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
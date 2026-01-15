<?php 
include '../includes/header.php'; 
include '../includes/db.php'; // Pastikan koneksi db disertakan
?> 

<div class="py-5 text-center" style="background-color:#e9f5f1;">
    <div class="container">
        <h2 class="fw-bold" style="color:#0f766e;">
            Galeri Kegiatan Sekolah
        </h2>
        <p class="text-muted">
            Dokumentasi kegiatan dan momen kebersamaan SD Negeri Pandean 1
        </p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">

        <?php
        // Mengambil data dari database secara dinamis
        $query = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY id_galeri DESC");
        
        if (mysqli_num_rows($query) > 0) {
            while ($g = mysqli_fetch_assoc($query)):
        ?>

        <div class="col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100"
                 style="cursor:pointer; transition:transform .3s;"
                 data-bs-toggle="modal"
                 data-bs-target="#modalGaleri"
                 onclick="setGaleri('../assets/img/galeri/<?= $g['gambar']; ?>','<?= $g['judul']; ?>')"
                 onmouseover="this.style.transform='translateY(-8px)'"
                 onmouseout="this.style.transform='translateY(0)'">

                <div class="overflow-hidden">
                    <img src="../assets/img/galeri/<?= $g['gambar']; ?>"
                         alt="<?= $g['judul']; ?>"
                         class="img-fluid"
                         style="height:230px; width:100%; object-fit:cover; transition:transform .4s;"
                         onmouseover="this.style.transform='scale(1.1)'"
                         onmouseout="this.style.transform='scale(1)'">
                </div>

                <div class="card-body text-center">
                    <h6 class="fw-semibold mb-0" style="color:#0f766e;">
                        <?= htmlspecialchars($g['judul']); ?>
                    </h6>
                    <small class="text-muted">
                        <?= htmlspecialchars($g['tanggal']); ?>
                    </small>
                </div>
            </div>
        </div>

        <?php 
            endwhile; 
        } else {
            echo "<div class='col-12 text-center'><p class='text-muted'>Belum ada foto kegiatan.</p></div>";
        }
        ?>

    </div>
</div>

<div class="modal fade" id="modalGaleri" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="galeriTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="galeriImage" class="img-fluid rounded shadow" src="" alt="">
            </div>
        </div>
    </div>
</div>

<script>
function setGaleri(img, title) {
    document.getElementById('galeriImage').src = img;
    document.getElementById('galeriTitle').innerText = title;
}
</script>

<?php include '../includes/footer.php'; ?>
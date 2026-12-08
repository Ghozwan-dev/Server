<?php
$pageTitle = 'Layanan';
$activePage = 'layanan';
require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <h1>Layanan Kami</h1>
    <p>Pilih paket pembuatan website simpel yang paling sesuai dengan kebutuhan Anda saat ini.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-3">
      <article class="card">
        <h3>Paket Dasar</h3>
        <p class="price">Rp 500rb <span>/ proyek</span></p>
        <p>Cocok untuk profil singkat atau landing page satu produk.</p>
        <ul class="feature-list">
          <li>1 Halaman utama</li>
          <li>Desain responsif</li>
          <li>Tombol chat WhatsApp</li>
        </ul>
        <a href="kontak.php" class="btn btn-outline">Pilih Paket</a>
      </article>

      <article class="card">
        <h3>Paket Standar</h3>
        <p class="price">Rp 1,2jt <span>/ proyek</span></p>
        <p>Ideal untuk UMKM dan jasa profesional dengan informasi lengkap.</p>
        <ul class="feature-list">
          <li>3 Halaman (Beranda, Layanan, Kontak)</li>
          <li>Formulir kontak aktif</li>
          <li>Optimasi kecepatan dasar</li>
        </ul>
        <a href="kontak.php" class="btn btn-primary">Pilih Paket</a>
      </article>

      <article class="card">
        <h3>Paket Kustom</h3>
        <p class="price">Menyesuaikan <span>/ proyek</span></p>
        <p>Untuk kebutuhan fitur tambahan dan integrasi khusus.</p>
        <ul class="feature-list">
          <li>Jumlah halaman fleksibel</li>
          <li>Integrasi API / database</li>
          <li>Dukungan teknis berkala</li>
        </ul>
        <a href="kontak.php" class="btn btn-outline">Diskusikan</a>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <h2>Alur Pengerjaan</h2>
      <p>Proses singkat dan transparan dari awal hingga website siap tayang.</p>
    </div>
    <div class="grid-3">
      <article class="card">
        <div class="card-icon">1</div>
        <h3>Diskusi Kebutuhan</h3>
        <p>Sampaikan tujuan website, target audiens, serta materi teks atau gambar yang dimiliki.</p>
      </article>
      <article class="card">
        <div class="card-icon">2</div>
        <h3>Pembuatan Tampilan</h3>
        <p>Kami menyusun desain dan kode halaman yang rapi, ringan, dan siap diuji bersama.</p>
      </article>
      <article class="card">
        <div class="card-icon">3</div>
        <h3>Peluncuran</h3>
        <p>Setelah disetujui, website langsung dipublikasikan ke domain dan server pilihan Anda.</p>
      </article>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

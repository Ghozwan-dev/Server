<?php
$pageTitle = 'Kontak';
$activePage = 'kontak';

$status = null;
$errorMessage = '';
$nama = '';
$email = '';
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if ($nama === '' || $email === '' || $pesan === '') {
        $status = 'error';
        $errorMessage = 'Semua kolom wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $status = 'error';
        $errorMessage = 'Format email tidak valid.';
    } else {
        $status = 'success';
        $nama = '';
        $email = '';
        $pesan = '';
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <h1>Hubungi Kami</h1>
    <p>Punya pertanyaan atau ingin mulai membuat website? Kirim pesan melalui formulir di bawah ini.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-2">
      <div class="card">
        <h3>Informasi Kontak</h3>
        <p style="margin-top: 10px;">Anda dapat menghubungi kami pada jam kerja Senin – Jumat, pukul 09.00 – 17.00 WIB.</p>
        <ul class="feature-list" style="margin-top: 20px;">
          <li>Email: halo@simpleweb.id</li>
          <li>Telepon: +62 812-3456-7890</li>
          <li>Alamat: Jl. Merdeka No. 10, Jakarta</li>
        </ul>
      </div>

      <div class="card">
        <h3>Kirim Pesan</h3>

        <?php if ($status === 'success'): ?>
          <div class="alert-success" style="margin-top: 14px;">
            Terima kasih! Pesan Anda telah diterima dan akan segera kami balas.
          </div>
        <?php elseif ($status === 'error'): ?>
          <div class="alert-error" style="margin-top: 14px;">
            <?= htmlspecialchars($errorMessage) ?>
          </div>
        <?php endif; ?>

        <form method="post" action="kontak.php" style="margin-top: 16px;" novalidate>
          <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($nama) ?>" placeholder="Masukkan nama Anda" required>
          </div>
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="nama@email.com" required>
          </div>
          <div class="form-group">
            <label for="pesan">Pesan</label>
            <textarea id="pesan" name="pesan" rows="4" placeholder="Tuliskan kebutuhan Anda..." required><?= htmlspecialchars($pesan) ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Kirim Pesan</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

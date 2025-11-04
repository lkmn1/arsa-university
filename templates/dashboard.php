<?php
// Ensure user is logged in
if (!is_logged_in()) {
    header('Location: index.php?page=login');
    exit;
}

// Defensive coding to avoid parser bugs in older PHP versions
$session_data = $_SESSION;
$userId = $session_data['user_id'];

$user = get_user_profile($userId);
$files = get_user_files($userId);

?>

<?php include 'partials/header.php'; ?>

<div class="card">
    <h2>Portal Calon Mahasiswa - Arsa University</h2>
    <p>Selamat datang, <strong><?php echo $user['nama_lengkap']; ?></strong>!</p>
    <p>Ini adalah halaman portal Anda. Di sini Anda dapat mengunggah berkas pendaftaran dan melihat status aplikasi Anda.</p>
    <p>Email Terdaftar: <?php echo htmlspecialchars($user['email']); ?></p>
</div>

<div class="card">
    <h3>Berkas Pendaftaran yang Diunggah</h3>
    <p>Silakan unggah semua berkas yang diperlukan seperti Ijazah, Transkrip Nilai, dan KTP.</p>
    <?php 
    $files = isset($files) ? $files : array();
    if (!is_array($files) || empty($files)):
     ?>
        <p>Anda belum mengunggah berkas apa pun. <a href="index.php?page=upload">Unggah berkas sekarang</a>.</p>
    <?php else: ?>
        <table class="files-table">
            <thead>
                <tr>
                    <th>Nama Berkas</th>
                    <th>Tanggal Unggah</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($files as $file): ?>
                    <tr>
                        <td><?php echo $file['filename']; ?></td>
                        <td><?php echo date('d M Y, H:i', strtotime($file['upload_date'])); ?></td>
                        <td>
                            <a href="<?php echo htmlspecialchars($file['filepath']); ?>" target="_blank">Lihat Berkas</a>
                            <a href="index.php?page=delete_file&filepath=<?php echo urlencode($file['filepath']); ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus berkas ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>


<?php include 'partials/footer.php'; ?>

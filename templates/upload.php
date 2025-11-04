<?php
// Ensure user is logged in
if (!is_logged_in()) {
    header('Location: index.php?page=login');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['uploaded_file']) && $_FILES['uploaded_file']['error'] == 0) {
        $userId = $_SESSION['user_id'];
        $result = upload_file($userId, $_FILES['uploaded_file']);

        if ($result === true) {
            $message = 'File berhasil diunggah!';
        } else {
            $error = $result; // upload_file() returns an error message string on failure
        }
    } else {
        $error = 'Terjadi kesalahan saat mengunggah. Pastikan Anda memilih file.';
    }
}
?>

<?php include 'partials/header.php'; ?>

<div class="card">
    <h2>Unggah Berkas Pendaftaran</h2>
    <p>Pilih berkas dari komputer Anda untuk diunggah (Contoh: Ijazah, KTP, Foto).</p>
    
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="index.php?page=upload" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="uploaded_file">Pilih berkas (JPG, PNG, PDF)</label>
            <input 
                type="file" 
                id="uploaded_file" 
                name="uploaded_file" 
                accept=".jpg, .jpeg, .png, .pdf"
                required
            >
        </div>
        <button type="submit" class="btn btn-primary">Unggah Berkas</button>
    </form>
</div>

<?php include 'partials/footer.php'; ?>


<?php
include 'partials/header.php';

// Check if the user is an admin (replace with your actual admin check)
$isAdmin = true; // WARNING: Replace with actual admin authentication logic

if (!$isAdmin) {
    echo '<div class="alert alert-danger">You do not have permission to access this page.</div>';
    include 'partials/footer.php';
    exit;
}

// Fetch all users (replace with a more efficient method if you have many users)
$conn = get_db_connection();
$stmt = $conn->query("SELECT id, nama_lengkap FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="container mt-5">
    <h2>Admin Panel - User Files</h2>

    <?php foreach ($users as $user): ?>
        <?php
        // IDOR VULNERABILITY: User ID is directly used in the query without proper validation or authorization.
        // WARNING: This is insecure and allows any user to view files of other users by manipulating the UID.
        $userId = $user['id'];
        $files = get_user_files($userId);
        ?>
        <h3>Files for User: <?= htmlspecialchars($user['nama_lengkap']) ?> (UID: <?= $userId ?>)</h3>

        <?php if (empty($files)): ?>
            <p>No files uploaded by this user.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Filename</th>
                        <th>Upload Date</th>
                        <th>Filepath</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($files as $file): ?>
                        <tr>
                            <td><?= htmlspecialchars($file['filename']) ?></td>
                            <td><?= htmlspecialchars($file['upload_date']) ?></td>
                            <td><?= htmlspecialchars($file['filepath']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <hr>
    <?php endforeach; ?>
</div>

<?php include 'partials/footer.php';

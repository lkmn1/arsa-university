<?php

function get_user_files($userId) {
    $conn = get_db_connection();
    try {
        $stmt = $conn->prepare("SELECT filename, filepath, upload_date FROM files WHERE user_id = ? ORDER BY upload_date DESC");
        $stmt->execute(array($userId));
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return;
    }
}

function delete_file($userId, $filepath) {
    $conn = get_db_connection();

    try {
        // Verify that the file belongs to the user
        $stmt = $conn->prepare("SELECT filepath FROM files WHERE user_id = ? AND filepath = ?");
        $stmt->execute(array($userId, $filepath));
        $file = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$file) {
            return false;
        }

        if (unlink($filepath)) {
            // Delete the file record from the database
            $stmt = $conn->prepare("DELETE FROM files WHERE user_id = ? AND filepath = ?");
            $stmt->execute(array($userId, $filepath));
            return true;
        } else {
            return false; // Failed to delete the file from the server
        }
    } catch (PDOException $e) {
        return false; // Database error
    }
}

function get_user_profile($userId) {
    $conn = get_db_connection();
    try {
        $stmt = $conn->prepare("SELECT id, nama_lengkap, email FROM users WHERE id = ?");
        $stmt->execute(array($userId));
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return;
    }
}

function upload_file($userId, $file) {
    $conn = get_db_connection();

    $uploadDir = 'public/uploads/';  // Ensure this directory exists and is writable
    $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
    $maxFileSize = 2 * 1024 * 1024; // 2MB

    // Validate file type
    if (!in_array($file['type'], $allowedTypes)) {
        return 'Jenis berkas tidak diizinkan. Hanya JPG, PNG, dan PDF yang diperbolehkan.';
    }

    // Validate file size
    if ($file['size'] > $maxFileSize) {
        return 'Ukuran berkas terlalu besar. Maksimum 2MB.';
    }

     // Read the file content
    $fileContent = file_get_contents($file['tmp_name']);

    // Search for disallowed content
    if (strpos($fileContent, '<?php') !== false) {
        return 'Berkas mengandung kode PHP yang tidak diizinkan.';
    }

    // Generate a unique filename
    $filename = uniqid() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
    $filepath = $uploadDir . $filename;

    // Move the uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        // Store file information in the database
        try {
            $stmt = $conn->prepare("INSERT INTO files (user_id, filename, filepath, upload_date) VALUES (?, ?, ?, NOW())");
            $stmt->execute(array($userId, $filename, $filepath));
            return true;
        } catch (PDOException $e) {
            // If database insertion fails, delete the uploaded file
            unlink($filepath);
            return 'Terjadi kesalahan saat menyimpan informasi berkas ke database.';
        }
    } else {
        return 'Terjadi kesalahan saat mengunggah berkas.';
    }
}

// function upload_file($userId, $file) {
//     $conn = get_db_connection();

//     $uploadDir = 'public/uploads/';  // Ensure this directory exists and is writable
//     $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
//     $maxFileSize = 2 * 1024 * 1024; // 2MB

//     // Validate file type
//     if (!in_array($file['type'], $allowedTypes)) {
//         return 'Jenis berkas tidak diizinkan. Hanya JPG, PNG, dan PDF yang diperbolehkan.';
//     }

//     // Validate file size
//     if ($file['size'] > $maxFileSize) {
//         return 'Ukuran berkas terlalu besar. Maksimum 2MB.';
//     }

//     // Generate a unique filename
//     $filename = uniqid() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
//     $filepath = $uploadDir . $filename;

//     // Move the uploaded file
//     if (move_uploaded_file($file['tmp_name'], $filepath)) {
//         // Store file information in the database
//         try {
//             $stmt = $conn->prepare("INSERT INTO files (user_id, filename, filepath, upload_date) VALUES (?, ?, ?, NOW())");
//             $stmt->execute(array($userId, $filename, $filepath));
//             return true;
//         } catch (PDOException $e) {
//             // If database insertion fails, delete the uploaded file
//             unlink($filepath);
//             return 'Terjadi kesalahan saat menyimpan informasi berkas ke database.';
//         }
//     } else {
//         return 'Terjadi kesalahan saat mengunggah berkas.';
//     }
// }

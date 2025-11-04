<?php

// function register($nama_lengkap, $email, $password) {
//     $conn = get_db_connection();
//     $hashed_password = password_hash($password, PASSWORD_DEFAULT);

//     try {
//         $stmt = $conn->prepare("INSERT INTO users (nama_lengkap, email, password, is_admin) VALUES (?, ?, ?, ?)");
//         $stmt->execute(array($nama_lengkap, $email, $hashed_password, FALSE));
//         return true;
//     } catch (PDOException $e) {
//         // -- DEBUGGING: Tampilkan pesan error detail --
//         // Hapus atau beri komentar pada baris ini setelah selesai debugging
//         die("DEBUG: Database Error: " . $e->getMessage());

//         // Handle error, e.g., duplicate email
//         return false;
//     }
// }


function register($nama_lengkap, $email, $password) {
    $conn = get_db_connection();
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $conn->prepare("INSERT INTO users (nama_lengkap, email, password, is_admin) VALUES (?, ?, ?, ?)");
        $stmt->bindParam(1, $nama_lengkap, PDO::PARAM_STR);
        $stmt->bindParam(2, $email, PDO::PARAM_STR);
        $stmt->bindParam(3, $hashed_password, PDO::PARAM_STR);
        $stmt->bindValue(4, false, PDO::PARAM_BOOL);
        $stmt->execute();
        return true;
    } catch (PDOException $e) {
        // -- DEBUGGING: Tampilkan pesan error detail --
        // Hapus atau beri komentar pada baris ini setelah selesai debugging
        die("Email sudah ada yang pakai ");

        // Handle error, e.g., duplicate email
        return false;
    }
}

function login($email, $password) {
    $conn = get_db_connection();

    try {
        // Vulnerable code: Directly embedding user input into the query
        $query = "SELECT id, password, is_admin FROM users WHERE email = '" . $email . "'";
        $stmt = $conn->prepare($query);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['is_admin'] = (bool)$user['is_admin'];
            return true;
        } else {
            return false;
        }
    } catch (PDOException $e) {
        return false;
    }
}

function logout() {
    session_destroy();
    header('Location: index.php');
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

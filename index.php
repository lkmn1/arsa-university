<?php
session_start();

// Include necessary files
require_once 'src/db.php';
require_once 'src/auth.php';
require_once 'src/user.php';

// Routing
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

if (isset($_SESSION['user_id'])) {
    // User is logged in
    switch ($page) {
        case 'dashboard':
            include 'templates/dashboard.php';
            break;
        case 'upload':
            include 'templates/upload.php';
            break;
        case 'logout':
            logout();
            break;
        case 'admin':
            if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
                include 'templates/admin.php';
            } else {
                echo '<div class="alert alert-danger">You do not have permission to access this page.</div>';
            }
            break;
         case 'delete_file':
            // Ensure user is logged in
            if (!is_logged_in()) {
                header('Location: index.php?page=login');
                exit;
            }

            $userId = $_SESSION['user_id'];
            $filepath = isset($_GET['filepath']) ? $_GET['filepath'] : '';

            if (delete_file($userId, $filepath)) {
                header('Location: index.php?page=dashboard');
                exit();
            } else {
                echo '<div class="alert alert-danger">Failed to delete file.</div>';
                include 'templates/dashboard.php'; //Or some error page
                exit();
            }
            break;
        case 'contact':
            $name = isset($_GET['name']) ? $_GET['name'] : '';
            include 'templates/contact.php';
            break;

        default:
            include 'templates/home.php';
            break;
    }
} else {
    // User is not logged in
    switch ($page) {
        case 'login':
            // Handle login form submission
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $email = $_POST['email'];
                $password = $_POST['password'];

                if (login($email, $password)) {
                     if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
                        header('Location: index.php?page=admin');
                        exit();
                    } else {
                        header('Location: index.php?page=dashboard');
                        exit();
                    }
                } else {
                    $error = 'Invalid email or password.';
                    include 'templates/login.php';
                }
            } else {
                include 'templates/login.php';
            }
            break;
        case 'register':
            // Handle registration form submission
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nama_lengkap = $_POST['nama_lengkap'];
                $email = $_POST['email'];
                $password = $_POST['password'];

                if (register($nama_lengkap, $email, $password)) {
                    header('Location: index.php?page=login');
                    exit();
                } else {
                    $error = 'Registration failed. Please try again.';
                    include 'templates/register.php';
                }
            } else {
                include 'templates/register.php';
            }
            break;
        default:
            include 'templates/home.php';
            break;
    }
}

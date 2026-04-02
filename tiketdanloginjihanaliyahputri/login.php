<?php
session_start();

// Data pengguna sederhana (dalam produksi gunakan database)
$users = [
    'admin' => 'admin123',
    'user' => 'user123'
];

// Inisialisasi variabel
$error = '';
$username = '';
$success = '';

// Cek logout
if (isset($_GET['logout'])) {
    $success = 'Anda telah berhasil logout.';
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validasi input
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } elseif (!isset($users[$username])) {
        $error = 'Username tidak ditemukan!';
    } elseif ($users[$username] !== $password) {
        $error = 'Password salah!';
    } else {
        // Login berhasil
        $_SESSION['username'] = $username;
        $_SESSION['login_time'] = time();
        header('Location: tiket.php');
        exit;
    }
}

// Jika sudah login, redirect ke tiket.php
if (isset($_SESSION['username'])) {
    header('Location: tiket.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pemesanan Tiket</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .login-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 380px;
            padding: 40px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 8px;
        }
        
        .login-header p {
            color: #777;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 18px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #333;
            font-weight: 500;
            font-size: 13px;
        }
        
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #4CAF50;
            background: #f9f9f9;
        }
        
        .error-message {
            background-color: #ffebee;
            border: 1px solid #ef5350;
            color: #c62828;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 18px;
            font-size: 13px;
        }
        
        .btn-login {
            width: 100%;
            padding: 10px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        
        .btn-login:hover {
            background: #45a049;
        }
        
        .info-box {
            background-color: #e8f5e9;
            border-left: 3px solid #4CAF50;
            padding: 12px;
            margin-top: 20px;
            border-radius: 4px;
            font-size: 12px;
            color: #2e7d32;
        }
        
        .info-box strong {
            display: block;
            margin-bottom: 8px;
        }
        
        .account-line {
            margin-bottom: 4px;
        }
        
        code {
            background: rgba(0, 0, 0, 0.05);
            padding: 2px 4px;
            border-radius: 2px;
            font-family: monospace;
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 30px 20px;
            }
            
            .login-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>✈️ Sistem Tiket</h1>
            <p>Pemesanan Tiket Pesawat</p>
        </div>
        
        <?php if (!empty($error)): ?>
            <div class="error-message">
                ⚠ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div style="background-color: #e8f5e9; border: 1px solid #4CAF50; color: #2e7d32; padding: 10px; border-radius: 4px; margin-bottom: 18px; font-size: 13px;">
                ✓ <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    value="<?php echo htmlspecialchars($username); ?>" 
                    required
                    autofocus
                >
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                >
            </div>
            
            <button type="submit" name="login" class="btn-login">Login</button>
        </form>
        
        <div class="info-box">
            <strong>Demo Login:</strong>
            <div class="account-line">Admin: <code>admin</code> / <code>admin123</code></div>
            <div class="account-line">User: <code>user</code> / <code>user123</code></div>
        </div>
    </div>
</body>
</html>
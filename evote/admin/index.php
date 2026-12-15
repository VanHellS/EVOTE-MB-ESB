<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASEPATH', dirname(__FILE__));
require(__DIR__ . '/../include/connection.php');

if (isset($_SESSION['id_admin']) && (int) $_SESSION['id_admin'] > 0) {
    header('Location: ./dashboard.php');
    exit;
}

$pesan_error = '';
$username_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_val = trim((string) ($_POST['username'] ?? $_POST['user'] ?? ''));
    $password_val = (string) ($_POST['password'] ?? $_POST['pass'] ?? '');

    if ($username_val === '' || $password_val === '') {
        $pesan_error = 'Silakan masukkan username dan password admin.';
    } else {
        $stmt = $con->prepare("SELECT `id_admin`, `username`, `password` FROM `t_admin` WHERE `username` = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $username_val);
            $stmt->execute();
            $stmt->bind_result($db_id_admin, $db_username, $db_password);
            $ketemu = $stmt->fetch();
            $stmt->close();

            $password_valid = false;
            if ($ketemu && $db_password !== null) {
                $password_str = (string) $db_password;
                if (password_verify($password_val, $password_str)) {
                    $password_valid = true;
                } elseif (hash_equals($password_str, $password_val)) {
                    $password_valid = true;
                } elseif (strlen($password_str) === 32 && ctype_xdigit($password_str) && hash_equals(strtolower($password_str), md5($password_val))) {
                    $password_valid = true;
                }
            }

            if ($ketemu && $password_valid) {
                session_regenerate_id(true);
                $_SESSION['id_admin'] = (int) $db_id_admin;
                $_SESSION['user']     = (string) $db_username;
                header('Location: ./dashboard.php');
                exit;
            }
        }

        $pesan_error = 'Username atau password admin tidak valid.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Voting | Login Admin</title>
    <link rel="icon" type="image/png" href="/evote/assets/img/esb1.png">
    <link rel="shortcut icon" type="image/png" href="/evote/assets/img/esb1.png">
    <link rel="apple-touch-icon" href="/evote/assets/img/esb1.png">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/font-awesome/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at top right, #05336b 0%, #011b3b 55%, #000d1f 100%);
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 25px;
            padding: 32px 28px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        }
        .login-card h3 {
            margin: 0 0 6px;
            font-weight: 700;
            text-align: center;
            color: #ffffff;
        }
        .login-card p.subtitle {
            color: #b0c4de;
            font-size: 13px;
            text-align: center;
            margin-bottom: 24px;
        }
        .login-card .form-control {
            background: rgba(9, 30, 58, 0.85) !important;
            border: 1px solid rgba(255, 255, 255, 0.24) !important;
            color: #fff !important;
            border-radius: 10px !important;
            padding: 12px 14px !important;
            height: auto !important;
        }
        .login-card .form-control:focus {
            border-color: #ffffff !important;
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.18);
        }
        .btn-login-admin {
            width: 100%;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff;
            font-weight: 700;
            border-radius: 12px;
            padding: 12px;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-top: 8px;
            transition: 0.25s;
        }
        .btn-login-admin:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.24);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h3><i class="fa fa-shield" style="color: #ffffff;"></i> Admin E-Voting</h3>
        <p class="subtitle">Marching Band Ekalavya Suara Brawijaya</p>

        <?php if ($pesan_error !== ''): ?>
            <div class="alert alert-danger" style="border-radius: 12px; padding: 10px 14px; font-size: 13px;">
                <i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($pesan_error, ENT_QUOTES); ?>
            </div>
        <?php endif; ?>

        <form action="" method="post" autocomplete="off">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username admin" value="<?php echo htmlspecialchars($username_val, ENT_QUOTES); ?>" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password admin" required>
            </div>
            <button type="submit" class="btn btn-login-admin">Masuk</button>
        </form>
    </div>
</body>
</html>
<?php ob_flush(); ?>
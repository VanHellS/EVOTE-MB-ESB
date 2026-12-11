<?php
session_start();

if(isset($_SESSION['id_admin'])) {
   header('location: ./dashboard.php');
}

if(isset($_POST['submit'])) {
   define('BASEPATH', dirname(__FILE__));
   include('../include/connection.php');

   $user = $_POST['username'];
   $pass = mysqli_real_escape_string($con, $_POST['pass']);

   if ($user == null || $pass == null) {
      echo '<script>alert("Username / Password tidak boleh kosong");</script>';
   } else {
      $log = $con->prepare("SELECT * FROM t_admin WHERE username = ?") or die($con->error);
      $log->bind_param('s', $user);
      $log->execute();
      $log->store_result();
      $jml = $log->num_rows();
      $log->bind_result($id, $username, $fullname, $password);
      $log->fetch();

      if ($jml > 0) {
         if (password_verify($pass, $password)) {
            $_SESSION['id_admin']   = $id;
            $_SESSION['user']       = $fullname;
            header('location:./dashboard.php');
         } else {
            echo '<script>alert("Password Salah");</script>';
         }
      } else {
         echo '<script>alert("Username tidak dikenali");</script>';
      }
   }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Login | E-Voting</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  
  <style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #011b3b;
        background: radial-gradient(circle at center, #022a5b 0%, #011b3b 100%);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin: 0;
        color: #fff;
    }
    .login-glass {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 50px 40px;
        width: 100%;
        max-width: 400px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
    }
    h2 { 
        font-weight: 700; 
        text-transform: uppercase; 
        letter-spacing: 2px; 
        margin-bottom: 10px;
        font-size: 24px;
    }
    p { color: #ccc; margin-bottom: 30px; font-weight: 300; font-size: 14px; }
    
    .form-control {
        width: 100%; padding: 15px; margin-bottom: 20px;
        background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50px; color: #fff; text-align: center; outline: none;
        box-sizing: border-box; font-family: 'Poppins', sans-serif;
    }
    .form-control::placeholder { color: #aaa; }
    .form-control:focus { border-color: #38ef7d; background: rgba(0, 0, 0, 0.5); }
    
    .btn-login {
        width: 100%; padding: 15px;
        background: linear-gradient(90deg, #11998e, #38ef7d);
        border: none; border-radius: 50px; color: white; font-weight: 700;
        text-transform: uppercase; cursor: pointer; transition: 0.3s;
        letter-spacing: 1px;
    }
    .btn-login:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(56, 239, 125, 0.4); }
  </style>
</head>
<body>
    <div class="login-glass">
        <h2>Administrator</h2>
        <p>Silakan login untuk mengelola sistem</p>
        <form action="" method="post">
            <input type="text" class="form-control" placeholder="Username" name="username" required autocomplete="off">
            <input type="password" class="form-control" placeholder="Password" name="pass" required>
            <button type="submit" name="submit" class="btn-login">Masuk Dashboard</button>
        </form>
    </div>
</body>
</html>
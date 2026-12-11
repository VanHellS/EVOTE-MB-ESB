<?php defined('BASEPATH') or die("No Access Allowed"); ?>

<style>
    /* --- 1. RESET GLOBAL --- */
    body {
        background: #011b3b !important;
        background: radial-gradient(circle at center, #022a5b 0%, #011b3b 100%) !important;
        min-height: 100vh;
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        overflow: hidden; 
    }

    /* --- 2. CONTAINER UTAMA (OVERLAY FULLSCREEN) --- */
    .full-screen-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 10;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    /* --- 3. HEADER TEXT --- */
    .page-header {
        text-align: center;
        color: #fff;
        margin-bottom: 35px;
        animation: fadeInDown 1s ease;
        position: relative;
        z-index: 11;
    }
    
    .page-header h1 {
        font-weight: 700; 
        font-size: 32px; 
        margin: 0; 
        line-height: 1.2;
        letter-spacing: 2px; 
        text-transform: uppercase;
        text-shadow: 0 4px 15px rgba(0,0,0,0.5);
    }
    
    .page-header h3 {
        font-weight: 300; 
        font-size: 16px; 
        margin-top: 8px; 
        color: #b0c4de; 
        letter-spacing: 1px;
        opacity: 0.9;
    }

    /* --- 4. KARTU LOGIN --- */
    .login-card {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 25px;
        padding: 40px;
        width: 100%;
        max-width: 420px;
        text-align: center;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.6);
        color: #ffffff;
        animation: zoomIn 0.8s ease;
        position: relative;
        z-index: 11;
    }

    /* --- 5. SLIDESHOW LOGO --- */
    .logo-container {
        position: relative;
        width: 160px;
        height: 160px;
        margin: 0 auto 25px auto;
    }

    .logo-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
        filter: drop-shadow(0 10px 15px rgba(0,0,0,0.5));
        opacity: 0; 
        animation: slideLogo 9s infinite;
    }

    .logo-slide.logo-1 { width: 130%; height: 130%; left: -15%; top: -15%; z-index: 2; }

    .logo-1 { animation-delay: 0s; }       
    .logo-2 { animation-delay: 3s; }       
    .logo-3 { animation-delay: 6s; }       

    @keyframes slideLogo {
        0% { opacity: 0; transform: scale(0.8); }
        5% { opacity: 1; transform: scale(1); }
        28% { opacity: 1; transform: scale(1); }
        33.33% { opacity: 0; transform: scale(1.1); }
        100% { opacity: 0; }
    }

    /* --- 6. INPUT & TYPOGRAPHY --- */
    h2 { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 22px; margin-bottom: 8px; color: #fff; letter-spacing: 1px; }
    p.subtitle { font-family: 'Poppins', sans-serif; font-weight: 300; font-size: 13px; color: #ccc; margin-bottom: 30px; line-height: 1.5; }
    
    .custom-input {
        width: 100%; padding: 16px 25px; background: rgba(0, 0, 0, 0.25); border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50px; color: #fff; font-size: 15px; margin-bottom: 25px; outline: none; transition: 0.3s; text-align: center; letter-spacing: 1px;
    }
    .custom-input:focus { background: rgba(0, 0, 0, 0.4); border-color: #4faaff; box-shadow: 0 0 20px rgba(79, 170, 255, 0.3); }
    .custom-input::placeholder { color: #aaa; }

    /* --- 7. TOMBOL --- */
    .btn-custom {
        width: 100%; padding: 16px; background: linear-gradient(135deg, #d31027 0%, #ea384d 100%);
        border: none; border-radius: 50px; color: white; font-weight: 600; font-size: 15px;
        text-transform: uppercase; letter-spacing: 2px; cursor: pointer; transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(211, 16, 39, 0.3);
    }
    .btn-custom:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(211, 16, 39, 0.5); background: linear-gradient(135deg, #ea384d 0%, #d31027 100%); }

    /* --- 8. FIX ALERT BACKGROUND (YANG DIUBAH) --- */
    .swal2-container { 
        z-index: 99999 !important; 
    }
    
    /* Memaksa background overlay menjadi PUTIH TRANSPARAN */
    .swal2-backdrop-show {
        background: rgba(255, 255, 255, 0.2) !important; /* Putih 20% */
        backdrop-filter: blur(5px) !important; /* Efek blur estetik */
    }

    @keyframes zoomIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="full-screen-overlay">
    
    <div class="page-header">
        <h1>Selamat Datang</h1>
        <h3>Aplikasi E-Voting Marching Band Ekalavya Suara Brawijaya</h3>
    </div>

    <div class="login-card">
        <div class="logo-container">
            <img src="./assets/img/esb1.png" class="logo-slide logo-1" alt="Logo ESB">
            <img src="./assets/img/logo_univ.png" class="logo-slide logo-2" alt="Logo Univ">
            <img src="./assets/img/voting.png" class="logo-slide logo-3" alt="Logo Voting">
        </div>
        
        <h2>E-VOTING ESB</h2>
        <p class="subtitle">Silakan masukkan Kode Token yang Anda terima saat registrasi.</p>

        <form action="" method="post">
            <input type="text" class="custom-input" placeholder="Masukkan Kode Token" required name="nis" autocomplete="off"/>
            <button type="submit" name="submit" class="btn-custom">Mulai Memilih</button>
        </form>
    </div>

</div>
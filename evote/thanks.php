<?php defined('BASEPATH') or die("No Access Allowed"); ?>

<style>
    /* GLASS CARD STYLE */
    .message-card {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 25px;
        padding: 50px 40px;
        width: 100%;
        max-width: 550px; /* Diperlebar sedikit */
        margin: 40px auto;
        text-align: center;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.6);
        color: #ffffff;
        animation: zoomIn 0.8s ease;
        position: relative;
    }

    /* --- IMAGE ICON (DIPERBESAR) --- */
    .img-icon {
        width: 250px; /* SEBELUMNYA 150px -> JADI 250px */
        height: 250px;
        object-fit: contain;
        margin-bottom: 25px;
        filter: drop-shadow(0 15px 25px rgba(0,0,0,0.6));
        animation: floatIcon 3s ease-in-out infinite;
    }

    /* TYPOGRAPHY */
    h2.title-msg {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 36px; /* Font Judul diperbesar */
        margin-bottom: 15px;
        color: #4cd137;
        text-transform: uppercase;
        letter-spacing: 1px;
        line-height: 1.2;
    }

    p.desc-msg {
        font-family: 'Poppins', sans-serif;
        font-weight: 300;
        font-size: 16px;
        color: #e0e0e0;
        line-height: 1.6;
        margin-bottom: 40px;
    }

    /* BUTTON */
    .btn-back {
        display: inline-block;
        padding: 15px 40px;
        background: linear-gradient(90deg, #11998e, #38ef7d);
        border: none;
        border-radius: 50px;
        color: white;
        font-weight: 600;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-decoration: none;
        transition: transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 8px 20px rgba(56, 239, 125, 0.3);
    }

    .btn-back:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(56, 239, 125, 0.5);
        color: #fff;
        text-decoration: none;
    }

    @keyframes zoomIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
    @keyframes floatIcon { 0% { transform: translateY(0px); } 50% { transform: translateY(-15px); } 100% { transform: translateY(0px); } }
</style>

<div class="message-card">
   <div>
      <img src="./assets/img/sisebi.png" class="img-icon" alt="Sukses">
   </div>
   
   <h2 class="title-msg">TERIMA KASIH</h2>
   
   <p class="desc-msg">
      Suara Anda telah berhasil direkam.<br>
      Partisipasi Anda sangat berarti bagi masa depan<br>
      <b>Marching Band Ekalavya Suara Brawijaya</b>
   </p>
   
   <a href="./" class="btn-back">KEMBALI KE BERANDA</a>
</div>
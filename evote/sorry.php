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
        max-width: 550px; /* Diperlebar sedikit agar muat */
        margin: 40px auto;
        text-align: center;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.6);
        color: #ffffff;
        animation: zoomIn 0.8s ease;
        position: relative;
    }

    /* --- IMAGE ICON (DIPERBESAR) --- */
    .img-icon {
        width: 250px;  /* SEBELUMNYA 140px -> JADI 250px */
        height: 250px;
        object-fit: contain;
        margin-bottom: 25px;
        filter: drop-shadow(0 15px 25px rgba(0,0,0,0.6));
        animation: pulseSlow 2s infinite;
    }

    /* TYPOGRAPHY */
    h2.title-msg {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 36px; /* Font Judul juga diperbesar */
        margin-bottom: 15px;
        color: #ff6b6b;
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
        background: linear-gradient(90deg, #d31027 0%, #ea384d 100%);
        border: none;
        border-radius: 50px;
        color: white;
        font-weight: 600;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-decoration: none;
        transition: transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 8px 20px rgba(211, 16, 39, 0.3);
    }

    .btn-back:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(211, 16, 39, 0.5);
        color: #fff;
        text-decoration: none;
    }

    @keyframes zoomIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
    @keyframes pulseSlow { 0% { transform: scale(1); } 50% { transform: scale(1.05); } 100% { transform: scale(1); } }
</style>

<div class="message-card">
   <div>
      <img src="./assets/img/stop.png" class="img-icon" alt="Waktu Habis">
   </div>
   
   <h2 class="title-msg">WAKTU TELAH HABIS</h2>
   
   <p class="desc-msg">
      Mohon maaf, waktu memilih Anda sudah berakhir.<br>
      Suara Anda tercatat sebagai <b>Golput</b>.<br>
      Terima kasih atas partisipasinya.
   </p>
   
   <a href="./" class="btn-back">KEMBALI KE BERANDA</a>
</div>
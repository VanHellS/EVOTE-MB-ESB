<div class="text-center" style="padding: 50px;">
   <img src="../assets/img/esb1.png" style="width: 180px; margin-bottom: 25px; filter: drop-shadow(0 0 15px rgba(255,255,255,0.4)); animation: pulse 3s infinite;">
   
   <h2 style="font-weight: 700; text-transform: uppercase; color: #fff; letter-spacing: 2px;">
       Selamat Datang, <?php echo $_SESSION['user']; ?>!
   </h2>
   
   <p style="font-size:18px; color: #ccc; font-weight: 300; margin-top: 15px;">
       Di Dashboard Administrator E-Voting Marching Band ESB.
   </p>
   
   <hr style="border-color: rgba(255,255,255,0.1); width: 40%; margin-top: 30px;">
   
   <style>
       @keyframes pulse {
           0% { transform: scale(1); }
           50% { transform: scale(1.05); }
           100% { transform: scale(1); }
       }
   </style>
</div>
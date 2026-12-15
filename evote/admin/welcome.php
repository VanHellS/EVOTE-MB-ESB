<div class="welcome-glass-panel text-center">
   <img src="../assets/img/esb1.png" alt="Logo MB ESB" class="welcome-logo">
   
   <h2 class="welcome-title">
       Selamat Datang, <?php echo htmlspecialchars($_SESSION['user'] ?? 'admin', ENT_QUOTES); ?>!
   </h2>
   
   <p class="welcome-subtitle">
       Di Dashboard Administrator E-Voting Marching Band ESB.
   </p>
   
   <hr class="welcome-divider">
</div>

<style>
   .welcome-glass-panel {
       background: rgba(255, 255, 255, 0.05);
       backdrop-filter: blur(15px);
       -webkit-backdrop-filter: blur(15px);
       border: 1px solid rgba(255, 255, 255, 0.14);
       border-radius: 25px;
       padding: 50px 30px;
       box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
   }
   .welcome-logo {
       width: 180px;
       margin-bottom: 25px;
       filter: drop-shadow(0 0 18px rgba(255, 255, 255, 0.38));
       animation: pulse 3s infinite;
   }
   .welcome-title {
       font-weight: 700;
       text-transform: uppercase;
       color: #ffffff;
       letter-spacing: 2px;
   }
   .welcome-subtitle {
       font-size: 18px;
       color: #e2e8f0;
       font-weight: 300;
       margin-top: 15px;
   }
   .welcome-divider {
       border-color: rgba(255, 255, 255, 0.16);
       width: 40%;
       margin: 30px auto 0;
   }
   @keyframes pulse {
       0% { transform: scale(1); }
       50% { transform: scale(1.05); }
       100% { transform: scale(1); }
   }
</style>
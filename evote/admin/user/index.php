<?php
if (!isset($_SESSION['id_admin'])) {
   header('location: ../');
   exit;
}

$periode_aktif_user = trim((string) ($PERIODE_AKTIF ?? ''));
$periode_user_dipilih = isset($_GET['periode']) && trim((string) $_GET['periode']) !== ''
    ? trim((string) $_GET['periode'])
    : $periode_aktif_user;

if (isset($_GET['action'])) {

   switch ($_GET['action']) {
      case 'tambah':
         include('./user/add.php');
         break;

      case 'edit':
         include('./user/edit.php');
         break;

      case 'hapus':

         if (isset($_GET['id'])) {

            $nis = trim((string) $_GET['id']);
            $periode_hapus = isset($_GET['periode']) && trim((string) $_GET['periode']) !== ''
                ? trim((string) $_GET['periode'])
                : '';

            if ($periode_hapus !== '') {
                $sql = $con->prepare("DELETE FROM t_user WHERE id_user = ? AND periode = ?");
                $sql->bind_param('ss', $nis, $periode_hapus);
            } else {
                $sql = $con->prepare("DELETE FROM t_user WHERE id_user = ?");
                $sql->bind_param('s', $nis);
            }
            $sql->execute();
            $sql->close();

            $redirect_u = $periode_hapus !== '' ? '?page=user&periode=' . urlencode($periode_hapus) : '?page=user';
            header('location: ' . $redirect_u);
            exit;

         } else {

            header('location: ./');
            exit;

         }

         break;
      default:
         include('./user/list.php');
         break;
   }

} else {
?>
<style>
   .user-glass-panel {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 25px;
      padding: 28px 30px;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
      color: #ffffff;
      margin-top: 20px;
      margin-bottom: 30px;
   }
   .user-header-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 15px;
      flex-wrap: wrap;
   }
   .btn-user-action-white {
      background: rgba(255, 255, 255, 0.16) !important;
      border: 1px solid rgba(255, 255, 255, 0.35) !important;
      color: #ffffff !important;
      border-radius: 10px !important;
      padding: 9px 16px !important;
      font-weight: 600 !important;
   }
   .btn-user-action-white:hover {
      background: rgba(255, 255, 255, 0.24) !important;
      color: #ffffff !important;
   }
</style>

<div class="user-glass-panel">
   <div class="user-header-bar">
      <div>
         <h3 style="margin: 0; font-weight: 700;"><i class="fa fa-users" style="color: #ffffff;"></i> Data Pemilih</h3>
         <?php if ($periode_user_dipilih !== ''): ?>
            <p style="color: #b0c4de; margin: 6px 0 0; font-size: 13px;">
               Periode Ditampilkan: <b><?php echo htmlspecialchars($periode_user_dipilih, ENT_QUOTES); ?></b>
            </p>
         <?php endif; ?>
      </div>
      <div>
         <?php
         $url_tambah_user = '?page=user&action=tambah' . ($periode_user_dipilih !== '' ? '&periode=' . urlencode($periode_user_dipilih) : '');
         ?>
         <a class="btn btn-user-action-white" href="<?php echo htmlspecialchars($url_tambah_user, ENT_QUOTES); ?>">
            <i class="fa fa-user-plus"></i> Tambah Pemilih
         </a>
      </div>
   </div>
   <hr style="border-color: rgba(255, 255, 255, 0.14);" />

   <?php include('./user/list.php'); ?>
</div>
<?php
}
?>
<?php include 'islemler/baglan.php';include 'fonksiyonlar.php';

?>

<!DOCTYPE html>
<html lang="tr">

<head>

  <?php head(); ?>    

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">
  <div class="container align-items-center" style="margin-top: 7%">
    <div class="row justify-content-center align-content-center">
      <div class="card o-hidden border-0 shadow-md mx-auto" style="min-width: 45%">
        <div class="p-5">
          <div class="text-center">
            <h2 class="h2 text-gray-900 mb-4">Kayıt Ol</h2>
          </div>
          <form class="user " action="islemler/kayitislem.php" method="POST">
            <div class="form-group">
              <input name="kul_isim" required type="text" class="form-control form-control-user" id="exampleInputEmail" placeholder="Ad Soyad">
            </div>
            <div class="form-group">
              <input name="kul_mail" required type="email" class="form-control form-control-user" id="exampleInputEmail" placeholder="E-Mail">
            </div>
            <div class="form-group">
              <input name="kul_sifre" required type="password" class="form-control form-control-user" id="exampleInputPassword" placeholder="Şifre">
            </div>
            <div class="form-group">
              <input name="tekrar_sifre" required type="password" class="form-control form-control-user" id="exampleInputPassword" placeholder="Tekrar Şifre">
            </div>
            <div class="form-group">
              <input name="tel" required type="tel" class="form-control form-control-user" id="tel" placeholder="Telefon">
            </div>
            <button name="kayit_ol" type="submit" class="btn text-white btn-primary btn-user btn-block">Kayıt Ol</button>
            <div class="text-center">
            <a class="small" href="login.php">Zaten bir hesabınız var mı? Giriş yapın!</a>
          </div>
            <hr>
            <p class="text-muted text-center">Binersin</p>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin-2.min.js"></script>

</body>

</html>
<script src="vendor/sweetalert/sweetalert2.all.min.js"></script>
<?php if (@$_GET['durum']=="hata")  {?>
  <script>
    Swal.fire({
      type: 'error',
      title: 'Kayıt Olma İşlemi Başarısız',
      text: 'Girdiğiniz Bilgileri Kontrol Edin Lütfen',
      showConfirmButton: true,
      confirmButtonText: 'Kapat'
    })
  </script>
<?php } ?>
<?php if (@$_GET['durum']=="posta")  {?>
  <script>
    Swal.fire({
      type: 'error',
      title: 'Kayıt Olma İşlemi Başarısız.',
      text: 'Daha önce bu e-posta alınmış.',
      showConfirmButton: true,
      confirmButtonText: 'Kapat'
    })
  </script>
<?php } ?>

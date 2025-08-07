<?php include 'islemler/baglan.php';

?>

<!DOCTYPE html>
<html lang="tr">

<head>

     

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">
  <div class="container align-items-rıght" style="margin-top: 7%">
    <div class="row justify-content-center align-content-center">
      <div class="card o-hidden border-0 shadow-md" style="min-width: 45%">
        <div class="p-5">
          <div class="text-center">
            <h2 class="h2 text-gray-900 mb-4">Kooperatif Kayıt Ol</h2>  
          </div>
          <form class="user" action="islemler/kayitislem.php" method="POST">
          <div class="form-group">
              <input name="koop_no" required type="text" class="form-control form-control-user" id="exampleInputEmail" placeholder="Kooperatif Numarası">
            </div> 
            <div class="form-group">
              <input name="kooperatif_adi" required type="text" class="form-control form-control-user" id="exampleInputEmail" placeholder="Kooperatif Adı">
            </div>
            <div class="form-group">
              <input name="koop_sifre" required type="password" class="form-control form-control-user" id="exampleInputPassword" placeholder="Şifre">
            </div>
            <div class="form-group">
              <input name="koop_tekrar_sifre" required type="password" class="form-control form-control-user" id="exampleInputPassword" placeholder="Tekrar Şifre">
            </div>
            <div class="form-group">
              <input name="koop_tel" required type="tel" class="form-control form-control-user" id="tel" placeholder="Telefon">
            </div>
            <button name="koop_kayit" type="submit" class="btn text-white btn-primary btn-user btn-block">Kayıt Ol</button>
            <hr>
            <footer class="text-center mt-4 text-muted">
  <p>
    Kayıt işlemleri başarıyla tamamlandıktan sonra, hesap işlemlerini gerçekleştirmek için özel bir QR kodu indireceksiniz.
    QR kodunuzu güvenli bir yerde saklamayı unutmayın.
  </p>
</footer>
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

 ?>

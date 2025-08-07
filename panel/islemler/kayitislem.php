<?php
include 'baglan.php';

if (isset($_POST['kayit_ol'])) {
    $kul_isim = $_POST["kul_isim"];
    $kul_mail = $_POST['kul_mail'];
    $kul_sifre = $_POST['kul_sifre']; // Note: Password is not hashed
    $tel = $_POST['tel'];

    if ($kul_sifre != $_POST['tekrar_sifre']) {
        header("Location: ../register.php?durum=hata");
        exit();
    }

    // E-posta adresini veritabanında kontrol et
    $email_check_query = $db->prepare("SELECT * FROM kullanicilar WHERE kul_mail = ?");
    $email_check_query->execute([$kul_mail]);
    $email_exists = $email_check_query->fetch();

    if ($email_exists) {
        // E-posta adresi zaten kayıtlı
        header("Location: ../register.php?durum=posta");
        exit();
    }

    // Şifreyi hash'le
    $hashed_sifre = password_hash($kul_sifre, PASSWORD_DEFAULT);

    // Kullanıcıyı veritabanına ekle
    $kullanici_ekle = $db->prepare("INSERT INTO kullanicilar (kul_isim, kul_mail, kul_sifre, kul_telefon) VALUES (?, ?, ?, ?)");

    $kullanici_ekle->execute([$kul_isim, $kul_mail, $hashed_sifre, $tel]);

    header("Location: ../login.php"); // Kullanıcıyı giriş sayfasına yönlendir
    exit();
}
require __DIR__ . '/../../vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

if (isset($_POST['koop_kayit'])) {
    $koop_no = $_POST['koop_no'];
    $kooperatif_adi = $_POST['kooperatif_adi'];
    $koop_sifre = $_POST['koop_sifre'];
    $koop_tekrar_sifre = $_POST['koop_tekrar_sifre'];
    $koop_tel = $_POST['koop_tel'];

    // Parolaların eşleşip eşleşmediğini kontrol et
    if ($koop_sifre != $koop_tekrar_sifre) {
        header("Location: ../register.php?durum=hata");
        exit();
    }

    // E-posta adresini veritabanında kontrol et
    $email_check_query = $db->prepare("SELECT * FROM koop WHERE koop_no = ?");
    $email_check_query->execute([$koop_no]);
    $email_exists = $email_check_query->fetch();

    if ($email_exists) {
        // E-posta adresi zaten kayıtlı
        header("Location: ../register.php?durum=posta");
        exit();
    }

    // Parolayı hash'le
    $hashed_password = password_hash($koop_sifre, PASSWORD_DEFAULT);

    // Kullanıcı verilerini veritabanına ekleyin
    $kayit_query = $db->prepare("INSERT INTO koop (kooperatif_adi, koop_no, koop_sifre, kooperatif_tel) VALUES (?, ?, ?, ?)");
    $kayit_query->execute([$kooperatif_adi, $koop_no, $hashed_password, $koop_tel]);

    // QR kodu oluştur
    $qr_code = QrCode::create($koop_no);
    $writer = new PngWriter;
    $result = $writer->write($qr_code);

    // QR kodunu bir dosyaya kaydet veya ekrana yazdır
    // Örneğin: $result->saveToFile('/path/to/qr_code.png');
    header("Content-Type:" . $result->getMimeType());
    echo $result->getString();

    exit();
} else {
    header("Location: ../register.php");
    exit();
}

<?php
/*
SAYFA: Taleplerim
DOSYA: musteri/taleplerim.php
KİM: Kişi 2

BU SAYFADA BUNLAR OLACAK:
- Bu müşterinin bütün talepleri: kod, kategori, cihaz, arıza, konum, durum, tarih, teklif sayısı
- Detay düğmesi, teklif bekleyen talepte Düzenle düğmesi, her talepte Sil düğmesi
- musteri_id oturumdan okunur, başkasının talebi silinmez ve listelenmez
*/

// Sekme başlığı.
$sayfa_basligi = "Taleplerim";

// Veritabanı, oturum ve yardımcı fonksiyonlar.
include "../ortak/hazirla.php";
// Sadece müşteri.
sadece_rol("musteri");

// Müşterinin numarası.
$musteri_id = (int) $_SESSION["kullanici_id"];
// Silme bitince adres ?tamam=1 olur.
if (isset($_GET["tamam"])) {
    // Başarı yazısı.
    $tamam = "Talep silindi.";
}

// HARİTA: Talebi silme (müşteri, sadece kendi talebi)
// Sil düğmesine basıldıysa:
if (formdan_al("islem") == "sil") {
    // Formdaki talep numarası.
    $id = gelen_sayi("id");
    // Talep bu müşteriye mi ait? Başkasının talebi gelmez.
    $talep = tek_satir("SELECT * FROM talepler WHERE id = $id AND musteri_id = $musteri_id");
    // Bulunamadıysa:
    if (!$talep) {
        // Hata.
        $hata = "Bu talep bulunamadı ya da size ait değil.";
    } else {
        // Yüklenen fotoğraf internet adresi değilse dosyayı da sileriz.
        if ($talep["resim"] != "" && substr($talep["resim"], 0, 4) != "http") {
            // basename: dosya adındaki klasör işaretini atar.
            $dosya = __DIR__ . "/../yuklemeler/" . basename($talep["resim"]);
            // Dosya duruyorsa:
            if (is_file($dosya)) {
                // Dosyayı sileriz.
                unlink($dosya);
            }
        }
        // Önce bu talebe bağlı teklif, mesaj ve randevu. Sonra talebin kendisi.
        sil("teklifler", "talep_id = $id");
        // Sohbet mesajları.
        sil("sohbet_mesajlari", "talep_id = $id");
        // Randevular.
        sil("randevular", "talep_id = $id");
        // Talep. musteri_id koşulu ikinci kez kontrol eder.
        sil("talepler", "id = $id AND musteri_id = $musteri_id");
        // Kısa kayıt. Arıza yazısı kayda girmez.
        log_yaz("Talep silindi", "No " . $id);
        // Listeye döneriz. F5 tekrar silmesin.
        yonlendir("taleplerim.php?tamam=1");
    }
}

// Bütün talepler. Alt sorgu her talebin teklif sayısını sayar.
$talepler = satirlar("SELECT talepler.*, kategoriler.ad AS kategori_adi, (SELECT COUNT(*) FROM teklifler WHERE teklifler.talep_id = talepler.id) AS teklif_sayisi FROM talepler INNER JOIN kategoriler ON kategoriler.id = talepler.kategori_id WHERE musteri_id = $musteri_id ORDER BY talepler.id DESC");

// Üst menü.
include "../ortak/baslik.php";
?>

<!-- Sayfa bölümü. -->
<section class="dashboard-section">
    <!-- Kapsayıcı. -->
    <div class="container">
        <!-- Başlık alanı. -->
        <div class="dashboard-header">
            <!-- Başlık. -->
            <h2>Tüm Tamir Taleplerim</h2>
            <!-- Açıklama. -->
            <p>Açtığınız bütün aktif ve geçmiş talepler. Yanlış açtığınız talebi silebilirsiniz. Silinen talep geri gelmez.</p>
        </div>
        <!-- Hata ve başarı kutuları. -->
        <?php include "../ortak/mesajlar.php"; ?>
        <!-- Liste. -->
        <div class="requests-list">
            <!-- Her talep bir satır-kart. -->
            <?php foreach ($talepler as $talep) { ?>
                <!-- Kart. -->
                <div class="request-item">
                    <!-- Üst satır: cihaz ve durum. -->
                    <div class="request-header">
                        <!-- Cihaz. -->
                        <span class="request-title"><?php echo temiz_yaz($talep["marka"] . " " . $talep["model"] . " - " . $talep["cihaz_turu"]); ?></span>
                        <!-- Durum etiketi. -->
                        <span class="<?php echo durum_rozeti($talep["durum"]); ?>"><?php echo durum_adi($talep["durum"]); ?></span>
                    </div>
                    <!-- Kod, kategori, tarih, konum, teklif sayısı. -->
                    <div class="request-meta">Kod: <?php echo temiz_yaz($talep["takip_kodu"]); ?> | <?php echo temiz_yaz($talep["kategori_adi"]); ?> | <?php echo tarih_yaz($talep["olusturma_tarihi"]); ?> | <?php echo temiz_yaz($talep["sehir"] . " / " . $talep["ilce"]); ?> | Gelen teklif: <?php echo (int) $talep["teklif_sayisi"]; ?></div>
                    <!-- Arıza. -->
                    <div class="request-desc"><?php echo temiz_yaz($talep["ariza"]); ?></div>
                    <!-- Düğmeler. -->
                    <div class="offer-actions">
                        <!-- Detay. -->
                        <a class="btn btn-sm btn-primary" href="talep-detay.php?id=<?php echo (int) $talep["id"]; ?>">Detayları Gör & Teklifleri İncele</a>
                        <!-- Teklif bekliyorsa düzenle. -->
                        <?php if ($talep["durum"] == "beklemede") { ?>
                            <!-- Düzenle. -->
                            <a class="btn btn-sm btn-outline" href="talep-duzenle.php?id=<?php echo (int) $talep["id"]; ?>">Düzenle</a>
                        <?php } ?>
                        <!-- Sil. data-onay: silmeden önce sorar. Teklif ve mesaj da gider. -->
                        <form method="post" action="taleplerim.php" data-onay="Bu talep silinsin mi? Teklifler ve mesajlar da silinir." data-onay-dugme="Evet, sil">
                            <!-- Gizli güvenlik kodu. -->
                            <?php echo guvenlik_alani(); ?>
                            <!-- İş. -->
                            <input type="hidden" name="islem" value="sil">
                            <!-- Talep numarası. -->
                            <input type="hidden" name="id" value="<?php echo (int) $talep["id"]; ?>">
                            <!-- Düğme. -->
                            <button class="btn btn-sm btn-danger" type="submit">Sil</button>
                        </form>
                    </div>
                </div>
            <?php } ?>
            <!-- Hiç talep yoksa bilgi. -->
            <?php if (count($talepler) == 0) { ?>
                <!-- Bilgi. -->
                <p class="bos-liste">Henüz talep yok. <a href="../talep-olustur.php">Yeni talep açın</a>.</p>
            <?php } ?>
        </div>
    </div>
</section>

<?php
// Sayfa altı.
include "../ortak/altlik.php";
?>

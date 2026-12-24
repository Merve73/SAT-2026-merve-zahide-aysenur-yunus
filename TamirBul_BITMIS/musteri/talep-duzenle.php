<?php
/*
SAYFA: Talep düzenle
DOSYA: musteri/talep-duzenle.php
KİM: Kişi 2

BU SAYFADA BUNLAR OLACAK:
- Sadece teklif bekleyen (beklemede) kendi talebini düzenler
- Kategori, cihaz türü, hizmet, marka, model, arıza, fotoğraf, il, ilçe değişebilir
- Hizmet kartları seçilen cihaz türüne göre gruplanır (ortak/hizmet-secimi.php)
- Tamirci seçildikten sonra düzenleme kapanır
*/

// Sekme başlığı.
$sayfa_basligi = "Talep düzenle";

// Veritabanı, oturum ve yardımcı fonksiyonlar.
include "../ortak/hazirla.php";
// Marka ve sık arıza listesinin fonksiyonları.
include "../ortak/marka-ariza.php";
// Sadece müşteri.
sadece_rol("musteri");

// Talep numarası (adresten veya formdan).
$id = gelen_sayi("id");
// Müşterinin numarası.
$musteri_id = (int) $_SESSION["kullanici_id"];
// Talep: kendisinin ve teklif bekleyen olmalı.
$talep = tek_satir("SELECT * FROM talepler WHERE id = $id AND musteri_id = $musteri_id AND durum = 'beklemede'");

// Talep bulunduysa kutuların ilk değerleri veritabanından gelir.
if ($talep) {
    // Kategori.
    $secili_kategori = (int) $talep["kategori_id"];
    // Cihaz türü.
    $secili_cihaz = $talep["cihaz_turu"];
    // Seçili hizmet. Boşsa (NULL) 0 olur.
    $secili_hizmet = (int) $talep["hizmet_id"];
    // Marka.
    $marka = $talep["marka"];
    // Model.
    $model = $talep["model"];
    // Arıza.
    $ariza = $talep["ariza"];
    // İl.
    $secili_il = $talep["sehir"];
    // İlçe.
    $secili_ilce = $talep["ilce"];
}

// HARİTA: Talep düzenleme (UPDATE)
// Form gönderildiyse ve talep varsa:
if (form_geldi_mi() && $talep) {
    // Formdaki kategori.
    $secili_kategori = gelen_sayi("kategori_id");
    // Cihaz türü.
    $secili_cihaz = formdan_al("cihaz_turu");
    // Formdaki hizmet. 0: hizmet seçilmedi.
    $secili_hizmet = gelen_sayi("hizmet_id");
    // Marka.
    $marka = formdan_al("marka");
    // Model.
    $model = formdan_al("model");
    // Arıza.
    $ariza = formdan_al("ariza");
    // Diğer marka ve sık arıza, kayıtlı metne çevrilir.
    $marka = markayi_duzelt($marka);
    // Arıza.
    $ariza = arizayi_duzelt($ariza);
    // İl.
    $secili_il = formdan_al("sehir");
    // İlçe.
    $secili_ilce = formdan_al("ilce");

    // Cihaz türü bu kategoride yoksa:
    if (!cihaz_turu_dogru_mu($secili_kategori, $secili_cihaz)) {
        // Hata.
        $hata = "Kategori ve cihaz türü seçin.";
    // Marka veya arıza boşsa:
    } else if ($marka == "" || $ariza == "") {
        // Hata.
        $hata = "Marka ve arıza boş bırakılamaz.";
    // İl-ilçe yanlışsa:
    } else if (!il_ilce_dogru_mu($secili_il, $secili_ilce)) {
        // Hata.
        $hata = "İl ve ilçe seçin.";
    // Hizmet seçildiyse ama bu kategoriye ait değilse:
    } else if ($secili_hizmet > 0 && !hizmet_kategoride_mi($secili_hizmet, $secili_kategori)) {
        // Hata.
        $hata = "Seçtiğiniz hizmet bu kategoriye ait değil. Hizmeti yeniden seçin.";
    // Hizmet seçildiyse ama seçilen cihaz türüne uygun değilse (örnek: telefonda bilgisayar formatı):
    } else if ($secili_hizmet > 0 && !hizmet_cihaza_uygun_mu($secili_hizmet, $secili_kategori, $secili_cihaz)) {
        // Hata.
        $hata = "Seçtiğiniz hizmet bu cihaz türü için değil. Hizmeti yeniden seçin.";
    } else {
        // Hizmet seçilmediyse veritabanına NULL (boş) yazılır.
        $hizmet_id = null;
        // Seçildiyse:
        if ($secili_hizmet > 0) {
            // Numarası yazılır.
            $hizmet_id = $secili_hizmet;
        }
        // HARİTA: Talep fotoğrafını değiştirme
        // Eski fotoğraf. Yeni dosya seçilmezse bu kalır.
        $resim = $talep["resim"];
        // Yeni dosya. Seçilmediyse "", hatalıysa false, başarılıysa dosya adı.
        $yeni_resim = resim_yukle("cihaz_resmi", "talep");
        // Dosya hatalıysa talebi kaydetmeyiz.
        if ($yeni_resim === false) {
            // Hata.
            $hata = "Fotoğraf yüklenemedi. jpg, png, webp veya gif olmalı, en fazla 3 MB.";
        } else {
            // Kaldır kutusu işaretliyse ve yeni dosya yoksa fotoğrafı sileriz.
            if (isset($_POST["fotografi_sil"]) && $yeni_resim == "") {
                // Boş yazı: fotoğraf yok.
                $resim = "";
            }
            // Yeni dosya seçildiyse onu kullanırız. Kaldır kutusu işaretli olsa bile yeni dosya kalır.
            if ($yeni_resim != "") {
                // Yeni dosya adı.
                $resim = $yeni_resim;
            }
            // Eski dosya değiştiyse ve bizim klasördeki dosyaysa sileriz. İnternet adresi silinmez.
            if ($talep["resim"] != "" && $talep["resim"] != $resim && substr($talep["resim"], 0, 4) != "http") {
                // basename: dosya adındaki klasör işaretini atar.
                $dosya = __DIR__ . "/../yuklemeler/" . basename($talep["resim"]);
                // Dosya duruyorsa:
                if (is_file($dosya)) {
                    // Eski fotoğrafı sileriz.
                    unlink($dosya);
                }
            }
            // Talebi güncelleriz. musteri_id ve durum koşulu tekrar kontrol eder.
            guncelle("talepler", array("kategori_id" => $secili_kategori, "hizmet_id" => $hizmet_id, "cihaz_turu" => $secili_cihaz, "marka" => $marka, "model" => $model, "ariza" => $ariza, "resim" => $resim, "sehir" => $secili_il, "ilce" => $secili_ilce), "id = $id AND musteri_id = $musteri_id AND durum = 'beklemede'");
            // Kategori veya konum değiştiyse eski teklifler geçersizdir (o tamirci artık bu işi görmeyebilir).
            if ($secili_kategori != $talep["kategori_id"] || $secili_il != $talep["sehir"] || $secili_ilce != $talep["ilce"]) {
                // Eski teklifleri sileriz.
                sil("teklifler", "talep_id = $id");
            }
            // Düzenlemeyi kayda yazarız.
            log_yaz("Talep düzenlendi", "Talep numarası " . $id);
            // Detay sayfasına döneriz.
            yonlendir("talep-detay.php?id=" . $id);
        }
    }
}

// Üst menü.
include "../ortak/baslik.php";
?>

<!-- Form bölümü. -->
<section class="request-section">
    <!-- Kapsayıcı. -->
    <div class="container request-container">
        <!-- Geniş kart. -->
        <div class="request-card">
            <!-- Başlık. -->
            <h2>Talebi Düzenle</h2>
            <!-- Açıklama. -->
            <p class="request-subtitle">Tamirci seçilene kadar talep bilgilerini değiştirebilirsiniz. Kategori veya il/ilçe değişirse gelen teklifler silinir.</p>
            <!-- Hata kutusu. -->
            <?php include "../ortak/mesajlar.php"; ?>
            <!-- Talep varsa form. -->
            <?php if ($talep) { ?>
                <!-- Düzenleme formu. enctype: fotoğraf gidebilsin. Yoksa dosya kutusu boş gelir. -->
                <form method="post" action="talep-duzenle.php" enctype="multipart/form-data">
                    <!-- Gizli güvenlik kodu (CSRF koruması). Formun bizim sitemizden geldiğini gösterir. -->
                    <?php echo guvenlik_alani(); ?>
                    <!-- Talep numarası gizli gider. -->
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <!-- Kategori ve cihaz (ortak parça). -->
                    <?php include "../ortak/cihaz-secimi.php"; ?>
                    <!-- Hizmet kartları: seçilen cihaz türünün grubu görünür. -->
                    <?php include "../ortak/hizmet-secimi.php"; ?>
                    <!-- Marka listesi, diğer kutusu, model ve sık arıza. -->
                    <?php $marka_formu_ciz = true; include "../ortak/marka-ariza.php"; ?>
                    <!-- Ek açıklama. Sık arıza seçilmezse bu kutu zorunlu sayılır, sunucu ikisine de bakar. -->
                    <div class="form-group">
                        <!-- Kutunun adı. -->
                        <label for="txtAriza">Ek açıklama</label>
                        <!-- Arıza kutusu. required yok: sadece sık arıza da yeter. -->
                        <textarea id="txtAriza" name="ariza" rows="4" placeholder="Ne zaman başladı, düştü mü, ıslandı mı?"><?php echo temiz_yaz($ariza); ?></textarea>
                    </div>
                    <!-- Fotoğraf. Boş bırakılırsa eski fotoğraf durur. -->
                    <div class="form-group">
                        <!-- Kutunun adı. -->
                        <label for="fileCihazResmi">Arıza fotoğrafı</label>
                        <!-- Şu anki fotoğraf varsa gösteririz. -->
                        <?php if ($talep["resim"] != "") { ?>
                            <!-- Önizleme. -->
                            <img class="resim-onizleme" src="<?php echo temiz_yaz(resim_adresi($talep["resim"])); ?>" alt="Şu anki fotoğraf">
                            <!-- Kaldır kutusu. İşaretlenirse ve yeni dosya seçilmezse fotoğraf silinir. -->
                            <label><input type="checkbox" name="fotografi_sil" value="1"> Mevcut fotoğrafı kaldır</label>
                        <?php } ?>
                        <!-- Yeni dosya. Sadece resim. -->
                        <input id="fileCihazResmi" name="cihaz_resmi" type="file" accept="image/*">
                        <!-- Kısa açıklama. -->
                        <p class="form-help">Yeni dosya seçmezseniz eski fotoğraf kalır. jpg, png, webp veya gif, en fazla 3 MB.</p>
                    </div>
                    <!-- İl ve ilçe (ortak parça). -->
                    <?php include "../ortak/konum-secimi.php"; ?>
                    <!-- Kaydet düğmesi. -->
                    <button class="btn btn-primary btn-block" type="submit">Değişiklikleri Kaydet</button>
                </form>
            <!-- Talep yoksa bilgi. -->
            <?php } else { ?>
                <!-- Bilgi. -->
                <p class="bos-liste">Bu talep düzenlenemez. Ya size ait değil ya da tamirci seçildi. <a href="taleplerim.php">Taleplerime dön</a>.</p>
            <?php } ?>
        </div>
    </div>
</section>

<?php
// Sayfa altı.
include "../ortak/altlik.php";
?>

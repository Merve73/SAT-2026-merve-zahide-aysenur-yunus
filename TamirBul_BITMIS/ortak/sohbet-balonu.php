<?php
/*
DOSYA: ortak/sohbet-balonu.php
KİM: Kişi 3
NE YAPAR: Sağ altta açılan sohbet balonu.
Müşteri, tamirci ve yönetici panellerinde sağ altta durur.
Sohbet yine talep + tamirci çiftidir. Teklif reddedildiyse balonda da açılmaz.
İki işi vardır:
1) sohbet_balonu_kaydet()  gönderilen kısa mesajı yazar. ortak/hazirla.php çağırır.
2) $sohbet_balonu_ciz true ise kutuyu çizer. ortak/altlik.php çağırır.
*/

// Dosya her sayfada iki kez okunur: önce kayıt, sonra kutu.
// Fonksiyon ikinci kez tanımlanırsa sayfa çöker. Bu yüzden bir kez kurarız.
if (!function_exists("sohbet_izni_var")) {

// HARİTA: Sohbet izni (balon)
// Bu kişi bu talepte bu tamirciyle yazışabilir mi?
// Müşteri talebin sahibi olmalı. Tamirci kendi numarasıyla yazışmalı. Teklif reddedilmemiş olmalı.
function sohbet_izni_var($talep_id, $tamirci_id) {
    // Giriş yoksa yok.
    if (!giris_yapildi_mi()) {
        // İzin yok.
        return false;
    }
    // Rol.
    $rol = $_SESSION["rol"];
    // Benim numaram.
    $ben = (int) $_SESSION["kullanici_id"];
    // Müşteri ve tamirci dışında kimse yazışamaz.
    if ($rol != "musteri" && $rol != "tamirci") {
        // İzin yok.
        return false;
    }
    // Tamirciyse karşı numara kendisi olmak zorunda.
    if ($rol == "tamirci") {
        // Kendi numarası.
        $tamirci_id = $ben;
    }
    // Talep duruyor mu?
    $talep = tek_satir("SELECT musteri_id FROM talepler WHERE id = " . (int) $talep_id);
    // Talep yoksa:
    if (!$talep) {
        // İzin yok.
        return false;
    }
    // Müşteri başkasının talebine yazamaz.
    if ($rol == "musteri" && (int) $talep["musteri_id"] != $ben) {
        // İzin yok.
        return false;
    }
    // Reddedilmemiş teklif var mı? Yoksa sohbet açılmaz.
    $teklif = sayi_getir("SELECT COUNT(*) FROM teklifler WHERE talep_id = " . (int) $talep_id . " AND tamirci_id = " . (int) $tamirci_id . " AND durum <> 'red'");
    // Teklif yoksa izin yok.
    return $teklif > 0;
}

// HARİTA: Sohbet balonundan mesaj gönderme
// Form islem=balon_gonder ise kaydeder ve aynı sayfaya döner. Değilse çıkar.
function sohbet_balonu_kaydet() {
    // Bu form değilse dokunmayız.
    if (!form_geldi_mi() || formdan_al("islem") != "balon_gonder") {
        // Çık.
        return;
    }
    // Talep numarası.
    $talep_id = gelen_sayi("balon_talep");
    // Tamirci numarası. Tamirciyse aşağıda kendisi yapılır.
    $tamirci_id = gelen_sayi("balon_tamirci");
    // Tamirci adres numarasını değiştiremesin.
    if (isset($_SESSION["rol"]) && $_SESSION["rol"] == "tamirci") {
        // Kendi numarası.
        $tamirci_id = (int) $_SESSION["kullanici_id"];
    }
    // Yazı.
    $mesaj = formdan_al("balon_mesaj");
    // İzin yoksa:
    if (!sohbet_izni_var($talep_id, $tamirci_id)) {
        // Balonda gösterilecek hata. Sayfanın kendi hata kutusuyla karışmasın.
        $_SESSION["balon_hata"] = "Bu sohbete yazamazsınız.";
    } else if ($mesaj == "") {
        // Boş mesaj.
        $_SESSION["balon_hata"] = "Boş mesaj gönderilemez.";
    } else {
        // Mesajı yazarız. Aynı tablo, tam sohbet sayfasıyla ortak.
        kaydet("sohbet_mesajlari", array("talep_id" => $talep_id, "tamirci_id" => $tamirci_id, "gonderen_id" => (int) $_SESSION["kullanici_id"], "mesaj" => $mesaj, "tarih" => simdi()));
        // Kısa kayıt. Mesajın kendisi yazılmaz.
        log_yaz("Sohbet mesajı", "Talep " . $talep_id);
    }
    // Aynı sayfaya döneriz. Balon açık kalsın. SCRIPT_NAME: şu anki dosya.
    yonlendir($_SERVER["SCRIPT_NAME"] . "?balon_talep=" . (int) $talep_id . "&balon_tamirci=" . (int) $tamirci_id);
}

// HARİTA: Sohbet mesaj durumu (düzenlendi / silindi)
// durum sütunu yoksa ekler. Boş: normal. duzenlendi: yazı değişti. silindi: sohbette gizlenir, yönetici kaydında durur.
function sohbet_durum_sutunu() {
    // Sütun var mı?
    $var = tek_satir("SHOW COLUMNS FROM sohbet_mesajlari LIKE 'durum'");
    // Yoksa ekleriz.
    if (!$var) {
        // Varsayılan boş. Eski mesajlar normal kalır.
        sorgula("ALTER TABLE sohbet_mesajlari ADD durum VARCHAR(20) NOT NULL DEFAULT ''");
    }
}

}

// Sütun her istekte kontrol edilir. Varsa bir şey yapmaz.
if (function_exists("sohbet_durum_sutunu")) {
    // Eksikse ekler.
    sohbet_durum_sutunu();
}

// Çizim istenmediyse dosya burada biter. hazirla.php sadece fonksiyon için çağırır.
if (!isset($sohbet_balonu_ciz) || $sohbet_balonu_ciz != true) {
    // HTML basma.
    return;
}

// Giriş yoksa balon yok.
if (!giris_yapildi_mi()) {
    // Ziyaretçi görmez.
    return;
}
// Rol.
$balon_rol = $_SESSION["rol"];
// Müşteri, tamirci ve yönetici. Ziyaretçi yukarıda çıktı.
if ($balon_rol != "musteri" && $balon_rol != "tamirci" && $balon_rol != "admin") {
    // Başka rol yoksa balon basmayız.
    return;
}
// Benim numaram.
$balon_ben = (int) $_SESSION["kullanici_id"];
// Hata varsa bir kez gösterip sileriz.
$balon_hata = "";
// Oturumda hata kaldıysa:
if (isset($_SESSION["balon_hata"])) {
    // Yazıyı alırız.
    $balon_hata = $_SESSION["balon_hata"];
    // Bir kez görünsün.
    unset($_SESSION["balon_hata"]);
}
// Açık sohbet. Adres ?balon_talep=1&balon_tamirci=4
$balon_talep = gelen_sayi("balon_talep");
// Tamirci numarası.
$balon_tamirci = gelen_sayi("balon_tamirci");
// Tamirci kendi sohbetinden çıkamasın.
if ($balon_rol == "tamirci") {
    // Kendi numarası.
    $balon_tamirci = $balon_ben;
}
// Bu sayfanın adresi. Liste linki balonu kapatıp sorguyu siler.
$balon_sayfa = $_SERVER["SCRIPT_NAME"];
// Seçili sohbetin adresi.
$balon_adres = $balon_sayfa . "?balon_talep=" . (int) $balon_talep . "&balon_tamirci=" . (int) $balon_tamirci;
// Sohbet listesi.
$balon_liste = array();
// Müşteri kendi taleplerindeki teklifleri görür. En fazla 12. Bütün tabloyu çekmeyiz.
if ($balon_rol == "musteri") {
    // İşletme adı karşı taraf.
    $balon_liste = satirlar("SELECT talepler.id AS talep_id, teklifler.tamirci_id, talepler.takip_kodu, talepler.marka, talepler.model, kullanicilar.isletme_adi, kullanicilar.ad, kullanicilar.soyad FROM teklifler INNER JOIN talepler ON talepler.id = teklifler.talep_id INNER JOIN kullanicilar ON kullanicilar.id = teklifler.tamirci_id WHERE talepler.musteri_id = $balon_ben AND teklifler.durum <> 'red' ORDER BY teklifler.id DESC LIMIT 12");
} else if ($balon_rol == "tamirci") {
    // Tamirci kendi teklif verdiği talepleri görür. Karşı taraf müşteridir.
    $balon_liste = satirlar("SELECT talepler.id AS talep_id, teklifler.tamirci_id, talepler.takip_kodu, talepler.marka, talepler.model, kullanicilar.ad, kullanicilar.soyad FROM teklifler INNER JOIN talepler ON talepler.id = teklifler.talep_id INNER JOIN kullanicilar ON kullanicilar.id = talepler.musteri_id WHERE teklifler.tamirci_id = $balon_ben AND teklifler.durum <> 'red' ORDER BY teklifler.id DESC LIMIT 12");
} else {
    // Yönetici son 12 özel mesajı görür. Sayfanın tamamı admin/ozel-mesajlar.php içindedir.
    $balon_liste = satirlar("SELECT son_mesaj.talep_id, son_mesaj.tamirci_id, son_mesaj.mesaj, talepler.takip_kodu, talepler.marka, talepler.model, musteri.ad AS musteri_ad, musteri.soyad AS musteri_soyad, tamirci.isletme_adi FROM sohbet_mesajlari son_mesaj INNER JOIN (SELECT talep_id, tamirci_id, MAX(id) AS son_id FROM sohbet_mesajlari GROUP BY talep_id, tamirci_id ORDER BY son_id DESC LIMIT 12) grup ON grup.son_id = son_mesaj.id INNER JOIN talepler ON talepler.id = son_mesaj.talep_id INNER JOIN kullanicilar musteri ON musteri.id = talepler.musteri_id INNER JOIN kullanicilar tamirci ON tamirci.id = son_mesaj.tamirci_id ORDER BY son_mesaj.id DESC");
}
// Açık sohbetin mesajları.
$balon_mesajlar = array();
// Karşı tarafın adı.
$balon_karsi = "";
// Müşteri ve tamirci ancak izni varsa okur. Yönetici kayıt için okur, yazamaz.
$balon_acik = $balon_talep > 0 && ($balon_rol == "admin" || sohbet_izni_var($balon_talep, $balon_tamirci));
// İzin varsa mesajları okuruz. Son 20 satır. Ekrana bütün geçmişi basmayız.
if ($balon_acik) {
    // Son 20 mesaj, yeniden eskiye. Sonra ters çevirip eskiden yeniye dizeriz.
    $balon_mesajlar = satirlar("SELECT sohbet_mesajlari.gonderen_id, sohbet_mesajlari.mesaj, sohbet_mesajlari.tarih, sohbet_mesajlari.durum, kullanicilar.ad, talepler.musteri_id FROM sohbet_mesajlari INNER JOIN kullanicilar ON kullanicilar.id = sohbet_mesajlari.gonderen_id INNER JOIN talepler ON talepler.id = sohbet_mesajlari.talep_id WHERE sohbet_mesajlari.talep_id = $balon_talep AND sohbet_mesajlari.tamirci_id = $balon_tamirci ORDER BY sohbet_mesajlari.id DESC LIMIT 20");
    // array_reverse: diziyi ters çevirir. Ekranda eski mesaj üstte kalsın.
    $balon_mesajlar = array_reverse($balon_mesajlar);
    // Listedeki addan karşı tarafı buluruz.
    foreach ($balon_liste as $satir) {
        // Bu satır açık sohbet mi?
        if ((int) $satir["talep_id"] == $balon_talep && (int) $satir["tamirci_id"] == $balon_tamirci) {
            // Müşteri işletme adını, tamirci kısa adı görür.
            if ($balon_rol == "musteri") {
                // İşletme.
                $balon_karsi = $satir["isletme_adi"];
            } else if ($balon_rol == "admin") {
                // Müşteri / tamirci. Yönetici ikisini de görsün.
                $balon_karsi = kisa_ad($satir["musteri_ad"], $satir["musteri_soyad"]) . " / " . $satir["isletme_adi"];
            } else {
                // Ayşe Y. gibi kısa ad.
                $balon_karsi = kisa_ad($satir["ad"], $satir["soyad"]);
            }
        }
    }
    // Liste son 12 sohbet olduğu için açık sohbet listede olmayabilir. Adı boşsa ayrıca okuruz.
    if ($balon_rol == "admin" && $balon_karsi == "") {
        // Müşteri ve işletme.
        $baslik = tek_satir("SELECT musteri.ad, musteri.soyad, tamirci.isletme_adi FROM talepler INNER JOIN kullanicilar musteri ON musteri.id = talepler.musteri_id INNER JOIN kullanicilar tamirci ON tamirci.id = $balon_tamirci WHERE talepler.id = $balon_talep");
        // Bulunduysa başlık.
        if ($baslik) {
            // Ayşe Y. / Güven Teknik.
            $balon_karsi = kisa_ad($baslik["ad"], $baslik["soyad"]) . " / " . $baslik["isletme_adi"];
        }
    }
} else {
    // İzinsiz numara geldiyse sohbeti açmayız.
    $balon_talep = 0;
}
?>
<!-- HARİTA: Sağ alt sohbet balonu (kutu) -->
<!-- Sabit düğme. js/site.js 12. bölüm acik sınıfını ekler, kutu görünür. -->
<div id="sohbet-balonu" class="sohbet-balonu<?php if ($balon_talep > 0) { echo " acik"; } ?>">
    <!-- Yuvarlak düğme. -->
    <button type="button" id="sohbet-balonu-dugme" class="sohbet-balonu-dugme" aria-label="Sohbeti aç">
        <!-- Mesaj ikonu. -->
        <?php echo ikon("mesaj"); ?>
        <!-- Sohbet sayısı. 0 ise yazmayız. -->
        <?php if (count($balon_liste) > 0) { ?><span><?php echo count($balon_liste); ?></span><?php } ?>
    </button>
    <!-- Açılan kutu. -->
    <div class="sohbet-balonu-kutu">
        <!-- Üst şerit. -->
        <div class="sohbet-balonu-ust">
            <!-- Başlık. -->
            <strong><?php if ($balon_talep > 0) { echo temiz_yaz($balon_karsi); } else { echo "Mesajlar"; } ?></strong>
            <!-- Listeye dön veya kapat. -->
            <?php if ($balon_talep > 0) { ?>
                <!-- Liste. Adres sorgusuz, balon kapanır. -->
                <a href="<?php echo temiz_yaz($balon_sayfa); ?>">Liste</a>
            <?php } else { ?>
                <!-- Kapat. JS sınıfı siler. -->
                <button type="button" id="sohbet-balonu-kapat">Kapat</button>
            <?php } ?>
        </div>
        <!-- Hata. -->
        <?php if ($balon_hata != "") { ?>
            <!-- Kısa hata. -->
            <p class="sohbet-balonu-hata"><?php echo temiz_yaz($balon_hata); ?></p>
        <?php } ?>
        <!-- Bir sohbet seçiliyse mesajlar. -->
        <?php if ($balon_talep > 0) { ?>
            <!-- Mesajlar. JS en alta kaydırır. -->
            <div id="balon-mesajlari" class="sohbet-balonu-mesajlar">
                <!-- Her mesaj. -->
                <?php foreach ($balon_mesajlar as $satir) { ?>
                    <!-- Yönetici kendisi yazmaz. Müşteri solda, tamirci sağda. Diğerleri kendi yazısını sağda görür. -->
                    <?php
                    $balon_sinif = "";
                    // Yöneticiyse tarafı numaradan anlarız.
                    if ($balon_rol == "admin") {
                        // Gönderen müşteri numarasıyla aynıysa müşteri.
                        if ((int) $satir["gonderen_id"] == (int) $satir["musteri_id"]) {
                            // Sol.
                            $balon_sinif = "musteri";
                        } else {
                            // Sağ.
                            $balon_sinif = "tamirci";
                        }
                    } else if ((int) $satir["gonderen_id"] == $balon_ben) {
                        // Kendi mesajım.
                        $balon_sinif = "benim";
                    }
                    ?>
                    <!-- Balon. -->
                    <p class="<?php echo $balon_sinif; ?>">
                        <!-- Kim ve saat. -->
                        <small><?php echo temiz_yaz($satir["ad"]); ?><?php if ($balon_rol == "admin") { if ($balon_sinif == "musteri") { echo " · Müşteri"; } else { echo " · Tamirci"; } } ?> · <?php echo date("H:i", strtotime($satir["tarih"])); ?></small>
                        <!-- Yazı. -->
                        <?php if ($satir["durum"] == "silindi") { echo "Bu mesaj silindi"; } else { echo temiz_yaz($satir["mesaj"]); } ?>
                    </p>
                <?php } ?>
                <!-- Mesaj yoksa. -->
                <?php if (count($balon_mesajlar) == 0) { ?>
                    <!-- Bilgi. -->
                    <p class="sohbet-balonu-bos">Henüz mesaj yok. İlk yazıyı siz yazın.</p>
                <?php } ?>
            </div>
            <!-- Yönetici sadece okur. Yazma kutusu müşteri ve tamircidedir. -->
            <?php if ($balon_rol != "admin") { ?>
            <!-- Gönder. action bu sayfa + açık sohbet. -->
            <form method="post" action="<?php echo temiz_yaz($balon_adres); ?>" class="sohbet-balonu-form">
                <!-- Güvenlik kodu. -->
                <?php echo guvenlik_alani(); ?>
                <!-- İş. hazirla.php buna bakıp kaydeder. -->
                <input type="hidden" name="islem" value="balon_gonder">
                <!-- Talep. -->
                <input type="hidden" name="balon_talep" value="<?php echo (int) $balon_talep; ?>">
                <!-- Tamirci. -->
                <input type="hidden" name="balon_tamirci" value="<?php echo (int) $balon_tamirci; ?>">
                <!-- Yazı. -->
                <input type="text" name="balon_mesaj" maxlength="1000" placeholder="Mesaj yazın..." required>
                <!-- Gönder. -->
                <button class="btn btn-primary btn-sm" type="submit">Gönder</button>
            </form>
            <!-- Düzelt ve sil tam sayfada. -->
            <a class="sohbet-balonu-tam" href="<?php echo $kok; ?>sohbet.php?talep=<?php echo (int) $balon_talep; ?>&tamirci=<?php echo (int) $balon_tamirci; ?>">Sohbeti tam sayfada aç</a>
            <?php } else { ?>
            <!-- Yönetici kayıt sayfasına gider. Yazamaz. -->
            <a class="sohbet-balonu-tam" href="<?php echo $kok; ?>admin/ozel-mesajlar.php">Tüm kayıtlar, sayfa sayfa</a>
            <?php } ?>
        <?php } else { ?>
            <!-- Sohbet listesi. -->
            <div class="sohbet-balonu-liste">
                <!-- Her teklif bir satır. -->
                <?php foreach ($balon_liste as $satir) { ?>
                    <!-- Tıklanınca aynı sayfada o sohbet açılır. -->
                    <a href="<?php echo temiz_yaz($balon_sayfa . "?balon_talep=" . (int) $satir["talep_id"] . "&balon_tamirci=" . (int) $satir["tamirci_id"]); ?>">
                        <!-- Karşı taraf. -->
                        <strong><?php if ($balon_rol == "musteri") { echo temiz_yaz($satir["isletme_adi"]); } else if ($balon_rol == "admin") { echo temiz_yaz(kisa_ad($satir["musteri_ad"], $satir["musteri_soyad"]) . " / " . $satir["isletme_adi"]); } else { echo temiz_yaz(kisa_ad($satir["ad"], $satir["soyad"])); } ?></strong>
                        <!-- Talep. -->
                        <small><?php echo temiz_yaz($satir["takip_kodu"] . " · " . $satir["marka"] . " " . $satir["model"]); ?><?php if ($balon_rol == "admin" && isset($satir["mesaj"])) { echo " — " . temiz_yaz(mb_substr($satir["mesaj"], 0, 42, "UTF-8")); } ?></small>
                    </a>
                <?php } ?>
                <!-- Hiç sohbet yoksa. -->
                <?php if (count($balon_liste) == 0) { ?>
                    <!-- Bilgi. -->
                    <p class="sohbet-balonu-bos"><?php if ($balon_rol == "admin") { echo "Kayıtlı özel mesaj yok."; } else { echo "Henüz sohbet yok. Teklif gelince burada görünür."; } ?></p>
                <?php } ?>
                <!-- Yönetici balonda son 12 mesajı görür. Tam liste sayfalıdır. -->
                <?php if ($balon_rol == "admin") { ?>
                    <a class="sohbet-balonu-tam" href="<?php echo $kok; ?>admin/ozel-mesajlar.php">Tüm kayıtlar, sayfa sayfa</a>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>

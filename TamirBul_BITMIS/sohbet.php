<?php
/*
SAYFA: Sohbet
DOSYA: sohbet.php
KİM: Kişi 3

BU SAYFADA BUNLAR OLACAK:
- Bir talep için müşteri ile bir tamirci arasındaki mesajlar. Adres: sohbet.php?talep=1&tamirci=4
- Benim mesajım sağda mavi, karşı tarafınki solda gri
- Kendi mesajını düzeltme ve silme. Karşı tarafın mesajına dokunulmaz.
- Altta mesaj yazma kutusu. Yeni mesajı görmek için Yenile düğmesi.
KİM GİREBİLİR:
- Talebin sahibi müşteri, o talebe teklif veren (veya seçilen) tamirciyle
- O tamirci, kendi sohbetine
*/

// Sekme başlığı.
$sayfa_basligi = "Mesajlar";

// Veritabanı, oturum ve yardımcı fonksiyonlar.
include "ortak/hazirla.php";

// Giriş yoksa giriş sayfasına gideriz.
if (!giris_yapildi_mi()) {
    // Giriş sayfası.
    yonlendir("giris.php");
}

// Giriş yapan kişinin numarası.
$benim_id = (int) $_SESSION["kullanici_id"];
// Giriş yapan kişinin rolü.
$benim_rol = $_SESSION["rol"];
// Adres çubuğundaki talep numarası.
$talep_id = gelen_sayi("talep");
// Adres çubuğundaki tamirci numarası.
$tamirci_id = gelen_sayi("tamirci");
// Tamirci ise sohbetin tamirci tarafı her zaman kendisidir. Adres değiştirilse bile.
if ($benim_rol == "tamirci") {
    // Kendi numarası.
    $tamirci_id = $benim_id;
}

// Talebi okuruz.
$talep = tek_satir("SELECT * FROM talepler WHERE id = $talep_id");

// HARİTA: Sohbet izin kontrolü
// İzin var mı? Başlangıçta yok.
$izin_var = false;
// Talep bulunduysa:
if ($talep) {
    // Bu tamircinin bu talepte reddedilmemiş teklifi var mı? Müşteri başkasını seçtiyse sohbet kapanır.
    $teklif_var = sayi_getir("SELECT COUNT(*) FROM teklifler WHERE talep_id = $talep_id AND tamirci_id = $tamirci_id AND durum <> 'red'") > 0;
    // Müşteri ise talep onun olmalı.
    $sahibi_mi = $benim_rol == "musteri" && $talep["musteri_id"] == $benim_id;
    // Tamirci ise (numarası yukarıda kendisi yapıldı).
    $tamirci_mi = $benim_rol == "tamirci";
    // Taraflardan biriyse ve tamircinin teklifi varsa izin var.
    $izin_var = ($sahibi_mi || $tamirci_mi) && $teklif_var;
}

// Formun işi: boşsa yeni mesaj, "duzenle" ise düzeltme, "sil" ise silme.
$islem = formdan_al("islem");
// Düzeltilecek veya silinecek mesajın numarası.
$mesaj_id = gelen_sayi("mesaj_id");
// Adres çubuğunda ?duzenle=5 varsa o mesajın kutusu açık gelir.
$duzenlenen_id = gelen_sayi("duzenle");
// Sohbet adresi. Yönlendirmede aynı adresi kullanırız.
$sohbet_adresi = "sohbet.php?talep=$talep_id&tamirci=$tamirci_id";

// HARİTA: Sohbet mesajını silme
// Sil düğmesine basıldıysa ve izin varsa:
if (form_geldi_mi() && $izin_var && $islem == "sil") {
    // Mesaj benim mi, bu sohbette mi? Başkasının mesajı silinmez.
    $benim_mesajim = tek_satir("SELECT id FROM sohbet_mesajlari WHERE id = $mesaj_id AND gonderen_id = $benim_id AND talep_id = $talep_id AND tamirci_id = $tamirci_id");
    // Benim değilse:
    if (!$benim_mesajim) {
        // Hata.
        $hata = "Sadece kendi mesajınızı silebilirsiniz.";
    } else if ($mesaj_id < 1) {
        // Numara yoksa hiçbir satıra dokunmayız.
        $hata = "Silinecek mesaj bulunamadı.";
    } else {
        // Sadece bu numaralı satırın yazısı silinir. Diğer mesajlar durur.
        guncelle("sohbet_mesajlari", array("durum" => "silindi"), "id = $mesaj_id AND gonderen_id = $benim_id AND talep_id = $talep_id AND tamirci_id = $tamirci_id");
        // Kısa kayıt. Mesajın kendisi yazılmaz.
        log_yaz("Mesaj silindi", "Talep " . $talep_id);
        // Aynı sayfaya döneriz.
        yonlendir($sohbet_adresi);
    }
}

// HARİTA: Sohbet mesajını düzeltme
// Düzelt kaydedildiyse ve izin varsa:
if (form_geldi_mi() && $izin_var && $islem == "duzenle") {
    // Yeni yazı.
    $mesaj = formdan_al("mesaj");
    // Mesaj benim mi?
    $benim_mesajim = tek_satir("SELECT id FROM sohbet_mesajlari WHERE id = $mesaj_id AND gonderen_id = $benim_id AND talep_id = $talep_id AND tamirci_id = $tamirci_id");
    // Benim değilse:
    if (!$benim_mesajim) {
        // Hata.
        $hata = "Sadece kendi mesajınızı düzeltebilirsiniz.";
    } else if ($mesaj == "") {
        // Boş kaydedilmez. Düzeltme kutusu açık kalsın.
        $hata = "Boş mesaj kaydedilemez.";
        // Hangi mesajın kutusu açık.
        $duzenlenen_id = $mesaj_id;
    } else {
        // Yazıyı güncelleriz. Koşul yine sadece benim mesajım.
        guncelle("sohbet_mesajlari", array("mesaj" => $mesaj, "durum" => "duzenlendi"), "id = $mesaj_id AND gonderen_id = $benim_id AND talep_id = $talep_id AND tamirci_id = $tamirci_id AND durum <> 'silindi'");
        // Kısa kayıt.
        log_yaz("Mesaj düzeltildi", "Talep " . $talep_id);
        // Aynı sayfaya döneriz. F5 ikinci kez kaydetmesin.
        yonlendir($sohbet_adresi);
    }
}

// HARİTA: Sohbet mesaj gönderme
// Yeni mesaj gönderildiyse (düzeltme ve silme formu değil) ve izin varsa:
if (form_geldi_mi() && $izin_var && $islem == "") {
    // Yazılan mesaj.
    $mesaj = formdan_al("mesaj");
    // Mesaj boşsa:
    if ($mesaj == "") {
        // Hata.
        $hata = "Boş mesaj gönderilemez.";
    } else {
        // Mesajı kaydederiz.
        kaydet("sohbet_mesajlari", array("talep_id" => $talep_id, "tamirci_id" => $tamirci_id, "gonderen_id" => $benim_id, "mesaj" => $mesaj, "tarih" => simdi()));
        // Mesajı kayda yazarız (mesajın kendisi değil, sadece hangi talepte yazıldığı).
        log_yaz("Sohbet mesajı", "Talep " . $talep_id);
        // Aynı sayfaya döneriz. Böylece F5'e basınca mesaj ikinci kez gitmez.
        yonlendir($sohbet_adresi);
    }
}

// Karşı tarafın adı. Müşteri tamircinin işletmesini, tamirci müşterinin kısa adını görür.
$karsi_taraf = "";
// Mesajlar listesi.
$mesajlar = array();
// İzin varsa bilgileri okuruz.
if ($izin_var) {
    // Müşteri ise:
    if ($benim_rol == "musteri") {
        // Tamircinin bilgisi.
        $kisi = tek_satir("SELECT ad, soyad, isletme_adi FROM kullanicilar WHERE id = $tamirci_id");
        // İşletme (ad soyad).
        $karsi_taraf = $kisi["isletme_adi"] . " (" . $kisi["ad"] . " " . $kisi["soyad"] . ")";
    } else {
        // Müşterinin bilgisi.
        $kisi = tek_satir("SELECT ad, soyad FROM kullanicilar WHERE id = " . (int) $talep["musteri_id"]);
        // Kısa ad. Örnek: Ayşe Y.
        $karsi_taraf = kisa_ad($kisi["ad"], $kisi["soyad"]);
    }
    // HARİTA: Sohbet mesajlarını listeleme
    // Mesajlar, yazanın adıyla birlikte, eskiden yeniye.
    $mesajlar = satirlar("SELECT sohbet_mesajlari.*, kullanicilar.ad, kullanicilar.soyad FROM sohbet_mesajlari INNER JOIN kullanicilar ON kullanicilar.id = sohbet_mesajlari.gonderen_id WHERE talep_id = $talep_id AND tamirci_id = $tamirci_id ORDER BY sohbet_mesajlari.id");
}
// Düzenlenen mesajın yazısı. Alt kutuya gelir, balonun içine form açmayız.
$duzenlenen_yazi = "";
// Adres ?duzenle= ise o mesajı ararız.
if ($duzenlenen_id > 0) {
    // Her mesaj.
    foreach ($mesajlar as $satir) {
        // Benim, silinmemiş ve numarası tutuyorsa.
        if ((int) $satir["id"] == $duzenlenen_id && (int) $satir["gonderen_id"] == $benim_id && $satir["durum"] != "silindi") {
            // Kutuya bu yazı gelir.
            $duzenlenen_yazi = $satir["mesaj"];
        }
    }
    // Bulunamadıysa düzenleme kapansın.
    if ($duzenlenen_yazi == "") {
        // Numara sıfır.
        $duzenlenen_id = 0;
    }
}
// Baş harf. Karşı tarafın adının ilk harfi, yuvarlağın içinde.
$bas_harf = "";
// Ad varsa.
if ($karsi_taraf != "") {
    // İlk harf.
    $bas_harf = mb_strtoupper(mb_substr($karsi_taraf, 0, 1, "UTF-8"), "UTF-8");
}

// Geri dön linki: müşteri talep detayına, tamirci paneline.
$geri_linki = "musteri/talep-detay.php?id=" . $talep_id;
// Tamirci ise:
if ($benim_rol == "tamirci") {
    // Tamirci paneli.
    $geri_linki = "tamirci/panel.php";
}

// Üst menü.
include "ortak/baslik.php";
?>

<!-- Sayfa bölümü. -->
<section class="dashboard-section">
    <!-- Kapsayıcı. -->
    <div class="container">
        <!-- İzin varsa sohbet. -->
        <?php if ($izin_var) { ?>
            <!-- Hata kutusu. -->
            <?php include "ortak/mesajlar.php"; ?>
            <!-- HARİTA: Sohbet ekranı (WhatsApp düzeni) -->
            <!-- Üstte kişi, ortada balonlar, altta yazma kutusu. Kendi mesajın sağda. -->
            <div class="wa-ekran">
                <!-- Üst şerit. -->
                <div class="wa-ust">
                    <!-- Geri. -->
                    <a class="wa-geri" href="<?php echo $geri_linki; ?>" aria-label="Geri"><?php echo ikon("geri"); ?></a>
                    <!-- Yuvarlak harf. -->
                    <span class="wa-harf"><?php echo temiz_yaz($bas_harf); ?></span>
                    <!-- Ad ve cihaz. -->
                    <div>
                        <!-- Karşı taraf. -->
                        <strong><?php echo temiz_yaz($karsi_taraf); ?></strong>
                        <!-- Talep. -->
                        <small><?php echo temiz_yaz($talep["marka"] . " " . $talep["model"] . " · " . $talep["takip_kodu"]); ?></small>
                    </div>
                    <!-- Yeni mesaj için yenile. -->
                    <a class="wa-geri" href="<?php echo $sohbet_adresi; ?>" aria-label="Yenile"><?php echo ikon("simsek"); ?></a>
                </div>
                <!-- Mesajlar. js/site.js en alta kaydırır. -->
                <div id="sohbet-mesajlari" class="wa-mesajlar">
                    <!-- Az mesaj varsa balonlar altta dursun. Çok mesajda bu boşluk kaybolur, üsttekiler kaydırılarak görünür. -->
                    <div class="wa-bosluk"></div>
                    <!-- Gün ayrımı için önceki gün. -->
                    <?php $onceki_gun = ""; ?>
                    <!-- Her mesaj. -->
                    <?php foreach ($mesajlar as $mesaj) { ?>
                        <!-- Bu mesajın günü. -->
                        <?php $gun = tarih_yaz($mesaj["tarih"]); ?>
                        <!-- Gün değiştiyse ortaya etiket. -->
                        <?php if ($gun != $onceki_gun) { ?>
                            <!-- Gün. -->
                            <p class="wa-gun"><?php echo temiz_yaz($gun); ?></p>
                            <!-- Sonraki karşılaştırma. -->
                            <?php $onceki_gun = $gun; ?>
                        <?php } ?>
                        <!-- Satır. Benim mesajım sağda. -->
                        <div class="wa-satir<?php if ($mesaj["gonderen_id"] == $benim_id) { echo " benim"; } ?>">
                            <!-- Balon. -->
                            <div class="wa-balon<?php if ($mesaj["durum"] == "silindi") { echo " silindi"; } ?>">
                                <!-- Silindiyse metin durmaz. -->
                                <?php if ($mesaj["durum"] == "silindi") { ?>
                                    <!-- WhatsApp'taki gibi kısa yazı. -->
                                    <p>Bu mesaj silindi</p>
                                <?php } else { ?>
                                    <!-- Yazı. Satır sonu durur. -->
                                    <p><?php echo nl2br(temiz_yaz($mesaj["mesaj"])); ?></p>
                                <?php } ?>
                                <!-- Saat ve düzenlendi. -->
                                <span class="wa-saat">
                                    <!-- Düzenlendiyse küçük not. -->
                                    <?php if ($mesaj["durum"] == "duzenlendi") { echo "düzenlendi · "; } ?>
                                    <!-- Saat. -->
                                    <?php echo date("H:i", strtotime($mesaj["tarih"])); ?>
                                    <!-- Sadece kendi mesajım. Karşı tarafınkinde bu yazılar yok. -->
                                    <?php if ($mesaj["gonderen_id"] == $benim_id && $mesaj["durum"] != "silindi") { ?>
                                        <!-- Düzelt: alttaki kutuya bu yazıyı getirir. -->
                                        <a href="<?php echo $sohbet_adresi; ?>&duzenle=<?php echo (int) $mesaj["id"]; ?>">Düzenle</a>
                                        <!-- Sil. Sadece bu satırın yazısı gider, diğer mesajlar durur. -->
                                        <form method="post" action="<?php echo $sohbet_adresi; ?>" data-onay="Bu mesaj silinsin mi?" data-onay-dugme="Sil">
                                            <!-- Güvenlik. -->
                                            <?php echo guvenlik_alani(); ?>
                                            <!-- İş. -->
                                            <input type="hidden" name="islem" value="sil">
                                            <!-- Sadece bu mesajın numarası. 0 ise sunucu hiç silmez. -->
                                            <input type="hidden" name="mesaj_id" value="<?php echo (int) $mesaj["id"]; ?>">
                                            <!-- Yazı gibi düğme. -->
                                            <button type="submit">Sil</button>
                                        </form>
                                    <?php } ?>
                                </span>
                            </div>
                        </div>
                    <?php } ?>
                    <!-- Hiç mesaj yoksa. -->
                    <?php if (count($mesajlar) == 0) { ?>
                        <!-- Bilgi. -->
                        <p class="wa-gun">Henüz mesaj yok. İlk yazıyı siz yazın.</p>
                    <?php } ?>
                </div>
                <!-- Yazma veya düzenleme. -->
                <form class="wa-form" method="post" action="<?php echo $sohbet_adresi; ?>">
                    <!-- Güvenlik. -->
                    <?php echo guvenlik_alani(); ?>
                    <!-- Düzenlemedeysek iş ve numara gider. -->
                    <?php if ($duzenlenen_id > 0) { ?>
                        <!-- İş. -->
                        <input type="hidden" name="islem" value="duzenle">
                        <!-- Hangi mesaj. -->
                        <input type="hidden" name="mesaj_id" value="<?php echo (int) $duzenlenen_id; ?>">
                    <?php } ?>
                    <!-- Düzenleme şeridi. -->
                    <?php if ($duzenlenen_id > 0) { ?>
                        <!-- Şerit. -->
                        <div class="wa-duzenle">
                            <!-- Yazı. -->
                            <span>Mesajı düzenliyorsunuz</span>
                            <!-- Vazgeç. -->
                            <a href="<?php echo $sohbet_adresi; ?>">Vazgeç</a>
                        </div>
                    <?php } ?>
                    <!-- Kutu ve gönder. -->
                    <div class="wa-yaz">
                        <!-- Yazı. Düzenlemede eski metin durur. -->
                        <input type="text" name="mesaj" maxlength="1000" placeholder="Mesaj yazın" autocomplete="off" required value="<?php echo temiz_yaz($duzenlenen_yazi); ?>">
                        <!-- Gönder. -->
                        <button type="submit" aria-label="Gönder"><?php echo ikon("ok"); ?></button>
                    </div>
                </form>
            </div>
        <!-- İzin yoksa uyarı. -->
        <?php } else { ?>
            <!-- Uyarı yazısı. -->
            <p class="bos-liste">Bu sohbeti açma izniniz yok. Sohbet, talep sahibi ile o talebe teklif veren tamirci arasında açılır.</p>
        <?php } ?>
    </div>
</section>

<?php
// Sayfa altı.
include "ortak/altlik.php";
?>

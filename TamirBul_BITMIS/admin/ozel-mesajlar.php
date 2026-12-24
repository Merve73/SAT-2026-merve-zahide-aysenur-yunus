<?php
/*
SAYFA: Özel mesaj kayıtları
DOSYA: admin/ozel-mesajlar.php
KİM: Kişi 4

BU SAYFADA BUNLAR OLACAK:
- Müşteri ile tamirci yazışması kart olarak, kim yazdı belli
- Arama: mesaj, takip kodu, ad veya işletme
- Bir sohbeti tek başına süzme
- Sayfalama: 15 kayıt. Bütün tablo belleğe alınmaz
- Yönetici okur, buradan mesaj yazamaz
*/

// Sekme başlığı.
$sayfa_basligi = "Özel mesajlar";

// Veritabanı, oturum ve yardımcı fonksiyonlar.
include "../ortak/hazirla.php";
// Sadece yönetici.
sadece_rol("admin");

// HARİTA: Özel mesaj kayıtları (arama ve sayfalama)
// Bir sayfada kaç kart. Hepsini tek seferde çekmeyiz.
$sayfa_basi = 15;
// Adresteki sayfa. Yoksa 0 gelir, aşağıda 1 yapılır.
$sayfa = gelen_sayi("sayfa");
// 0 veya eksi ise ilk sayfa.
if ($sayfa < 1) {
    // İlk sayfa.
    $sayfa = 1;
}
// Arama kutusu. Boşsa hepsi.
$ara = "";
// Adreste ara= varsa ve yazıysa.
if (isset($_GET["ara"]) && is_string($_GET["ara"])) {
    // Baş ve son boşluğu sileriz.
    $ara = trim($_GET["ara"]);
}
// İstenen sohbet. İkisi birden doluysa sadece o çift listelenir.
$filtre_talep = gelen_sayi("talep");
// Tamirci numarası.
$filtre_tamirci = gelen_sayi("tamirci");
// Koşul. 1=1 her zaman doğru, arkasına AND eklemek kolay.
$kosul = "1=1";
// Arama varsa mesaj, kod, ad ve işletmede ararız.
if ($ara != "") {
    // temizle tırnağı kaçırır. % ve _ arama işaretidir, düz harf olsun diye kaçırırız.
    $kelime = str_replace(array("%", "_"), array("\\%", "\\_"), temizle($ara));
    // Dört alanda geçenler.
    $kosul = $kosul . " AND (sohbet_mesajlari.mesaj LIKE '%$kelime%' OR talepler.takip_kodu LIKE '%$kelime%' OR musteri.ad LIKE '%$kelime%' OR musteri.soyad LIKE '%$kelime%' OR tamirci.isletme_adi LIKE '%$kelime%')";
}
// Tek sohbet seçildiyse.
if ($filtre_talep > 0 && $filtre_tamirci > 0) {
    // Sadece bu talep ve bu tamirci.
    $kosul = $kosul . " AND sohbet_mesajlari.talep_id = $filtre_talep AND sohbet_mesajlari.tamirci_id = $filtre_tamirci";
}
// Ortak bağlar. Sayım ve liste aynı koşulları kullanır.
$bag = "FROM sohbet_mesajlari INNER JOIN talepler ON talepler.id = sohbet_mesajlari.talep_id INNER JOIN kullanicilar musteri ON musteri.id = talepler.musteri_id INNER JOIN kullanicilar tamirci ON tamirci.id = sohbet_mesajlari.tamirci_id INNER JOIN kullanicilar yazan ON yazan.id = sohbet_mesajlari.gonderen_id";
// Kaç kayıt tutuyor. Satırların kendisi gelmez.
$toplam = sayi_getir("SELECT COUNT(*) $bag WHERE $kosul");
// Sayfa sayısı. 16 kayıt ve 15'lik sayfa = 2.
$sayfa_sayisi = (int) ceil($toplam / $sayfa_basi);
// Kayıt yoksa bile 1 sayfa. İçerik boş kalır.
if ($sayfa_sayisi < 1) {
    // En az bir.
    $sayfa_sayisi = 1;
}
// Adres çok büyük sayfa isterse son sayfaya ineriz.
if ($sayfa > $sayfa_sayisi) {
    // Son sayfa.
    $sayfa = $sayfa_sayisi;
}
// Kaç satır atlanır. Sayfa 1'de 0, sayfa 2'de 15.
$atla = ($sayfa - 1) * $sayfa_basi;
// Sadece bu dilim. LIMIT atla, adet.
$kayitlar = satirlar("SELECT sohbet_mesajlari.id, sohbet_mesajlari.talep_id, sohbet_mesajlari.tamirci_id, sohbet_mesajlari.gonderen_id, sohbet_mesajlari.mesaj, sohbet_mesajlari.durum, sohbet_mesajlari.tarih, talepler.takip_kodu, talepler.musteri_id, talepler.marka, talepler.model, musteri.ad AS musteri_ad, musteri.soyad AS musteri_soyad, tamirci.isletme_adi, yazan.ad AS yazan_ad $bag WHERE $kosul ORDER BY sohbet_mesajlari.id DESC LIMIT $atla, $sayfa_basi");
// Linklerde arama ve sohbet süzgeci kalsın.
$ek = "";
// Arama yazıldıysa.
if ($ara != "") {
    // urlencode adres çubuğuna uygun yazar.
    $ek = $ek . "&ara=" . urlencode($ara);
}
// Sohbet süzgeci varsa.
if ($filtre_talep > 0 && $filtre_tamirci > 0) {
    // İki numara.
    $ek = $ek . "&talep=" . $filtre_talep . "&tamirci=" . $filtre_tamirci;
}

// Üst menü.
include "../ortak/baslik.php";
?>

<!-- Sayfa bölümü. -->
<section class="sayfa">
    <!-- Kapsayıcı. -->
    <div class="kapsayici">
        <!-- Başlık. -->
        <h1><?php echo ikon("mesaj"); ?> Özel mesajlar</h1>
        <!-- Açıklama. -->
        <p class="giris-metni">Müşteri ile tamirci yazışması. Müşterinin kartı sola, tamircinin kartı sağa yaslanır. Bu sayfada <?php echo (int) $toplam; ?> kayıt var. Bir sayfada <?php echo (int) $sayfa_basi; ?> kart gelir.</p>
        <!-- Arama. GET: kelime adres çubuğunda kalır, sayfa yenilense de durur. -->
        <form class="kayit-arama" method="get" action="ozel-mesajlar.php">
            <!-- Sohbet süzgeci aramada da kalsın. -->
            <?php if ($filtre_talep > 0 && $filtre_tamirci > 0) { ?>
                <!-- Talep. -->
                <input type="hidden" name="talep" value="<?php echo (int) $filtre_talep; ?>">
                <!-- Tamirci. -->
                <input type="hidden" name="tamirci" value="<?php echo (int) $filtre_tamirci; ?>">
            <?php } ?>
            <!-- Kutu. -->
            <input type="text" name="ara" maxlength="80" placeholder="Mesaj, takip kodu, ad veya işletme" value="<?php echo temiz_yaz($ara); ?>">
            <!-- Ara. -->
            <button class="btn btn-sm btn-primary" type="submit">Ara</button>
            <!-- Süzgeci sil. -->
            <a class="btn btn-sm btn-outline" href="ozel-mesajlar.php">Temizle</a>
        </form>
        <!-- Tek sohbet açıksa bilgi. -->
        <?php if ($filtre_talep > 0 && $filtre_tamirci > 0) { ?>
            <!-- Yazı. -->
            <p class="giris-metni">Tek sohbet gösteriliyor. <a href="ozel-mesajlar.php<?php if ($ara != "") { echo "?ara=" . urlencode($ara); } ?>">Tüm yazışmalara dön</a></p>
        <?php } ?>
        <!-- Kartlar. -->
        <div class="ozel-liste">
            <!-- Her mesaj bir kart. -->
            <?php foreach ($kayitlar as $kayit) { ?>
                <!-- Müşteri mi yazdı? Numaralar eşitse müşteridir. -->
                <?php $musteri_yazdi = ((int) $kayit["gonderen_id"] == (int) $kayit["musteri_id"]); ?>
                <!-- Kart. Sınıf rengi belirler. -->
                <article class="ozel-kart<?php if ($musteri_yazdi) { echo " ozel-musteri"; } else { echo " ozel-tamirci"; } ?>">
                    <!-- Üst: kim, kod, saat. -->
                    <div class="ozel-kart-ust">
                        <!-- Rozet. -->
                        <span class="badge<?php if ($musteri_yazdi) { echo " badge-warning"; } else { echo " badge-info"; } ?>"><?php if ($musteri_yazdi) { echo "Müşteri"; } else { echo "Tamirci"; } ?></span>
                        <!-- Silinmiş mesaj da listede kalır. Yanında belirtilir. -->
                        <?php if ($kayit["durum"] == "silindi") { ?><span class="badge badge-danger">Silindi</span><?php } ?>
                        <!-- Yazan ve kod. -->
                        <strong><?php echo temiz_yaz($kayit["yazan_ad"]); ?> · <?php echo temiz_yaz($kayit["takip_kodu"]); ?></strong>
                        <!-- Saat. -->
                        <span><?php echo tarih_yaz($kayit["tarih"]); ?> <?php echo date("H:i", strtotime($kayit["tarih"])); ?></span>
                    </div>
                    <!-- Mesaj. Etiket çalışmasın. -->
                    <p class="ozel-metin"><?php if ($kayit["mesaj"] == "") { echo "Metin kayıtta yok."; } else { echo nl2br(temiz_yaz($kayit["mesaj"])); } ?><?php if ($kayit["durum"] == "duzenlendi") { echo " <small>(düzenlendi)</small>"; } ?></p>
                    <!-- Alt: iki taraf ve bu sohbet linki. -->
                    <div class="ozel-kart-alt">
                        <!-- Kimler ve cihaz. -->
                        <span><?php echo temiz_yaz(kisa_ad($kayit["musteri_ad"], $kayit["musteri_soyad"])); ?> · <?php echo temiz_yaz($kayit["isletme_adi"]); ?> · <?php echo temiz_yaz($kayit["marka"] . " " . $kayit["model"]); ?></span>
                        <!-- Sadece bu çifti aç. Arama da kalsın. -->
                        <a href="ozel-mesajlar.php?talep=<?php echo (int) $kayit["talep_id"]; ?>&tamirci=<?php echo (int) $kayit["tamirci_id"]; ?><?php if ($ara != "") { echo "&ara=" . urlencode($ara); } ?>">Bu sohbet</a>
                    </div>
                </article>
            <?php } ?>
            <!-- Hiç kart yoksa. -->
            <?php if (count($kayitlar) == 0) { ?>
                <!-- Bilgi. -->
                <p class="bos-liste">Bu aramada özel mesaj yok.</p>
            <?php } ?>
        </div>
        <!-- Sayfa gezintisi. -->
        <div class="ozel-sayfa">
            <!-- Önceki. İlk sayfada düğme soluk, tıklanmaz. -->
            <?php if ($sayfa > 1) { ?>
                <a class="btn btn-sm btn-outline" href="ozel-mesajlar.php?sayfa=<?php echo $sayfa - 1; ?><?php echo temiz_yaz($ek); ?>">Önceki</a>
            <?php } else { ?>
                <span class="btn btn-sm btn-outline ozel-kapali">Önceki</span>
            <?php } ?>
            <!-- Yer. -->
            <span>Sayfa <?php echo (int) $sayfa; ?> / <?php echo (int) $sayfa_sayisi; ?></span>
            <!-- Sonraki. -->
            <?php if ($sayfa < $sayfa_sayisi) { ?>
                <a class="btn btn-sm btn-outline" href="ozel-mesajlar.php?sayfa=<?php echo $sayfa + 1; ?><?php echo temiz_yaz($ek); ?>">Sonraki</a>
            <?php } else { ?>
                <span class="btn btn-sm btn-outline ozel-kapali">Sonraki</span>
            <?php } ?>
        </div>
    </div>
</section>

<?php
// Sayfa altı. Balon da burada gelir.
include "../ortak/altlik.php";
?>

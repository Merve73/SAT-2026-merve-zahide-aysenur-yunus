<?php
/*
SAYFA: İşlem kayıtları (log)
DOSYA: admin/kayitlar.php
KİM: Kişi 4

BU SAYFADA BUNLAR OLACAK:
- Sitede yapılan işlerin listesi: tarih, kim, rol, işlem, ayrıntı, IP. En yeni en üstte.
- Arama kutusu (kişi, işlem veya ayrıntıda arar) ve rol seçimi
- Güvenlikle ilgili kayıtlar (hatalı giriş, kilitlenme, reddedilen form) kırmızı satır
- Eski kayıtları silme düğmesi. Tabloda en fazla 100 kayıt durur, burada en yeni 50 görünür.
Kayıtları ortak/islem-kaydi.php içindeki log_yaz fonksiyonu yazar. Ayrıntı en fazla 80 harftir.
*/

// Sekme başlığı.
$sayfa_basligi = "İşlem kayıtları";

// Veritabanı, oturum ve yardımcı fonksiyonlar.
include "../ortak/hazirla.php";
// Sadece yönetici.
sadece_rol("admin");
// Tablo eski veritabanında yoksa oluştururuz.
log_tablosunu_hazirla();

// HARİTA: Eski kayıtları silme
// Sil düğmesine basıldıysa:
if (formdan_al("islem") == "eski_sil") {
    // En yeni 20 kaydın altındaki numarayı buluruz. OFFSET 20: 21. kayıt.
    $sinir_id = sayi_getir("SELECT id FROM islem_kayitlari ORDER BY id DESC LIMIT 1 OFFSET 20");
    // 20'den fazla kayıt varsa eskileri sileriz.
    if ($sinir_id > 0) {
        // Eski kayıtlar.
        sil("islem_kayitlari", "id <= " . (int) $sinir_id);
    }
    // Silme işinin kendisini de kısa bir kayda yazarız.
    log_yaz("Kayıtlar kısaltıldı", "Son 20");
    // Başarı yazısı.
    $tamam = "Eski kayıtlar silindi. Son kayıtlar kaldı.";
}

// HARİTA: İşlem kayıtlarını listeleme (arama ve süzme)
// Aranan kelime. Adres çubuğunda ?ara= varsa.
$ara = "";
// Varsa ve yazıysa (is_string: liste gönderilirse sayfa çökmesin):
if (isset($_GET["ara"]) && is_string($_GET["ara"])) {
    // Baş ve sondaki boşlukları sileriz.
    $ara = trim($_GET["ara"]);
}
// Seçilen rol. Boşsa hepsi.
$secili_rol = "";
// Adres çubuğunda ?rol= varsa ve yazıysa:
if (isset($_GET["rol"]) && is_string($_GET["rol"])) {
    // Rolü alırız.
    $secili_rol = $_GET["rol"];
}
// Seçilebilecek roller. "ziyaretci" giriş yapmamış kişidir (tabloda boş rol).
$roller = array("" => "Hepsi", "admin" => "Yönetici", "musteri" => "Müşteri", "tamirci" => "Tamirci", "ziyaretci" => "Ziyaretçi");
// Listede olmayan rol gelirse yok sayarız.
if (!isset($roller[$secili_rol])) {
    // Hepsi.
    $secili_rol = "";
}

// Sorgunun koşulu. 1 = 1 her zaman doğrudur, arkasına AND ile koşul eklemeyi kolaylaştırır.
$kosul = "1 = 1";
// Arama yazıldıysa:
if ($ara != "") {
    // LIKE '%kelime%': içinde kelime geçen. temizle: tırnak sorguyu bozamasın.
    $kelime = temizle($ara);
    // Kişi, işlem veya ayrıntıda geçenler.
    $kosul = $kosul . " AND (kisi LIKE '%$kelime%' OR islem LIKE '%$kelime%' OR ayrinti LIKE '%$kelime%')";
}
// Ziyaretçi seçildiyse rolü boş olanlar:
if ($secili_rol == "ziyaretci") {
    // Boş rol.
    $kosul = $kosul . " AND rol = ''";
} else if ($secili_rol != "") {
    // Seçilen rol. Listeden geldiği için güvenli.
    $kosul = $kosul . " AND rol = '$secili_rol'";
}
// Son 50 kayıt, en yeni üstte. Tablo zaten en fazla 100 satır tutar.
$kayitlar = satirlar("SELECT * FROM islem_kayitlari WHERE $kosul ORDER BY id DESC LIMIT 50");
// Bütün kayıt sayısı.
$toplam = sayi_getir("SELECT COUNT(*) FROM islem_kayitlari");
// Son 24 saatteki hatalı giriş sayısı. Çoksa biri şifre deniyor olabilir.
$hatali_giris = sayi_getir("SELECT COUNT(*) FROM islem_kayitlari WHERE islem = 'Hatalı giriş' AND tarih > DATE_SUB(NOW(), INTERVAL 1 DAY)");
// Güvenlikle ilgili işlemler. Bu satırlar kırmızı görünür.
$guvenlik_islemleri = array("Hatalı giriş", "Giriş kilitlendi", "Form reddedildi");

// Üst menü.
include "../ortak/baslik.php";
?>

<!-- Sayfa bölümü. -->
<section class="sayfa">
    <!-- Kapsayıcı. -->
    <div class="kapsayici">
        <!-- Başlık. -->
        <h1><?php echo ikon("belge"); ?> İşlem kayıtları</h1>
        <!-- Açıklama. -->
        <p class="giris-metni">Sitede kim, ne zaman, ne yaptı. Kayıtlar kısa tutulur: ayrıntı en fazla 80 harf, tabloda en fazla 100 satır. Burada en yeni 50 tanesi görünür. Şu an <?php echo $toplam; ?> kayıt var. Şifre ve mesaj metni kayda yazılmaz.</p>
        <!-- Hata ve başarı kutuları. -->
        <?php include "../ortak/mesajlar.php"; ?>
        <!-- Son 24 saatte hatalı giriş varsa uyarı. -->
        <?php if ($hatali_giris > 0) { ?>
            <!-- Uyarı. -->
            <p class="uyari kayit-uyarisi"><?php echo ikon("kilit"); ?> Son 24 saatte <?php echo $hatali_giris; ?> hatalı giriş denemesi var.</p>
        <?php } ?>
        <!-- Arama formu. GET: arama adres çubuğuna yazılır, sayfa yenilense de kalır. -->
        <form class="kayit-arama" method="get" action="kayitlar.php">
            <!-- Arama kutusu. -->
            <input type="text" name="ara" maxlength="100" placeholder="Kişi, işlem veya ayrıntı ara (örnek: giriş)" value="<?php echo temiz_yaz($ara); ?>">
            <!-- Rol seçimi. -->
            <select name="rol">
                <!-- Her rol bir seçenek. -->
                <?php foreach ($roller as $kod => $ad) { ?>
                    <!-- Seçenek. Seçili rol selected gelir. -->
                    <option value="<?php echo $kod; ?>" <?php if ($secili_rol == $kod) { echo "selected"; } ?>><?php echo $ad; ?></option>
                <?php } ?>
            </select>
            <!-- Ara düğmesi. -->
            <button class="btn btn-sm btn-primary" type="submit">Ara</button>
            <!-- Aramayı temizle. -->
            <a class="btn btn-sm btn-outline" href="kayitlar.php">Temizle</a>
        </form>
        <!-- Tablo kutusu. -->
        <div class="tablo-kutu">
            <!-- Tablo. -->
            <table>
                <!-- Başlık satırı. -->
                <tr><th>Tarih</th><th>Kim</th><th>İşlem</th><th>Ayrıntı</th><th>IP</th></tr>
                <!-- Her kayıt bir satır. -->
                <?php foreach ($kayitlar as $kayit) { ?>
                    <!-- Güvenlik kaydıysa satır kırmızı. in_array: işlem listede var mı? -->
                    <tr <?php if (in_array($kayit["islem"], $guvenlik_islemleri)) { echo 'class="guvenlik-satiri"'; } ?>>
                        <!-- Tarih ve saat. -->
                        <td><?php echo tarih_yaz($kayit["tarih"]) . " " . date("H:i:s", strtotime($kayit["tarih"])); ?></td>
                        <!-- Kişi ve rolü. -->
                        <td><?php echo temiz_yaz($kayit["kisi"]); ?><br><small><?php echo temiz_yaz($kayit["rol"]); ?></small></td>
                        <!-- İşlem. -->
                        <td><strong><?php echo temiz_yaz($kayit["islem"]); ?></strong></td>
                        <!-- Ayrıntı. -->
                        <td><?php echo temiz_yaz($kayit["ayrinti"]); ?></td>
                        <!-- IP adresi. -->
                        <td><small><?php echo temiz_yaz($kayit["ip"]); ?></small></td>
                    </tr>
                <?php } ?>
                <!-- Kayıt yoksa bilgi satırı. -->
                <?php if (count($kayitlar) == 0) { ?>
                    <!-- colspan="5": hücre 5 sütun genişliğinde. -->
                    <tr><td colspan="5">Kayıt bulunamadı.</td></tr>
                <?php } ?>
            </table>
        </div>
        <!-- Eski kayıtları silme formu. data-onay: önce "Emin misiniz?" penceresi açılır. -->
        <form method="post" action="kayitlar.php" data-onay="Eski işlem kayıtları silinsin mi? Son 20 kayıt kalır." data-onay-dugme="Evet, sil">
            <!-- Gizli güvenlik kodu (CSRF koruması). Formun bizim sitemizden geldiğini gösterir. -->
            <?php echo guvenlik_alani(); ?>
            <!-- Yapılacak iş. -->
            <input type="hidden" name="islem" value="eski_sil">
            <!-- Düğme. -->
            <button class="btn btn-sm btn-danger" type="submit">Eski kayıtları sil (son 20 kalsın)</button>
        </form>
    </div>
</section>

<?php
// Sayfa altı.
include "../ortak/altlik.php";
?>

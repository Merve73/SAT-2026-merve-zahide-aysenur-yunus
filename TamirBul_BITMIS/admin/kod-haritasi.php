<?php
/*
SAYFA: Kod Bulma
DOSYA: admin/kod-haritasi.php
KİM: Kişi 4

BU SAYFA NE İSE YARAR:
Hoca "şu düğmenin kodu nerede?" diye sorunca buradan bakılır.
İki şeyi arar:
1) Konu: kodda HARİTA etiketi olan yorum satırları. Örnek: "Sohbet mesajını silme"
2) Kod satırı: kutuya yazdığınız kelimenin geçtiği satır. Örnek: "Talebi Sil"
Boş aramada sadece konular listelenir. Bütün kod ekrana basılmaz, sayfa hafif kalır.
Kelime yazınca en fazla 40 kod satırı gösterilir.

YENİ KONU NASIL EKLENİR:
İlgili satırın üstüne yorum yazılır. Önce HARİTA kelimesi, sonra iki nokta, sonra konu adı.
PHP ve JS'de iki eğik çizgi ile, CSS'te yıldızlı yorumla, HTML'de ünlemli yorumla yazılır.
*/

// Sekme başlığı.
$sayfa_basligi = "Kod Bulma";

// Veritabanı, oturum ve yardımcı fonksiyonlar.
include "../ortak/hazirla.php";
// Sadece yönetici.
sadece_rol("admin");

// HARİTA: Kod bulma (dosya ve satır arama)
// Aranan kelime. Boşsa sadece konular listelenir.
$ara = "";
// Adres çubuğunda ?ara= varsa ve yazıysa:
if (isset($_GET["ara"]) && is_string($_GET["ara"])) {
    // Baş ve sondaki boşluğu sileriz.
    $ara = trim($_GET["ara"]);
}
// Klasör süzgeci. Boşsa bütün klasörler.
$secili_klasor = "";
// Adres çubuğunda ?klasor= varsa:
if (isset($_GET["klasor"]) && is_string($_GET["klasor"])) {
    // Gelen klasör adı.
    $secili_klasor = $_GET["klasor"];
}
// İzin verilen klasörler. "" proje ana klasörü. Listede olmayan ad yok sayılır.
$klasor_adlari = array("" => "Bütün klasörler", "ortak/" => "ortak", "musteri/" => "musteri", "tamirci/" => "tamirci", "admin/" => "admin", "css/" => "css", "js/" => "js", "veritabani/" => "veritabani");
// Listede yoksa:
if (!isset($klasor_adlari[$secili_klasor])) {
    // Hepsi.
    $secili_klasor = "";
}
// "sifre" yazan da "Şifre" bulsun diye Türkçe harfleri sadeleştiririz.
$turkce = array("ş", "Ş", "ı", "İ", "ğ", "Ğ", "ü", "Ü", "ö", "Ö", "ç", "Ç");
// Karşılıkları.
$sade = array("s", "s", "i", "i", "g", "g", "u", "u", "o", "o", "c", "c");
// Aranan kelimenin sade hali.
$ara_sade = str_replace($turkce, $sade, $ara);

// Aranacak işaret. İki parçadan birleştiriyoruz ki bu satır listede ikinci kez "konu" olmasın.
$isaret = "HARİTA" . ":";
// Taranacak klasörler.
$klasorler = array("", "ortak/", "musteri/", "tamirci/", "admin/", "css/", "js/", "veritabani/");
// Bir klasör seçildiyse sadece o kalsın.
if ($secili_klasor != "") {
    // Tek klasör.
    $klasorler = array($secili_klasor);
}
// Taranacak uzantılar.
$uzantilar = array("php", "css", "js", "sql");
// Bulunan satırlar.
$bulunanlar = array();
// Kod satırı en fazla 40 tane. Sayfa şişmesin.
$kod_sayisi = 0;
// 40'ı aştıysa ekranda uyarı göstermek için.
$kod_kesildi = false;

// Her klasör için:
foreach ($klasorler as $klasor) {
    // Her uzantı için:
    foreach ($uzantilar as $uzanti) {
        // glob: klasördeki dosya listesi. Örnek: ../musteri/*.php
        $dosyalar = glob(__DIR__ . "/../" . $klasor . "*." . $uzanti);
        // glob boş dönerse dizi olmayabilir.
        if (!$dosyalar) {
            // Sonraki uzantı.
            continue;
        }
        // Her dosya için:
        foreach ($dosyalar as $dosya_yolu) {
            // Dosyayı satır satır okuruz. Ekrana dosyanın tamamını basmayız.
            $satirlar = file($dosya_yolu);
            // Okunamadıysa:
            if (!$satirlar) {
                // Sonraki dosya.
                continue;
            }
            // Dosyanın proje içindeki adı. Örnek: musteri/taleplerim.php
            $dosya_adi = $klasor . basename($dosya_yolu);
            // Her satır için. $sira 0'dan başlar.
            foreach ($satirlar as $sira => $satir) {
                // Satır numarası 1'den başlasın.
                $satir_no = $sira + 1;
                // Konu satırı mı?
                $konu_mu = (strpos($satir, $isaret) !== false);
                // Satırın sade hali. Aramada Türkçe harf takılmasın.
                $satir_sade = str_replace($turkce, $sade, $satir);
                // Kelime bu satırda var mı? Arama boşsa kod satırı aranmaz.
                $kelime_var = ($ara_sade != "" && stripos($satir_sade, $ara_sade) !== false);
                // Konu satırıysa ve arama boşsa ya da kelime konu satırındaysa listeye girer.
                if ($konu_mu && ($ara_sade == "" || $kelime_var)) {
                    // İşaretten sonraki yazı konu adıdır.
                    $konu = substr($satir, strpos($satir, $isaret) + strlen($isaret));
                    // Yorum kapatma işaretlerini sileriz.
                    $konu = str_replace(array("*/", "-->"), "", $konu);
                    // Boşlukları sileriz.
                    $konu = trim($konu);
                    // Listeye konu olarak ekleriz.
                    $bulunanlar[] = array("tur" => "Konu", "konu" => $konu, "dosya" => $dosya_adi, "satir" => $satir_no, "kod" => trim($satir));
                }
                // Konu değilse ve kelime geçiyorsa kod satırı olarak ekleriz. En fazla 40.
                if (!$konu_mu && $kelime_var) {
                    // Sınır dolmadıysa:
                    if ($kod_sayisi < 40) {
                        // Satırın kısa hali. En fazla 160 harf.
                        $kod = trim($satir);
                        // Uzunsa keseriz.
                        if (mb_strlen($kod, "UTF-8") > 160) {
                            // İlk 160 harf.
                            $kod = mb_substr($kod, 0, 160, "UTF-8") . " ...";
                        }
                        // Listeye ekleriz.
                        $bulunanlar[] = array("tur" => "Kod", "konu" => "Bu satırda kelime geçiyor", "dosya" => $dosya_adi, "satir" => $satir_no, "kod" => $kod);
                        // Sayarız.
                        $kod_sayisi = $kod_sayisi + 1;
                    } else {
                        // Daha fazla kod satırı var ama göstermiyoruz.
                        $kod_kesildi = true;
                    }
                }
            }
        }
    }
}

// Üst menü.
include "../ortak/baslik.php";
?>

<!-- Sayfa bölümü. -->
<section class="sayfa">
    <!-- Kapsayıcı. -->
    <div class="kapsayici">
        <!-- Başlık. -->
        <h1><?php echo ikon("ara"); ?> Kod Bulma</h1>
        <!-- Hoca sorunca nasıl bakılacağı. Üç adım, ezber için kısa. -->
        <p class="giris-metni">Bir düğmenin, sayfanın veya işin kodu hangi dosyanın hangi satırında? Kutuya ekranda gördüğünüz yazıyı veya konuyu yazın. Örnek: <strong>Talebi Sil</strong>, <strong>sohbet</strong>, <strong>hizmet</strong>, <strong>şifre</strong>. Boş arama sadece konu listesini açar, bütün kodu yüklemez.</p>
        <!-- Nasıl açılır. -->
        <ol class="giris-metni">
            <!-- 1. -->
            <li>Aşağıdaki tabloda dosya adını ve satır numarasını bulun.</li>
            <!-- 2. -->
            <li>VS Code'da <strong>Ctrl+P</strong> yazıp dosya adını açın. Örnek: sohbet.php</li>
            <!-- 3. -->
            <li><strong>Ctrl+G</strong> ile satır numarasına gidin. Satırın yazısı tablonun son sütununda durur.</li>
        </ol>
        <!-- Arama formu. GET: kelime adres çubuğunda kalır, sayfa yenilense de durur. -->
        <form class="form-kutu" method="get" action="kod-haritasi.php">
            <!-- Kelime. -->
            <label for="ara">Ne arıyorsunuz?</label>
            <!-- Kutu. -->
            <input id="ara" name="ara" type="text" value="<?php echo temiz_yaz($ara); ?>" placeholder="Örnek: mesaj sil, talep, ekran değişimi">
            <!-- Klasör. -->
            <label for="klasor">Klasör (isteğe bağlı, aramayı daraltır)</label>
            <!-- Klasör seçimi. -->
            <select id="klasor" name="klasor">
                <!-- Her klasör bir seçenek. -->
                <?php foreach ($klasor_adlari as $yol => $ad) { ?>
                    <!-- Seçili klasör selected gelir. -->
                    <option value="<?php echo temiz_yaz($yol); ?>" <?php if ($secili_klasor == $yol) { echo "selected"; } ?>><?php echo temiz_yaz($ad); ?></option>
                <?php } ?>
            </select>
            <!-- Düğmeler. -->
            <p><button class="btn btn-primary" type="submit">Bul</button> <a href="kod-haritasi.php">Sadece konu listesi</a></p>
        </form>
        <!-- Kaç sonuç. -->
        <p class="giris-metni"><?php echo count($bulunanlar); ?> sonuç. Konu = kodun içindeki HARİTA etiketi. Kod = kelimenin geçtiği satır.</p>
        <!-- 40 kod satırından fazlası kesildiyse uyarı. -->
        <?php if ($kod_kesildi) { ?>
            <!-- Uyarı. -->
            <p class="uyari">Çok satır eşleşti. İlk 40 kod satırı gösterildi. Kelimeyi veya klasörü daraltın.</p>
        <?php } ?>
        <!-- Tablo. -->
        <div class="tablo-kutu">
            <!-- Tablo. -->
            <table>
                <!-- Başlık. -->
                <tr><th>Tür</th><th>Ne</th><th>Dosya</th><th>Satır</th><th>Satırın yazısı</th></tr>
                <!-- Her sonuç bir satır. -->
                <?php foreach ($bulunanlar as $bulunan) { ?>
                    <!-- Satır. -->
                    <tr>
                        <!-- Konu veya Kod. -->
                        <td><?php echo temiz_yaz($bulunan["tur"]); ?></td>
                        <!-- Konu adı. -->
                        <td><?php echo temiz_yaz($bulunan["konu"]); ?></td>
                        <!-- Dosya. Ctrl+P ile bu ad açılır. -->
                        <td><?php echo temiz_yaz($bulunan["dosya"]); ?></td>
                        <!-- Satır. Ctrl+G ile bu numaraya gidilir. -->
                        <td><?php echo (int) $bulunan["satir"]; ?></td>
                        <!-- Satırın kendisi. HTML çalışmasın diye temiz_yaz. -->
                        <td class="kod-parcasi"><?php echo temiz_yaz($bulunan["kod"]); ?></td>
                    </tr>
                <?php } ?>
                <!-- Hiç sonuç yoksa. -->
                <?php if (count($bulunanlar) == 0) { ?>
                    <!-- colspan: hücre 5 sütun genişliğinde. -->
                    <tr><td colspan="5">Sonuç yok. Başka bir kelime deneyin veya klasörü "Bütün klasörler" yapın.</td></tr>
                <?php } ?>
            </table>
        </div>
    </div>
</section>

<?php
// Sayfa altı.
include "../ortak/altlik.php";
?>

<?php
/*
DOSYA: ortak/marka-ariza.php
KİM: Kişi 3
NE YAPAR: Talep formunda gerçek marka ve sık arıza listesini çizer.
Listeler Türkiye tamir pazarındaki sık görülen marka ve arızalardır.
Kaydetmeden önce markayi_duzelt() ve arizayi_duzelt() çağrılır.
Çizmek için sayfa $marka_formu_ciz = true yapıp bu dosyayı tekrar include eder.
*/

// Fonksiyonlar bir kez kurulur. Dosya form için ikinci kez okununca çökmez.
if (!function_exists("marka_listesi")) {

// HARİTA: Talep marka listesi (pazardaki sık markalar)
// Anahtar cihaz türünün adı, değer o cihazda sık tamire gelen markalar.
function marka_listesi() {
    // Liste. Sıra, tamir dükkanında en çok görülen önde.
    return array(
        "Akıllı Telefon" => array("Apple", "Samsung", "Xiaomi", "Poco", "Redmi", "Huawei", "Honor", "Oppo", "Realme", "Tecno", "General Mobile", "Google"),
        "Laptop / Dizüstü Bilgisayar" => array("Apple", "Lenovo", "Asus", "HP", "Dell", "Acer", "MSI", "Monster", "Casper", "Huawei"),
        "Tablet" => array("Apple", "Samsung", "Lenovo", "Huawei", "Xiaomi"),
        "Masaüstü Bilgisayar" => array("Asus", "MSI", "HP", "Dell", "Casper", "Monster", "Apple", "Lenovo"),
        "Çamaşır Makinesi" => array("Arçelik", "Beko", "Vestel", "Bosch", "Siemens", "Samsung", "LG", "Profilo", "Altus", "Grundig"),
        "Bulaşık Makinesi" => array("Arçelik", "Beko", "Vestel", "Bosch", "Siemens", "Samsung", "LG", "Profilo"),
        "Buzdolabı" => array("Arçelik", "Beko", "Vestel", "Bosch", "Siemens", "Samsung", "LG", "Profilo", "Altus"),
        "Fırın / Ankastre Set" => array("Arçelik", "Beko", "Vestel", "Bosch", "Siemens", "Samsung", "Franke", "Silverline"),
        "Robot / Dikey Süpürge" => array("Dyson", "Philips", "Xiaomi", "Arçelik", "Beko", "Rowenta", "Electrolux", "Fakir"),
        "Kahve Makinesi" => array("Arzum", "Philips", "DeLonghi", "Nespresso", "Siemens", "Karaca", "Beko", "Arçelik"),
        "Ütü" => array("Philips", "Tefal", "Arzum", "Braun", "Rowenta", "Fakir", "Arçelik"),
        "Mutfak Robotu / Mikser" => array("Arzum", "Philips", "Bosch", "Tefal", "Karaca", "Fakir", "Sinbo"),
        "Televizyon (LED / OLED)" => array("Samsung", "LG", "Sony", "Vestel", "Philips", "TCL", "Grundig", "Arçelik"),
        "Ses Sistemi / Amfi" => array("Sony", "JBL", "Samsung", "LG", "Bose", "Yamaha", "Pioneer", "Marshall"),
        "Projeksiyon Cihazı" => array("Epson", "BenQ", "Xiaomi", "Optoma", "ViewSonic", "Philips"),
        "PlayStation (PS4 / PS5)" => array("Sony"),
        "Xbox Konsol" => array("Microsoft"),
        "Oyun Kolu (Gamepad)" => array("Sony", "Microsoft", "Nintendo", "Logitech", "8BitDo"),
        "Nintendo Switch" => array("Nintendo"),
        "Elektronik Kart / Güç Kaynağı" => array("Corsair", "Seasonic", "FSP", "Thermaltake", "Delta", "Mean Well"),
        "Özel Tasarım / Diğer" => array("Diğer marka")
    );
}

// HARİTA: Talep sık arıza listesi
// Anahtar yine cihaz türü. Değer, serviste en sık söylenen arızalar.
function sorun_listesi() {
    // Liste.
    return array(
        "Akıllı Telefon" => array("Ekran kırık veya dokunmatik çalışmıyor", "Batarya çabuk bitiyor veya şişti", "Şarj olmuyor", "Kamerası açılmıyor veya bulanık", "Sıvı teması oldu", "Hoparlör veya mikrofon ses vermiyor", "Açılmıyor, logoda kalıyor"),
        "Laptop / Dizüstü Bilgisayar" => array("Açılmıyor veya kendi kendine kapanıyor", "Aşırı ısınıyor, fan sesi var", "Ekran görüntü vermiyor veya kırık", "Klavye tuşu basmıyor", "Şarj olmuyor", "Çok yavaş, format istiyorum", "Menteşe kırık"),
        "Tablet" => array("Ekran kırık veya dokunmatik çalışmıyor", "Şarj olmuyor", "Batarya çabuk bitiyor", "Açılmıyor", "Hoparlör ses vermiyor"),
        "Masaüstü Bilgisayar" => array("Açılmıyor", "Aşırı ısınıyor", "Görüntü gelmiyor", "Çok yavaş, format istiyorum", "Güç kaynağı yanık kokuyor", "Fan sesi çok yüksek"),
        "Çamaşır Makinesi" => array("Su almıyor", "Su boşaltmıyor", "Sıkma yapmıyor", "Kapak kilitlenmiyor", "Titriyor veya yürüyor", "Program ortasında duruyor"),
        "Bulaşık Makinesi" => array("Su almıyor", "Su boşaltmıyor", "Kurutmuyor", "Tablet erimiyor, yıkamıyor", "Altından su kaçırıyor", "Program bitmiyor"),
        "Buzdolabı" => array("Soğutmuyor", "Alt veya üst bölme yeterince soğumuyor", "Ses yapıyor veya uğulduyor", "Buzlanma yapıyor", "Çalışıp duruyor", "Kapak contası yırtık"),
        "Fırın / Ankastre Set" => array("Isıtmıyor", "Eşit pişirmiyor", "Fan dönmüyor", "Lamba yanmıyor", "Kapak kapanmıyor", "Dokunmatik panel tepki vermiyor"),
        "Robot / Dikey Süpürge" => array("Çalışmıyor veya tetik kırık", "Batarya dolmuyor", "Emis gücü düştü", "Fırça dönmüyor", "Şarj istasyonunu görmüyor"),
        "Kahve Makinesi" => array("Su ısıtmıyor", "Pompa basmıyor veya tıkanık", "Kahve akmıyor", "Buhar vermiyor", "Altından su kaçırıyor"),
        "Ütü" => array("Isıtmıyor", "Buhar vermiyor", "Tabandan su kaçırıyor", "Kireç tıkadı", "Kendi kendine kapanıyor"),
        "Mutfak Robotu / Mikser" => array("Motor dönmüyor", "Yanık kokusu geliyor", "Dişli atlıyor", "Hız değişmiyor", "Kısa sürede duruyor"),
        "Televizyon (LED / OLED)" => array("Görüntü yok, ses var", "Ekranda çizgi veya leke var", "Açılmıyor, kırmızı ışık yanıp sönüyor", "Kumanda almıyor", "HDMI girişi görüntü vermiyor", "Ses yok"),
        "Ses Sistemi / Amfi" => array("Ses gelmiyor", "Bir hoparlör ötmüyor", "Cızırtı veya dip ses var", "Bluetooth bağlanmıyor", "Açılmıyor"),
        "Projeksiyon Cihazı" => array("Lamba yanmıyor", "Görüntü bulanık", "Aşırı ısınıp kapanıyor", "Fan sesi yüksek", "Renkler soluk"),
        "PlayStation (PS4 / PS5)" => array("Aşırı ısınıyor ve kapanıyor", "Disk okumuyor", "HDMI görüntü vermiyor", "Açılmıyor", "Fan çok sesli", "Kol bağlantısı kopuyor"),
        "Xbox Konsol" => array("Aşırı ısınıyor ve kapanıyor", "Disk okumuyor", "HDMI görüntü vermiyor", "Açılmıyor", "Fan çok sesli"),
        "Oyun Kolu (Gamepad)" => array("Analog kayıyor", "Tuş basmıyor", "Şarj olmuyor", "Drift var", "Konsola bağlanmıyor"),
        "Nintendo Switch" => array("Şarj olmuyor", "Ekran kırık veya görüntü yok", "Fan sesi yüksek", "Joy-Con tutmuyor veya kayıyor", "Dock görüntü vermiyor"),
        "Elektronik Kart / Güç Kaynağı" => array("Cihaz hiç açılmıyor", "Yanık koku var", "Gerilim vermiyor", "Sigorta atıyor", "Kart üzerinde şişmiş kondansatör var"),
        "Özel Tasarım / Diğer" => array("Cihaz açılmıyor", "Aralıklı çalışıyor", "Yanık koku geliyor", "Bağlantı veya lehim kopuk")
    );
}

// HARİTA: Marka kutusunu kayda çevirme
// Listede "Diger" seçildiyse yandaki yazı kutusunu marka sayarız.
function markayi_duzelt($marka) {
    // Diğer seçildiyse.
    if ($marka == "Diger") {
        // Kullanıcının yazdığı marka. En fazla 50 harf, sütuna sığsın.
        return mb_substr(formdan_al("marka_diger"), 0, 50, "UTF-8");
    }
    // Listeden gelen marka.
    return $marka;
}

// HARİTA: Sık arızayı açıklamaya ekleme
// Müşteri listeden sorun seçtiyse ve açıklama boşsa sorun metni arıza olur.
// İkisi de doluysa sorun cümlenin başına bir kez eklenir.
function arizayi_duzelt($ariza) {
    // Seçilen sık sorun.
    $sorun = formdan_al("sorun");
    // Seçilmediyse açıklama aynen kalır.
    if ($sorun == "") {
        // Açıklama.
        return $ariza;
    }
    // Açıklama boşsa sadece sorun.
    if ($ariza == "") {
        // Sorun metni.
        return $sorun;
    }
    // Zaten sorunla başlıyorsa ikinci kez eklemeyiz.
    if (strpos($ariza, $sorun) === 0) {
        // Olduğu gibi.
        return $ariza;
    }
    // Sorun, sonra müşterinin cümlesi.
    return $sorun . ". " . $ariza;
}

}

// Çizim istenmediyse burada biter.
if (!isset($marka_formu_ciz) || $marka_formu_ciz != true) {
    // Form basma.
    return;
}

// Sayfa marka vermediyse boş.
if (!isset($marka)) {
    // Boş marka.
    $marka = "";
}
// Kayıtlı marka listede var mı? Yoksa "Diğer" seçili gelsin.
$marka_listede = false;
// Her cihazın markalarına bakarız.
foreach (marka_listesi() as $markalar) {
    // in_array: dizi bu yazıyı içeriyor mu?
    if (in_array($marka, $markalar)) {
        // Listede.
        $marka_listede = true;
    }
}
?>
<!-- HARİTA: Marka ve sık arıza seçimi (form parçası) -->
<!-- Marka ve model. -->
<div class="form-row">
    <!-- Marka. -->
    <div class="form-group">
        <!-- Ad. -->
        <label for="cmbMarka">Marka</label>
        <!-- Cihaz türü değişince js/site.js bu listeyi süzer. -->
        <select id="cmbMarka" name="marka">
            <!-- Boş seçenek her zaman durur. -->
            <option value="">Marka seçiniz</option>
            <!-- Her cihazın markaları. data-ust hangi cihaza ait. -->
            <?php foreach (marka_listesi() as $cihaz_adi => $markalar) { ?>
                <!-- Bu cihazın markaları. -->
                <?php foreach ($markalar as $marka_adi) { ?>
                    <!-- Seçenek. Kayıtlı marka buysa selected. -->
                    <option value="<?php echo temiz_yaz($marka_adi); ?>" data-ust="<?php echo temiz_yaz($cihaz_adi); ?>" <?php if ($marka_listede && $marka == $marka_adi) { echo "selected"; } ?>><?php echo temiz_yaz($marka_adi); ?></option>
                <?php } ?>
                <!-- Listede yoksa müşteri yazar. -->
                <option value="Diger" data-ust="<?php echo temiz_yaz($cihaz_adi); ?>" <?php if ($marka != "" && !$marka_listede) { echo "selected"; } ?>>Diğer, kendim yazacağım</option>
            <?php } ?>
        </select>
        <!-- Diğer kutusu. JS, Diğer seçilince gösterir. -->
        <div id="marka-diger-kutu" class="<?php if ($marka == "" || $marka_listede) { echo "gizli"; } ?>">
            <!-- Ad. -->
            <label for="txtMarkaDiger">Marka adını yazın</label>
            <!-- Yazı. Listede olmayan eski kayıt burada durur. -->
            <input id="txtMarkaDiger" name="marka_diger" maxlength="50" type="text" value="<?php if (!$marka_listede) { echo temiz_yaz($marka); } ?>" placeholder="Örn: Vestel, General Mobile">
        </div>
    </div>
    <!-- Model serbest. Piyasada model çok, liste şişmesin. -->
    <div class="form-group">
        <!-- Ad. -->
        <label for="txtModel">Model (varsa)</label>
        <!-- Model. -->
        <input id="txtModel" name="model" maxlength="50" type="text" value="<?php echo temiz_yaz(isset($model) ? $model : ""); ?>" placeholder="Örn: iPhone 13, Galaxy A55, V15">
    </div>
</div>
<!-- Sık arıza. -->
<div class="form-group">
    <!-- Ad. -->
    <label for="cmbSorun">Sık görülen arıza</label>
    <!-- Cihaz türüne göre süzülür. -->
    <select id="cmbSorun" name="sorun">
        <!-- Boş. Müşteri sadece alttaki kutuya da yazabilir. -->
        <option value="">Sorun seçiniz (isteğe bağlı)</option>
        <!-- Her cihazın arızaları. -->
        <?php foreach (sorun_listesi() as $cihaz_adi => $sorunlar) { ?>
            <!-- Bu cihazın sorunları. -->
            <?php foreach ($sorunlar as $sorun_adi) { ?>
                <!-- Seçenek. -->
                <option value="<?php echo temiz_yaz($sorun_adi); ?>" data-ust="<?php echo temiz_yaz($cihaz_adi); ?>"><?php echo temiz_yaz($sorun_adi); ?></option>
            <?php } ?>
        <?php } ?>
    </select>
</div>

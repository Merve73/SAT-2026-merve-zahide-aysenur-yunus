<?php
/*
DOSYA: ortak/hizmet-secimi.php
KİM: Kişi 3
NE YAPAR: Talep formunda hizmet seçim kartlarını çizer. Talep oluştur ve talep düzenle kullanır.
Çağırmadan önce sayfa $secili_hizmet değişkenini doldurur (0: hizmet seçilmedi).
Hizmetler cihaz türüne göre gruplanır. Örnek: "Akıllı Telefon" başlığının altında ekran değişimi.
js/site.js (7. bölüm) kategori ve cihaz seçilince sadece o grubu gösterir.
Sunucu da kontrol eder: hizmet_kategoride_mi ve hizmet_cihaza_uygun_mu.
*/

// HARİTA: Cihaz türüne göre hizmet grupları (form parçası)
// Sayfa vermediyse hizmet seçilmemiş sayılır.
if (!isset($secili_hizmet)) {
    // Seçili hizmet yok.
    $secili_hizmet = 0;
}

// Hizmet-cihaz tablosu yoksa oluşturur, boşsa örnek eşleşmeleri yazar.
hizmet_cihaz_tablosunu_hazirla();
// Sitede açık olan hizmetler. Alt sorgu: cihaz türü numaraları virgülle. Örnek: "1,3"
$secim_hizmetler = satirlar("SELECT hizmetler.id, hizmetler.ad, hizmetler.aciklama, hizmetler.baslangic_fiyat, hizmetler.kategori_id, kategoriler.ad AS kategori_adi, (SELECT GROUP_CONCAT(cihaz_turu_id) FROM hizmet_cihazlari WHERE hizmet_cihazlari.hizmet_id = hizmetler.id) AS cihazlar FROM hizmetler INNER JOIN kategoriler ON kategoriler.id = hizmetler.kategori_id WHERE hizmetler.aktif = 1 ORDER BY hizmetler.kategori_id, hizmetler.ad");
// Cihaz türleri. Her tür bir grup başlığı olur.
$hizmet_turleri = satirlar("SELECT * FROM cihaz_turleri ORDER BY kategori_id, id");
// Kategoriler. Cihazı işaretlenmemiş hizmetler "bütün cihazlar" grubuna gider.
$hizmet_kategorileri = satirlar("SELECT id, ad FROM kategoriler ORDER BY id");

// Gruplar. Her grup: kategori numarası, cihaz numarası (0 ise bütün cihazlar), başlık, hizmetler.
$hizmet_gruplari = array();
// Her cihaz türü için o türe bağlı hizmetleri toplarız.
foreach ($hizmet_turleri as $tur) {
    // Bu gruptaki hizmetler.
    $gruptaki = array();
    // Her hizmete bakarız.
    foreach ($secim_hizmetler as $secim_hizmeti) {
        // Cihaz listesi boşsa bu grupta değil, aşağıdaki "bütün cihazlar" grubunda.
        $cihaz_yazisi = $secim_hizmeti["cihazlar"];
        // Veritabanı boş değer getirirse null olur. Boş yazı yaparız.
        if ($cihaz_yazisi == null) {
            // Boş.
            $cihaz_yazisi = "";
        }
        // Aynı kategoride ve bir cihaz listesi varsa:
        if ((int) $secim_hizmeti["kategori_id"] == (int) $tur["kategori_id"] && $cihaz_yazisi != "") {
            // "1,3" yazısını diziye çeviririz.
            $liste = explode(",", $cihaz_yazisi);
            // Bu cihaz türü listede var mı?
            if (in_array((string) (int) $tur["id"], $liste)) {
                // Gruba ekleriz.
                $gruptaki[] = $secim_hizmeti;
            }
        }
    }
    // En az bir hizmet varsa grubu listeye alırız. Boş başlık göstermeyiz.
    if (count($gruptaki) > 0) {
        // Grup.
        $hizmet_gruplari[] = array("kategori_id" => (int) $tur["kategori_id"], "cihaz_id" => (int) $tur["id"], "baslik" => $tur["ad"], "hizmetler" => $gruptaki);
    }
}
// Cihaz seçilmeden "her cihaz" sayılan hizmetler. Kendi kategorisinde ayrı grup.
foreach ($hizmet_kategorileri as $kategori) {
    // Bu gruptaki hizmetler.
    $gruptaki = array();
    // Her hizmete bakarız.
    foreach ($secim_hizmetler as $secim_hizmeti) {
        // Cihaz listesi.
        $cihaz_yazisi = $secim_hizmeti["cihazlar"];
        // null ise boş.
        if ($cihaz_yazisi == null) {
            // Boş.
            $cihaz_yazisi = "";
        }
        // Aynı kategori ve hiç cihaz işaretli değilse:
        if ((int) $secim_hizmeti["kategori_id"] == (int) $kategori["id"] && $cihaz_yazisi == "") {
            // Gruba ekleriz.
            $gruptaki[] = $secim_hizmeti;
        }
    }
    // Hizmet varsa grubu ekleriz.
    if (count($gruptaki) > 0) {
        // cihaz_id 0: seçilen cihaz ne olursa olsun bu kategoride görünsün.
        $hizmet_gruplari[] = array("kategori_id" => (int) $kategori["id"], "cihaz_id" => 0, "baslik" => "Bu kategorideki bütün cihazlar", "hizmetler" => $gruptaki);
    }
}
?>
<!-- Hizmet seçimi. id: js/site.js bu kutuyu bulur. -->
<div id="hizmet-secimi" class="form-group">
    <!-- Başlık. -->
    <p class="hizmet-secimi-baslik">Hizmet seçin <span class="kucuk-etiket">(zorunlu değil, cihaz türüne göre gruplanır)</span></p>
    <!-- Kategori veya cihaz seçilmeden görünen bilgi. JS ikisi de seçilince gizler. -->
    <p id="hizmet-kategori-bekle" class="kucuk-etiket">Önce ana kategoriyi, sonra cihaz türünü seçin. Hizmetler o cihazın başlığı altında çıkar.</p>
    <!-- Kartların ızgarası. "Emin değilim" her zaman görünür. -->
    <div class="hizmet-kartlari">
        <!-- İlk kart: hizmet seçmeden devam. value 0. -->
        <label class="hizmet-karti hizmet-yok">
            <!-- Seçim yuvarlağı. Seçili hizmet yoksa bu seçili gelir. -->
            <input type="radio" name="hizmet_id" value="0" <?php if ($secili_hizmet == 0) { echo "checked"; } ?>>
            <!-- Kartın içi. -->
            <span class="hizmet-karti-ici">
                <!-- Hareketli ikon. -->
                <?php echo ikon("soru"); ?>
                <!-- Ad. -->
                <strong>Emin değilim</strong>
                <!-- Açıklama. -->
                <small>Tamirci arızaya bakıp karar versin.</small>
            </span>
        </label>
    </div>
    <!-- Her cihaz türü (veya "bütün cihazlar") bir grup. Başta gizli. JS uygun olanı açar. -->
    <?php foreach ($hizmet_gruplari as $grup) { ?>
        <!-- Grup. data-kategori ve data-cihaz: JS bu ikisine bakıp gösterir. -->
        <div class="hizmet-grup gizli" data-kategori="<?php echo (int) $grup["kategori_id"]; ?>" data-cihaz="<?php echo (int) $grup["cihaz_id"]; ?>">
            <!-- Grup başlığı. Örnek: Akıllı Telefon -->
            <p class="hizmet-grup-baslik"><?php echo temiz_yaz($grup["baslik"]); ?></p>
            <!-- Bu gruptaki kartlar. -->
            <div class="hizmet-kartlari">
                <!-- Her hizmet bir kart. -->
                <?php foreach ($grup["hizmetler"] as $secim_hizmeti) { ?>
                    <!-- Kart. -->
                    <label class="hizmet-karti">
                        <!-- Aynı hizmet iki cihazda da varsa sadece seçili cihazın kartı işaretli gelsin. Yoksa tarayıcı son kartı seçili bırakır. -->
                        <?php
                        // Bu kart seçili mi? Önce hayır.
                        $karti_sec = false;
                        // Seçili hizmet buysa:
                        if ($secili_hizmet == $secim_hizmeti["id"]) {
                            // "Bütün cihazlar" grubu tek yerde durur.
                            if ((int) $grup["cihaz_id"] == 0) {
                                // İşaretli.
                                $karti_sec = true;
                            } else if (isset($secili_cihaz) && $grup["baslik"] == $secili_cihaz) {
                                // Başlık, seçilen cihaz türünün adıyla aynıysa işaretli.
                                $karti_sec = true;
                            }
                        }
                        ?>
                        <!-- Seçim yuvarlağı. -->
                        <input type="radio" name="hizmet_id" value="<?php echo (int) $secim_hizmeti["id"]; ?>" <?php if ($karti_sec) { echo "checked"; } ?>>
                        <!-- Kartın içi. -->
                        <span class="hizmet-karti-ici">
                            <!-- Kategorinin ikonu. -->
                            <?php echo kategori_ikonu($secim_hizmeti["kategori_adi"]); ?>
                            <!-- Hizmet adı. -->
                            <strong><?php echo temiz_yaz($secim_hizmeti["ad"]); ?></strong>
                            <!-- Kısa açıklama. -->
                            <small><?php echo temiz_yaz($secim_hizmeti["aciklama"]); ?></small>
                            <!-- Başlangıç fiyatı. -->
                            <span class="fiyat"><?php echo fiyat_yaz($secim_hizmeti["baslangic_fiyat"]); ?>'den başlayan</span>
                        </span>
                    </label>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
    <!-- Seçilen cihazda hizmet yoksa görünen bilgi. JS gösterir. -->
    <p id="hizmet-yok-bilgisi" class="kucuk-etiket gizli">Bu cihaz için kayıtlı hizmet yok. "Emin değilim" ile devam edebilirsiniz.</p>
</div>

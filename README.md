# SAT-2026-merve-zahide-aysenur-yunus

# 🔧 TAMİRBUL
<img width="1811" height="956" alt="Ekran görüntüsü 2026-12-24 011210" src="https://github.com/user-attachments/assets/46e08c26-e0f0-4191-962a-d63b80535e6c" />

<img width="1886" height="857" alt="image" src="https://github.com/user-attachments/assets/b096ab0f-b5a8-4095-adc9-bb5fed4488fd" />

<img width="1766" height="887" alt="image" src="https://github.com/user-attachments/assets/80faa890-dd54-49b9-b221-1d7815df0d7e" />

<img width="1807" height="902" alt="image" src="https://github.com/user-attachments/assets/322a91a2-42b4-4b48-af96-304a3eb904b9" />

<img width="1571" height="893" alt="image" src="https://github.com/user-attachments/assets/e574a895-ad24-4b66-98dd-e039dfdaeb8b" />

<img width="1195" height="895" alt="Ekran görüntüsü 2026-12-24 031415" src="https://github.com/user-attachments/assets/495e226c-903a-4849-8e3e-bb82ccc9234e" />

<img width="1706" height="870" alt="Ekran görüntüsü 2026-12-24 031459" src="https://github.com/user-attachments/assets/0358270a-0638-46d0-9e71-789b3fa5e555" />

<img width="1840" height="797" alt="Ekran görüntüsü 2026-12-24 030457" src="https://github.com/user-attachments/assets/28a23f33-ee69-48c2-a1e5-acc85873aa97" />

<img width="1187" height="1035" alt="Ekran görüntüsü 2026-12-24 030927" src="https://github.com/user-attachments/assets/6b1e6f6c-612f-4155-ba4a-6d687ff07531" />


### Güvenli Hizmet Eşleştirme ve Teknik Servis Yönetim Platformu

\<p align="center">
&#x20; \*\*Müşteri ile tamirci arasında güvenilir, kontrollü ve dijital bir iletişim altyapısı.\*\*
\</p>

TamirBul, teknik servis ihtiyacı bulunan müşteriler ile hizmet sağlayan tamircileri bir araya getirmek amacıyla geliştirilen web tabanlı bir platformdur.

Proje; kullanıcı yönetimi, arıza talepleri, konum tabanlı eşleştirme, fiyat teklifleri, güvenli iletişim ve işlem doğrulama mekanizmalarını tek bir sistem altında toplar.

Projenin geliştirilmesinde yalnızca işlevsellik değil; veri güvenliği, erişim kontrolü, sunucu taraflı doğrulama ve iş mantığının korunması da dikkate alınmıştır.

> **Proje durumu:** Veritabanı ve sunucu altyapısı hazırdır. HTML, CSS ve tarayıcı JavaScript geliştirmeleri ekip tarafından yürütülmektedir.

> **Ödeme politikası:** Sistemde çevrimiçi ödeme, kredi kartı, IBAN veya komisyon mekanizması bulunmamaktadır. Hizmet fiyatını tamirci belirler.

---

# 01. PROJE KÜNYESİ

| Özellik                 | Açıklama                     |
| ----------------------- | ---------------------------- |
| Proje adı               | TamirBul                     |
| Proje türü              | Web tabanlı hizmet platformu |
| Geliştirme amacı        | Okul projesi                 |
| Sunucu teknolojisi      | Node.js                      |
| Sunucu çatısı           | Express.js                   |
| Veritabanı              | SQLite                       |
| Gerçek zamanlı iletişim | Socket.IO                    |
| İstemci tarafı          | HTML, CSS, JavaScript        |
| Şifre güvenliği         | bcrypt                       |
| Oturum yönetimi         | express-session              |
| Mimari                  | İstemci - Sunucu             |
| Kaynak kod deposu       | GitHub                       |

**Proje deposu:**
[https://github.com/Merve73/SAT-2026-merve-zahide-aysenur-yunus](https://github.com/Merve73/SAT-2026-merve-zahide-aysenur-yunus)

---

# 02. SİSTEM MİMARİSİ

TamirBul, istemci ve sunucu sorumluluklarının birbirinden ayrıldığı bir mimariyle geliştirilmiştir.

İstemci tarafı kullanıcı etkileşimlerini gerçekleştirirken, sunucu tarafı iş kurallarını uygular ve veritabanı işlemlerini yönetir.

### Veri akışı

```text
       KULLANICI
           |
           v
    HTML / CSS / JS
           |
           v
       HTTP İSTEĞİ
           |
           v
      EXPRESS.JS
           |
           v
    KİMLİK DOĞRULAMA
           |
           v
     YETKİ KONTROLÜ
           |
           v
      İŞ KURALLARI
           |
           v
        SQLITE
           |
           v
      JSON YANITI
           |
           v
    KULLANICI ARAYÜZÜ
```

### Mimari güvenlik yaklaşımı

- İstemci tarafı güvenilir kabul edilmez.
- Kullanıcıdan gelen veriler sunucuda doğrulanır.
- Yetki kontrolleri yalnızca arayüz üzerinden yapılmaz.
- Veritabanına erişim sunucu üzerinden gerçekleştirilir.
- Hassas bilgiler gereksiz API yanıtlarına eklenmez.
- İş kuralları tarayıcı JavaScript'ine bırakılmaz.

Bu yaklaşımın temel amacı, kullanıcı arayüzünün değiştirilmesi veya doğrudan API isteği gönderilmesi durumunda sistem kurallarının korunmasıdır.

---

# 03. EKİP VE GELİŞTİRME SORUMLULUKLARI

| Ekip üyesi | Sorumluluk           | Dosyalar              |
| ---------- | -------------------- | --------------------- |
| Yunus      | Veritabanı ve sunucu | `sunucu.js`, `src/`   |
| Sude       | HTML geliştirme      | `public/`             |
| Merve      | CSS geliştirme       | `public/css/stil.css` |
| Ayşe       | Tarayıcı JavaScript  | `public/js/`          |

### Ekip çalışma kuralları

1. Her dosyanın ilk satırında sorumlu geliştiricinin adı bulunur.
2. Ekip üyeleri birbirlerinin geliştirmelerine yardımcı olabilir.
3. Dosyanın temel sorumlusu değişmez.
4. Ortak kullanılan HTML kimlikleri ve sınıfları önceden belirlenir.
5. Değişiklikler Git üzerinden takip edilir.

---

# 04. GÜVENLİK MİMARİSİ

TamirBul geliştirilirken kullanıcı verilerinin korunması ve yetkisiz işlemlerin önlenmesi temel tasarım ilkelerinden biri olarak ele alınmıştır.

## 4.1 Kimlik doğrulama

Kimlik doğrulama (Authentication), sisteme erişmek isteyen kullanıcının gerçekten iddia ettiği kişi olup olmadığının kontrol edilmesidir.

TamirBul'da kullanıcı girişi e-posta ve şifre üzerinden gerçekleştirilir.

Temel süreç:

1. Kullanıcı giriş bilgilerini gönderir.
2. Sunucu kullanıcı kaydını kontrol eder.
3. Girilen şifre bcrypt üzerinden saklanan özetle karşılaştırılır.
4. Bilgiler doğruysa oturum oluşturulur.
5. Kullanıcı yetkili işlemlere erişebilir.

**Güvenlik amacı:** Kullanıcı hesaplarının başkaları tarafından kullanılmasını zorlaştırmak.

## 4.2 Yetkilendirme

Yetkilendirme (Authorization), giriş yapan kullanıcının hangi işlemleri gerçekleştirebileceğini belirler.

TamirBul'da temel roller:

- Müşteri
- Tamirci
- Yönetici

Örnek erişim kuralları:

| İşlem                       | Müşteri | Tamirci | Yönetici        |
| --------------------------- | ------- | ------- | --------------- |
| Talep oluşturma             | ✓       | —       | Yönetim kapsamı |
| Uygun talepleri görüntüleme | —       | ✓       | Yönetim kapsamı |
| Teklif gönderme             | —       | ✓       | —               |
| Teklif kabul etme           | ✓       | —       | —               |
| Tamirci onaylama            | —       | —       | ✓               |
| Sistem yönetimi             | —       | —       | ✓               |

İstemci tarafında buton gizlemek güvenlik kontrolü olarak yeterli değildir. Yetki kontrolünün sunucuda uygulanması gerekir.

## 4.3 Şifre güvenliği

Kullanıcı şifreleri veritabanında düz metin olarak tutulmaz.

bcrypt kullanılarak şifrelerin özetlenmesi sağlanır.

```text
Kullanıcının şifresi
        |
        v
      bcrypt
        |
        v
  Şifre özeti
        |
        v
    Veritabanı
```

Böylece veritabanındaki şifre alanları doğrudan okunabilir kullanıcı şifrelerini içermez.

## 4.4 SQL Injection koruması

SQL Injection, saldırganın kullanıcı girdilerini kullanarak veritabanı sorgularının yapısını değiştirmeye çalışmasıdır.

TamirBul'da SQL sorgularının parametreli biçimde hazırlanması hedeflenmiştir.

Örnek:

```javascript
db.get(
  "SELECT * FROM kullanicilar WHERE eposta = ?",
  [eposta]
);
```

Burada kullanıcı girdisi SQL komutunun bir parçası olarak birleştirilmez. Sorgu parametresi olarak gönderilir.

**Güvenlik kazanımı:** Kullanıcı girdilerinin SQL komut yapısını değiştirmesinin önlenmesine yardımcı olur.

Not: Parametreli sorgular SQL Injection riskini önemli ölçüde azaltır; ancak bütün SQL sorgularının ve dinamik tablo veya sütun adlarının ayrıca incelenmesi gerekir.

## 4.5 Oturum güvenliği

TamirBul'da oturum yönetimi `express-session` üzerinden gerçekleştirilir.

Oturum yönetiminin amacı, kullanıcının her istekte yeniden kimlik bilgisi göndermesine gerek kalmadan giriş durumunun takip edilmesidir.

Mevcut sınırlama:

- Oturumlar bellek tabanında tutulur.
- Sunucu yeniden başladığında oturumlar sona erer.
- Kullanıcının yeniden giriş yapması gerekir.

Üretim ortamında kalıcı ve uygun yapılandırılmış bir oturum deposu kullanılması önerilir.

## 4.6 Hassas veri gizliliği

Müşteri ve tamirci telefon numaralarının korunması için sunucu tarafında erişim kontrolü uygulanır.

Teklif kabul edilmeden önce tarafların telefon numaraları birbirine gösterilmez.

Önemli prensip:

**Bir bilgiyi yalnızca arayüzde gizlemek yeterli değildir. Hassas bilgi, yetkisiz kullanıcının alabileceği API yanıtında da bulunmamalıdır.**

İlgili dosya:

`src/yetkiKontrol.js`

İlgili fonksiyon:

`musteriTelefonuGorunurMu`

---

# 05. SALDIRI YÜZEYİ VE RİSK ANALİZİ

Saldırı yüzeyi (Attack Surface), sistemin dışarıdan erişilebilen ve kötüye kullanılabilecek giriş noktalarının tamamını ifade eder.

TamirBul'da incelenmesi gereken temel alanlar:

| Giriş noktası   | Olası risk                              | Güvenlik yaklaşımı              |
| --------------- | --------------------------------------- | ------------------------------- |
| Kayıt API'si    | Hatalı veya kötü amaçlı veri            | Sunucu taraflı doğrulama        |
| Giriş API'si    | Yetkisiz hesap erişimi                  | Şifre kontrolü ve oturum        |
| Profil API'si   | Başka kullanıcının verisine erişim      | Kullanıcı ve yetki kontrolü     |
| Talep API'si    | Yetkisiz talep işlemleri                | Sahiplik kontrolü               |
| Teklif API'si   | Başka kullanıcının teklifini değiştirme | Yetki ve sahiplik kontrolü      |
| Fotoğraf API'si | Yetkisiz veri erişimi                   | Oturum kontrolü                 |
| Sohbet API'si   | Başka sohbetlere erişim                 | Sohbet üyeliği kontrolü         |
| Yönetici API'si | Yetkisiz yönetim işlemleri              | Yönetici rolü kontrolü          |
| Socket.IO       | Yetkisiz sohbet bağlantısı              | Bağlantı ve oda yetkilendirmesi |

Bu tablo risk inceleme planını gösterir. Listelenen bütün savunmaların uygulanmış olduğu anlamına gelmez; her birinin kod üzerinden doğrulanması gerekir.

---

# 06. İŞ MANTIĞI GÜVENLİĞİ

Bir uygulama bütün teknik güvenlik kontrollerini uygulasa bile iş kurallarındaki hatalar nedeniyle güvenlik sorunları yaşayabilir.

Bu nedenle TamirBul'da iş mantığı güvenliği ayrıca ele alınmıştır.

## 6.1 Teklif kabulünde eş zamanlı işlem

Bir müşterinin aynı anda iki farklı teklifi kabul etmeye çalışması durumunda veri tutarsızlığı oluşabilir.

Bu problem yarış koşulu (Race Condition) olarak adlandırılır.

TamirBul'da teklif kabulünün tek bir veritabanı işlemi içerisinde gerçekleştirilmesi hedeflenmiştir.

Beklenen davranış:

```text
       TEKLİF A
           |
           v
      KABUL İSTEĞİ
           |
           v
    VERİTABANI KONTROLÜ
           |
      +----+----+
      |         |
      v         v
   BAŞARILI   REDDEDİLDİ
      |         |
      v         v
   DİĞER     İŞLEM YOK
 TEKLİFLER
 KİLİTLENİR
```

Böylece aynı talep için ikinci bir teklifin kabul edilmesi engellenir.

## 6.2 Çift taraflı tamamlanma onayı

Yalnızca müşterinin veya yalnızca tamircinin tamamlandı demesi işlemin bitmesi için yeterli değildir.

Her iki tarafın da onay vermesi gerekir.

Bu yöntem, tek taraflı ve hatalı işlem tamamlanması riskini azaltmayı amaçlar.

## 6.3 Telefon numarası gizliliği

Teklif kabul edilmeden önce tarafların iletişim bilgileri korunur.

Bu kontrol yalnızca arayüz üzerinde değil, API yanıtları üzerinde de uygulanmalıdır.

## 6.4 Konum ve yetkinlik eşleştirmesi

Tamirciler yalnızca yetkin oldukları cihaz türlerine uygun talepleri görüntüleyebilir.

Eşleştirme mantığı:

1. Aynı ilçe kontrol edilir.
2. Uygun tamirci bulunamazsa aynı ilin diğer ilçelerine geçilir.
3. İlde uygun tamirci yoksa talep yine oluşturulur.
4. Talep kapsamı sonradan daraltılmaz.

GPS kullanılmadığı için yakınlık sıralaması gerçek mesafeyi değil, ilçe önceliğini ifade eder.

---

# 07. API GÜVENLİĞİ VE İSTEK YÖNETİMİ

API (Uygulama Programlama Arayüzü), istemci ile sunucu arasındaki iletişim katmanıdır.

TamirBul'da bütün veritabanı işlemleri API üzerinden gerçekleştirilir.

İstemci doğrudan SQLite veritabanına erişemez.

### İstek yapısı

```text
İSTEMCİ
   |
   | HTTP İSTEĞİ
   v
EXPRESS SUNUCU
   |
   v
OTURUM KONTROLÜ
   |
   v
ROL VE SAHİPLİK KONTROLÜ
   |
   v
GİRDİ DOĞRULAMA
   |
   v
İŞLEM
   |
   v
VERİTABANI
   |
   v
JSON YANITI
```

### Örnek API isteği

```javascript
fetch('/api/giris', {
    method: 'POST',
    credentials: 'same-origin',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        eposta,
        sifre
    })
});
```

### API güvenliğinde dikkat edilmesi gerekenler

- Kullanıcı girdileri doğrulanmalıdır.
- Yetkisiz istekler reddedilmelidir.
- Kullanıcı yalnızca kendi kaynaklarına erişebilmelidir.
- Hata mesajları veritabanı ayrıntılarını açığa çıkarmamalıdır.
- Hassas bilgiler gereksiz JSON yanıtlarına eklenmemelidir.
- İstek sınırlandırma ve kötüye kullanım önlemleri değerlendirilmelidir.
- Oturum kullanan değişiklik isteklerinde CSRF koruması uygulanmalıdır.
- Üretim ortamında HTTPS kullanılmalıdır.

---

# 08. VERİTABANI VE VERİ BÜTÜNLÜĞÜ

TamirBul'da SQLite ilişkisel veritabanı kullanılmaktadır.

Temel veritabanı dosyası:

`tamirbul.db`

Veritabanının amacı kullanıcı, talep, teklif, mesaj ve değerlendirme bilgilerinin ilişkili biçimde saklanmasıdır.

### Temel tablolar

| Tablo         | Açıklama                |
| ------------- | ----------------------- |
| kullanicilar  | Kullanıcı bilgileri     |
| bolgeler      | Şehir ve ilçe bilgileri |
| talepler      | Arıza talepleri         |
| teklifler     | Tamirci teklifleri      |
| sohbetler     | Sohbet kayıtları        |
| mesajlar      | Mesaj içerikleri        |
| cihaz_turleri | Cihaz kategorileri      |
| markalar      | Cihaz markaları         |
| modeller      | Cihaz modelleri         |
| arizalar      | Arıza kategorileri      |
| fotograflar   | Fotoğraf verileri       |
| puanlar       | Değerlendirmeler        |
| loglar        | İşlem kayıtları         |

### Veri bütünlüğü için önemli noktalar

- Bir talep doğru müşteriyle ilişkilendirilmelidir.
- Teklifler ilgili talebe ve tamirciye bağlanmalıdır.
- Sohbetlere yalnızca yetkili taraflar erişebilmelidir.
- Puanlama işlemi tamamlanmış hizmetlerle ilişkilendirilmelidir.
- Tekrarlanan veya tutarsız kayıtlar engellenmelidir.
- Veritabanı işlemlerinde uygun işlemsel bütünlük kullanılmalıdır.

---

# 09. TEST VE GÜVENLİK DOĞRULAMA PLANI

Bir güvenlik önleminin kodda bulunması tek başına yeterli değildir. Beklenen davranışın test edilmesi gerekir.

TamirBul için önerilen test senaryoları:

| Test              | Kontrol edilmesi gereken davranış                        |
| ----------------- | -------------------------------------------------------- |
| Yetkisiz erişim   | Giriş yapmayan kullanıcı korumalı kaynağa erişememeli    |
| Rol kontrolü      | Müşteri yönetici işlemi yapamamalı                       |
| SQL Injection     | Girdiler sorgu yapısını değiştirememeli                  |
| Oturum kontrolü   | Çıkış yapan kullanıcı korumalı işlemlere devam edememeli |
| Kaynak sahipliği  | Kullanıcı başka kişinin talebini değiştirememeli         |
| Teklif yarışı     | Aynı talepte iki teklif kabul edilmemeli                 |
| Telefon gizliliği | Yetkisiz API yanıtında telefon bulunmamalı               |
| Sohbet yetkisi    | Başka kullanıcı sohbet mesajlarını okuyamamalı           |
| Puanlama          | Aynı kullanıcı aynı hizmeti tekrar puanlayamamalı        |
| Girdi doğrulama   | Hatalı veri sunucu tarafından reddedilmeli               |

### Güvenlik testlerinde kullanılabilecek araçlar

- OWASP ZAP
- Burp Suite
- Tarayıcı geliştirici araçları
- Postman
- SQLite veritabanı inceleme araçları

Testler yalnızca proje ekibinin yetkili olduğu yerel ortamda veya izin verilen sistemlerde yapılmalıdır.

---

# 10. BİLİNEN SINIRLAMALAR VE GELİŞTİRME HEDEFLERİ

TamirBul mevcut hâliyle eğitim ve proje geliştirme amacı taşımaktadır.

Üretim ortamına alınmadan önce değerlendirilmesi gereken noktalar:

| Alan               | Mevcut durum / geliştirme ihtiyacı                     |
| ------------------ | ------------------------------------------------------ |
| Oturum deposu      | Bellek tabanlı; kalıcı oturum deposu değerlendirilmeli |
| HTTPS              | Üretim ortamında yapılandırılmalı                      |
| CSRF               | Koruma mekanizması doğrulanmalı                        |
| Hız sınırlandırma  | Giriş ve kayıt uç noktaları için değerlendirilmeli     |
| Girdi doğrulama    | Bütün API uç noktalarında test edilmeli                |
| Socket.IO          | Her bağlantı ve oda için yetki kontrolü test edilmeli  |
| Yedekleme          | Veritabanı yedekleme planı hazırlanmalı                |
| Hata yönetimi      | Hassas teknik ayrıntılar dışarıya verilmemeli          |
| Güvenlik kayıtları | Kritik işlemlerin kayıtları doğrulanmalı               |

Bu bölüm, projenin geliştirme sürecindeki teknik eksiklerin açıkça takip edilmesini sağlar.

---

# 11. KURULUM VE ÇALIŞTIRMA

### Gereksinimler

- Node.js
- npm
- Git

### 1. Depoyu klonlayın

```bash
git clone https://github.com/YunusOnsoy1/SAT-TamirBul.git
cd SAT-TamirBul
```

### 2. Bağımlılıkları yükleyin

```bash
npm install
```

### 3. Ortam değişkenlerini ayarlayın

`.env.example` dosyasını `.env` olarak kopyalayın.

Gerçek yönetici parolası ve oturum anahtarı gibi gizli değerleri güvenli şekilde yapılandırın.

### 4. Sunucuyu başlatın

```bash
node --env-file=.env sunucu.js
```

### 5. Sağlık kontrolü yapın

```text
http://localhost:3000/api/saglik
```

Beklenen cevap:

```json
{
  "durum": "hazir"
}
```

---

# 12. EKİP İÇİN TEKNİK DOSYA REHBERİ

| İşlev                   | Dosya                      |
| ----------------------- | -------------------------- |
| Veritabanı şeması       | `src/sema.sql`             |
| İlçe ve il eşleştirmesi | `src/eslestirme.js`        |
| Telefon görünürlüğü     | `src/yetkiKontrol.js`      |
| Teklif kabul işlemleri  | `src/rotalar/teklifler.js` |
| Talep tamamlama         | `src/rotalar/talepler.js`  |
| Canlı sohbet            | `src/soket.js`             |
| Yönetici işlemleri      | `src/rotalar/yonetici.js`  |
| Sunucu başlangıcı       | `sunucu.js`                |

### Ortak HTML kimlikleri

```text
talepFormu
teklifKarti
siralaEnUcuz
siralaEnHizli
siralaEnYuksekPuan
siralaEnYakin
sohbetKutusu
mesajFormu
```

Sude HTML elemanlarını oluşturur, Merve CSS ile biçimlendirir, Ayşe JavaScript üzerinden bu elemanları kontrol eder.

---

# 13. GIT VE SÜRÜM KONTROLÜ

Proje kaynak kodları GitHub üzerinden takip edilmektedir.

### Değişiklik gönderme

```bash
git add .
git commit -m "Yapılan değişiklik"
git push
```

### Güvenlik açısından Git kuralları

Aşağıdaki dosyalar depoya yüklenmemelidir:

```text
.env
tamirbul.db
```

Örnek yapılandırma dosyası olarak `.env.example` kullanılabilir. Ancak bu dosyada gerçek parola, oturum anahtarı veya başka gizli bilgiler bulunmamalıdır.

Bir gizli bilgi yanlışlıkla GitHub'a gönderilirse yalnızca dosyayı silmek yeterli değildir. İlgili gizli bilginin değiştirilmesi gerekir.

---

# 14. PROJENİN TEMEL HEDEFİ

TamirBul yalnızca müşteri ile tamirciyi buluşturan bir platform olarak değil, aynı zamanda güvenli yazılım geliştirme prensiplerinin uygulanmasını hedefleyen bir ekip projesi olarak tasarlanmıştır.

Proje kapsamında:

- Web uygulaması geliştirme
- İstemci ve sunucu mimarisi
- İlişkisel veritabanı tasarımı
- API geliştirme
- Kimlik doğrulama
- Yetkilendirme
- Kullanıcı verilerinin korunması
- İş mantığı güvenliği
- Gerçek zamanlı iletişim
- Güvenlik testi ve hata analizi

gibi konularda uygulamalı deneyim kazanılması amaçlanmaktadır.

---

\<p align="center">

**TAMİRBUL**

*Güvenli bağlantı, doğru eşleşme, kontrollü hizmet.*

\</p>

\<p align="center">   Eğitim ve yazılım geliştirme amacıyla hazırlanmış ekip projesidir. \</p>

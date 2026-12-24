@echo off
rem TamirBul baslatici.
rem Veritabanini acar, ilk seferde ornek veriyi yukler, siteyi tarayicide acar.
setlocal EnableExtensions
chcp 65001 >nul
cd /d "%~dp0"

rem TamirBul veritabaninin portu. 3306 yerine 3307 kullanilir: bilgisayarda baska bir MySQL
rem (Laragon, baska bir proje) 3306'yi kullansa da cakismaz, ikisi ayni anda calisir.
set "VTPORT=3307"

echo TamirBul hazirlaniyor...

rem --- PHP programini bul ---
set "PHP="

if exist "C:\xampp\php\php.exe" set "PHP=C:\xampp\php\php.exe"

rem Daha once baslat.bat'in kendi indirdigi PHP.
if not defined PHP (
  if exist "C:\TamirBul\php\php.exe" set "PHP=C:\TamirBul\php\php.exe"
)

if not defined PHP (
  for /d %%D in ("%LOCALAPPDATA%\Microsoft\WinGet\Packages\PHP.PHP.8.*") do (
    if exist "%%D\php.exe" set "PHP=%%D\php.exe"
  )
)

if not defined PHP (
  for /f "delims=" %%P in ('where php 2^>nul') do (
    if not defined PHP set "PHP=%%P"
  )
)

rem Bilgisayarda hic PHP yoksa kendimiz indiririz (C:\TamirBul\php). Kimseden kurulum istenmez.
if not defined PHP (
  echo PHP yok. Indiriliyor...
  powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0araclar\php-indir.ps1"
  if exist "C:\TamirBul\php\php.exe" set "PHP=C:\TamirBul\php\php.exe"
)

if not defined PHP (
  echo PHP indirilemedi. Internet acikken baslat.bat dosyasini tekrar calistirin.
  pause
  exit /b 1
)

rem PHP calisiyor mu? Calismiyorsa iki sebep olabilir: Microsoft Visual C++ eksik
rem ya da Windows guvenligi (Akilli Uygulama Denetimi) programi engelledi.
"%PHP%" -v >nul 2>&1
if errorlevel 1 (
  echo PHP calismadi. Iki sebep olabilir:
  echo 1^) Microsoft Visual C++ 2015-2022 eksik. Su adresten kurun: https://aka.ms/vs/17/release/vc_redist.x64.exe
  echo 2^) Windows guvenligi PHP'yi engelledi. C:\TamirBul\php klasorunu silip baslat.bat dosyasini tekrar calistirin.
  pause
  exit /b 1
)

rem PHP yolunda Turkce harf (orn. I-noktali) varsa bozulmasin diye kisa adini kullan.
for %%I in ("%PHP%") do set "PHP=%%~sI"

rem --- Veritabani programini bul ---
set "MYSQLD="
set "MYSQL="
set "MYINI="
rem Veritabani programinin klasoru. Once C:\TamirBul aranir (Turkce harfli kullanici adinda da calisir).
rem Orada yoksa eski yer olan AppData\Local\TamirBul aranir (daha once orada kurulan bilgisayarlar icin).
set "VTKLASOR=C:\TamirBul"

if exist "C:\xampp\mysql\bin\mysqld.exe" (
  set "MYSQLD=C:\xampp\mysql\bin\mysqld.exe"
  set "MYSQL=C:\xampp\mysql\bin\mysql.exe"
  if exist "C:\xampp\mysql\bin\my.ini" set "MYINI=C:\xampp\mysql\bin\my.ini"
  if not defined MYINI if exist "C:\xampp\mysql\my.ini" set "MYINI=C:\xampp\mysql\my.ini"
)

if not defined MYSQLD (
  for /d %%D in ("C:\TamirBul\mariadb*") do (
    if exist "%%D\bin\mysqld.exe" (
      set "MYSQLD=%%D\bin\mysqld.exe"
      set "MYSQL=%%D\bin\mysql.exe"
      set "MYINI=C:\TamirBul\data\my.ini"
    )
  )
)

rem C:\TamirBul icinde yoksa eski yere (AppData\Local\TamirBul) bakilir. Orada varsa onu kullaniriz.
if not defined MYSQLD (
  for /d %%D in ("%LOCALAPPDATA%\TamirBul\mariadb*") do (
    if exist "%%D\bin\mysqld.exe" (
      set "MYSQLD=%%D\bin\mysqld.exe"
      set "MYSQL=%%D\bin\mysql.exe"
      set "MYINI=%LOCALAPPDATA%\TamirBul\data\my.ini"
      set "VTKLASOR=%LOCALAPPDATA%\TamirBul"
    )
  )
)

if not defined MYSQLD (
  echo Veritabani programi yok. Indiriliyor...
  powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0araclar\veritabani-indir.ps1"
  if errorlevel 1 (
    echo Veritabani indirilemedi.
    pause
    exit /b 1
  )
  for /d %%D in ("C:\TamirBul\mariadb*") do (
    if exist "%%D\bin\mysqld.exe" (
      set "MYSQLD=%%D\bin\mysqld.exe"
      set "MYSQL=%%D\bin\mysql.exe"
      set "MYINI=C:\TamirBul\data\my.ini"
    )
  )
)

if not defined MYSQLD (
  echo Veritabani programi bulunamadi.
  echo Internet acikken baslat.bat dosyasini tekrar calistirin.
  pause
  exit /b 1
)

rem Ilk kurulumda veri klasoru yoksa bir kez olustur. Sifre bostur.
rem VTKLASOR: yukarida programin bulundugu klasor (C:\TamirBul veya AppData\Local\TamirBul).
if not exist "%VTKLASOR%\data\mysql" (
  for /d %%D in ("%VTKLASOR%\mariadb*") do (
    if exist "%%D\bin\mysql_install_db.exe" (
      echo Veritabani ilk kez hazirlaniyor...
      "%%D\bin\mysql_install_db.exe" --datadir="%VTKLASOR%\data" --port=%VTPORT% --password=""
    )
  )
)

rem TamirBul veritabani portu kapaliysa veritabanini ac.
call :port %VTPORT%
if errorlevel 1 (
  echo Veritabani aciliyor...
  if defined MYINI (
    start "TamirBul MySQL" /MIN "%MYSQLD%" --defaults-file="%MYINI%" --port=%VTPORT%
  )
  if not defined MYINI (
    start "TamirBul MySQL" /MIN "%MYSQLD%" --port=%VTPORT%
  )
  call :bekle %VTPORT%
  if errorlevel 1 (
    echo Veritabani acilmadi.
    pause
    exit /b 1
  )
)

rem Veritabaninin portu acilsa da giris kabul etmesi birkac saniye surebilir.
rem Gercek bir sorgu (SELECT 1) cevap verene kadar bekleriz. En fazla 30 deneme (yaklasik 30 saniye).
set /a VTDENEME=0
:vt_hazir_mi
rem Deneme sayisini 1 artiririz.
set /a VTDENEME=%VTDENEME%+1
rem Basit bir sorgu deneriz. Cevap gelirse veritabani hazirdir.
"%MYSQL%" -u root --protocol=TCP -h 127.0.0.1 -P %VTPORT% -N -e "SELECT 1" >nul 2>nul
rem Sorgu basariliysa beklemeyi bitiririz.
if not errorlevel 1 goto vt_hazir
rem 30 denemede de olmadiysa haber verip cikariz. Ornek veri YUKLENMEZ, mevcut veriler korunur.
if %VTDENEME% GTR 30 (
  echo Veritabanina baglanilamadi. "TamirBul MySQL" penceresini kapatip baslat.bat dosyasini tekrar calistirin.
  pause
  exit /b 1
)
rem Bir saniye bekleyip tekrar deneriz.
ping -n 2 127.0.0.1 >nul
goto vt_hazir_mi
:vt_hazir

rem slaytlar tablosu yoksa ornek veriyi yukle. Varsa dokunma.
rem slaytlar en son eklenen tablodur. Eski surum veritabaninda yoktur, boylece yeni tablolar da gelir.
rem SAYAC bos baslar. Sorgu cevap vermezse bos kalir.
set "SAYAC="
rem Eski sonuc dosyasi kalmasin diye sileriz.
del "%TEMP%\tamirbul-sayac.txt" >nul 2>nul
rem slaytlar tablosu var mi? Varsa 1, yoksa 0 yazar.
"%MYSQL%" -u root --protocol=TCP -h 127.0.0.1 -P %VTPORT% -N -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='tamirbul' AND table_name='slaytlar'" > "%TEMP%\tamirbul-sayac.txt" 2>nul
rem Sonucu dosyadan okuruz.
if exist "%TEMP%\tamirbul-sayac.txt" set /p SAYAC=<"%TEMP%\tamirbul-sayac.txt"

rem Sorgu cevap vermediyse dururuz. Ornek veri bu durumda ASLA yuklenmez, yuklenirse mevcut veriler silinirdi.
if not defined SAYAC (
  echo Veritabani kontrol edilemedi. baslat.bat dosyasini tekrar calistirin.
  pause
  exit /b 1
)

rem Sadece tablo gercekten yoksa (0) ornek veriyi yukleriz.
if "%SAYAC%"=="0" (
  echo Ornek veriler yukleniyor...
  "%MYSQL%" -u root --protocol=TCP -h 127.0.0.1 -P %VTPORT% --default-character-set=utf8mb4 < "%~dp0veritabani\tamirbul.sql"
  if errorlevel 1 (
    echo SQL dosyasi yuklenemedi.
    pause
    exit /b 1
  )
)

rem 8000 kapaliysa site penceresini ac.
call :port 8000
if errorlevel 1 (
  echo Site aciliyor...
  rem PHP yolunu dosyaya yaz. Pencere acilinca sunucu.bat bu dosyayi okur.
  > "%TEMP%\tamirbul-php-yol.txt" echo(%PHP%
  start "TamirBul" "%~dp0araclar\sunucu.bat"
  call :bekle 8000
  if errorlevel 1 (
    echo Site acilmadi. TamirBul penceresindeki yaziyi okuyun.
    pause
    exit /b 1
  )
) else (
  echo Site zaten acik.
)

start "" http://localhost:8000
echo.
echo Tarayici acildi: http://localhost:8000
echo Siteyi durdurmak icin TamirBul yazan pencereyi kapatin.
ping -n 4 127.0.0.1 >nul
exit /b 0

:port
rem Birinci parametre port numarasi. Port aciksa 0, kapaliysa 1 dondurur.
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0araclar\port-acik.ps1" %1
exit /b

:bekle
rem Port acilana kadar en fazla 20 saniye bekler.
set /a DENEME=0
:bekle_dongu
set /a DENEME=%DENEME%+1
if %DENEME% GTR 40 exit /b 1
call :port %1
if not errorlevel 1 exit /b 0
ping -n 2 127.0.0.1 >nul
goto bekle_dongu

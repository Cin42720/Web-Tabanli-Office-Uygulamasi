# Web Tabanlı Office Uygulaması (Mantle Office)

Bu proje, modern web teknolojileri (HTML5, JavaScript, CSS3 ve PHP) kullanılarak geliştirilen ve tarayıcı üzerinden çalışan zengin özelliklere sahip açık kaynaklı bir ofis uygulamasının *demo (prototip)* sürümüdür. İçerisinde Microsoft Office benzeri arayüz ile Kelime İşlemci (Word), E-tablo (Excel) ve Sunum (PowerPoint) dokümanları oluşturmanıza olanak tanır. 

Not: Bu uygulama şu an için bir demo niteliğindedir. Geliştirme süreci devam etmekte olup, ağırlıklı olarak portfolyo, eğitim amaçlı ve temel fonksiyonların test edilmesi amacıyla sunulmaktadır.

## Temel Özellikler

- Çoklu Doküman Desteği: Aynı altyapı üzerinde Word, Excel ve PowerPoint tarzında belgeler oluşturulabilir ve arayüz üzerinden düzenlenebilir.
- Microsoft Office Benzeri Kurdele (Ribbon) Arayüzü: Tüm metin biçimlendirme, sayfa düzeni, çizim nesneleri ve diğer görsel materyalleri hızlı bir şekilde eklemenize imkan veren sekmeli, modern arayüz.
- Yerel Taslak Kaydı (Local Storage): Üzerinde çalıştığınız belgeler anlık olarak tarayıcının yerel hafızasına (Local Storage) "Taslak" olarak kaydedilir. Böylelikle kaza sonucu sayfa kapansa dahi çalışmalarınız kaybolmaz.
- Dinamik Tema Desteği: Uygulama; "Mantle", "Magma", "Classic", "Modern" gibi birden fazla sayfa teması ile kişiselleştirilebilir, renkleri ve okuma deneyimini kontrol edilebilir kılan seçenekler sunar.

## Veritabanı İşlemleri ve JSON Kayıt Yapısı

Bu uygulamanın en önemli teknik özelliklerinden birisi, hazırlanan karmaşık belgelerin, satırların ve formatlamaların tek bir yapı altında MySQL veritabanına JSON (JavaScript Object Notation) formatı kullanılarak aktarılmasıdır.

Uygulamanın arayüzünde üst barda bulunan "Kaydet" düğmesine basıldığında, arka planda işleyen JavaScript `Office.save()` fonksiyonu tüm belge içeriğini, metin formatlarını, seçilen sayfa ayarlarını ve doküman detaylarını (meta verilerini) toplayip `api/save.php` isimli API uç noktasına POST isteği ile gönderir. 

PHP betiği (script) bu veriyi alır ve sistemdeki MySQL veritabanında bulunan `office_records` tablosuna JSON işlevi ile aşağıdaki sütun yapısını baz alarak işler:

Tablo Yapısı (MySQL):
- id (INT, AUTO_INCREMENT, PRIMARY KEY): Her belge kaydı için otomatik olarak atanan sıra ve benzersiz numara.
- datetime (DATETIME): Verinin veritabanına eklendiği anlık zaman damgası (Varsayılan değer: CURRENT_TIMESTAMP).
- data (JSON): Belgenin metinleri, font stilleri, hücre bilgileri, resim bağlantıları vb. tüm bileşenlerinin tek parça halinde tutulduğu JSON tabanlı işlenmiş format sütunu.

Bu JSON tabanlı yapılandırma sayesinde yüzlerce farklı şekilde oluşturulan belgeler için ayrı SQL tablolarına ihtiyaç duyulmaz. Veriler JSON olarak bozulmadan saklanır ve hızlı bir şekilde parçalanarak tekrar kullanılabilir.

## Kurulum Adımları

Uygulamayı kişisel ortamda veya yerel ağınızda çalıştırmak ve demo uygulamasını test etmek için aşağıdaki adımları izleyebilirsiniz:

1. Gereksinimler: Bilgisayarınıza PHP (Önerilen: 8.x) ve MySQL destekli bir sunucu paketi (Laragon, XAMPP, WAMP, vb.) kurun ve servisleri başlatın.
2. Dosyaları Kopyalama: GitHub'dan indirdiğiniz (veya clone'ladığınız) bu proje klasörünü (`app` klasörü) yerel sunucunuzun web yayın klasörüne (örneğin `htdocs` veya `www`) taşıyın.
3. Veritabanı Ayarları: 
   - Projenin ana dizininde yer alan `config.php` dosyasını açın.
   - Bu dosyada yer alan `DB_USER` ve `DB_PASS` bilgilerini (ve eğer değiştirdiyseniz `DB_PORT`) kendi sunucunuzdaki veritabanı bilgilerine uygun olarak editleyin.
   - Not: Projenin içerisindeki `config.php` çalıştırıldığı anda sizin için bir veritabanı sorgusu (PDO exec) çalıştırır. Sisteminizde `office_app` veritabanı veya `office_records` tablosu yoksa bu tabloları otomatik üretir. Manuel veritabanı açmanıza ve SQL içe aktarımı yapmanıza gerek yoktur.
4. Çalıştırma: Web tarayıcınızın adres çubuğuna sitenizin localhost linkini girin (Örneğin: `http://localhost/app/index.php`).
5. Test: Açılan ekranda kısa bir doküman yazın, Kaydet butonuna basın ve kullandığınız MySQL veritabanını (PHPMyAdmin veya HeidiSQL) açarak `office_records` isimli tabloda kaydınızın oluştuğunu doğrulayın.

## Kullanılan Teknolojiler

- Frontend Sektörü: HTML5, CSS3, Vanilla JavaScript (Ekstra ağır bir kütüphane/framework ihtiyacı duyulmadan saf bir deneyim sunar)
- Backend Sektörü: PHP 8.x (Hızlı ve PDO destekli)
- Veritabanı: MySQL (Relational Database) - data sütunu JSON Data Type olarak konfigüre edilmiştir.

## Lisans

Bu proje MIT Lisansı (MIT License) ile lisanslanmıştır. Kopyalama, değiştirme, açık kodlu olarak kullanma ve yayınlama hakkına sahipsiniz. Detaylı bilgi almak için lütfen depo dizinindeki `LICENSE` dosyasına göz atın.

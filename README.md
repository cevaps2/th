# Tan Hukuk WordPress Teması

Bu klasör, yüklenebilir bir WordPress teması olarak hazırlanmıştır. Ana sayfa tasarımı `front-page.php` içinde statik olarak kuruldu; görseller tema içindeki `assets/images` klasöründen gelir ve dış CDN'ye bağlı değildir.

## Kurulum

1. `tan-hukuk-wordpress-theme.zip` dosyasını WordPress panelinde **Görünüm > Temalar > Yeni Ekle > Tema Yükle** ekranından yükleyin.
2. Temayı etkinleştirin.
3. **Ayarlar > Okuma** bölümünde ana sayfa gösterimini sabit sayfa olarak kullanıyorsanız, ana sayfa için seçtiğiniz sayfada bu tema otomatik olarak `front-page.php` şablonunu kullanır.
4. Menüleri düzenlemek için **Görünüm > Menüler** bölümünde bir menü oluşturup **Ana Menü** konumuna atayın. Menü atanmazsa tema varsayılan bağlantıları gösterir.

## Düzenlenecek Yerler

- Ana sayfa metinleri: `front-page.php`
- Logo, renkler ve responsive stiller: `style.css`
- Footer bilgileri: `footer.php`
- Mobil menü davranışı: `assets/js/main.js`
- Görseller: `assets/images`

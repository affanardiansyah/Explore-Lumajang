# Panduan Asset untuk Aplikasi Wisata Lumajang AR

## Struktur Folder Assets

```text
assets/
  images/
    gunung_lemongan.jpg
    gunung_semeru.jpg
    watu_godeg.jpg
    pantai_tlepuk.webp
    puncak_b29.jpg
    ranu_kumbolo.webp
    ranu_pani.jpg
    ranu_regulo.jpg
  models/
    gunung_lemongan.glb
    gunung_semeru.glb
    pantai_watu_godeg.glb
    pantai_tlepuk.glb
    puncak_b29.glb
    ranu_kumbolo.glb
    ranu_pani.glb
    ranu_regulo.glb
```

## Spesifikasi Gambar

1. Format: JPG atau WEBP.
2. Resolusi minimum: 800x600 piksel.
3. Rasio yang disarankan: landscape 16:9.
4. Ukuran file disarankan kurang dari 500 KB per gambar.
5. Kualitas gambar disarankan 80-90%.

## Data Destinasi

Semua data gambar dan model AR utama direferensikan di:

- `lib/models/destination_data.dart`
- `lib/services/destination_service.dart`

Contoh:

```dart
gambar: 'assets/images/pantai_tlepuk.webp',
modelPath: 'assets/models/pantai_tlepuk.glb',
```

## Rekomendasi Warna Placeholder

| Wisata | Warna | Hex Code | Deskripsi |
| --- | --- | --- | --- |
| Gunung Lemongan | Coklat Terang | #A0826D | Batu coklat gunung |
| Gunung Semeru | Coklat Gelap | #704214 | Tanah gunung |
| Pantai Watu Godeg | Teal | #4ECDC4 | Air laut |
| Pantai Tlepuk | Cyan | #00A99D | Pantai cerah |
| Puncak B29 | Coklat Khaki | #8B7D6B | Dataran tinggi |
| Ranu Kumbolo | Biru Cerah | #2196F3 | Air danau |
| Ranu Pani | Biru Tua | #1565C0 | Danau dalam |
| Ranu Regulo | Biru Muda | #42A5F5 | Danau cerah |

## Testing

1. Pastikan semua file ada di folder `assets/images/` dan `assets/models/`.
2. Jalankan `flutter pub get`.
3. Jalankan `flutter clean` jika manifest build masih memuat asset lama.
4. Jalankan ulang aplikasi dan buka tombol AR pada detail destinasi.

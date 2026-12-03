# SOLID

- **S — Single Responsibility:** Satu kelas, satu alasan berubah. Service > ~200 baris atau > ~7 public method berbeda tujuan WAJIB dipecah per use case (mis. `PlaceOrderService`, `CancelOrderService`).
- **O — Open/Closed:** Variasi perilaku (metode hitung, tipe approval, kebijakan diskon) memakai Strategy/polimorfisme/enum-with-method, bukan `if/elseif`/`switch` yang bertambah tiap fitur baru.
- **L — Liskov Substitution:** Implementasi interface/subclass tidak boleh mengubah kontrak (tidak melempar exception baru, tidak memperkuat precondition).
- **I — Interface Segregation:** Interface kecil dan spesifik; dilarang interface "gemuk" yang memaksa implementasi kosong.
- **D — Dependency Inversion:** Gunakan constructor injection; dilarang `new ConcreteService()` atau facade statis di dalam logika domain inti jika ada alternatif yang bisa di-inject.

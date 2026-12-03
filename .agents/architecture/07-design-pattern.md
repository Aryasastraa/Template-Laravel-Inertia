# Design Pattern (Gunakan Seperlunya)

Pola dipakai **untuk menyelesaikan masalah nyata**, bukan sebagai hiasan. Pola yang disetujui:

| Pola                    | Kapan dipakai                                                   |
| :---------------------- | :-------------------------------------------------------------- |
| **Service / Use Case**  | Default untuk seluruh logika bisnis (lihat `AGENTS.md` §1)      |
| **Strategy**            | Algoritma bervariasi (metode hitung, aturan harga, kebijakan)   |
| **Policy** (Laravel)    | Otorisasi per model (didaftarkan lewat `Module::policies()`)    |
| **Observer / Event**    | Efek samping lintas modul, audit trail                          |
| **DTO**                 | Memindahkan data terstruktur antar layer (`final readonly class`) |
| **Adapter**             | Integrasi eksternal (Anti-Corruption Layer, lihat `01-domain-driven-design.md`) |
| **Factory**             | Pembuatan objek kompleks / data test (`Database/Factories`)     |
| **Pipeline**            | Alur pemrosesan bertahap                                        |

- **Repository Pattern TIDAK default.** Eloquent sudah merupakan abstraksi data; bungkus dengan Repository hanya jika ada kebutuhan nyata (ganti sumber data / query sangat kompleks yang dipakai berulang) — sesuai YAGNI.
- Dilarang God Object, Singleton manual, dan Service Locator (`app()`/`resolve()` di dalam logika bisnis).

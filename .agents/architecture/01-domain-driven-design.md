# Domain-Driven Design (DDD) Pragmatis

DDD diterapkan **secara pragmatis di dalam Modular Monolith**, bukan sebagai lapisan folder baru. Setiap modul di `app/Modules/{Name}/` adalah satu **Bounded Context**.

- **Ubiquitous Language:** Penamaan kelas, method, tabel, dan variabel WAJIB memakai istilah domain yang konsisten (mis. `Invoice`, `Shipment`, `Subscription`), bukan istilah teknis generik (`Data`, `Manager`, `Helper`, `Processor`).
- **Bounded Context = Modul:** Satu modul memiliki modelnya sendiri. Dilarang mengakses internal modul lain (Model/query/tabel) secara langsung. Komunikasi antar modul hanya lewat **Service publik**, **Event**, atau **DTO**.
- **Entity & Aggregate:** Eloquent Model adalah Entity. Aturan invarian (mis. "satu pelanggan tidak boleh punya dua langganan aktif untuk paket yang sama") dijaga di Service/Model dari satu **Aggregate Root**; perubahan child entity melalui root-nya.
- **Value Object:** Konsep tanpa identitas dan immutable (mis. `Money`, `DateRange`, `GeoPoint`) dibuat sebagai `final readonly class`, atau PHP `enum` untuk himpunan nilai tetap (status, tipe). Dilarang memakai *magic string/number* untuk nilai domain.
- **Domain Event:** Efek samping lintas modul (notifikasi, audit log, rekap) dipicu lewat Laravel Event/Listener (didaftarkan di `Module::listeners()`), bukan memanggil modul lain langsung dari Service.
- **Anti-Anemic Model:** Logika yang melekat pada satu entity (mis. `isActive()`, `canBeApprovedBy()`) ditaruh di Model, sedangkan orkestrasi multi-entity/transaksi ditaruh di Service.
- **Anti-Corruption Layer:** Integrasi pihak ketiga (payment gateway, ERP, mesin eksternal) dibungkus adapter di `Services/` agar format eksternal tidak bocor ke domain.

# Clean Code: Anti Arrow Pattern & Keterbacaan

- **Anti Arrow Pattern (nested `if` / "Pyramid of Doom"):** Maksimal **2 level indentasi** kontrol alur per method. Gunakan:
  1. **Guard Clause / Early Return** untuk kondisi gagal di awal,
  2. **Ekstrak method** untuk blok bersarang,
  3. **Polimorfisme/Strategy/`match`** pengganti rantai `if-else`/`switch`.
- Dilarang `else` setelah blok yang sudah `return`/`throw`.

```php
// ❌ Arrow pattern
public function approve(Order $o, User $u): void
{
    if ($o->isPending()) {
        if ($u->canApprove($o)) {
            if ($o->hasEnoughStock()) {
                $o->approve($u);
            }
        }
    }
}

// ✅ Guard clause
public function approve(Order $o, User $u): void
{
    throw_unless($o->isPending(), OrderNotPendingException::class);
    throw_unless($u->canApprove($o), AuthorizationException::class);
    throw_unless($o->hasEnoughStock(), InsufficientStockException::class);

    $o->approve($u);
}
```

- **Fail Fast:** Validasi precondition di awal; lempar *domain exception* bermakna (bukan `Exception` generik, bukan mengembalikan `false`/`null` untuk error).
- **Method Pendek:** Satu method melakukan satu hal pada satu level abstraksi; idealnya ≤ 20 baris, maksimal 3 parameter (lebih dari itu → DTO).
- **Tanpa Magic Value:** Gunakan `enum` dan konstanta bernama; dilarang angka/string ajaib.
- **Strict Types & Typing:** Gunakan `declare(strict_types=1);`, type hint parameter/return, dan `readonly` bila memungkinkan. Frontend: dilarang `any` di TypeScript.
- **Komentar:** Tulis *mengapa*, bukan *apa*. Kode yang butuh komentar penjelas "apa" harus di-rename/refactor.
- **Immutability:** Utamakan objek/DTO immutable; hindari mutasi parameter dan state global.
- **Testability:** Setiap use case baru di `Services/` disertai test (Pest/PHPUnit) untuk jalur sukses dan jalur gagal utama, khususnya formula kritis (uang, pajak, hitungan stok, dsb.).

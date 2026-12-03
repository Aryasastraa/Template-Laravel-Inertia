# Skenario: {Modul} — {Fitur}

| ID | Skenario | Prasyarat | Langkah | Hasil diharapkan | Otomatis? | Status |
| :- | :------- | :-------- | :------ | :--------------- | :-------- | :----- |
| TC-001 | Sukses membuat data | Login dengan `{module}.create` | POST `/...` | 201 + data tersimpan | Ya (`Tests\Feature\...`) | - |
| TC-002 | Ditolak tanpa permission | Login tanpa `{module}.create` | POST `/...` | 403 | Ya | - |
| TC-003 | Validasi gagal | - | POST dengan data kosong | 422 | Ya | - |

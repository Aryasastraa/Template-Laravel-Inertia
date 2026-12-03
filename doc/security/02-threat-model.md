# Threat Model (STRIDE ringkas)

| Aset | Ancaman | Kategori | Mitigasi | Status |
| :--- | :------ | :------- | :------- | :----- |
| Akun pengguna | Brute force login | Spoofing | Rate limit, lockout, password policy | - |
| Data entitas | Akses data pengguna lain | Info disclosure (IDOR) | Policy + scope kepemilikan | - |
| Data entitas | Perubahan tanpa jejak | Repudiation | Audit trail | - |
| Input form | Injeksi / XSS | Tampering | FormRequest, binding, escape output | - |
| Berkas upload | Akses publik/unggah berbahaya | Info disclosure | Private disk, validasi mime/ukuran | - |
| API | Beban berlebih | DoS | Rate limit, queue | - |

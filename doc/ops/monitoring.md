# Monitoring

- **Log:** `storage/logs`; di produksi kirim ke agregator log. Jangan mencatat password/token/data sensitif.
- **Health check:** endpoint `/up` bawaan Laravel dipantau uptime monitor.
- **Alert minimum:** error rate naik, antrean job menumpuk/gagal (`failed_jobs`), disk hampir penuh, backup gagal.
- **Runbook insiden:** catat gejala → penyebab → langkah pemulihan di bawah setiap kali insiden terjadi.

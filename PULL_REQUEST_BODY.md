Ringkasan:

Perubahan ini memperbaiki alur autentikasi dan pengalaman reset password, serta menambahkan utilitas untuk pengaturan email development.

- Hapus kartu "Aktivitas User (10 Terakhir)" dari laporan admin.
- Tambah view konfirmasi setelah mengirim link reset password (`/forgot-password/sent`).
- Perbarui controller agar redirect ke halaman konfirmasi setelah berhasil mengirim link.
- Terjemahkan teks pada halaman auth ke Bahasa Indonesia.
- Tambah `DEVELOPMENT_MAIL_SETUP.md` dan `scripts/toggle-mail.ps1` untuk mempermudah testing email pada development.

Cara cepat tes:

1. Jalankan server lokal dan buka `/forgot-password`.
2. Kirim email: Anda akan diarahkan ke `/forgot-password/sent`.
3. Untuk melihat email di environment development, set `MAIL_MAILER=log` atau gunakan skrip berikut:

```
Set-Location 'C:\laragon\www\web_algo'
.\scripts\toggle-mail.ps1 -Mode log
Get-Content storage/logs/laravel.log -Tail 200 -Wait
```

Perintah git untuk commit & push (jalankan di mesin Anda):

```
Set-Location 'C:\laragon\www\web_algo'
git checkout -b feature/polish-auth-and-mail
git add -A
git commit -m "Polish auth copy (Indonesian), add password-sent view and mail dev docs"
git push -u origin feature/polish-auth-and-mail
```

Catatan: Jangan commit kredensial nyata ke repo.

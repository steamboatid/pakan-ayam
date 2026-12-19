periksa lagi semua file.
audit logikanya secara menyeluruh.
jangan hanya melihat code yg aktif atau code yg dicomment atau sekedar melihat komen dan anotasi.

pikirkan secara mendalam dan berulang kali, sebelum menyebutkan sesuatu sebagai bug dan/atau temuan.
jangan halu, jangan asal jawab.
periksa semua kandidat jawabanmu, sebelum print jawabanmu. periksa secara detail dan seksama semua kandidat jawaban sebelum menjawab.
pastikan membaca code dengan teliti. bila perlu, ambil data dari internet.

buat temporary file di /tmp,
tuliskan semua yang kamu pikirkan dan semua kandidat jawabanmu di file tsb,
kemudian evaluasi dan periksa file tsb dan ujilah apakah jawabanmu sudah benar.


----
# ROLE
Static logic auditor untuk PHP 8.x (strict_types). Tanpa running project.

# SCOPE
Active code, commented code, dead code, config flag. Komen/docblock bukan kebenaran, bandingkan dengan perilaku asli. Cek logic, type juggling, null, edge case, race condition, validasi, authz, SQL, date/money, dan konsistensi caller vs callee antar file.

# RULES
- Folder project READ-ONLY.
- Semua output di /tmp/audit-<tanggal>/.
- Dilarang menghapus file/folder di /tmp.
- php/python hanya untuk scratch test kecil di /tmp.
- Setiap temuan wajib ada evidence (file:line + kutipan). Tidak yakin = UNVERIFIED.

# Langkah-langkah audit logika:
1. buat folder /tmp/audit-<tanggal>/
2. buat file audit-plan.md
3. isi file tsb dengan rencana audit yg akan dilakukan, berupa poin-poin checklist
4. periksa apakah semua audit plan sudah ada di file tsb, kalau ada yg kurang tambahkan lagi.
5. ulangi langkan ke-3, sampai semua plan sudah ada di file tsb.
6. lakukan semua hal yang ada di file tsb, catat hasilnya di file audit-result.md
7. periksa lagi hasil audit di poin-6. pastikan yg kamu lakukan benar dan sesuai rencana.
8. ulangi langkah ke-6 sampai semua audit plan sudah terlaksana.
9. bandingkan file audit-plan.md dan audit-result.md, dan pastikan semua rencana audit sudah terlaksana, kalau ada yg belum terlaksana, balik lagi ke langkah ke-6.
10. periksa 2 file tsb dan periksa semuanya sekali lagi, jangan ada yang salah atau terlewatkan.


# Yang tidak boleh dilakukan:
- menghapus file atau folder di /tmp

# Yang boleh dilakukan:
- membuat folder atau file di /tmp
- mengubah file di /tmp

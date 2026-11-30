# Jawaban Pertanyaan Pemahaman Praktikum 10

1. **Jelaskan perbedaan class dan object dengan contoh.**  
   Class adalah cetak biru yang mendefinisikan property dan method. Object adalah instance dari class. Contohnya `class Mobil` merupakan class, sedangkan `$mobilA = new Mobil()` merupakan object yang dibuat dari class tersebut.

2. **Apa fungsi constructor dan kapan `__construct()` dijalankan?**  
   Constructor digunakan untuk mengisi nilai awal property object. Method `__construct()` dijalankan otomatis ketika object dibuat menggunakan operator `new`.

3. **Jelaskan perbedaan `public`, `private`, dan `protected`.**  
   `public` dapat diakses dari luar dan dalam class. `private` hanya dapat diakses dari class yang mendeklarasikannya. `protected` dapat diakses dari class itu sendiri dan class turunannya.

4. **Apa fungsi `$this` di dalam method class?**  
   `$this` adalah referensi ke object yang sedang digunakan. `$this->nama` berarti property `nama` milik object tersebut.

5. **Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?**  
   File class library berisi deklarasi class dan method. File tersebut baru menjalankan fungsinya ketika dimuat menggunakan `require_once`/`include`, kemudian object dibuat dan method dipanggil oleh halaman aplikasi.

6. **Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form.**  
   File `Form.php` dimuat menggunakan `require_once`, kemudian object dibuat dengan `new Form()`. Field ditambahkan menggunakan `addField()`, lalu `displayForm()` dipanggil untuk menghasilkan elemen form HTML.

7. **Apa tanggung jawab class Database?**  
   Class Database mengelola koneksi database dan operasi data seperti membaca, menambah, mengubah, dan menghapus data. Pada project ini operasi tabel `data_barang` dilakukan melalui method class Database.

8. **Mengapa konfigurasi koneksi dipisahkan dari class Database?**  
   Agar pengaturan host, username, password, dan nama database berada di satu file konfigurasi. Dengan demikian konfigurasi lebih mudah diperiksa atau disesuaikan tanpa mengubah logika class Database.

9. **Apa perbedaan module dan template?**  
   Module berisi halaman atau fitur aplikasi, misalnya daftar dan form barang. Template berisi komponen tampilan bersama seperti header, sidebar, dan footer yang digunakan oleh beberapa halaman.

10. **Apa fungsi `index.php` sebagai front controller?**  
    `index.php` menjadi gerbang utama aplikasi. File ini membaca path request, menentukan route yang diizinkan, memuat template, lalu menjalankan file module yang sesuai.

11. **Bagaimana `.htaccess` meneruskan URL ke `index.php`?**  
    Aturan `mod_rewrite` memeriksa apakah URL bukan file atau direktori yang sudah ada. Jika bukan, URL diteruskan ke `index.php` beserta path-nya sehingga router dapat membaca `PATH_INFO`.

12. **Mengapa router perlu whitelist route?**  
    Whitelist membatasi halaman yang boleh dipanggil. Router hanya memuat file yang sudah didaftarkan sehingga input URL tidak langsung digunakan untuk membentuk path file sembarang.

13. **Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?**  
    SQL injection terjadi ketika input pengguna disisipkan langsung ke string SQL sehingga dapat mengubah maksud perintah SQL. Prepared statement memisahkan perintah SQL dan nilai input melalui parameter, sehingga nilai diproses sebagai data, bukan bagian dari perintah SQL.

14. **Jelaskan alur request browser hingga konten modul ditampilkan.**  
    Browser mengirim request ke Apache. `.htaccess` meneruskan URL ke `index.php`. Router membaca path dan memilih route dari whitelist. Template header dan sidebar dimuat, file module menjalankan fitur dengan bantuan class library jika diperlukan, kemudian template footer melengkapi halaman dan HTML dikirim ke browser.

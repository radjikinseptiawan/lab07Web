# Nama: Radjikin Septiawan
# NIM : 312410071
# Kelas :TI 24 A1

## 💻 Penjelasan Kode Latihan Lab07web

### 1\. File Utama (dengan Formulir)

File pertama menggabungkan kode **HTML** dasar dengan **PHP** untuk menampilkan data diri dan memproses *input* formulir.

-----

### A. Tampilan Data Diri (PHP Inline)

Bagian ini menggunakan sintaks *short echo tag* **`<?= ... ?>`** di dalam HTML untuk mencetak nilai variabel PHP langsung ke halaman.

  * **HTML & PHP:**
    ```html
    <h4>Nama : </h4><p><?= $nama = "Radjikin Septiawan";?></p>
    <h4>NIM :</h4><p><?= $nim = 312410071?></p>
    <h4>Matkul : </h4><p><?= $matkul = "Pemrograman Web1";?></p>
    ```
  * **Fungsi:** Mendefinisikan dan menampilkan variabel **`$nama`**, **`$nim`**, dan **`$matkul`** di halaman web.

### B. Formulir Pengiriman Data (HTML)

Ini adalah formulir **HTML** yang digunakan untuk mengirim data ke file lain.

  * **HTML:**
    ```html
    <form action="feature.php" method="POST">
        <label for="nama">Nama: </label>
        <input type="text" name="nama">
        <input type="submit" value="kirim">
    </form>
    ```
  * **Fungsi:**
      * **`action="feature.php"`**: Menentukan bahwa data formulir akan dikirim ke file **`feature.php`**.
      * **`method="POST"`**: Menentukan metode pengiriman data adalah **POST** (data dikirim di balik layar, tidak terlihat di URL).
      * **`name="nama"`**: Memberi nama pada *input* teks, yang akan digunakan di PHP untuk mengambil nilainya (**`$_POST['nama']`**).

### C. Pemrosesan Data Formulir (PHP)

Blok kode PHP ini memproses data setelah formulir dikirim.

  * **PHP:**
    ```php
    <?php
        if($_SERVER["REQUEST_METHOD"] === "POST"){
            echo 'Selamat Datang ' . $_POST["nama"];    
        }
    ?>
    ```
  * **Fungsi:**
      * **`if($_SERVER["REQUEST_METHOD"] === "POST")`**: Mengecek apakah halaman diakses karena adanya **pengiriman formulir** menggunakan metode POST.
      * **`echo 'Selamat Datang ' . $_POST["nama"];`**: Jika formulir telah dikirim, kode akan mencetak pesan "Selamat Datang" diikuti dengan nilai yang di-*input* pada kolom bernama **`nama`** (**`$_POST["nama"]`**).

-----

### 2\. File `feature.php`

File ini berisi berbagai contoh operasi **PHP** seperti perhitungan, struktur kontrol (**`if...elseif...else`** dan **`switch`**), dan perulangan (**`for`** dan **`do...while`**).

-----

### A. Perhitungan Gaji

Contoh operasi aritmatika dasar di PHP.

  * **PHP:**
    ```php
    $gaji = 100000;
    $pajak = 0.1;
    $thp = $gaji - ($gaji*$pajak);
    echo "GAJI SEBELUM PAJAK = Rp. $gaji";
    echo "GAJI SETELAH PAJAK = Rp. $thp"
    ```
  * **Fungsi:** Menghitung **Take Home Pay (`$thp`)** dengan mengurangi pajak **10%** (`$pajak = 0.1`) dari gaji awal (`$gaji = 100000`). Hasilnya dicetak ke layar.

### B. Struktur Kontrol (Percabangan)

Bagian ini menunjukkan cara menggunakan pernyataan bersyarat untuk menentukan nama hari.

  * **Percabangan `if...elseif...else`:**
    ```php
    $nama_hari = date("l");
    if ($nama_hari == "Sunday") { /* ... */ } 
    elseif ($nama_hari == "Monday") { /* ... */ } 
    else { /* ... */ }
    ```
      * Mendapatkan nama hari saat ini (`date("l")`) dan menerjemahkannya ke **"Minggu"**, **"Senin"**, atau **"Selasa"** (jika bukan keduanya).
  * **Percabangan `switch`:**
    ```php
    switch ($nama_hari) {
        case "Sunday": /* ... */; break;
        case "Monday": /* ... */; break;
        case "Tuesday": /* ... */; break;
        default: /* ... */;
    }
    ```
      * Melakukan fungsi yang sama dengan `if...elseif...else`, namun menggunakan struktur `switch` yang lebih ringkas untuk kasus dengan banyak kondisi.

### C. Struktur Kontrol (Perulangan)

Bagian ini mendemonstrasikan tiga jenis perulangan untuk mencetak angka 1 hingga 10 atau sebaliknya.

  * **Perulangan `for` (Menaik):**
    ```php
    for ($i=1; $i<=10; $i++) {
        echo "Perulangan ke: " . $i . '<br />';
    }
    ```
      * Mencetak angka dari **1 sampai 10**.
  * **Perulangan `for` (Menurun):**
    ```php
    for ($i=10; $i>=1; $i--) {
        echo "Perulangan ke: " . $i . '<br />';
    }
    ```
      * Mencetak angka dari **10 sampai 1**.
  * **Perulangan `do...while`:**
    ```php
    $i=1;
    do {
        echo "Perulangan ke: " . $i . '<br />';
        $i++;
    } while ($i<=10);
    ```
      * Mencetak angka dari **1 sampai 10**. Perulangan ini menjamin bahwa blok kode akan dieksekusi **minimal satu kali** sebelum kondisi diuji.
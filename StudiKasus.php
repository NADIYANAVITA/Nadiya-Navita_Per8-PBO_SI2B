<?php
// Custom Exception class
// Membuat kelas exception sendiri bernama EmailException untuk menangani error khusus email
class EmailException extends Exception {}

// Array email untuk dicek
// Menyimpan daftar email yang akan divalidasi
$emails = [
    "lab4a@polsub.ac.id",
    "lab4b@polsub.ac.id",
    "lab4c@polsub.ac.id",
    "lab4d@polsub.ac.id",
    "lab5a@polsub.ac.id",
    "lab5b@polsub.ac.id",
    "lab5c@polsub.ac.id",
    "someone@example.com"
];

// Variabel penghitung
// Menyimpan jumlah email valid untuk lab4, lab5, dan jumlah email tidak valid
$validLab4 = 0;
$validLab5 = 0;
$invalidCount = 0;

// Loop untuk setiap email
foreach($emails as $email) {
    try {
        // Cek format email menggunakan filter_var
        // FILTER_VALIDATE_EMAIL memastikan email sesuai format standar
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Jika format salah, lempar exception khusus
            throw new EmailException("tidak valid E-mail address");
        }

        // Cek apakah email mengandung kata 'lab4'
        // strpos mencari posisi kata 'lab4' di dalam string email
        if (strpos($email, "lab4") !== false) {
            // Jika ada, tampilkan pesan dan tambahkan hitungan validLab4
            echo "$email mengandung kata 'lab4' dan E-mail valid<br>";
            $validLab4++;
        }
        // Cek apakah email mengandung kata 'lab5'
        elseif (strpos($email, "lab5") !== false) {
            // Jika ada, tampilkan pesan dan tambahkan hitungan validLab5
            echo "$email mengandung kata 'lab5' dan E-mail valid<br>";
            $validLab5++;
        }
        // Jika email valid tapi tidak mengandung lab4/lab5
        else {
            // Lempar exception karena email valid tapi tidak sesuai kriteria lab4/lab5
            throw new EmailException("$email tidak mengandung kata 'lab4/lab5' dan tidak valid");
        }
    } catch (EmailException $e) {
        // Menangkap exception yang dilempar dan menampilkan pesan error
        echo "Error caught: " . $e->getMessage() . "<br>";
        // Tambahkan jumlah email tidak valid
        $invalidCount++;
    }
}

// Tampilkan jumlah email lab4, lab5, dan yang tidak valid
echo "<br>Terdapat $validLab4 email lab 4 dan $validLab5 email lab 5<br>";
echo "Terdapat $invalidCount email bukan lab4/5<br>";
?>



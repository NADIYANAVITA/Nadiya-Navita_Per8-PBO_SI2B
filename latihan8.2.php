<?php
class BankAccount // Mendefinisikan kelas bernama BankAccount
{
    private $accountNumber; // Properti privat untuk menyimpan nomor akun
    private $balance;       // Properti privat untuk menyimpan saldo akun

    // Konstruktor: dijalankan otomatis saat objek dibuat
    public function __construct($accountNumber,$balance) {
        $this->accountNumber = $accountNumber; // Menetapkan nilai nomor akun
        $this->balance = $balance;             // Menetapkan nilai saldo akun
    }

    // Magic method __toString(): dipanggil otomatis saat objek diperlakukan sebagai string
    public function __toString()
    {
        // Mengembalikan representasi string dari objek BankAccount
        return "Bank Account: $this->accountNumber. <br /> Balance: $$this->balance";
    }
}

// Membuat objek baru dari kelas BankAccount dengan nomor akun dan saldo awal
$account = new BankAccount('123456789', 100);

// Menampilkan objek sebagai string, otomatis memanggil __toString()
echo $account;

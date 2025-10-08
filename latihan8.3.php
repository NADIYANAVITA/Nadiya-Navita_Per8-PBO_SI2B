<?php
class Str // Mendefinisikan kelas bernama Str
{
    private $s = ''; // Properti privat untuk menyimpan string

    // Array asosiatif untuk memetakan nama metode ke fungsi string bawaan PHP
    private $functions = [
        'length' => 'strlen',
        'upper' => 'strtoupper',
        'lower' => 'strtolower'
        // map more method to functions
    ];

    // Konstruktor untuk menginisialisasi nilai string saat objek dibuat
    public function __construct(string $s)
    {
        $this->s = $s; // Menyimpan nilai string ke properti $s
    }

    // Magic method __call() dipanggil saat metode yang tidak ada dipanggil
    public function __call($method, $args)
    {
        // Mengecek apakah metode yang dipanggil ada dalam daftar $functions
        if (!in_array($method, array_keys($this->functions))) {
            throw new BadMethodCallException(); // Jika tidak ada, lempar pengecualian
        }

        // Menambahkan string ($this->s) ke awal daftar argumen fungsi
        array_unshift($args, $this->s);

        // Memanggil fungsi bawaan PHP yang sesuai dengan metode yang dipetakan
        return call_user_func_array($this->functions[$method], $args);
    }
}

// Membuat objek baru dari kelas Str dengan isi string 'Hello, World!'
$s = new Str('Hello, World!');

// Memanggil metode upper() untuk mengubah huruf menjadi kapital
echo $s->upper() . '<br>';

// Memanggil metode lower() untuk mengubah huruf menjadi kecil
echo $s->lower() . '<br>';

// Memanggil metode length() untuk menghitung panjang string
echo $s->length() . '<br>';
?>

<?php
class Comparator // Mendefinisikan kelas bernama Comparator
{
    private $key; // Properti privat untuk menyimpan kunci perbandingan (misalnya 'name' atau 'credit')

    // Konstruktor untuk menginisialisasi nilai kunci perbandingan
    public function __construct(string $key)
    {
        $this->key = $key; // Menetapkan nilai kunci ke properti $key
    }

    // Magic method __invoke() memungkinkan objek dipanggil seperti fungsi
    public function __invoke($a, $b)
    {
        // Operator spaceship (<=>) membandingkan dua nilai
        // Mengembalikan -1 jika $a < $b, 0 jika sama, dan 1 jika $a > $b
        return $a[$this->key] <=> $b[$this->key];
    }
}

// Membuat array asosiatif berisi data pelanggan
$customers = [
    ['id' => 1, 'name' => 'John', 'credit' => 20000],
    ['id' => 3, 'name' => 'Alice', 'credit' => 10000],
    ['id' => 2, 'name' => 'Bob', 'credit' => 15000]
];

// Mengurutkan pelanggan berdasarkan nama menggunakan objek Comparator sebagai fungsi pembanding
usort($customers, new Comparator('name'));
print_r($customers); // Menampilkan hasil pengurutan berdasarkan nama

// Mengurutkan pelanggan berdasarkan nilai kredit menggunakan objek Comparator
usort($customers, new Comparator('credit'));
print_r($customers); // Menampilkan hasil pengurutan berdasarkan kredit
?>

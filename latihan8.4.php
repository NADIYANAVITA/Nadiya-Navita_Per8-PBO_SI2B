<?php
class Str // Mendefinisikan kelas bernama Str
{
    // Properti statis yang berisi daftar metode dan fungsi bawaan PHP yang dipetakan
    private static $methods = [
        'upper' => 'strtoupper',   // untuk mengubah huruf menjadi kapital
        'lower' => 'strtolower',   // untuk mengubah huruf menjadi kecil
        'len' => 'strlen'          // untuk menghitung panjang string
    ];

    // Magic method __callStatic() dipanggil otomatis saat metode statis yang tidak ada dipanggil
    public static function __callStatic(string $method, array $parameters)
    {
        // Mengecek apakah nama metode ada di dalam daftar $methods
        if (!array_key_exists($method, self::$methods)) {
            // Jika tidak ditemukan, lemparkan exception
            throw new Exception('The ' . $method . ' is not supported.');
        }

        // Jika ada, panggil fungsi bawaan PHP yang sesuai dengan parameter yang diberikan
        return call_user_func_array(self::$methods[$method], $parameters);
    }
}

// Memanggil metode statis lower() -> memanggil strtolower('Hello')
echo Str::lower('Hello') . '<br>';

// Memanggil metode statis upper() -> memanggil strtoupper('Hello')
echo Str::upper('Hello') . '<br>';

// Memanggil metode statis len() -> memanggil strlen('Hello')
echo Str::len('Hello') . '<br>';
?>

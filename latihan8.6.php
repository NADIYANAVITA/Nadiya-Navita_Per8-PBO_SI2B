<?php
class Address
{
    public $street;   // Properti untuk menyimpan nama jalan
    public $city;     // Properti untuk menyimpan nama kota
}

class Person
{
    public $name;      // Properti untuk menyimpan nama orang
    public $address;   // Properti untuk menyimpan objek alamat (Address)

    // Konstruktor yang dijalankan saat objek Person dibuat
    public function __construct($name)
    {
        $this->name = $name;           // Mengisi properti nama dengan nilai parameter
        $this->address = new Address(); // Membuat objek baru dari class Address untuk properti address
    }

    // Magic method __clone() dipanggil secara otomatis saat objek dikloning
    public function __clone()
    {
        // Melakukan deep copy dengan cara mengkloning objek address juga
        $this->address = clone $this->address;
    }
}

$bob = new Person('Bob'); // Membuat objek baru bernama $bob dari class Person
$bob->address->street = 'North 1st Street'; // Mengisi properti street dari address milik Bob
$bob->address->city = 'San Jose';           // Mengisi properti city dari address milik Bob

$alex = clone $bob; // Membuat salinan (clone) dari objek $bob ke objek $alex
$alex->name = 'Alex'; // Mengubah nama dari objek hasil clone menjadi Alex
$alex->address->street = '1 Apple Park Way'; // Mengubah street milik Alex (tidak memengaruhi Bob karena deep copy)
$alex->address->city = 'Cupertino';          // Mengubah city milik Alex (tidak memengaruhi Bob)

var_dump($bob);  // Menampilkan struktur dan isi dari objek $bob
var_dump($alex); // Menampilkan struktur dan isi dari objek $alex
?>

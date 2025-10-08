<?php

// Class HtmlElement: merepresentasikan elemen HTML secara dinamis
class HtmlElement
{
    // Array untuk menyimpan atribut HTML secara dinamis (misal id, class, style, dsb.)
    private $attributes = [];

    // Nama tag HTML (misal 'div', 'p', 'article')
    private $tag;

    // Constructor: menerima nama tag saat membuat objek
    public function __construct($tag)
    {
        $this->tag = $tag;
    }

    // Magic method __set: dipanggil saat property yang tidak ada di class di-set
    // Menyimpan nama dan nilai property ke dalam array $attributes
    public function __set($name, $value)
    {
        $this->attributes[$name] = $value;
    }

    // Magic method __get: dipanggil saat membaca property yang tidak ada di class
    // Mengambil nilai property dari array $attributes jika ada
    public function __get($name)
    {
        if (array_key_exists($name, $this->attributes)) {
            return $this->attributes[$name];
        }
    }

    // Method untuk menghasilkan HTML lengkap
    // Parameter $innerHTML optional, berisi konten di dalam tag
    public function html($innerHTML = '')
    {
        // Membuat tag awal
        $html = "<{$this->tag}>";

        // Menambahkan semua atribut ke tag
        foreach ($this->attributes as $key => $value) {
            $html .= ' ' . $key . '="' . $value . '"';
        }

        // Tutup tag awal
        $html .= '>';

        // Menambahkan konten di dalam tag
        $html .= $innerHTML;

        // Menambahkan tag penutup
        $html .= "</{$this->tag}>";

        return $html;
    }
}

// Membuat objek HtmlElement dengan tag 'article'
$article = new HtmlElement('article');

// Menambahkan atribut dinamis menggunakan magic method __set
$article->id = 'main';
$article->class = 'light';

// Menampilkan atribut yang sudah diset menggunakan magic method __get
echo $article->class."<br />"; // output: light
echo $article->id;             // output: main

?>

<?php

class Produk extends Model {
    public $id;
    public $nama;
    public $harga;
    public $gambar;
    public $deskripsi;

    public function __construct($id, $nama, $harga, $deskripsi = '', $gambar = '') {
        $this->id = $id;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->deskripsi = $deskripsi;
        $this->gambar = $gambar;
    }

    public function tampilkanInfo() {
        return "{$this->nama} - Rp" . number_format($this->harga);
    }
}

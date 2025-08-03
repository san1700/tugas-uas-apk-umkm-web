<?php
class Makanan extends Produk {
    public function tampilkanInfo() {
        return "Makanan: " . parent::tampilkanInfo();
    }
}

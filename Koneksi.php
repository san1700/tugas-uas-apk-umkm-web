<?php
class Koneksi {
    private static $conn;
    private static $DB_HOST = "localhost";
    private static $DB_USER = "root";
    private static $DB_PASS = "";
    private static $DB_NAME = "umkm";
    
    public static function getConnection() {
        if (!self::$conn) {
            self::$conn = new mysqli(self::$DB_HOST,
            self::$DB_USER,
            self::$DB_PASS,
            self::$DB_NAME,
        );
            if (self::$conn->connect_error) {
                die("Koneksi gagal: " . self::$conn->connect_error);
            }
        }
        return self::$conn;
    }

}

<?php
require_once __DIR__ . '/config/database.php';

use Config\Database;

$db = new Database();
$conn = $db->connect();

if ($conn) {
    echo "Koneksi database berhasil!";
} else {
    echo "Koneksi gagal!";
}
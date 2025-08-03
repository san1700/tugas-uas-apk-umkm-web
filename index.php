<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

require 'autoload.php';

$controller = new ProdukController();
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'tambah':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->store($_POST);
        } else {
            $controller->create();
        }
        break;

    case 'edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->update($_GET['id'], $_POST);
        } else {
            $controller->edit($_GET['id']);
        }
        break;

    case 'hapus':
        $id = $_GET['id'] ?? null;
        if ($id !== null) {
            $controller->hapus($id);
        }
        break;

    default:
        // Ambil filter dan pagination
        $search = $_GET['search'] ?? '';
        $jenis  = $_GET['jenis'] ?? '';
        $page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;

        $controller->index($search, $jenis, $page);
        break;
}

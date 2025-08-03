<?php

class ProdukController {
    public $produkList = [];

    public function index($search = '', $jenisFilter = '', $page = 1, $perPage = 5) {
        $conn = Koneksi::getConnection();
        $offset = ($page - 1) * $perPage;

        // Query filter
        $where = "WHERE 1";
        if (!empty($search)) {
            $search = $conn->real_escape_string($search);
            $where .= " AND nama LIKE '%$search%'";
        }
        if (!empty($jenisFilter)) {
            $jenisFilter = $conn->real_escape_string($jenisFilter);
            $where .= " AND jenis = '$jenisFilter'";
        }

        // Total data
        $countResult = $conn->query("SELECT COUNT(*) as total FROM produk $where");
        $totalRows = $countResult->fetch_assoc()['total'];
        $totalPages = ceil($totalRows / $perPage);

        // Ambil data terbatas
        $sql = "SELECT * FROM produk $where ORDER BY id DESC LIMIT $perPage OFFSET $offset";
        $result = $conn->query($sql);

        $this->produkList = [];
        while ($row = $result->fetch_assoc()) {
            $id         = $row['id'];
            $nama       = $row['nama'];
            $harga      = $row['harga'];
            $jenis      = $row['jenis'];
            $deskripsi  = $row['deskripsi'] ?? '';
            $gambar     = $row['gambar'] ?? '';

            if ($jenis === 'makanan') {
                $produk = new Makanan($id, $nama, $harga, $deskripsi, $gambar);
            } elseif ($jenis === 'kerajinan') {
                $produk = new Kerajinan($id, $nama, $harga, $deskripsi, $gambar);
            } else {
                $produk = new Produk($id, $nama, $harga, $deskripsi, $gambar);
            }

            $this->produkList[] = $produk;
        }

        $currentPage = $page;
        include 'view/daftar_produk.php';
    }

    public function create() {
        include 'view/tambah_produk.php';
    }

    public function store($data) {
        $nama      = $data['nama'];
        $harga     = $data['harga'];
        $jenis     = $data['jenis'];
        $deskripsi = $data['deskripsi'] ?? '';

        $gambarPath = null;
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $gambarName = uniqid() . '_' . $_FILES['gambar']['name'];
            $targetPath = 'uploads/' . $gambarName;
            move_uploaded_file($_FILES['gambar']['tmp_name'], $targetPath);
            $gambarPath = $targetPath;
        }

        $conn = Koneksi::getConnection();
        $stmt = $conn->prepare("INSERT INTO produk (nama, harga, jenis, deskripsi, gambar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sisss", $nama, $harga, $jenis, $deskripsi, $gambarPath);

        if ($stmt->execute()) {
            session_start();
            $_SESSION['success'] = "Produk berhasil ditambahkan.";
            header("Location: index.php");
            exit();
        } else {
            echo "Gagal menyimpan produk: " . $conn->error;
        }
    }

    public function hapus($id) {
        $conn = Koneksi::getConnection();
        $stmt = $conn->prepare("DELETE FROM produk WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            session_start();
            $_SESSION['success'] = "Produk berhasil dihapus.";
            header("Location: index.php");
            exit();
        } else {
            echo "Gagal menghapus produk: " . $conn->error;
        }
    }

    public function edit($id) {
        $conn = Koneksi::getConnection();
        $stmt = $conn->prepare("SELECT * FROM produk WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $produk = $result->fetch_assoc();

        include 'view/edit_produk.php';
    }

    public function update($id, $data) {
        $nama      = $data['nama'];
        $harga     = $data['harga'];
        $jenis     = $data['jenis'];
        $deskripsi = $data['deskripsi'] ?? '';

        $conn = Koneksi::getConnection();

        $gambarPath = $data['gambar_lama'] ?? null;
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $gambarName = uniqid() . '_' . $_FILES['gambar']['name'];
            $targetPath = 'uploads/' . $gambarName;
            move_uploaded_file($_FILES['gambar']['tmp_name'], $targetPath);
            $gambarPath = $targetPath;
        }

        $stmt = $conn->prepare("UPDATE produk SET nama=?, harga=?, jenis=?, deskripsi=?, gambar=? WHERE id=?");
        $stmt->bind_param("sisssi", $nama, $harga, $jenis, $deskripsi, $gambarPath, $id);

        if ($stmt->execute()) {
            session_start();
            $_SESSION['success'] = "Produk berhasil diperbarui.";
            header("Location: index.php");
            exit();
        } else {
            echo "Gagal mengupdate produk: " . $conn->error;
        }
    }
}

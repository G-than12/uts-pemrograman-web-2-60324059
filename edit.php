<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Kategori - UTS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php
    require_once 'config/database.php';

    // Ambil ID dari GET & Validasi
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        $_SESSION['error'] = "ID Kategori tidak ditemukan.";
        header("Location: index.php");
        exit();
    }

    $id = (int)$_GET['id'];
    $errors = [];

    // Retrieve data jika belum di-submit
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $stmt = $conn->prepare("SELECT * FROM kategori WHERE id_kategori = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $_SESSION['error'] = "Data kategori tidak ditemukan di database.";
            header("Location: index.php");
            exit();
        }

        $data = $result->fetch_assoc();
        $kode = $data['kode_kategori'];
        $nama = $data['nama_kategori'];
        $deskripsi = $data['deskripsi'];
        $status = $data['status'];
        $stmt->close();
    }

    // Proses Update POST
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $kode = escape($conn, $_POST['kode_kategori']);
        $nama = escape($conn, $_POST['nama_kategori']);
        $deskripsi = escape($conn, $_POST['deskripsi']);
        $status = escape($conn, $_POST['status']);

        // Validasi sama dengan Create
        if (empty($kode)) {
            $errors[] = "Kode Kategori wajib diisi.";
        } elseif (strlen($kode) < 4 || strlen($kode) > 10) {
            $errors[] = "Kode Kategori harus 4-10 karakter.";
        } elseif (substr($kode, 0, 4) !== 'KAT-') {
            $errors[] = "Kode Kategori harus diawali dengan 'KAT-'.";
        } else {
            // Cek Duplikasi Kode (Exclude ID saat ini)
            $stmt_check = $conn->prepare("SELECT id_kategori FROM kategori WHERE kode_kategori = ? AND id_kategori != ?");
            $stmt_check->bind_param("si", $kode, $id);
            $stmt_check->execute();
            $stmt_check->store_result();
            if ($stmt_check->num_rows > 0) {
                $errors[] = "Kode Kategori sudah digunakan oleh kategori lain.";
            }
            $stmt_check->close();
        }

        if (empty($nama)) {
            $errors[] = "Nama Kategori wajib diisi.";
        } elseif (strlen($nama) < 3 || strlen($nama) > 50) {
            $errors[] = "Nama Kategori harus 3-50 karakter.";
        }

        if (!empty($deskripsi) && strlen($deskripsi) > 200) {
            $errors[] = "Deskripsi maksimal 200 karakter.";
        }
        if ($status !== 'Aktif' && $status !== 'Nonaktif') {
            $errors[] = "Status tidak valid.";
        }

        // Proses Update
        if (empty($errors)) {
            $stmt = $conn->prepare("UPDATE kategori SET kode_kategori=?, nama_kategori=?, deskripsi=?, status=? WHERE id_kategori=?");
            $stmt->bind_param("ssssi", $kode, $nama, $deskripsi, $status, $id);

            if ($stmt->execute()) {
                $_SESSION['success'] = "Kategori berhasil diperbarui!";
                header("Location: index.php");
                exit();
            } else {
                $errors[] = "Gagal mengupdate data: " . $stmt->error;
            }
            $stmt->close();
        }
    }
    ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning">
                        <h4 class="mb-0">Edit Kategori</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error) echo "<li>$error</li>"; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label>Kode Kategori</label>
                                <input type="text" name="kode_kategori" class="form-control" value="<?= htmlspecialchars($kode) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label>Nama Kategori</label>
                                <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($nama) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label>Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($deskripsi) ?></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="d-block mb-2">Status</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" value="Aktif" <?= ($status == 'Aktif') ? 'checked' : '' ?>>
                                    <label class="form-check-label">Aktif</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" value="Nonaktif" <?= ($status == 'Nonaktif') ? 'checked' : '' ?>>
                                    <label class="form-check-label">Nonaktif</label>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-warning">Update Data</button>
                                <a href="index.php" class="btn btn-secondary">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
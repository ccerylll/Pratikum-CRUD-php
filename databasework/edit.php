<?php
include "koneksi.php";

// ambil data sesuai id
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM datamahasiswa WHERE id=$id");
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        echo "Data tidak ditemukan!";
        exit;
    }
}

// jika form disubmit
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_mhs = mysqli_real_escape_string($conn, $_POST['no_mhs']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);

    // jika user upload foto baru
    if (!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        move_uploaded_file($tmp, "img/" . $foto);
    } else {
        $foto = $data['foto']; // pakai foto lama
    }

    // update data
    $update = mysqli_query($conn, "UPDATE datamahasiswa SET 
        nama='$nama', 
        no_mhs='$no_mhs', 
        email='$email', 
        jurusan='$jurusan', 
        foto='$foto' 
        WHERE id=$id");

    if ($update) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='tampil.php';</script>";
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h2>Edit Data Mahasiswa</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

        Nama : <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required><br>
        No Mhs : <input type="text" name="no_mhs" value="<?php echo $data['no_mhs']; ?>" required><br>
        Email : <input type="email" name="email" value="<?php echo $data['email']; ?>" required><br>
        Jurusan : <input type="text" name="jurusan" value="<?php echo $data['jurusan']; ?>" required><br>
        Foto : <input type="file" name="foto"><br>
        <img src="img/<?php echo $data['foto']; ?>" width="100"><br><br>

        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>

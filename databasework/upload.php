<?php
include 'koneksi.php';
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $no_mhs = $_POST['no_mhs'];
    $email = $_POST['email'];
    $jurusan = $_POST['jurusan'];

    // Handle file upload
    $foto = $_FILES['foto']['name'];
    $foto_tmp = $_FILES['foto']['tmp_name'];
    move_uploaded_file($foto_tmp, "img/" . $foto);

    $sql = "INSERT INTO datamahasiswa (nama, no_mhs, email, jurusan, foto) VALUES ('$nama', '$no_mhs', '$email', '$jurusan', '$foto')";
    
    if (mysqli_query($conn, $sql)) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Tambah Mahasiswa</h2>

    <from method="post" enctype="multipart/form-data">
        Nama : <input type="text" name="nama" required><br>
        no_mhs : <input type="text" name="no_mhs" required><br>
        email : <input type="email" name="email" required><br>
        jurusan : <input type="text" name="jurusan" required><br>
        foto : <input type="file" name="foto" required><br>
        <button type="submit" name="submit">Tambah Data</button>
    </from>
    
    
</body>
</html>
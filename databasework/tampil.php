<?php
include 'koneksi.php';

$sql = "SELECT * FROM datamahasiswa";
$result = mysqli_query($conn, $sql);

$datamahasiswa = [];
if ($result) {
    $datamahasiswa = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

mysqli_close($conn);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    <a href="upload.php">Tambah Data Mahasiswa</a>
    <br><br>

    
    <?php if (count($datamahasiswa) > 0) : ?>
    <table border ="1" cellpading="5">
    <thead>
        <tr>
            <th>id</th>
            <th>nama</th>
            <th>no_mhs</th>
            <th>email</th>
            <th>jurusan</th>
            <th>foto</th>
        </tr>
    </thead>
    <tbody>
        <?php $i = 1; ?>
        <?php foreach ($datamahasiswa as $row): ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $row["nama"]; ?></td>
            <td><?php echo $row["no_mhs"]; ?></td>
            <td><?php echo $row["email"]; ?></td>
            <td><?php echo $row["jurusan"]; ?></td>
            <td><img src="img/<?php echo $row["foto"]; ?>" alt="" width="100"></td>
            <td> <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                 <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin Ingin Menghapus Data?');">Hapus</a>
        </tr>

        <?php $i++; ?>
    <?php endforeach; ?>
    </tbody>

    <?php else : ?>
        <p colspan="6">Tidak ada data</p>
    <?php endif; ?>
</body>
</html>
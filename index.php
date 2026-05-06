<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tugas</title>
</head>
<body>

    <h1>Tugas</h1>
    <h3>CRUD Sederhana</h3>

  
    <form method="POST">
        <input type="hidden" name="id" value="<?= $row['id']; ?>">
        <input type="text" name="nama" placeholder="Masukkan nama" value="<?= $row['nama']; ?>" required>
        <input type="text" name="npm" placeholder="Masukkan NPM" value="<?= $row['npm']; ?>" required>
        
        <?php if ($edit): ?>
            <button type="submit" name="update">Update</button>
        <?php else: ?>
            <button type="submit" name="tambah">Tambah</button>
        <?php endif; ?>
    </form>

    <br>

   
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NPM</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while($d = mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $d['nama']; ?></td>
                <td><?= $d['npm']; ?></td>
                <td>
                    <a href="?edit=<?= $d['id']; ?>">Edit</a>
                    <a href="?hapus=<?= $d['id']; ?>" onclick="return confirm('Hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>
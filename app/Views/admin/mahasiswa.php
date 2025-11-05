<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>
    <h1>Data Mahasiswa</h1>
    <form method="post" action="<?= site_url('admin/add_mahasiswa') ?>">
        <input type="text" name="nama" placeholder="Nama">
        <input type="number" name="semester" placeholder="Semester">
        <input type="text" name="jurusan" placeholder="Jurusan">
        <button type="submit">Tambah</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Semester</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mahasiswa as $m): ?>
                <tr>
                    <td><?= $m->nama ?></td>
                    <td><?= $m->semester ?></td>
                    <td><?= $m->jurusan ?></td>
                    <td>
                        <a href="<?= site_url('admin/edit_mahasiswa/' . $m->id) ?>">Edit</a>
                        <a href="<?= site_url('admin/delete_mahasiswa/' . $m->id) ?>">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>
</head>
<body>
    <h1>Data Mata Kuliah</h1>
    <form method="post" action="<?= site_url('admin/add_matakuliah') ?>">
        <input type="text" name="kode" placeholder="Kode">
        <input type="text" name="nama" placeholder="Nama">
        <input type="number" name="semester" placeholder="Semester">
        <button type="submit">Tambah</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Semester</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($matakuliah as $m): ?>
                <tr>
                    <td><?= $m->kode ?></td>
                    <td><?= $m->nama ?></td>
                    <td><?= $m->semester ?></td>
                    <td>
                        <a href="<?= site_url('admin/edit_matakuliah/' . $m->id) ?>">Edit</a>
                        <a href="<?= site_url('admin/delete_matakuliah/' . $m->id) ?>">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

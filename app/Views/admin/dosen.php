 <!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>
</head>
<body>
    <h1>Data Dosen</h1>
    <form method="post" action="<?= site_url('admin/add_dosen') ?>">
        <input type="text" name="nip" placeholder="NIP">
        <input type="text" name="nama" placeholder="Nama">
        <button type="submit">Tambah</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>NIP</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dosen as $d): ?>
                <tr>
                    <td><?= $d->nip ?></td>
                    <td><?= $d->nama ?></td>
                    <td>
                        <a href="<?= site_url('admin/edit_dosen/' . $d->id) ?>">Edit</a>
                        <a href="<?= site_url('admin/delete_dosen/' . $d->id) ?>">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>


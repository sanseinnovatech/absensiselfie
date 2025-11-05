<!DOCTYPE html>
<html>
<head>
    <title>Data Lokasi</title>
</head>
<body>
    <h1>Data Lokasi</h1>
    <form method="post" action="<?= site_url('admin/add_lokasi') ?>">
        <input type="text" name="nama" placeholder="Nama Lokasi">
        <input type="text" name="latitude" placeholder="Latitude">
        <input type="text" name="longitude" placeholder="Longitude">
        <button type="submit">Tambah</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>Nama Lokasi</th>
                <th>Latitude</th>
                <th>Longitude</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lokasi as $l): ?>
                <tr>
                    <td><?= $l->nama ?></td>
                    <td><?= $l->latitude ?></td>
                    <td><?= $l->longitude ?></td>
                    <td>
                        <a href="<?= site_url('admin/edit_lokasi/' . $l->id) ?>">Edit</a>
                        <a href="<?= site_url('admin/delete_lokasi/' . $l->id) ?>">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

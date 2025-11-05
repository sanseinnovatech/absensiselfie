<!DOCTYPE html>
<html>
<head>
    <title>Data Absensi</title>
</head>
<body>
    <h1>Data Absensi</h1>
    <table>
        <thead>
            <tr>
                <th>Mahasiswa</th>
                <th>Mata Kuliah</th>
                <th>Dosen</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Foto</th>
                <th>Latitude</th>
                <th>Longitude</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($absensi as $a): ?>
                <tr>
                    <td><?= $a->mahasiswa_id ?></td>
                    <td><?= $a->matakuliah_id ?></td>
                    <td><?= $a->dosen_id ?></td>
                    <td><?= $a->tanggal ?></td>
                    <td><?= $a->waktu ?></td>
                    <td><img src="<?= base_url('uploads/' . $a->foto_path) ?>" alt="Foto" width="100"></td>
                    <td><?= $a->latitude ?></td>
                    <td><?= $a->longitude ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

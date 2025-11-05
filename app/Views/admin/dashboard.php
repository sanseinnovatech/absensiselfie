<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
</head>
<body>
    <h1>Dashboard Admin</h1>
    <p>Jumlah Siswa: <?= $jumlah_siswa ?></p>
    <p>Jumlah Mata Kuliah: <?= $jumlah_matakuliah ?></p>
    <p>Pemantauan Absensi:</p>
    <table>
        <thead>
            <tr>
                <th>Mahasiswa</th>
                <th>Mata Kuliah</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($absensi as $a): ?>
                <tr>
                    <td><?= $a->mahasiswa_id ?></td>
                    <td><?= $a->matakuliah_id ?></td>
                    <td><?= $a->tanggal ?></td>
                    <td><?= $a->status ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

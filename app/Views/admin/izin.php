<!DOCTYPE html>
<html>
<head>
    <title>Data Izin</title>
</head>
<body>
    <h1>Data Izin</h1>
    <table>
        <thead>
            <tr>
                <th>Mahasiswa</th>
                <th>Dosen</th>
                <th>Alasan</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($izin as $i): ?>
                <tr>
                    <td><?= $i->mahasiswa_id ?></td>
                    <td><?= $i->dosen_id ?></td>
                    <td><?= $i->alasan ?></td>
                    <td><?= $i->status ?></td>
                    <td><?= $i->tanggal ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

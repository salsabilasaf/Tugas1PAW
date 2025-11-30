<?php
$username = "Salsa";
$data_file = 'data.json';

// Ambil data lama
$data = [
    "schedules" => [],
    "tasks" => []
];
if (file_exists($data_file)) {
    $data = json_decode(file_get_contents($data_file), true);
}

/* ---------------------- TAMBAH JADWAL ---------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_jadwal'])) {
    $baru = [
        'mata_kuliah' => $_POST['mataKuliah'],
        'hari' => $_POST['hari'],
        'jam_mulai' => $_POST['jamMulai'],
        'jam_selesai' => $_POST['jamSelesai'],
        'ruangan' => $_POST['ruangan'],
        'dosen' => $_POST['dosen'],
        'sks' => (int)$_POST['sks']
    ];

    $data['schedules'][] = $baru;
    file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: index.html");
    exit;
}

/* ---------------------- HAPUS JADWAL ---------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_jadwal'])) {
    $idx = (int)$_POST['hapus_jadwal'];

    if (isset($data['schedules'][$idx])) {
        array_splice($data['schedules'], $idx, 1);
        file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));
    }

    header("Location: index.html");
    exit;
}

/* ---------------------- TAMBAH TUGAS ---------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_tugas'])) {
    $baru = [
        'judul' => $_POST['tugas'],
        'deadline' => $_POST['deadline'],
        'status' => 'Belum Selesai'
    ];

    $data['tasks'][] = $baru;
    file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: index.html");
    exit;
}

/* ---------------------- SELESAIKAN TUGAS ---------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selesai'])) {
    $idx = (int)$_POST['selesai'];
    $data['tasks'][$idx]['status'] = 'Selesai';
    file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: index.html");
    exit;
}

/* ---------------------- BATALKAN TUGAS ---------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['batalkan'])) {
    $idx = (int)$_POST['batalkan'];
    $data['tasks'][$idx]['status'] = 'Belum Selesai';
    file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: index.html");
    exit;
}

/* ---------------------- KIRIM DATA KE INDEX.HTML ---------------------- */
header("Content-Type: application/json");
echo json_encode($data);
exit;
?>

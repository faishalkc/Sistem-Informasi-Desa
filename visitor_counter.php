<?php
// File JSON yang menyimpan data pengunjung
$json_file = 'data/visitor_data.json';

// Fungsi untuk membaca dan mengupdate data pengunjung dari file JSON
function updateVisitorData($json_file, $field) {
    // Baca data dari file JSON
    $data = json_decode(file_get_contents($json_file), true);

    // Update data untuk hari ini
    $today_field = date('Ymd');
    if (!isset($data[$today_field])) {
        $data[$today_field] = 0;
    }
    $data[$today_field]++;

    // Update data untuk kemarin
    $yesterday_field = date('Ymd', strtotime('yesterday'));
    if (!isset($data[$yesterday_field])) {
        $data[$yesterday_field] = 0;
    }

    // Simpan kembali ke file JSON
    file_put_contents($json_file, json_encode($data, JSON_PRETTY_PRINT));

    // Return jumlah pengunjung untuk hari ini
    return $data[$today_field];
}

// Tambahkan pengunjung untuk hari ini
$visits_today = updateVisitorData($json_file, 'visits');

// Hitung total pengunjung
$data = json_decode(file_get_contents($json_file), true);
$total_visits = array_sum($data);

// Ambil data untuk kemarin
$yesterday_field = date('Ymd', strtotime('yesterday'));
$visits_yesterday = isset($data[$yesterday_field]) ? $data[$yesterday_field] : 0;

// Tampilkan data
echo json_encode([
    "today" => $visits_today,
    "yesterday" => $visits_yesterday,
    "total" => $total_visits
]);
?>

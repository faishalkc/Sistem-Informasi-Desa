<?php
include "admin/koneksi.php";
$title = 'Jadwal Solat';
include 'header.php';

// Fungsi untuk mendapatkan data jadwal solat untuk bulan dan tahun yang ditentukan
function getPrayerTimes($city, $country, $month, $year)
{
    $cache_file = "data/prayer_times_${year}${month}.json"; // Nama file cache untuk bulan dan tahun yang ditentukan

    // Cek apakah file JSON sudah ada dan masih valid
    if (file_exists($cache_file) && time() - filemtime($cache_file) < (date('t', strtotime("$year-$month-01")) * 24 * 60 * 60)) {
        // Baca data dari file JSON
        $prayerTimes = json_decode(file_get_contents($cache_file), true);
    } else {
        // File JSON tidak ada atau sudah kadaluarsa, ambil dari API
        $prayerTimes = fetchAndSavePrayerTimesFromAPI($city, $country, $month, $year, $cache_file);
    }

    return $prayerTimes;
}

// Fungsi untuk mengambil dan menyimpan data jadwal solat dari API ke file JSON
function fetchAndSavePrayerTimesFromAPI($city, $country, $month, $year, $cache_file)
{
    // Array untuk menyimpan data jadwal solat
    $prayerTimes = [];

    // Hitung tanggal awal dan akhir bulan yang ditentukan
    $current_date_month = "$year-$month-01"; // Tanggal awal bulan yang ditentukan
    $last_day_of_month = date('t', strtotime($current_date_month)); // Tanggal terakhir bulan yang ditentukan
    $end_date = date('Y-m-' . $last_day_of_month, strtotime($current_date_month));

    // Loop untuk setiap hari dalam bulan yang ditentukan
    $current_date = $current_date_month; // Mulai dari tanggal awal bulan yang ditentukan
    while (strtotime($current_date) <= strtotime($end_date)) {
        $api_params = [
            'city' => $city,
            'country' => $country,
            'method' => 20, // Metode perhitungan waktu sholat (misalnya, metode 20 untuk Kementerian Agama Republik Indonesia)
            'school' => 0, // Madhab (misalnya, madhab 0 untuk Shafi'i)
            'month' => $month,
            'year' => $year
        ];

        $api_url = 'http://api.aladhan.com/v1/calendarByCity/' . $year . '/' . $month . '?' . http_build_query($api_params);

        // Ambil respons dari API
        $response = file_get_contents($api_url);
        $data = json_decode($response, true);

        // Cek jika respons valid dan ambil data jadwal solat
        if ($data && isset($data['data'][0])) {
            $day_data = $data['data']; // Ambil semua data untuk bulan ini

            // Loop untuk setiap data hari
            foreach ($day_data as $day) {
                // Ambil nama hari dari tanggal dan terjemahkan ke bahasa Indonesia
                $day_name = date('l', strtotime($day['date']['gregorian']['date']));
                $day_name_indonesian = translateDayToIndonesian($day_name);

                // Ambil waktu solat dari data
                $imsak = $day['timings']['Imsak'];
                $subuh = $day['timings']['Fajr'];
                $dzhuhur = $day['timings']['Dhuhr'];
                $ashar = $day['timings']['Asr'];
                $maghrib = $day['timings']['Maghrib'];
                $isya = $day['timings']['Isha'];

                // Tambahkan data ke dalam array $prayerTimes
                $prayerTimes[] = [
                    'date' => $day['date']['gregorian']['date'],
                    'day' => $day_name_indonesian,
                    'imsak' => $imsak,
                    'subuh' => $subuh,
                    'dzhuhur' => $dzhuhur,
                    'ashar' => $ashar,
                    'maghrib' => $maghrib,
                    'isya' => $isya,
                    'location' => $city,
                ];
            }
        }

        // Tambahkan 1 bulan ke tanggal saat ini
        $current_date = date('Y-m-d', strtotime($current_date . ' +1 month'));
    }

    // Simpan data ke dalam cache
    file_put_contents($cache_file, json_encode($prayerTimes));

    return $prayerTimes;
}

// Fungsi untuk menerjemahkan nama hari ke bahasa Indonesia
function translateDayToIndonesian($day_name)
{
    $days_in_indonesian = [
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu',
        'Sunday' => 'Minggu'
    ];

    return isset($days_in_indonesian[$day_name]) ? $days_in_indonesian[$day_name] : $day_name;
}

// Variabel untuk menerjemahkan nama bulan ke bahasa Indonesia
$months_in_indonesian = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
];

// Ambil parameter bulan dan tahun dari URL, atau gunakan bulan dan tahun saat ini jika tidak ada
$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');

// Panggil fungsi untuk mendapatkan data jadwal solat
$city = 'Pontianak'; // Ganti dengan nama kota Anda, misalnya Pontianak untuk lokasi ini
$country = 'Indonesia'; // Ganti dengan nama negara Anda, misalnya Indonesia
$prayerTimes = getPrayerTimes($city, $country, $month, $year);
$current_prayerTimes = getPrayerTimes($city, $country, date('m'), date('Y'));

// Ambil data jadwal solat hari ini dari file JSON yang sesuai dengan bulan dan tahun saat ini
$current_date_today = date('d-m-Y'); // Tanggal hari ini dalam format yang sesuai dengan JSON
$prayerToday = []; // Inisialisasi array untuk menyimpan jadwal solat hari ini

// Cari jadwal solat hari ini dalam data yang sudah ada
foreach ($current_prayerTimes as $prayer) {
    if ($prayer['date'] === $current_date_today) {
        $prayerToday = $prayer;
        break; // Hentikan pencarian setelah menemukan jadwal solat hari ini
    }
}

?>

<div class="container mt-3 mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page"><a href="/jadwal-solat">Jadwal Solat</a></li>
        </ol>
        <h2 class="mb-4">Jadwal Solat Hari Ini (<?php echo isset($prayerToday['day']) ? $prayerToday['day'] : '' ?>, <?php echo isset($prayerToday['date']) ? $prayerToday['date'] : '' ?>)</h2>
    </nav>

    <div class="container mb-2" style="text-align: center;font-size: 20px;">
        <div class="row">
            <div class="col mb-3">
                Imsak<br />
                <?php echo isset($prayerToday['imsak']) ? $prayerToday['imsak'] : '' ?>
            </div>
            <div class="col mb-3">
                Subuh<br />
                <?php echo isset($prayerToday['subuh']) ? $prayerToday['subuh'] : '' ?>
            </div>
            <div class="col mb-3">
                Dzuhur<br />
                <?php echo isset($prayerToday['dzhuhur']) ? $prayerToday['dzhuhur'] : '' ?>
            </div>
        </div>
        <div class="row">
            <div class="col mb-3">
                Ashar<br />
                <?php echo isset($prayerToday['ashar']) ? $prayerToday['ashar'] : '' ?>
            </div>
            <div class="col mb-3">
                Maghrib<br />
                <?php echo isset($prayerToday['maghrib']) ? $prayerToday['maghrib'] : '' ?>
            </div>
            <div class="col mb-3">
                Isya<br />
                <?php echo isset($prayerToday['isya']) ? $prayerToday['isya'] : '' ?>
            </div>
        </div>
    </div>

    <h2 class="mb-4">Jadwal Solat Bulan Ini (<?php echo $months_in_indonesian[$month] . " " . $year ?>)</h2>

    <!-- Form untuk memilih bulan dan tahun -->
    <form method="get" action="">
        <div class="row mb-4">
            <div class="col-md-2">
                <select name="month" class="form-control">
                    <?php foreach ($months_in_indonesian as $m => $name): ?>
                        <option value="<?php echo $m ?>" <?php echo $m == $month ? 'selected' : '' ?>>
                            <?php echo $name ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="year" class="form-control">
                    <?php for ($y = date('Y') - 5; $y <= date('Y') + 5; $y++): ?>
                        <option value="<?php echo $y ?>" <?php echo $y == $year ? 'selected' : '' ?>>
                            <?php echo $y ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary" style="background:#0088cc;border-color:#0088cc;">Tampilkan</button>
            </div>
        </div>
    </form>

    <!-- Tabel jadwal solat -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-responsive">
            <thead>
                <tr>
                    <th style="text-align: center;">Hari</th>
                    <th style="text-align: center;">Tanggal</th>
                    <th style="text-align: center;">Imsak</th>
                    <th style="text-align: center;">Subuh</th>
                    <th style="text-align: center;">Dzuhur</th>
                    <th style="text-align: center;">Ashar</th>
                    <th style="text-align: center;">Maghrib</th>
                    <th style="text-align: center;">Isya</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prayerTimes as $prayer): ?>
                    <tr>
                        <td style="text-align: center;"><?php echo $prayer['day'] ?></td>
                        <td style="text-align: center;"><?php echo $prayer['date'] ?></td>
                        <td style="text-align: center;"><?php echo $prayer['imsak'] ?></td>
                        <td style="text-align: center;"><?php echo $prayer['subuh'] ?></td>
                        <td style="text-align: center;"><?php echo $prayer['dzhuhur'] ?></td>
                        <td style="text-align: center;"><?php echo $prayer['ashar'] ?></td>
                        <td style="text-align: center;"><?php echo $prayer['maghrib'] ?></td>
                        <td style="text-align: center;"><?php echo $prayer['isya'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>

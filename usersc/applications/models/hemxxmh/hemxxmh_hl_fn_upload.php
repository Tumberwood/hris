<?php
require_once("../../../../users/init.php");
require_once("../../../../usersc/lib/DataTables.php");
require_once("../../../../usersc/helpers/datatables_fn_debug.php");
require_once("../../../../usersc/vendor/autoload.php");

use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

/**
 * Import data karyawan dari Excel ke:
 * - hemxxmh
 * - hemdcmh
 * - hemjbmh
 * - hemjbrd
 *
 * Format Excel dibaca berdasarkan NAMA HEADER, bukan nomor kolom.
 */

$data      = array();
$rs_opt    = array();
$c_rs_opt  = 0;
$morePages = 0;

function normalizeHeader($value)
{
    $value = trim((string)$value);
    $value = preg_replace('/\s+/u', ' ', $value);
    return strtoupper($value);
}

function normalizeText($value)
{
    if ($value === null) {
        return '';
    }
    return trim((string)$value);
}

function parseTanggalExcel($value)
{
    if ($value instanceof DateTimeInterface) {
        return $value->format('Y-m-d');
    }

    if ($value === null || trim((string)$value) === '') {
        return null;
    }

    $value = trim((string)$value);

    if (is_numeric($value)) {
        return ExcelDate::excelToDateTimeObject((float)$value)->format('Y-m-d');
    }

    // Contoh format Jepang: 2007年4月18日
    if (
        preg_match('/(\d{4})年(\d{1,2})月(\d{1,2})日/u', $value, $m) === 1
        && isset($m[1], $m[2], $m[3])
    ) {
        $tahun = (int)$m[1];
        $bulan = (int)$m[2];
        $hari  = (int)$m[3];

        if (checkdate($bulan, $hari, $tahun)) {
            return sprintf('%04d-%02d-%02d', $tahun, $bulan, $hari);
        }
    }

    foreach (array('Y-m-d', 'd/m/Y', 'm/d/Y', 'd-m-Y', 'Y/m/d', 'd.m.Y') as $format) {
        $date = DateTime::createFromFormat('!' . $format, $value);
        if ($date && $date->format($format) === $value) {
            return $date->format('Y-m-d');
        }
    }

    throw new Exception('Format tanggal tidak valid: ' . $value);
}

function normalizeKodeHL($value)
{
    $value = strtoupper(trim((string)$value));

    if ($value === '') {
        return '';
    }

    // Hilangkan prefix HL/HL- yang mungkin sudah ada, lalu tambahkan HL sekali.
    // Contoh: 1001, HL1001, HL-1001 menjadi HL1001.
    $value = preg_replace('/^(?:HL-?)+/i', '', $value);
    $value = trim($value);

    return $value === '' ? '' : 'HL' . $value;
}

function normalizeGrupHk($value)
{
    $value = strtoupper(trim((string)$value));

    if ($value === '') return 0;
    if ($value === '5HK' || $value === '1') return 1;
    if ($value === '6HK' || $value === '2') return 2;

    throw new Exception('Grup HK harus 5HK/6HK atau 1/2.');
}

function normalizeJumlahGrup($value)
{
    $value = strtoupper(trim((string)$value));

    if ($value === '') return 0;
    if (in_array($value, array('TIDAK', 'NO', 'N', '1'), true)) return 1;
    if (in_array($value, array('YA', 'YES', 'Y', '2'), true)) return 2;

    throw new Exception('Kolom 4 Grup harus Ya/Tidak atau 2/1.');
}

function normalizeGender($value)
{
    $value = strtoupper(trim((string)$value));

    if ($value === '') return null;
    if (in_array($value, array('L', 'LAKI-LAKI', 'LAKI LAKI', 'PRIA'), true)) {
        return 'Laki-laki';
    }
    if (in_array($value, array('P', 'PEREMPUAN', 'WANITA'), true)) {
        return 'Perempuan';
    }

    throw new Exception('Gender harus L/P, Laki-laki/Perempuan.');
}

function getMasterId($db, $table, $name)
{
    $name = trim((string)$name);

    if ($name === '') {
        return null;
    }

    $query = $db->query('select', $table)
        ->get(array('id'))
        ->where('nama', $name)
        ->exec();

    $row = $query->fetch();

    return $row && isset($row['id']) ? (int)$row['id'] : 0;
}

function getCellByHeader($row, $headerMap, $headerName)
{
    $key = normalizeHeader($headerName);
    if (!isset($headerMap[$key])) {
        return null;
    }

    $index = $headerMap[$key];
    return isset($row[$index]) ? $row[$index] : null;
}

try {
    if (!isset($_FILES['filename']) || $_FILES['filename']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('File Excel tidak ditemukan atau gagal diunggah.');
    }

    $extension = strtolower(pathinfo($_FILES['filename']['name'], PATHINFO_EXTENSION));

    if ($extension === 'csv') {
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
    } elseif ($extension === 'xls') {
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
    } elseif ($extension === 'xlsx') {
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
    } else {
        throw new Exception('Format file harus CSV, XLS, atau XLSX.');
    }

    $spreadsheet = $reader->load($_FILES['filename']['tmp_name']);
    $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, false, false);

    if (count($sheetData) < 2) {
        throw new Exception('File Excel tidak memiliki data karyawan.');
    }

    // Buat peta header agar urutan kolom Excel bebas.
    $headerMap = array();
    foreach ($sheetData[0] as $index => $header) {
        $normalized = normalizeHeader($header);
        if ($normalized !== '') {
            $headerMap[$normalized] = $index;
        }
    }

    // Alias header yang diterima.
    $aliases = array(
        'NIK KTP'       => array('NIK KTP', 'KTP', 'NO KTP', 'NO. KTP'),
        'KODE'          => array('KODE', 'KODE KARYAWAN'),
        'KODE FINGER'   => array('KODE FINGER', 'KODE FINGERPRINT', 'FINGER'),
        'NAMA'          => array('NAMA', 'NAMA KARYAWAN'),
        'DIVISI'        => array('DIVISI'),
        'DEPARTMENT'    => array('DEPARTMENT', 'DEPARTEMEN', 'DEPT'),
        'UNIT KERJA'    => array('UNIT KERJA', 'UNIT'),
        'BAGIAN'        => array('BAGIAN'),
        'SUB TIPE'      => array('SUB TIPE', 'SUB-TIPE'),
        'TIPE'          => array('TIPE'),
        'TANGGAL JOIN'  => array('TANGGAL JOIN', 'TANGGAL MASUK', 'TANGGAL JOIN/ MASUK'),
        'GRUP HK'       => array('GRUP HK', 'GROUP HK'),
        '4 GRUP'        => array('4 GRUP', 'JUMLAH GRUP', '4GRUP'),
        'GENDER'        => array('GENDER', 'JENIS KELAMIN'),
        'TANGGAL LAHIR' => array('TANGGAL LAHIR', 'TGL LAHIR'),
        'NO. BPJS TK'   => array('NO. BPJS TK', 'NO BPJS TK', 'BPJS TK'),
        'ALAMAT'        => array('ALAMAT')
    );

    foreach ($aliases as $canonical => $possibleHeaders) {
        foreach ($possibleHeaders as $possible) {
            $normalized = normalizeHeader($possible);
            if (isset($headerMap[$normalized])) {
                $headerMap[normalizeHeader($canonical)] = $headerMap[$normalized];
                break;
            }
        }
    }

    // Kolom identitas dan seluruh kolom HRIS yang diminta wajib tersedia.
    $requiredHeaders = array(
        'KODE', 'KODE FINGER', 'NAMA',
        'DIVISI', 'DEPARTMENT', 'UNIT KERJA', 'BAGIAN',
        'SUB TIPE', 'TIPE', 'TANGGAL JOIN', 'GRUP HK',
        '4 GRUP', 'GENDER', 'TANGGAL LAHIR',
        'NO. BPJS TK', 'ALAMAT'
    );

    $missingHeaders = array();
    foreach ($requiredHeaders as $required) {
        if (!isset($headerMap[normalizeHeader($required)])) {
            $missingHeaders[] = $required;
        }
    }

    if (count($missingHeaders) > 0) {
        throw new Exception(
            'Header Excel belum lengkap. Kolom yang wajib tersedia: ' .
            implode(', ', $missingHeaders) .
            '. NIK KTP bersifat opsional.'
        );
    }

    $preparedRows = array();
    $rowErrors = array();
    $duplicateDetails = array();
    $dataKembar = 0;
    $dataUpload = 0;
    $dataUpdate = 0;

    // Validasi dan siapkan seluruh data dahulu. Belum ada INSERT pada tahap ini.
    for ($i = 1; $i < count($sheetData); $i++) {
        $row = $sheetData[$i];

        // KODE dan KODE FINGER sama-sama wajib memakai prefix HL.
        $kode = normalizeKodeHL(getCellByHeader($row, $headerMap, 'KODE'));
        $kodeFinger = normalizeKodeHL(getCellByHeader($row, $headerMap, 'KODE FINGER'));
        $nama = normalizeText(getCellByHeader($row, $headerMap, 'NAMA'));

        // Abaikan baris yang benar-benar kosong.
        if ($kode === '' && $kodeFinger === '' && $nama === '') {
            continue;
        }

        try {
            if ($kode === '') throw new Exception('Kode karyawan kosong.');
            if ($kodeFinger === '') throw new Exception('Kode Finger kosong.');
            if ($nama === '') throw new Exception('Nama karyawan kosong.');

            $gender = normalizeGender(getCellByHeader($row, $headerMap, 'GENDER'));
            $tanggalLahir = parseTanggalExcel(getCellByHeader($row, $headerMap, 'TANGGAL LAHIR'));
            $tanggalMasuk = parseTanggalExcel(getCellByHeader($row, $headerMap, 'TANGGAL JOIN'));

            $grupHk = normalizeGrupHk(getCellByHeader($row, $headerMap, 'GRUP HK'));
            $jumlahGrup = normalizeJumlahGrup(getCellByHeader($row, $headerMap, '4 GRUP'));

            $masterValues = array(
                'id_hovxxmh' => array('table' => 'hovxxmh', 'name' => getCellByHeader($row, $headerMap, 'DIVISI')),
                'id_hodxxmh' => array('table' => 'hodxxmh', 'name' => getCellByHeader($row, $headerMap, 'DEPARTMENT')),
                'id_hosxxmh' => array('table' => 'hosxxmh', 'name' => getCellByHeader($row, $headerMap, 'UNIT KERJA')),
                'id_hobxxmh' => array('table' => 'hobxxmh', 'name' => getCellByHeader($row, $headerMap, 'BAGIAN')),
                'id_heyxxmd' => array('table' => 'heyxxmd', 'name' => getCellByHeader($row, $headerMap, 'SUB TIPE')),
                'id_heyxxmh' => array('table' => 'heyxxmh', 'name' => getCellByHeader($row, $headerMap, 'TIPE'))
            );

            $masterIds = array();
            foreach ($masterValues as $field => $master) {
                $masterName = normalizeText($master['name']);

                // Jika kolom master kosong, simpan NULL.
                // Saat UPDATE, NULL akan mempertahankan nilai master yang sudah ada.
                if ($masterName === '') {
                    $masterIds[$field] = null;
                    continue;
                }

                // Jika kolom diisi, nama master wajib ditemukan di database.
                $masterId = getMasterId($db, $master['table'], $masterName);
                if (!$masterId) {
                    throw new Exception(
                        'Master ' . $master['table'] . ' tidak ditemukan: ' . $masterName
                    );
                }

                $masterIds[$field] = $masterId;
            }

            $preparedRows[] = array(
                'rowIndex'       => $i + 1,
                'kode'           => $kode,
                'kode_finger'    => $kodeFinger,
                'nama'           => $nama,
                'ktp_no'         => normalizeText(getCellByHeader($row, $headerMap, 'NIK KTP')),
                'gender'         => $gender,
                'tanggal_lahir'  => $tanggalLahir,
                'tanggal_masuk'  => $tanggalMasuk,
                'no_bpjs_tk'     => normalizeText(getCellByHeader($row, $headerMap, 'NO. BPJS TK')),
                'alamat'         => normalizeText(getCellByHeader($row, $headerMap, 'ALAMAT')),
                'grup_hk'        => $grupHk,
                'jumlah_grup'    => $jumlahGrup,
                'masterIds'      => $masterIds
            );
        } catch (Throwable $rowError) {
            $rowErrors[] = array(
                'rowIndex' => $i + 1,
                'error' => $rowError->getMessage()
            );
        }
    }

    if (count($preparedRows) === 0 && count($rowErrors) === 0) {
        throw new Exception('Tidak ada baris data karyawan untuk diimport.');
    }

    // Jika ada kesalahan data/master, hentikan seluruh proses agar tidak terjadi import sebagian.
    if (count($rowErrors) > 0) {
        $data = array(
            'message' => 'Upload dibatalkan. Terdapat ' . count($rowErrors) .
                ' kesalahan pada data Excel. Perbaiki baris yang ditampilkan, lalu upload ulang.',
            'type_message' => 'danger',
            'data_error' => $rowErrors
        );
    } else {
        $db->transaction();

        try {
            foreach ($preparedRows as $employee) {

                /*
                 * Identitas karyawan dianggap sudah ada hanya jika ketiga nilai ini sama:
                 * kode_finger + nama + kode.
                 *
                 * Jika ketiganya cocok: UPDATE menggunakan ID yang ditemukan.
                 * Jika tidak ditemukan: INSERT data karyawan baru.
                 */
                $qsHem = $db->query('select', 'hemxxmh')
                    ->get(array('id', 'kode', 'kode_finger', 'nama'))
                    ->where('kode_finger', $employee['kode_finger'])
                    ->where('kode', $employee['kode'])
                    ->where('nama', $employee['nama'])
                    ->exec();

                $existing = $qsHem->fetch();

                if ($existing && !empty($existing['id'])) {
                    // Karyawan sudah ada: gunakan ID lama untuk seluruh proses UPDATE.
                    $idHemxxmh = (int)$existing['id'];

                    // 1. UPDATE data utama karyawan.
                    // KODE, KODE FINGER, dan NAMA hanya dipakai untuk pencocokan.
                    // Ketiga identitas tersebut TIDAK diubah saat UPDATE.
                    $db->raw()
                        ->bind(':gender', $employee['gender'])
                        ->bind(':tanggal_lahir', $employee['tanggal_lahir'])
                        ->bind(':id', $idHemxxmh)
                        ->exec('
                            UPDATE hemxxmh
                            SET
                                gender = :gender,
                                tanggal_lahir = :tanggal_lahir
                            WHERE id = :id
                        ');

                    // 2. UPDATE detail karyawan jika sudah ada, selain itu INSERT.
                    $qsDetail = $db->query('select', 'hemdcmh')
                        ->get(array('id'))
                        ->where('id_hemxxmh', $idHemxxmh)
                        ->exec();

                    $existingDetail = $qsDetail->fetch();

                    if ($existingDetail) {
                        $db->raw()
                            ->bind(':ktp_no', $employee['ktp_no'])
                            ->bind(':no_bpjs_tk', $employee['no_bpjs_tk'])
                            ->bind(':alamat', $employee['alamat'])
                            ->bind(':id_hemxxmh', $idHemxxmh)
                            ->exec('
                                UPDATE hemdcmh
                                SET
                                    ktp_no = :ktp_no,
                                    no_bpjs_tk = :no_bpjs_tk,
                                    alamat = :alamat
                                WHERE id_hemxxmh = :id_hemxxmh
                            ');
                    } else {
                        $db->raw()
                            ->bind(':id_hemxxmh', $idHemxxmh)
                            ->bind(':ktp_no', $employee['ktp_no'])
                            ->bind(':no_bpjs_tk', $employee['no_bpjs_tk'])
                            ->bind(':alamat', $employee['alamat'])
                            ->exec('
                                INSERT INTO hemdcmh (
                                    id_hemxxmh, ktp_no, no_bpjs_tk, alamat
                                ) VALUES (
                                    :id_hemxxmh, :ktp_no, :no_bpjs_tk, :alamat
                                )
                            ');
                    }

                    // 3. UPDATE penempatan/jabatan jika sudah ada, selain itu INSERT.
                    $qsJob = $db->query('select', 'hemjbmh')
                        ->get(array('id'))
                        ->where('id_hemxxmh', $idHemxxmh)
                        ->exec();

                    $existingJob = $qsJob->fetch();

                    if ($existingJob) {
                        $db->raw()
                            ->bind(':id_hovxxmh', $employee['masterIds']['id_hovxxmh'])
                            ->bind(':id_hodxxmh', $employee['masterIds']['id_hodxxmh'])
                            ->bind(':id_hosxxmh', $employee['masterIds']['id_hosxxmh'])
                            ->bind(':id_hobxxmh', $employee['masterIds']['id_hobxxmh'])
                            ->bind(':id_heyxxmd', $employee['masterIds']['id_heyxxmd'])
                            ->bind(':id_heyxxmh', $employee['masterIds']['id_heyxxmh'])
                            ->bind(':tanggal_masuk', $employee['tanggal_masuk'])
                            ->bind(':grup_hk', $employee['grup_hk'])
                            ->bind(':jumlah_grup', $employee['jumlah_grup'])
                            ->bind(':id_hemxxmh', $idHemxxmh)
                            ->exec('
                                UPDATE hemjbmh
                                SET
                                    id_hovxxmh = COALESCE(:id_hovxxmh, id_hovxxmh),
                                    id_hodxxmh = COALESCE(:id_hodxxmh, id_hodxxmh),
                                    id_hosxxmh = COALESCE(:id_hosxxmh, id_hosxxmh),
                                    id_hobxxmh = COALESCE(:id_hobxxmh, id_hobxxmh),
                                    id_heyxxmd = COALESCE(:id_heyxxmd, id_heyxxmd),
                                    id_heyxxmh = COALESCE(:id_heyxxmh, id_heyxxmh),
                                    tanggal_masuk = :tanggal_masuk,
                                    grup_hk = :grup_hk,
                                    jumlah_grup = :jumlah_grup
                                WHERE id_hemxxmh = :id_hemxxmh
                            ');
                    } else {
                        $db->raw()
                            ->bind(':id_hemxxmh', $idHemxxmh)
                            ->bind(':id_hovxxmh', $employee['masterIds']['id_hovxxmh'])
                            ->bind(':id_hodxxmh', $employee['masterIds']['id_hodxxmh'])
                            ->bind(':id_hosxxmh', $employee['masterIds']['id_hosxxmh'])
                            ->bind(':id_hobxxmh', $employee['masterIds']['id_hobxxmh'])
                            ->bind(':id_heyxxmd', $employee['masterIds']['id_heyxxmd'])
                            ->bind(':id_heyxxmh', $employee['masterIds']['id_heyxxmh'])
                            ->bind(':tanggal_masuk', $employee['tanggal_masuk'])
                            ->bind(':grup_hk', $employee['grup_hk'])
                            ->bind(':jumlah_grup', $employee['jumlah_grup'])
                            ->exec('
                                INSERT INTO hemjbmh (
                                    id_hemxxmh,
                                    id_hovxxmh,
                                    id_hodxxmh,
                                    id_hosxxmh,
                                    id_hobxxmh,
                                    id_heyxxmd,
                                    id_heyxxmh,
                                    tanggal_masuk,
                                    grup_hk,
                                    jumlah_grup,
                                    is_harian_lepas
                                ) VALUES (
                                    :id_hemxxmh,
                                    :id_hovxxmh,
                                    :id_hodxxmh,
                                    :id_hosxxmh,
                                    :id_hobxxmh,
                                    :id_heyxxmd,
                                    :id_heyxxmh,
                                    :tanggal_masuk,
                                    :grup_hk,
                                    :jumlah_grup,
                                    1
                                )
                            ');
                    }

                    // 4. UPDATE riwayat/status awal jika sudah ada, selain itu INSERT.
                    $qsHistory = $db->query('select', 'hemjbrd')
                        ->get(array('id'))
                        ->where('id_hemxxmh', $idHemxxmh)
                        ->exec();

                    $existingHistory = $qsHistory->fetch();

                    if ($existingHistory) {
                        $db->raw()
                            ->bind(':id_harxxmh', 1)
                            ->bind(':is_email_status', 1)
                            ->bind(':tanggal_awal', $employee['tanggal_masuk'])
                            ->bind(':id_hemxxmh', $idHemxxmh)
                            ->exec('
                                UPDATE hemjbrd
                                SET
                                    id_harxxmh = :id_harxxmh,
                                    is_email_status = :is_email_status,
                                    tanggal_awal = :tanggal_awal
                                WHERE id_hemxxmh = :id_hemxxmh
                            ');
                    } else {
                        $db->raw()
                            ->bind(':id_hemxxmh', $idHemxxmh)
                            ->bind(':id_harxxmh', 1)
                            ->bind(':is_email_status', 1)
                            ->bind(':tanggal_awal', $employee['tanggal_masuk'])
                            ->exec('
                                INSERT INTO hemjbrd (
                                    id_hemxxmh, id_harxxmh, is_email_status, tanggal_awal
                                ) VALUES (
                                    :id_hemxxmh, :id_harxxmh, :is_email_status, :tanggal_awal
                                )
                            ');
                    }

                    $dataUpdate++;
                    $dataKembar++;

                    $duplicateDetails[] = array(
                        'rowIndex'       => $employee['rowIndex'],
                        'aksi'           => 'UPDATE',
                        'kode'           => $employee['kode'],
                        'kode_finger'    => $employee['kode_finger'],
                        'nama_excel'     => $employee['nama'],
                        'id_hemxxmh'     => $idHemxxmh,
                        'kode_database'  => $existing['kode'],
                        'nama_database'  => $existing['nama']
                    );

                    continue;
                }

                // Tidak ditemukan kombinasi kode + kode_finger + nama: INSERT karyawan baru.
                $insertHem = $db->raw()
                    ->bind(':kode', $employee['kode'])
                    ->bind(':kode_finger', $employee['kode_finger'])
                    ->bind(':nama', $employee['nama'])
                    ->bind(':gender', $employee['gender'])
                    ->bind(':tanggal_lahir', $employee['tanggal_lahir'])
                    ->exec('
                        INSERT INTO hemxxmh (
                            kode, kode_finger, nama, gender, tanggal_lahir
                        ) VALUES (
                            :kode, :kode_finger, :nama, :gender, :tanggal_lahir
                        )
                    ');

                $idHemxxmh = $insertHem->insertId();

                if (!$idHemxxmh) {
                    throw new Exception('Gagal mendapatkan ID karyawan: ' . $employee['nama']);
                }

                // 2. INSERT detail karyawan baru.
                $db->raw()
                    ->bind(':id_hemxxmh', $idHemxxmh)
                    ->bind(':ktp_no', $employee['ktp_no'])
                    ->bind(':no_bpjs_tk', $employee['no_bpjs_tk'])
                    ->bind(':alamat', $employee['alamat'])
                    ->exec('
                        INSERT INTO hemdcmh (
                            id_hemxxmh, ktp_no, no_bpjs_tk, alamat
                        ) VALUES (
                            :id_hemxxmh, :ktp_no, :no_bpjs_tk, :alamat
                        )
                    ');

                // 3. INSERT penempatan/jabatan karyawan baru.
                $db->raw()
                    ->bind(':id_hemxxmh', $idHemxxmh)
                    ->bind(':id_hovxxmh', $employee['masterIds']['id_hovxxmh'])
                    ->bind(':id_hodxxmh', $employee['masterIds']['id_hodxxmh'])
                    ->bind(':id_hosxxmh', $employee['masterIds']['id_hosxxmh'])
                    ->bind(':id_hobxxmh', $employee['masterIds']['id_hobxxmh'])
                    ->bind(':id_heyxxmd', $employee['masterIds']['id_heyxxmd'])
                    ->bind(':id_heyxxmh', $employee['masterIds']['id_heyxxmh'])
                    ->bind(':tanggal_masuk', $employee['tanggal_masuk'])
                    ->bind(':grup_hk', $employee['grup_hk'])
                    ->bind(':jumlah_grup', $employee['jumlah_grup'])
                    ->exec('
                        INSERT INTO hemjbmh (
                            id_hemxxmh,
                            id_hovxxmh,
                            id_hodxxmh,
                            id_hosxxmh,
                            id_hobxxmh,
                            id_heyxxmd,
                            id_heyxxmh,
                            tanggal_masuk,
                            grup_hk,
                            jumlah_grup,
                            is_harian_lepas
                        ) VALUES (
                            :id_hemxxmh,
                            :id_hovxxmh,
                            :id_hodxxmh,
                            :id_hosxxmh,
                            :id_hobxxmh,
                            :id_heyxxmd,
                            :id_heyxxmh,
                            :tanggal_masuk,
                            :grup_hk,
                            :jumlah_grup,
                            1
                        )
                    ');

                // 4. INSERT riwayat/status awal karyawan baru.
                $db->raw()
                    ->bind(':id_hemxxmh', $idHemxxmh)
                    ->bind(':id_harxxmh', 1)
                    ->bind(':is_email_status', 1)
                    ->bind(':tanggal_awal', $employee['tanggal_masuk'])
                    ->exec('
                        INSERT INTO hemjbrd (
                            id_hemxxmh, id_harxxmh, is_email_status, tanggal_awal
                        ) VALUES (
                            :id_hemxxmh, :id_harxxmh, :is_email_status, :tanggal_awal
                        )
                    ');

                $dataUpload++;
            }

            $db->commit();

            $data = array(
                'message' =>
                    'Upload selesai.<br>' .
                    $dataUpload . ' data baru berhasil diinsert.<br>' .
                    $dataUpdate . ' data karyawan berhasil diupdate.',
                'type_message' => 'success',
                'data_kembar' => $duplicateDetails,
                'data_error' => array()
            );
        } catch (Throwable $insertError) {
            $db->rollback();
            throw $insertError;
        }
    }
} catch (Throwable $e) {
    $data = array(
        'message' => 'Upload gagal.<br><b>Error:</b> ' .
            htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'),
        'type_message' => 'danger',
        'data_kembar' => isset($duplicateDetails) ? $duplicateDetails : array(),
        'data_error' => isset($rowErrors) ? $rowErrors : array()
    );
}

require_once("../../../../usersc/helpers/fn_ajax_results.php");
?>

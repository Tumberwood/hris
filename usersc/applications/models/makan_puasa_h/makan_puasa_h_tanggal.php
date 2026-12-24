<?php
	require_once('../../../../users/init.php');
	require_once('../../../../usersc/lib/DataTables.php');
	header('Content-Type: application/json; charset=utf-8');

	$id_makan_puasa_h = (int)($_POST['id_makan_puasa_h'] ?? 0);
	$id_hemxxmh = (int)($_POST['id_hemxxmh'] ?? 0);
	if ($id_makan_puasa_h <= 0 || $id_hemxxmh <= 0) {
		http_response_code(400);
		echo json_encode(['data' => []]);
		exit;
	}

	try {
		$qs_ = $db
			->raw()
			->bind(':id_makan_puasa_h', $id_makan_puasa_h)
			->bind(':id_hemxxmh', $id_hemxxmh)
			->exec("SELECT
				DATE(a.tanggal) AS tanggal,
				MAX(a.id_hemxxmh) AS id_hemxxmh,
				MAX(b.nama) AS nama,
				CASE DAYOFWEEK(DATE(a.tanggal))
					WHEN 1 THEN 'Minggu' WHEN 2 THEN 'Senin' WHEN 3 THEN 'Selasa'
					WHEN 4 THEN 'Rabu' WHEN 5 THEN 'Kamis' WHEN 6 THEN 'Jumat' WHEN 7 THEN 'Sabtu'
				END AS hari,
				GROUP_CONCAT(DISTINCT a.st_jadwal ORDER BY a.st_jadwal SEPARATOR ', ') AS shift,
				MAX(hod.nama) AS departemen,
				MAX(hov.nama) AS divisi,
				MAX(het.nama) AS jabatan,
				MAX(hos.nama) AS unit_kerja
			FROM htsprrd a
			JOIN makan_puasa_h h
				ON a.tanggal >= h.tanggal_awal
				AND a.tanggal < DATE_ADD(h.tanggal_akhir, INTERVAL 1 DAY)
			JOIN hemxxmh b ON b.id = a.id_hemxxmh
			JOIN hemjbmh c ON c.id_hemxxmh = b.id
			JOIN heyxxmd d ON d.id = c.id_heyxxmd
			LEFT JOIN hodxxmh hod ON hod.id = c.id_hodxxmh
			LEFT JOIN hovxxmh hov ON hov.id = c.id_hovxxmh
			LEFT JOIN hetxxmh het ON het.id = c.id_hetxxmh
			LEFT JOIN hosxxmh hos ON hos.id = c.id_hosxxmh
		WHERE h.id = :id_makan_puasa_h
			AND a.id_hemxxmh = :id_hemxxmh
			AND a.st_jadwal LIKE '%PAGI%'
			AND a.status_presensi_in = 'HK'
			AND b.agama = 'Islam'
			AND COALESCE(b.nama, '') NOT LIKE '%AGUS PRIYO%'
			AND COALESCE(d.nama, '') NOT LIKE '%STAFF%'
			AND c.is_harian_lepas = 0
		GROUP BY DATE(a.tanggal)
		ORDER BY DATE(a.tanggal)");

		$rs_ = $qs_->fetchAll();
		echo json_encode(['data' => $rs_]);
	} catch (Throwable $e) {
		http_response_code(500);
		echo json_encode(['data' => [], 'error' => $e->getMessage()]);
	}
?>

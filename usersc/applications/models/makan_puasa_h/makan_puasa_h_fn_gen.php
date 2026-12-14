<?php
	include("../../../../users/init.php");
	include("../../../../usersc/lib/DataTables.php");
	header('Content-Type: application/json; charset=utf-8');

	try {
		$id = (int)($_POST['id_makan_puasa_h'] ?? 0);
		if ($id <= 0) throw new Exception('ID transaksi makan puasa tidak valid.');

		$q = $db->raw()->bind(':id', $id)->exec('SELECT id, kode, keterangan, tanggal_awal, tanggal_akhir, COALESCE(nominal, 4500) AS nominal FROM makan_puasa_h WHERE id = :id');
		$header = $q->fetch();
		if (!$header) throw new Exception('Data header makan puasa tidak ditemukan.');
		if (empty($header['tanggal_awal']) || empty($header['tanggal_akhir'])) throw new Exception('Tanggal awal dan tanggal akhir puasa wajib diisi.');
		if ($header['tanggal_awal'] > $header['tanggal_akhir']) throw new Exception('Tanggal awal puasa tidak boleh melewati tanggal akhir puasa.');

		$start = $header['tanggal_awal'];
		$endExclusive = (new DateTime($header['tanggal_akhir']))->modify('+1 day')->format('Y-m-d');
		$nominal = (float)$header['nominal'];
		$rows = $db->raw()
			->bind(':tanggal_awal', $start)
			->bind(':tanggal_akhir', $endExclusive)
			->bind(':tanggal_awal_puasa', $start)
			->bind(':tanggal_akhir_puasa', $header['tanggal_akhir'])
			->bind(':nominal', $nominal)
			->bind(':nominal_total', $nominal)
			->exec("SELECT
				:tanggal_awal_puasa AS tanggal_awal_puasa,
				:tanggal_akhir_puasa AS tanggal_akhir_puasa,
				a.id_hemxxmh,
				b.kode,
				b.nama,
				COUNT(DISTINCT DATE(a.tanggal)) AS jumlah_hari,
				:nominal AS nominal_per_hari,
				MAX(d.nama) AS sub_tipe,
				COUNT(DISTINCT DATE(a.tanggal)) * :nominal_total AS total_uang_puasa
				FROM htsprrd a
				JOIN hemxxmh b ON b.id = a.id_hemxxmh
				JOIN hemjbmh c ON c.id_hemxxmh = b.id
				JOIN heyxxmd d ON d.id = c.id_heyxxmd
				WHERE a.tanggal >= :tanggal_awal AND a.tanggal < :tanggal_akhir
				AND a.st_jadwal LIKE '%PAGI%'
				AND a.status_presensi_in = 'HK'
				AND b.agama = 'Islam'
				AND COALESCE(b.nama, '') NOT LIKE '%AGUS PRIYO%'
				AND COALESCE(d.nama, '') NOT LIKE '%STAFF%'
				AND c.is_harian_lepas = 0
				GROUP BY a.id_hemxxmh, b.kode, b.nama");

		$db->query('delete', 'makan_puasa_d')->where('id_makan_puasa_h', $id)->exec();
		$count = 0;
		$total = 0;
		while ($row = $rows->fetch()) {
			$db->query('insert', 'makan_puasa_d')
				->set('id_makan_puasa_h', $id)
				->set('id_hemxxmh', $row['id_hemxxmh'])
				->set('kode', $row['kode'])
				->set('nama', $row['nama'])
				->set('keterangan', $header['keterangan'])
				->set('jumlah_hari', $row['jumlah_hari'])
				->set('nominal', $row['nominal_per_hari'])
				->set('nominal_puasa', $row['nominal_per_hari'])
				->set('sub_tipe', $row['sub_tipe'])
				->set('total_uang_puasa', $row['total_uang_puasa'])
				->set('is_active', 1)
				->set('created_by', $_SESSION['user'] ?? null)
				->exec();
			$count++;
			$total += (float)$row['total_uang_puasa'];
		}

		echo json_encode(['success' => true, 'data' => [
			'message' => 'Generate makan puasa berhasil. ' . number_format($count, 0, ',', '.') . ' pegawai diproses.',
			'type_message' => 'success', 'jumlah' => $count, 'total_nominal' => $total
		]]);
	} catch (Throwable $e) {
		http_response_code(500);
		echo json_encode(['success' => false, 'data' => [
			'message' => 'Generate makan puasa gagal: ' . $e->getMessage(), 'type_message' => 'danger', 'jumlah' => 0
		]]);
	}
	exit;
?>

<?php
	include( "../../../../users/init.php" );
	include( "../../../../usersc/lib/DataTables.php" );
	include( "../../../../usersc/helpers/datatables_fn_debug.php" );
    require '../../../../usersc/vendor/autoload.php';

    use Carbon\Carbon;
	
	use
		DataTables\Editor,
		DataTables\Editor\Query,
		DataTables\Editor\Result;

	// BEGIN definisi variable untuk fn_ajax_results.php
	$data      = array();
	$rs_opt    = array();
	$c_rs_opt  = 0;
	$morePages = 0;
	// END definisi variable untuk fn_ajax_results.php
	
	$id_transaksi = $_POST['id_transaksi_h'];
	$state = $_POST['state'];

	$qs_cuti= $db
		->raw()
		->bind(':id_transaksi', $id_transaksi)
		->exec('SELECT
					a.id_hemxxmh,
					b.id as id_htlgnth,
					b.kode,
					b.nama,
					b.tanggal
				FROM ganti_cuti a
				JOIN htlgnth b on b.id = a.id_htlgnth
				WHERE a.id = :id_transaksi
	');
	$rs_cuti= $qs_cuti->fetch();

	$tanggal 	= $rs_cuti['tanggal'];
	$id_hemxxmh = $rs_cuti['id_hemxxmh'];

	if($state == 1){
		$qd_htlxxrh = $db
			->query('delete', 'htlxxrh')
			->where('id_hemxxmh',$id_hemxxmh)
			->where('tanggal',$tanggal)
			->where('htlxxmh_kode','CB')
			->exec();

		$qd_htssctd = $db
			->query('delete', 'htssctd')
			->where('id_hemxxmh',$id_hemxxmh)
			->where('tanggal',$tanggal)
			->where('is_active', 1)
			->where('id_htsxxmh', 1)
			->exec();

		$qu_htssctd = $db
			->raw()
			->bind(':id_hemxxmh', $id_hemxxmh)
			->bind(':tanggal', $tanggal)
			->exec('UPDATE htssctd a
						SET is_active = 1
					WHERE a.id_hemxxmh = :id_hemxxmh
					AND a.tanggal = :tanggal
					AND a.is_active = 0
					LIMIT 1
		');
	} else {
		// Batalkan perubahan jadwal yang dilakukan saat approve.
		$db
			->raw()
			->bind(':id_hemxxmh', $id_hemxxmh)
			->bind(':tanggal', $tanggal)
			->exec('UPDATE htssctd
					SET is_active = 0
					WHERE id_hemxxmh = :id_hemxxmh
					AND tanggal = :tanggal
					AND is_active = 1
					AND id_htsxxmh <> 1
					LIMIT 1');

		$tanggal_jam_off = $tanggal . ' 00:00:00';
		$qs_off = $db
			->raw()
			->bind(':id_hemxxmh', $id_hemxxmh)
			->bind(':tanggal', $tanggal)
			->exec('SELECT id FROM htssctd
					WHERE id_hemxxmh = :id_hemxxmh
					AND tanggal = :tanggal
					AND id_htsxxmh = 1
					AND is_active = 1
					LIMIT 1');
		if (!$qs_off->fetch()) {
			$db->raw()
				->bind(':id_hemxxmh', $id_hemxxmh)
				->bind(':tanggal', $tanggal)
				->bind(':tanggal_jam_off', $tanggal_jam_off)
				->bind(':keterangan', 'Cuti Bersama - ' . $rs_cuti['nama'])
				->exec('INSERT INTO htssctd (
						keterangan, tanggal, id_hemxxmh, id_htsxxmh,
						jam_awal, jam_akhir, jam_awal_istirahat, jam_akhir_istirahat,
						menit_toleransi_awal_in, menit_toleransi_akhir_in,
						menit_toleransi_awal_out, menit_toleransi_akhir_out,
						tanggaljam_awal_t1, tanggaljam_awal, tanggaljam_awal_t2,
						tanggaljam_akhir_t1, tanggaljam_akhir, tanggaljam_akhir_t2,
						tanggaljam_awal_istirahat, tanggaljam_akhir_istirahat
					) VALUES (
						:keterangan, :tanggal, :id_hemxxmh, 1,
						"00:00:00", "00:00:00", "00:00:00", "00:00:00",
						0, 0, 0, 0,
						:tanggal_jam_off, :tanggal_jam_off, :tanggal_jam_off,
						:tanggal_jam_off, :tanggal_jam_off, :tanggal_jam_off,
						:tanggal_jam_off, :tanggal_jam_off
					)');
		}

		// Kembalikan catatan cuti bersama yang dihapus saat approve.
		$qs_cb = $db
			->raw()
			->bind(':id_hemxxmh', $id_hemxxmh)
			->bind(':tanggal', $tanggal)
			->exec('SELECT id FROM htlxxrh
					WHERE id_hemxxmh = :id_hemxxmh
					AND tanggal = :tanggal
					AND htlxxmh_kode = "CB"
					LIMIT 1');
		if (!$qs_cb->fetch()) {
			$db
				->query('insert', 'htlxxrh')
				->set('id_transaksi', $rs_cuti['id_htlgnth'])
				->set('id_htlgrmh', 2)
				->set('id_htlxxmh', 2)
				->set('id_hemxxmh', $id_hemxxmh)
				->set('kode', $rs_cuti['kode'])
				->set('tanggal', $tanggal)
				->set('keterangan', $rs_cuti['nama'])
				->set('jenis', 1)
				->set('htlxxmh_kode', 'CB')
				->set('htlgrmh_kode', 'CB')
				->set('jumlah', 1)
				->set('saldo', -1)
				->set('jam_awal', null)
				->set('jam_akhir', null)
				->exec();
		}
	}

	

?>

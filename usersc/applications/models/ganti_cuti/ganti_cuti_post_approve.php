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

	if($state == 1){
		$qs_piutang = $db
			->raw()
			->bind(':id_transaksi', $id_transaksi)
			->exec(' SELECT
						id_hemxxmh,
						a.keterangan,
						tanggal,
						nominal
					FROM ganti_cuti AS a
					WHERE a.id = :id_transaksi
					'
					);
		$rs_piutang = $qs_piutang->fetch();
	}

	

?>
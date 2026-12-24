<?php
	include( "../../../../users/init.php" );
	include( "../../../../usersc/lib/DataTables.php" );
	
	use
		DataTables\Editor,
		DataTables\Editor\Field,
		DataTables\Editor\Format,
		DataTables\Editor\Mjoin,
		DataTables\Editor\Options,
		DataTables\Editor\Upload,
		DataTables\Editor\Validate,
		DataTables\Editor\ValidateOptions,
		DataTables\Editor\Query,
		DataTables\Editor\Result;
	
	// ----------- do not erase
	$show_inactive_status = $_POST['show_inactive_status_kontrak_pensiun'];
	// -----------
	
	$editor = Editor::inst( $db, 'kontrak_pensiun' )
		->debug(true)
		->fields(
			Field::inst( 'kontrak_pensiun.id' ),
			Field::inst( 'kontrak_pensiun.id_hemxxmh' )
				->setFormatter( Format::ifEmpty( 0 ) ),
			Field::inst( 'kontrak_pensiun.kode' )
				->setFormatter( function ( $val ) {
					return strtoupper($val);
				} ),
			Field::inst( 'kontrak_pensiun.nama' )
				->setFormatter( function ( $val ) {
					return ucwords($val);
				} ),
			Field::inst( 'kontrak_pensiun.keterangan' ),
			Field::inst( 'kontrak_pensiun.is_active' ),
			Field::inst( 'kontrak_pensiun.created_by' )
				->set( Field::SET_CREATE )
				->setValue($_SESSION['user']),
			Field::inst( 'kontrak_pensiun.created_on' )
				->set( Field::SET_CREATE ),
			Field::inst( 'kontrak_pensiun.last_edited_by' )
				->set( Field::SET_EDIT )
				->setValue($_SESSION['user']),
			Field::inst( 'kontrak_pensiun.is_approve' ),
			Field::inst( 'kontrak_pensiun.is_defaultprogram' ),
			Field::inst( 'hemxxmh.nama as hemxxmh_data' )
		)
		->leftJoin( 'hemxxmh','hemxxmh.id','=','kontrak_pensiun.id_hemxxmh' )
		;
	
	// do not erase
	// function show / hide inactive document
	if ($show_inactive_status == 0){
		$editor
			->where( 'kontrak_pensiun.is_active', 1);
	}
	
	include( "../../../helpers/edt_log.php" );
	
	$editor
		->process( $_POST )
		->json();
?>
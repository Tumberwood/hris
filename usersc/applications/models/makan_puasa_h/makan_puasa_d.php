<?php
	include("../../../../users/init.php");
	include("../../../../usersc/lib/DataTables.php");

	use DataTables\Editor, DataTables\Editor\Field;

	$show_inactive_status = $_POST['show_inactive_status_makan_puasa_d'] ?? 0;
	$id_header = $_POST['id_makan_puasa_h'] ?? null;
	if (!$id_header || !is_numeric($id_header)) {
		echo json_encode(['data' => []]);
		exit;
	}

	$editor = Editor::inst($db, 'makan_puasa_d')
		->fields(
			Field::inst('makan_puasa_d.id'),
			Field::inst('makan_puasa_d.id_makan_puasa_h'),
			Field::inst('makan_puasa_d.id_hemxxmh'),
			Field::inst('makan_puasa_d.kode'),
			Field::inst('makan_puasa_d.nama'),
			Field::inst('makan_puasa_d.keterangan'),
			Field::inst('makan_puasa_d.is_active'),
			Field::inst('makan_puasa_d.nominal'),
			Field::inst('makan_puasa_d.jumlah_hari'),
			Field::inst('makan_puasa_d.nominal_puasa'),
			Field::inst('makan_puasa_d.sub_tipe'),
			Field::inst('makan_puasa_d.total_uang_puasa'),
			Field::inst('makan_puasa_d.created_by')->set(Field::SET_CREATE)->setValue($_SESSION['user']),
			Field::inst('makan_puasa_d.created_on')->set(Field::SET_CREATE),
			Field::inst('makan_puasa_d.last_edited_by')->set(Field::SET_EDIT)->setValue($_SESSION['user']),
			Field::inst('hemxxmh.kode'),
			Field::inst('hemxxmh.nama')
		)
		->leftJoin('hemxxmh', 'hemxxmh.id', '=', 'makan_puasa_d.id_hemxxmh')
		->where('makan_puasa_d.id_makan_puasa_h', $id_header);

	if ((int)$show_inactive_status === 0) $editor->where('makan_puasa_d.is_active', 1);
	include('../../../helpers/edt_log.php');
	$editor->process($_POST)->json();
?>

<?php
	include("../../../../users/init.php");
	include("../../../../usersc/lib/DataTables.php");

	use DataTables\Editor, DataTables\Editor\Field, DataTables\Editor\Format;

	$show_inactive_status = $_POST['show_inactive_status_makan_puasa_h'] ?? 0;

	$editor = Editor::inst($db, 'makan_puasa_h')
		->fields(
			Field::inst('makan_puasa_h.id'),
			Field::inst('makan_puasa_h.id_periode_payroll')->setFormatter(Format::ifEmpty(0)),
			Field::inst('makan_puasa_h.kode')->setFormatter(function ($val) { return strtoupper($val); }),
			Field::inst('makan_puasa_h.nama')->setFormatter(function ($val) { return ucwords($val); }),
			Field::inst('makan_puasa_h.keterangan'),
			Field::inst('makan_puasa_h.is_active'),
			Field::inst('makan_puasa_h.created_by')->set(Field::SET_CREATE)->setValue($_SESSION['user']),
			Field::inst('makan_puasa_h.created_on')->set(Field::SET_CREATE),
			Field::inst('makan_puasa_h.last_edited_by')->set(Field::SET_EDIT)->setValue($_SESSION['user']),
			Field::inst('makan_puasa_h.is_approve'),
			Field::inst('periode_payroll.tanggal_awal')->getFormatter(function ($val) { return empty($val) || $val === '0000-00-00' ? '' : date('d M Y', strtotime($val)); }),
			Field::inst('periode_payroll.tanggal_akhir')->getFormatter(function ($val) { return empty($val) || $val === '0000-00-00' ? '' : date('d M Y', strtotime($val)); }),
			Field::inst('makan_puasa_h.tanggal_awal')->getFormatter(function ($val) { return empty($val) || $val === '0000-00-00' ? '' : date('d M Y', strtotime($val)); })->setFormatter('Format::datetime', ['from' => 'd M Y', 'to' => 'Y-m-d']),
			Field::inst('makan_puasa_h.tanggal_akhir')->getFormatter(function ($val) { return empty($val) || $val === '0000-00-00' ? '' : date('d M Y', strtotime($val)); })->setFormatter('Format::datetime', ['from' => 'd M Y', 'to' => 'Y-m-d']),
			Field::inst('makan_puasa_h.nominal')->setFormatter(Format::ifEmpty(4500))
		)
		->leftJoin('periode_payroll', 'periode_payroll.id', '=', 'makan_puasa_h.id_periode_payroll');

	if ((int)$show_inactive_status === 0) $editor->where('makan_puasa_h.is_active', 1);
	include('makan_puasa_h_extra.php');
	include('../../../helpers/edt_log.php');
	include('../../../helpers/kode_fn_generate_c.php');
	$editor->process($_POST)->json();
?>

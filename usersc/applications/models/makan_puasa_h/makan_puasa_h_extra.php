<?php
	$editor->on('preRemove', function ($editor, $id, $values) {
		$editor->db()->query('delete', 'makan_puasa_d')->where('id_makan_puasa_h', $id)->exec();
	});
?>

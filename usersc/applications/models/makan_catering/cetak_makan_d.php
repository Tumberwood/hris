<?php 
    require_once( "../../../../users/init.php" );
	require_once( "../../../../usersc/lib/DataTables.php" );
	require_once( "../../../../usersc/helpers/datatables_fn_debug.php" );

    require '../../../../usersc/vendor/autoload.php';
	use Carbon\Carbon;

    // BEGIN definisi variable untuk fn_ajax_results.php
    $data      = array();
    $rs_opt    = array();
    $c_rs_opt  = 0;
    $morePages = 0;
    // END definisi variable untuk fn_ajax_results.php

	if (isset($_POST['id_makan_catering']) && $_POST['id_makan_catering'] > 0) {
		$id_makan_catering = $_POST['id_makan_catering'];
	
		$qs_makan_catering = $db
			->query('select', 'makan_catering' )
			->get([
				'tanggal_awal as start_date',
				'tanggal_akhir as end_date'
			] )
			->where('id', $id_makan_catering )
			->exec();
		$rs_makan_catering = $qs_makan_catering->fetch();
	
		$start_date = $rs_makan_catering['start_date'];
		$end_date = $rs_makan_catering['end_date'];

		$user = $_SESSION['user'];

		$qs_data_sql = $db
			->raw()
			->bind(':start_date', $start_date)
			->bind(':end_date', $end_date)
			->exec('SELECT
						DATE_FORMAT(x.tanggal, "%d %b %Y") AS tanggal,

						/* =========================
						HARGA CATERING
						========================= */
						5500 AS harga_catering_kary,
						5500 AS harga_catering_staff,
						5500 AS harga_catering_hl,
						5500 AS harga_catering_non_kary,
						5500 AS harga_catering_spv,
						5500 AS harga_catering_koor,
						5500 AS harga_catering_tamu,

						/* =========================
						SHIFT 1
						========================= */
						SUM(
							x.shift = 1
							AND x.sub <> "STAFF"
							AND x.jam_makan IS NOT NULL
						) AS shift1_kary,

						SUM(
							x.shift = 1
							AND x.sub = "STAFF"
							AND x.jam_makan IS NOT NULL
						) AS shift1_staff,

						MAX(
							IFNULL(hl.hl_shift1, 0)
							+ IFNULL(input_hl_umum.input_hl_shift1, 0)
						) AS shift1_hl,

						MAX(IFNULL(nk.nk_shift1, 0)) AS shift1_non_kary,
						MAX(IFNULL(sk.spv_shift1, 0)) AS shift1_spv,
						MAX(IFNULL(sk.koor_shift1, 0)) AS shift1_koor,
						MAX(IFNULL(tamu_h.tamu_shift1, 0)) AS shift1_tamu,

						/* =========================
						SHIFT 2
						========================= */
						SUM(
							x.shift = 2
							AND x.sub <> "STAFF"
							AND x.jam_makan IS NOT NULL
						) AS shift2_kary,

						SUM(
							x.shift = 2
							AND x.sub = "STAFF"
							AND x.jam_makan IS NOT NULL
						) AS shift2_staff,

						MAX(
							IFNULL(hl.hl_shift2, 0)
							+ IFNULL(input_hl_umum.input_hl_shift2, 0)
						) AS shift2_hl,

						MAX(IFNULL(nk.nk_shift2, 0)) AS shift2_non_kary,
						MAX(IFNULL(sk.spv_shift2, 0)) AS shift2_spv,
						MAX(IFNULL(sk.koor_shift2, 0)) AS shift2_koor,
						0 AS shift2_tamu,

						/* =========================
						SHIFT 3
						========================= */
						SUM(
							x.shift = 3
							AND x.sub <> "STAFF"
							AND x.jam_makan IS NOT NULL
						) AS shift3_kary,

						SUM(
							x.shift = 3
							AND x.sub = "STAFF"
							AND x.jam_makan IS NOT NULL
						) AS shift3_staff,

						MAX(
							IFNULL(hl.hl_shift3, 0)
							+ IFNULL(input_hl_umum.input_hl_shift3, 0)
						) AS shift3_hl,

						MAX(IFNULL(nk.nk_shift3, 0)) AS shift3_non_kary,
						MAX(IFNULL(sk.spv_shift3, 0)) AS shift3_spv,
						MAX(IFNULL(sk.koor_shift3, 0)) AS shift3_koor,
						0 AS shift3_tamu,

						/* =========================
						TOTAL KARYAWAN
						========================= */
						SUM(
							x.sub <> "STAFF"
							AND x.jam_makan IS NOT NULL
						) AS total_kary,

						/* =========================
						TOTAL STAFF
						========================= */
						SUM(
							x.sub = "STAFF"
							AND x.jam_makan IS NOT NULL
						) AS total_staff,

						/* =========================
						TOTAL HL
						CEKLOK + INPUT MANUAL
						========================= */
						MAX(
							IFNULL(hl.hl_shift1, 0)
							+ IFNULL(input_hl_umum.input_hl_shift1, 0)
							+ IFNULL(hl.hl_shift2, 0)
							+ IFNULL(input_hl_umum.input_hl_shift2, 0)
							+ IFNULL(hl.hl_shift3, 0)
							+ IFNULL(input_hl_umum.input_hl_shift3, 0)
						) AS total_hl,

						/* =========================
						TOTAL NON KARYAWAN
						========================= */
						MAX(
							IFNULL(nk.nk_shift1, 0)
							+ IFNULL(nk.nk_shift2, 0)
							+ IFNULL(nk.nk_shift3, 0)
						) AS total_non_kary,

						/* =========================
						TOTAL SUPERVISOR
						========================= */
						MAX(
							IFNULL(sk.spv_shift1, 0)
							+ IFNULL(sk.spv_shift2, 0)
							+ IFNULL(sk.spv_shift3, 0)
						) AS total_spv,

						/* =========================
						TOTAL KOORDINATOR
						========================= */
						MAX(
							IFNULL(sk.koor_shift1, 0)
							+ IFNULL(sk.koor_shift2, 0)
							+ IFNULL(sk.koor_shift3, 0)
						) AS total_koor,

						MAX(IFNULL(tamu_h.tamu_shift1, 0)) AS total_tamu,

						/* =========================
						GRAND TOTAL
						========================= */
						SUM(x.jam_makan IS NOT NULL)

						+ MAX(
							IFNULL(hl.hl_shift1, 0)
							+ IFNULL(input_hl_umum.input_hl_shift1, 0)
							+ IFNULL(hl.hl_shift2, 0)
							+ IFNULL(input_hl_umum.input_hl_shift2, 0)
							+ IFNULL(hl.hl_shift3, 0)
							+ IFNULL(input_hl_umum.input_hl_shift3, 0)
						)

						+ MAX(
							IFNULL(nk.nk_shift1, 0)
							+ IFNULL(nk.nk_shift2, 0)
							+ IFNULL(nk.nk_shift3, 0)
						)

						+ MAX(
							IFNULL(sk.spv_shift1, 0)
							+ IFNULL(sk.spv_shift2, 0)
							+ IFNULL(sk.spv_shift3, 0)
						)

						+ MAX(
							IFNULL(sk.koor_shift1, 0)
							+ IFNULL(sk.koor_shift2, 0)
							+ IFNULL(sk.koor_shift3, 0)
						)

						+ MAX(
							IFNULL(tamu_h.tamu_shift1, 0)
						)

						AS grand_total

					FROM (
						SELECT
							a.tanggal,
							d.nama AS sub,
							a.jam_makan,

							/* =========================
							HARGA CATERING
							========================= */
							COALESCE(
								(
									SELECT p.nominal
									FROM htpr_hemxxmh p
									WHERE p.id_hpcxxmh = 34
										AND p.id_hemxxmh = b.id
										AND p.tanggal_efektif <= a.tanggal
										AND p.is_active = 1
									ORDER BY p.tanggal_efektif DESC
									LIMIT 1
								),
								0
							) AS harga_catering,

							/* =========================
							SHIFT
							========================= */
							CASE
								WHEN a.st_jadwal LIKE "PAGI%"
									OR a.jam_awal_lembur_libur BETWEEN "06:00:00" AND "08:00:00"
									THEN 1

								WHEN a.st_jadwal LIKE "SIANG%"
									OR a.st_jadwal LIKE "SORE%"
									OR a.jam_awal_lembur_libur = "15:00:00"
									THEN 2

								WHEN a.st_jadwal LIKE "MALAM%"
									THEN 3

								ELSE NULL
							END AS shift

						FROM htsprrd a

						INNER JOIN hemxxmh b
							ON b.id = a.id_hemxxmh

						INNER JOIN hemjbmh c
							ON c.id_hemxxmh = a.id_hemxxmh

						INNER JOIN heyxxmd d
							ON d.id = c.id_heyxxmd

						WHERE a.tanggal BETWEEN :start_date AND :end_date

						GROUP BY
							a.id
					) x

					/* =========================
					HL: SUMBER CEKLOK HTSPRTD
					========================= */
					LEFT JOIN (
						SELECT
							h.tanggal_jadwal,

							COUNT(DISTINCT CASE
								WHEN h.shift = 1 THEN h.kode
							END) AS hl_shift1,

							COUNT(DISTINCT CASE
								WHEN h.shift = 2 THEN h.kode
							END) AS hl_shift2,

							COUNT(DISTINCT CASE
								WHEN h.shift = 3 THEN h.kode
							END) AS hl_shift3

						FROM (
							SELECT
								z.kode,
								z.shift,
								z.tanggal_jadwal

							FROM (
								SELECT
									b.kode,

									CASE
										WHEN TIME(a.tanggal_jam) >= "10:00:00"
											AND TIME(a.tanggal_jam) < "15:00:00"
											THEN 1

										WHEN TIME(a.tanggal_jam) >= "17:00:00"
											AND TIME(a.tanggal_jam) < "21:00:00"
											THEN 2

										WHEN TIME(a.tanggal_jam) >= "00:00:00"
											AND TIME(a.tanggal_jam) < "04:00:00"
											THEN 3

										ELSE NULL
									END AS shift,

									CASE
										WHEN TIME(a.tanggal_jam) < "04:00:00"
											THEN DATE_SUB(
												DATE(a.tanggal_jam),
												INTERVAL 1 DAY
											)
										ELSE DATE(a.tanggal_jam)
									END AS tanggal_jadwal

								FROM htsprtd a

								INNER JOIN hemxxmh b
									ON b.kode_finger = a.kode

								INNER JOIN hemjbmh c
									ON c.id_hemxxmh = b.id

								WHERE c.is_harian_lepas = 1
									AND a.nama = "MAKAN HL UMUM"
							) z

							WHERE z.shift IS NOT NULL
								AND z.tanggal_jadwal BETWEEN :start_date AND :end_date

							GROUP BY
								z.kode,
								z.shift,
								z.tanggal_jadwal
						) h

						GROUP BY h.tanggal_jadwal
					) hl ON hl.tanggal_jadwal = x.tanggal

					/* =========================
					NON KARYAWAN: SUMBER CEKLOK HTSPRTD
					========================= */
					LEFT JOIN (
						SELECT
							h.tanggal_jadwal,

							COUNT(DISTINCT CASE
								WHEN h.shift = 1 THEN h.kode
							END) AS nk_shift1,

							COUNT(DISTINCT CASE
								WHEN h.shift = 2 THEN h.kode
							END) AS nk_shift2,

							COUNT(DISTINCT CASE
								WHEN h.shift = 3 THEN h.kode
							END) AS nk_shift3

						FROM (
							SELECT
								z.kode,
								z.shift,
								z.tanggal_jadwal

							FROM (
								SELECT
									b.kode_finger AS kode,

									CASE
										WHEN TIME(a.tanggal_jam) >= "10:00:00"
											AND TIME(a.tanggal_jam) < "15:00:00"
											THEN 1

										WHEN TIME(a.tanggal_jam) >= "17:00:00"
											AND TIME(a.tanggal_jam) < "21:00:00"
											THEN 2

										WHEN TIME(a.tanggal_jam) >= "00:00:00"
											AND TIME(a.tanggal_jam) < "04:00:00"
											THEN 3

										ELSE NULL
									END AS shift,

									CASE
										WHEN TIME(a.tanggal_jam) < "04:00:00"
											THEN DATE_SUB(
												DATE(a.tanggal_jam),
												INTERVAL 1 DAY
											)
										ELSE DATE(a.tanggal_jam)
									END AS tanggal_jadwal

								FROM htsprtd a

								INNER JOIN hemxxmh b
									ON b.kode_finger = a.kode

								INNER JOIN hemjbmh c
									ON c.id_hemxxmh = b.id

								WHERE c.is_non_karyawan = 1
									AND LOWER(TRIM(a.nama)) = "makan"
							) z

							WHERE z.shift IS NOT NULL
								AND z.tanggal_jadwal BETWEEN :start_date AND :end_date

							GROUP BY
								z.kode,
								z.shift,
								z.tanggal_jadwal
						) h

						GROUP BY h.tanggal_jadwal
					) nk ON nk.tanggal_jadwal = x.tanggal

					/* =========================
					SUPERVISOR DAN KOORDINATOR
					========================= */
					LEFT JOIN (
						SELECT
							tanggal,

							SUM(CASE
								WHEN nama = "Supervisor" AND shift = "1"
									THEN jumlah ELSE 0
							END) AS spv_shift1,

							SUM(CASE
								WHEN nama = "Supervisor" AND shift = "2"
									THEN jumlah ELSE 0
							END) AS spv_shift2,

							SUM(CASE
								WHEN nama = "Supervisor" AND shift = "3"
									THEN jumlah ELSE 0
							END) AS spv_shift3,

							SUM(CASE
								WHEN nama = "Koordinator" AND shift = "1"
									THEN jumlah ELSE 0
							END) AS koor_shift1,

							SUM(CASE
								WHEN nama = "Koordinator" AND shift = "2"
									THEN jumlah ELSE 0
							END) AS koor_shift2,

							SUM(CASE
								WHEN nama = "Koordinator" AND shift = "3"
									THEN jumlah ELSE 0
							END) AS koor_shift3

						FROM makan_catering_spv_koor

						WHERE is_active = 1
							AND tanggal BETWEEN :start_date AND :end_date
							AND nama IN ("Supervisor", "Koordinator")

						GROUP BY tanggal
					) sk ON sk.tanggal = x.tanggal

					/* =========================
					INPUT HL UMUM
					========================= */
					LEFT JOIN (
						SELECT
							tanggal,

							SUM(CASE
								WHEN shift = "1"
									THEN jumlah ELSE 0
							END) AS input_hl_shift1,

							SUM(CASE
								WHEN shift = "2"
									THEN jumlah ELSE 0
							END) AS input_hl_shift2,

							SUM(CASE
								WHEN shift = "3"
									THEN jumlah ELSE 0
							END) AS input_hl_shift3

						FROM makan_catering_hl_umum

						WHERE is_active = 1
							AND tanggal BETWEEN :start_date AND :end_date

						GROUP BY tanggal
					) input_hl_umum ON input_hl_umum.tanggal = x.tanggal

					LEFT JOIN (
						SELECT tanggal, SUM(jumlah_orang) AS tamu_shift1
						FROM cetak_makan_h
						WHERE is_active = 1
							AND tanggal BETWEEN :start_date AND :end_date
						GROUP BY tanggal
					) tamu_h ON tamu_h.tanggal = x.tanggal

					GROUP BY
						x.tanggal

					ORDER BY
						x.tanggal

		');
		$rs_data_sql = $qs_data_sql->fetchAll();

	} else {
		$rs_data_sql = [];
	}
	
	$data = [
		"message" => "Upload berhasil!",
		"type_message" => "success",
		"lembur" => $rs_data_sql  
	];

    // BEGIN results akhir
	$is_debug = true;
    if($is_debug == true){
        $results = array(
            "debug" => $debug,
            "data" => $data,
            "results" => $rs_opt,
            "pagination" => array(
                "more" => $morePages
            )
        );
    }else{
        $results = array(
            "data" => $data,
            "results" => $rs_opt,
            "pagination" => array(
                "more" => $morePages
            )
        );
    }
    // END results akhir

    echo json_encode($results);

?>

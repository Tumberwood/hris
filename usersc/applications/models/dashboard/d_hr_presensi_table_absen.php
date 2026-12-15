<?php
    /**
     * Digunakan
     */
    require_once("../../../../users/init.php");
    require_once("../../../../usersc/lib/DataTables.php");
    require_once("../../../../usersc/helpers/datatables_fn_debug.php");

    require_once("../../../../usersc/vendor/autoload.php");
    use Carbon\Carbon;

    // BEGIN definisi variable untuk fn_ajax_results.php
    $data      = array();
    $rs_opt    = array();
    $c_rs_opt  = 0;
    $morePages = 0;
    // END definisi variable untuk fn_ajax_results.php

    $start_date = $_POST['start_date'];
    $end_date   = $_POST['end_date'];
    $dept       = $_POST['dept'];
    $absen      = $_POST['absen'];

    /*
    |--------------------------------------------------------------------------
    | FILTER KARYAWAN DAN DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    $where = '';

    if (isset($_POST['id_heyxxmh']) && (int) $_POST['id_heyxxmh'] > 0) {
        $id_heyxxmh = (int) $_POST['id_heyxxmh'];
        $where .= ' AND peg.id = '.$id_heyxxmh;
    }

    if (isset($_POST['dept']) && $_POST['dept'] != '' && $_POST['dept'] != 0) {
        $where .= ' AND dep.nama = :dept';
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY UNION ALL
    |--------------------------------------------------------------------------
    */

    $query = '
        SELECT
            result.id,
            result.tanggal,
            result.kode,
            result.nik,
            result.nama,
            result.departemen,
            result.jenis,
            result.jam_awal,
            result.jam_akhir,
            result.keterangan
        FROM (
            SELECT
                a.id,
                DATE_FORMAT(a.tanggal, "%d %b %Y") AS tanggal,
                a.kode,
                peg.kode AS nik,
                peg.nama,
                dep.nama AS departemen,
                absen.nama AS jenis,
                a.jam_awal,
                a.jam_akhir,
                a.keterangan
            FROM htlxxrh AS a
            LEFT JOIN hemxxmh AS peg
                ON peg.id = a.id_hemxxmh
            LEFT JOIN htlxxmh AS absen
                ON absen.id = a.id_htlxxmh
            INNER JOIN hemjbmh AS jb
                ON jb.id_hemxxmh = peg.id
            LEFT JOIN hodxxmh AS dep
                ON dep.id = jb.id_hodxxmh
            WHERE a.jenis = 1
                AND a.is_active = 1
                '.$where.'
                AND a.tanggal BETWEEN :start_date AND :end_date
                AND absen.nama = :absen

            UNION ALL

            SELECT
                a.id,
                DATE_FORMAT(a.tanggal, "%d %b %Y") AS tanggal,
                a.kode,
                peg.kode AS nik,
                peg.nama,
                dep.nama AS departemen,
                absen.nama AS jenis,
                NULL AS jam_awal,
                NULL AS jam_akhir,
                NULL AS keterangan
            FROM htsprrd AS a
            LEFT JOIN hemxxmh AS peg
                ON peg.id = a.id_hemxxmh
            INNER JOIN hemjbmh AS jb
                ON jb.id_hemxxmh = peg.id
            LEFT JOIN hodxxmh AS dep
                ON dep.id = jb.id_hodxxmh
            LEFT JOIN htlxxmh AS absen
                ON absen.kode = a.status_presensi_in
            WHERE 1 = 1
                '.$where.'
                AND a.tanggal BETWEEN :start_date AND :end_date
                AND a.status_presensi_in = "AL"
                AND NOT EXISTS (
                    SELECT 1
                    FROM htsrptd AS cari
                    WHERE cari.tanggal = a.tanggal
                    AND cari.id_hemxxmh_pengaju = peg.id
                )
                AND absen.nama = :absen
        ) AS result
        ORDER BY result.id ASC
    ';

    /*
    |--------------------------------------------------------------------------
    | EKSEKUSI QUERY
    |--------------------------------------------------------------------------
    */

    $qs_hemxxmh = $db
        ->raw()
        ->bind(':absen', $absen)
        ->bind(':start_date', $start_date)
        ->bind(':end_date', $end_date);

    if (isset($_POST['dept']) && $_POST['dept'] != '' && $_POST['dept'] != 0) {
        $qs_hemxxmh->bind(':dept', $dept);
    }

    $qs_hemxxmh = $qs_hemxxmh->exec($query);

    $rs_hemxxmh = $qs_hemxxmh->fetchAll();

    /*
    |--------------------------------------------------------------------------
    | RESULTS
    |--------------------------------------------------------------------------
    */

    $data = array(
        'result' => $rs_hemxxmh,
        'start_date' => $start_date,
        'end_date' => $end_date
    );

    // tampilkan results
    require_once("../../../../usersc/helpers/fn_ajax_results.php");

?>
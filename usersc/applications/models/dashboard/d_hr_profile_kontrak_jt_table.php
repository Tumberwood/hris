<?php
    /**
     * Digunakan untuk menampilkan detail karyawan berdasarkan bulan akhir kontrak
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

    $bulan = $_POST['bulan'];

    $qs_hemxxmh = $db
        ->raw()
        ->bind(':bulan', $bulan)
        ->exec('
            SELECT
                a.kode,
                a.nama,
                DATE_FORMAT(b.tanggal_akhir_kontrak, "%d %b %Y") AS tanggal_akhir_kontrak,
                MONTHNAME(b.tanggal_akhir_kontrak) AS bulan,
                dep.nama AS departemen,
                hetxxmh.nama AS jabatan,
                hosxxmh.nama AS unit_kerja
            FROM hemxxmh a
            JOIN hemjbmh b ON b.id_hemxxmh = a.id
            LEFT JOIN hodxxmh dep ON dep.id = b.id_hodxxmh
            LEFT JOIN hetxxmh ON hetxxmh.id = b.id_hetxxmh
            LEFT JOIN hosxxmh ON hosxxmh.id = b.id_hosxxmh
            WHERE DATE_FORMAT(b.tanggal_akhir_kontrak, "%M %Y") = :bulan
            ORDER BY b.tanggal_akhir_kontrak ASC
        ');

    $rs_hemxxmh = $qs_hemxxmh->fetchAll();

    $data = array(
        'result' => $rs_hemxxmh
    );

    // tampilkan results
    require_once("../../../../usersc/helpers/fn_ajax_results.php");
?>
<?php
    /**
     * Digunakan untuk menampilkan jumlah karyawan berdasarkan bulan akhir kontrak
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

    $tanggal_awal = Carbon::now()->startOfMonth();
    $tanggal_akhir = Carbon::now()->startOfMonth()->addMonths(3);

    $qs_hemxxmh = $db
        ->query('select', 'hemxxmh')
        ->get([
            "DATE_FORMAT(hemjbmh.tanggal_akhir_kontrak, '%Y-%m') as bulan_key",
            "DATE_FORMAT(hemjbmh.tanggal_akhir_kontrak, '%M %Y') as bulan",
            "COUNT(DISTINCT hemxxmh.id) as c_karyawan"
        ])
        ->join('hemjbmh', 'hemjbmh.id_hemxxmh = hemxxmh.id', 'INNER')
        ->where('hemjbmh.tanggal_akhir_kontrak', $tanggal_awal->format('Y-m-d'), '>=')
        ->where('hemjbmh.tanggal_akhir_kontrak', $tanggal_akhir->format('Y-m-d'), '<')
        ->group_by('bulan_key')
        ->order('bulan_key')
        ->exec();

    $rs_hemxxmh = $qs_hemxxmh->fetchAll();

    $category = array();
    $category['name'] = 'Bulan';

    $series1 = array();
    $series1['name'] = 'Karyawan';

    foreach ($rs_hemxxmh as $key => $row) {
        $category['data'][] = $row['bulan'];
        $series1['data'][] = (int) $row['c_karyawan'];
    }

    $results = array();
    array_push($results, $category);
    array_push($results, $series1);

    $data = array(
        'results_emp_contract' => $results
    );

    // tampilkan results
    require_once("../../../../usersc/helpers/fn_ajax_results.php");
?>
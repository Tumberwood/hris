<?php 
    require_once( "../../../../users/init.php" );
	require_once( "../../../../usersc/lib/DataTables.php" );
	require_once( "../../../../usersc/helpers/datatables_fn_debug.php" );

    // BEGIN definisi variable untuk fn_ajax_results.php
    $data      = array();
    $rs_opt    = array();
    $c_rs_opt  = 0;
    $morePages = 0;
    // END definisi variable untuk fn_ajax_results.php

    // BEGIN select2 pagination preparation
    $page        = $_GET['page'];
    $resultCount = 10;
    $offset      = ($page - 1) * $resultCount;
    // END select2 pagination preparation

    if($_GET['id_htlgnth_old'] > 0){
        $id_htlgnth_old = $_GET['id_htlgnth_old'];
    }else{
        $id_htlgnth_old = 0;
    }

    // BEGIN query options self.
    // Hanya dipanggil jika field ada nilai id nya
    if($id_htlgnth_old > 0){
        $qs_htlgnth_self = $db
            ->query('select', 'htlgnth')
            ->get([
                'htlgnth.id as id',
                'CONCAT(DATE_FORMAT(htlgnth.tanggal, "%d %b %Y")," - ", htlgnth.nama) as text'
            ])
            ->where('htlgnth.id', $id_htlgnth_old )
            ->limit(1)
            ->offset($offset)
            ->exec();
        $rs_htlgnth_self = $qs_htlgnth_self->fetchAll();
    }else{
        $rs_htlgnth_self = [];
    }
    // END query options self

    // BEGIN query options all except self
    $qs_htlgnth_all = $db
        ->query('select', 'htlgnth')
        ->get([
            'htlgnth.id as id',
            'CONCAT(DATE_FORMAT(htlgnth.tanggal, "%d %b %Y")," - ", htlgnth.nama) as text'
        ])
        ->where('htlgnth.is_active',1)
        ->where('htlgnth.id', $id_htlgnth_old, '<>' )
        ->where( function ( $r ) {
            $q = $_GET['search'];
            $r
                ->where('htlgnth.kode', '%' . $q . '%', 'LIKE' )
                ->or_where('htlgnth.nama', '%' . $q . '%', 'LIKE' );
        } )
        ->order('htlgnth.id desc')
        ->limit($resultCount)
        ->offset($offset)
        ->exec();
    $rs_htlgnth_all = $qs_htlgnth_all->fetchAll();
    // END query options all except self
    
    // BEGIN menggabungkan options
    if(count($rs_htlgnth_self) > 0){
        $rs_opt = array_merge($rs_htlgnth_self, $rs_htlgnth_all);
    }else{
        $rs_opt = $rs_htlgnth_all;
    }
    $c_rs_opt = count($rs_opt);    
    // END menggabungkan options

    // BEGIN finalisasi paginasi select2
    $endCount  = $offset + $resultCount;
    $morePages = $endCount > $c_rs_opt;
    // END finalisasi paginasi select2
    $data = array(
        'id_htlgnth_old'=> $id_htlgnth_old
    );
    // tampilkan results
    require_once( "../../../../usersc/helpers/fn_ajax_results.php" );

?>
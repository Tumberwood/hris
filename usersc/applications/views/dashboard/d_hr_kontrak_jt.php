<?php
    require_once '../../../../users/init.php';
    require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';

    if (!securePage($_SERVER['PHP_SELF'])) {
        die();
    }
?>

<?php
    $nama_tabel    = '';
    $nama_tabels_d = [];
?>

<!-- begin content here -->

<div class="row">
    <div class="col-lg-12">
        <div class="ibox">
            <div class="ibox-content">
                <div class="row">

                    <div class="col-lg-6">
                        <div id="chartEmpContract"></div>
                    </div>

                    <div class="col-lg-6">

                        <h3 id="total_contract" style="text-align:center;"></h3>

                        <h3 id="kontrak">Table Kontrak Berakhir</h3>

                        <div class="ibox">
                            <div class="ibox-content">
                                <div class="table-responsive">
                                    <table id="tblkontrak" class="table table-striped table-bordered table-hover nowrap" width="100%">
                                        <thead>
                                            <tr>
                                                <th>NIK</th>
                                                <th>Nama</th>
                                                <th>Departemen</th>
                                                <th>Unit Kerja</th>
                                                <th>Jabatan</th>
                                                <th>Tanggal Akhir Kontrak</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- BEGIN JS -->

<?php require_once $abs_us_root . $us_url_root . 'usersc/templates/' . $settings->template . '/template_js_load.php'; ?>

<!-- load highcharts -->
<script src="<?=$us_url_root?>usersc/templates/<?=$settings->template?>/assets/js/plugins/highcharts/highcharts.js"></script>
<script src="<?=$us_url_root?>usersc/templates/<?=$settings->template?>/assets/js/plugins/highcharts/highcharts-more.js"></script>
<script src="<?=$us_url_root?>usersc/templates/<?=$settings->template?>/assets/js/plugins/highcharts/exporting.js"></script>
<script src="<?=$us_url_root?>usersc/templates/<?=$settings->template?>/assets/js/plugins/highcharts/no-data-to-display.js"></script>

<?php require_once $abs_us_root . $us_url_root . 'usersc/templates/' . $settings->template . '/template_js_setup.php'; ?>
<?php require_once $abs_us_root . $us_url_root . 'usersc/templates/' . $settings->template . '/template_js_datatables_load.php'; ?>

<script src="<?=$us_url_root?>usersc/helpers/hakaksescrud_hd_fn.js"></script>

<?php require_once $abs_us_root . $us_url_root . 'usersc/applications/views/dashboard/fn/d_hr_kontrak_jt.php'; ?>

<!-- BEGIN datatables here -->

<script type="text/javascript">

    $(document).ready(function() {

        chartEmpContract();

    });

</script>

<!-- END datatables here -->

<!-- end content here -->

<!-- do not erase -->

<?php require_once $abs_us_root.$us_url_root.'users/includes/html_footer.php'; ?>
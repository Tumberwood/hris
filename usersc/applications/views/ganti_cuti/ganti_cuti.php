<?php
    require_once '../../../../users/init.php';
    require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
    if (!securePage($_SERVER['PHP_SELF'])) {
        die();
    }
?>

<?php
	$nama_tabel    = 'ganti_cuti';
	$nama_tabels_d = [];
?>

<!-- begin content here -->

<div class="row">
	<div class="col">
		<div class="ibox ">
			<div class="ibox-content">
				<div class="table-responsive">
                    <table id="tblganti_cuti" class="table table-striped table-bordered table-hover nowrap" width="100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Jenis</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th>Approval</th>
                            </tr>
                        </thead>
                    </table>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- BEGIN JS -->
<?php require_once $abs_us_root . $us_url_root . 'usersc/templates/' . $settings->template . '/template_js_load.php'; ?>
<?php require_once $abs_us_root . $us_url_root . 'usersc/templates/' . $settings->template . '/template_js_setup.php'; ?>
<?php require_once $abs_us_root . $us_url_root . 'usersc/templates/' . $settings->template . '/template_js_datatables_load.php'; ?>
<script src="<?=$us_url_root?>usersc/helpers/hakaksescrud_hd_fn.js"></script>

<?php require_once $abs_us_root . $us_url_root . 'usersc/applications/views/ganti_cuti/fn/ganti_cuti_fn.php'; ?>

<!-- BEGIN datatables here -->
<script type="text/javascript">
		// ------------- default variable, do not erase
		var edtganti_cuti, tblganti_cuti, show_inactive_status_ganti_cuti = 0, id_ganti_cuti;
		var id_hemxxmh_old = 0;
		var id_htlgnth_old = 0;
		is_need_approval = 1;
		// ------------- end of default variable
		
		$(document).ready(function() {
			//start datatables editor
			edtganti_cuti = new $.fn.dataTable.Editor( {
				ajax: {
					url: "../../models/ganti_cuti/ganti_cuti.php",
					type: 'POST',
					data: function (d){
						d.show_inactive_status_ganti_cuti = show_inactive_status_ganti_cuti;
					}
				},
				table: "#tblganti_cuti",
				fields: [ 
					{
						label: "start_on",
						name: "start_on",
						type: "hidden"
					},	{
						label: "finish_on",
						name: "finish_on",
						type: "hidden"
					},	{
						label: "nama_tabel",
						name: "nama_tabel",
						def: "ganti_cuti",
						type: "hidden"
					},	{
						label: "Active Status",
						name: "ganti_cuti.is_active",
                        type: "hidden",
						def: 1
					}, 	
					{
						label: "Karyawan <sup class='text-danger'>*<sup>",
						name: "ganti_cuti.id_hemxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hemxxmh/hemxxmh_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_hemxxmh_old: id_hemxxmh_old,
										search: params.term || '',
										page: params.page || 1
									}
										return query;
								},
								processResults: function (data, params) {
									return {
										results: data.results,
										pagination: {
											more: true
										}
									};
								},
								cache: true,
								minimumInputLength: 1,
								maximum: 10,
								delay: 500,
								maximumSelectionLength: 5,
								minimumResultsForSearch: -1,
							},
						}
					},
					{
						label: "Tanggal Cuti <sup class='text-danger'>*<sup>",
						name: "ganti_cuti.id_htlgnth",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/ganti_cuti/htlgnth_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htlgnth_old: id_htlgnth_old,
										is_denda: 1,
										search: params.term || '',
										page: params.page || 1
									}
										return query;
								},
								processResults: function (data, params) {
									return {
										results: data.results,
										pagination: {
											more: true
										}
									};
								},
								cache: true,
								minimumInputLength: 1,
								maximum: 10,
								delay: 500,
								maximumSelectionLength: 5,
								minimumResultsForSearch: -1,
							},
						}
					}, 	
					{
						label: "Keterangan<sup class='text-danger'>*<sup>",
						name: "ganti_cuti.keterangan",
						type: "textarea"
					}
				]
			} );

			edtganti_cuti.on( 'preOpen', function( e, mode, action ) {
				start_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edtganti_cuti.field('start_on').val(start_on);
				
				if(action == 'create'){
					tblganti_cuti.rows().deselect();
				}
			});

			edtganti_cuti.on("open", function (e, mode, action) {
				$(".modal-dialog").addClass("modal-lg");
			});

            edtganti_cuti.on( 'preSubmit', function (e, data, action) {
				if(action != 'remove'){
					
					// BEGIN of validasi ganti_cuti.id_hemxxmh 
					id_hemxxmh = edtganti_cuti.field('ganti_cuti.id_hemxxmh').val();
					if(!id_hemxxmh || id_hemxxmh == ''){
						edtganti_cuti.field('ganti_cuti.id_hemxxmh').error( 'Wajib diisi!' );
					}
					// END of validasi ganti_cuti.id_hemxxmh 
					
					// BEGIN of validasi ganti_cuti.id_htlgnth 
					jenis = edtganti_cuti.field('ganti_cuti.id_htlgnth').val();
					if(!jenis || jenis == ''){
						edtganti_cuti.field('ganti_cuti.id_htlgnth').error( 'Wajib diisi!' );
					}
					// END of validasi ganti_cuti.id_htlgnth 
					
					// BEGIN of validasi ganti_cuti.keterangan 
					keterangan = edtganti_cuti.field('ganti_cuti.keterangan').val();
					if(!keterangan || keterangan == ''){
						edtganti_cuti.field('ganti_cuti.keterangan').error( 'Wajib diisi!' );
					}
					// END of validasi ganti_cuti.keterangan 
					
					// BEGIN of validasi ganti_cuti.tanggal 
					// tanggal = edtganti_cuti.field('ganti_cuti.tanggal').val();
					// if(!tanggal || tanggal == ''){
					// 	edtganti_cuti.field('ganti_cuti.tanggal').error( 'Wajib diisi!' );
					// }
					// END of validasi ganti_cuti.tanggal 
					
				}
				
				if ( edtganti_cuti.inError() ) {
					return false;
				}
			});
			
			edtganti_cuti.on('initSubmit', function(e, action) {
				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edtganti_cuti.field('finish_on').val(finish_on);
			});

			//start datatables
			tblganti_cuti = $('#tblganti_cuti').DataTable( {
				ajax: {
					url: "../../models/ganti_cuti/ganti_cuti.php",
					type: 'POST',
					data: function (d){
						d.show_inactive_status_ganti_cuti = show_inactive_status_ganti_cuti;
					}
				},
				responsive: false,
				order: [[ 0, "desc" ]],
				columns: [
					{ data: "ganti_cuti.id",visible:false },
					{ data: "hemxxmh_data" },
					{ data: "htlgnth.tanggal" },
					{ data: "ganti_cuti.keterangan" },
					{ 
						data: "ganti_cuti.is_approve" ,
						render: function (data){
							if (data == 0){
								return '';
							}else if(data == 1){
								return '<i class="fa fa-check text-navy"></i>';
							}else if(data == 2){
								return '<i class="fa fa-undo text-muted"></i>';
							}else if(data == -9){
								return '<i class="fa fa-remove text-danger"></i>';
							} else {
								return '';
							}
						} 
					}
				],
				buttons: [
					// BEGIN breaking generate button
					<?php
						$id_table    = 'id_ganti_cuti';
						$table       = 'tblganti_cuti';
						$edt         = 'edtganti_cuti';
						$show_status = '_ganti_cuti';
						$table_name  = $nama_tabel;

						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;
						$arr_buttons_action 	= ['create', 'edit', 'nonaktif_h'];
						$arr_buttons_approve 	= ['approve'];
						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 
					?>
					// END breaking generate button
				],
				rowCallback: function( row, data, index ) {
					if ( data.ganti_cuti.is_active == 0 ) {
						$('td', row).addClass('text-danger');
					}
				}
			} );
			
			tblganti_cuti.on( 'init', function () {
				// atur hak akses
				CekInitHeaderH(tblganti_cuti);
			} );
			
			tblganti_cuti.on( 'select', function( e, dt, type, indexes ) {
				ganti_cuti_data    = tblganti_cuti.row( { selected: true } ).data().ganti_cuti;
				id_ganti_cuti      = ganti_cuti_data.id;
				id_transaksi_h = id_ganti_cuti; // dipakai untuk general
				is_approve     = ganti_cuti_data.is_approve;
				is_nextprocess = ganti_cuti_data.is_nextprocess;
				is_jurnal      = ganti_cuti_data.is_jurnal;
				is_active      = ganti_cuti_data.is_active;
				id_hemxxmh_old      = ganti_cuti_data.id_hemxxmh;
				id_htlgnth_old      = ganti_cuti_data.id_htlgnth;

				// atur hak akses
				CekSelectHeaderH(tblganti_cuti);
			} );

			tblganti_cuti.on( 'deselect', function () {
				// reload dipanggil di function CekDeselectHeader
				id_ganti_cuti = '';
				id_hemxxmh_old = 0;
				id_htlgnth_old = 0;

				// atur hak akses
				CekDeselectHeaderH(tblganti_cuti);
			} );
			
		} );// end of document.ready
	
	</script>

<!-- END datatables here -->

<!-- end content here -->

<!-- do not erase -->
<?php require_once $abs_us_root.$us_url_root.'users/includes/html_footer.php'; ?>

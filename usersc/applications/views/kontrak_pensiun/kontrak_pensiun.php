<?php
    require_once '../../../../users/init.php';
    require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
    if (!securePage($_SERVER['PHP_SELF'])) {
        die();
    }
?>

<?php
	$nama_tabel    = 'kontrak_pensiun';
	$nama_tabels_d = [];
?>

<!-- begin content here -->

<div class="row">
	<div class="col">
		<div class="ibox ">
			<div class="ibox-content">
				<div class="table-responsive">
                    <table id="tblkontrak_pensiun" class="table table-striped table-bordered table-hover nowrap" width="100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Keterangan</th>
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

<?php require_once $abs_us_root . $us_url_root . 'usersc/applications/views/kontrak_pensiun/fn/kontrak_pensiun_fn.php'; ?>

<!-- BEGIN datatables here -->
<script type="text/javascript">
		// ------------- default variable, do not erase
		var edtkontrak_pensiun, tblkontrak_pensiun, show_inactive_status_kontrak_pensiun = 0, id_kontrak_pensiun;
		var id_hemxxmh_old = 0;
		is_need_approval = 1;
		// ------------- end of default variable
		
		$(document).ready(function() {
			//start datatables editor
			edtkontrak_pensiun = new $.fn.dataTable.Editor( {
				ajax: {
					url: "../../models/kontrak_pensiun/kontrak_pensiun.php",
					type: 'POST',
					data: function (d){
						d.show_inactive_status_kontrak_pensiun = show_inactive_status_kontrak_pensiun;
					}
				},
				table: "#tblkontrak_pensiun",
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
						def: "kontrak_pensiun",
						type: "hidden"
					},	{
						label: "Active Status",
						name: "kontrak_pensiun.is_active",
                        type: "hidden",
						def: 1
					}, 	
					{
						label: "Karyawan <sup class='text-danger'>*<sup>",
						name: "kontrak_pensiun.id_hemxxmh",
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
					// 			processResults: function (data, params) {
					// 				return {
					// 					results: data.results,
					// 					pagination: {
					// 						more: true
					// 					}
					// 				};
					// 			},
					// 			cache: true,
					// 			minimumInputLength: 1,
					// 			maximum: 10,
					// 			delay: 500,
					// 			maximumSelectionLength: 5,
					// 			minimumResultsForSearch: -1,
					// 		},
					// 	}
					// },
					{ 	
						label: "Keterangan<sup class='text-danger'>*<sup>",
						name: "kontrak_pensiun.keterangan",
						type: "textarea"
					}
				]
			} );

			edtkontrak_pensiun.on( 'preOpen', function( e, mode, action ) {
				start_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edtkontrak_pensiun.field('start_on').val(start_on);
				
				if(action == 'create'){
					tblkontrak_pensiun.rows().deselect();
				}
			});

			edtkontrak_pensiun.on("open", function (e, mode, action) {
				$(".modal-dialog").addClass("modal-lg");
			});

            edtkontrak_pensiun.on( 'preSubmit', function (e, data, action) {
				if(action != 'remove'){
					
					// BEGIN of validasi kontrak_pensiun.id_hemxxmh 
					id_hemxxmh = edtkontrak_pensiun.field('kontrak_pensiun.id_hemxxmh').val();
					if(!id_hemxxmh || id_hemxxmh == ''){
						edtkontrak_pensiun.field('kontrak_pensiun.id_hemxxmh').error( 'Wajib diisi!' );
					}
					// END of validasi kontrak_pensiun.id_hemxxmh 

					
					// BEGIN of cek unik kontrak_pensiun.id_hemxxmh 
					if(action == 'create'){
						id_hemxxmh = 0;
					}
					
					$.ajax( {
						url: '../../../helpers/validate_fn_unique.php',
						dataType: 'json',
						type: 'POST',
						async: false,
						data: {
							table_name: 'kontrak_pensiun',
							nama_field: 'id_hemxxmh',
							nama_field_value: '"'+id_hemxxmh+'"',
							id_transaksi: id_hemxxmh
						},
						success: function ( json ) {
							if(json.data.count > 0){
								edtkontrak_pensiun.field('kontrak_pensiun.id_hemxxmh').error( 'Data tidak boleh kembar!' );
							}
						}
					} );
					// END of cek unik kontrak_pensiun.id_hemxxmh 
					
					
					// BEGIN of validasi kontrak_pensiun.keterangan 
					keterangan = edtkontrak_pensiun.field('kontrak_pensiun.keterangan').val();
					if(!keterangan || keterangan == ''){
						edtkontrak_pensiun.field('kontrak_pensiun.keterangan').error( 'Wajib diisi!' );
					}
					// END of validasi kontrak_pensiun.keterangan 
					
					
				}
				
				if ( edtkontrak_pensiun.inError() ) {
					return false;
				}
			});
			
			edtkontrak_pensiun.on('initSubmit', function(e, action) {
				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edtkontrak_pensiun.field('finish_on').val(finish_on);
			});

			//start datatables
			tblkontrak_pensiun = $('#tblkontrak_pensiun').DataTable( {
				ajax: {
					url: "../../models/kontrak_pensiun/kontrak_pensiun.php",
					type: 'POST',
					data: function (d){
						d.show_inactive_status_kontrak_pensiun = show_inactive_status_kontrak_pensiun;
					}
				},
				responsive: false,
				order: [[ 0, "desc" ]],
				columns: [
					{ data: "kontrak_pensiun.id",visible:false },
					{ data: "hemxxmh_data" },
					{ data: "kontrak_pensiun.keterangan" },
				],
				buttons: [
					// BEGIN breaking generate button
					<?php
						$id_table    = 'id_kontrak_pensiun';
						$table       = 'tblkontrak_pensiun';
						$edt         = 'edtkontrak_pensiun';
						$show_status = '_kontrak_pensiun';
						$table_name  = $nama_tabel;

						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;
						$arr_buttons_action 	= ['create', 'edit', 'nonaktif_h'];
						$arr_buttons_approve 	= [];
						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 
					?>
					// END breaking generate button
				],
				rowCallback: function( row, data, index ) {
					if ( data.kontrak_pensiun.is_active == 0 ) {
						$('td', row).addClass('text-danger');
					}
				}
			} );
			
			tblkontrak_pensiun.on( 'init', function () {
				// atur hak akses
				CekInitHeaderH(tblkontrak_pensiun);
			} );
			
			tblkontrak_pensiun.on( 'select', function( e, dt, type, indexes ) {
				kontrak_pensiun_data    = tblkontrak_pensiun.row( { selected: true } ).data().kontrak_pensiun;
				id_kontrak_pensiun      = kontrak_pensiun_data.id;
				id_transaksi_h = id_kontrak_pensiun; // dipakai untuk general
				is_approve     = kontrak_pensiun_data.is_approve;
				is_nextprocess = kontrak_pensiun_data.is_nextprocess;
				is_jurnal      = kontrak_pensiun_data.is_jurnal;
				is_active      = kontrak_pensiun_data.is_active;
				id_hemxxmh_old      = kontrak_pensiun_data.id_hemxxmh;

				// atur hak akses
				CekSelectHeaderH(tblkontrak_pensiun);
			} );

			tblkontrak_pensiun.on( 'deselect', function () {
				// reload dipanggil di function CekDeselectHeader
				id_kontrak_pensiun = '';
				id_hemxxmh_old = 0;

				// atur hak akses
				CekDeselectHeaderH(tblkontrak_pensiun);
			} );
			
		} );// end of document.ready
	
	</script>

<!-- END datatables here -->

<!-- end content here -->

<!-- do not erase -->
<?php require_once $abs_us_root.$us_url_root.'users/includes/html_footer.php'; ?>

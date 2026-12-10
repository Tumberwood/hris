<?php
    require_once '../../../../users/init.php';
    require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
    if (!securePage($_SERVER['PHP_SELF'])) {
        die();
    }
?>

<?php
	$nama_tabel       = 'hgsptth_hl';
    $nama_tabels_d 	= [];
    $nama_tabels_d[0] = 'hgsemtd_hl';
?>

<!-- begin content here -->

<div class="row">
    <div class="col">
        <div class="ibox collapsed" id="iboxfilter">
            <div class="ibox-title">
                <h5 class="text-navy">Filter</h5>&nbsp
                <button class="btn btn-primary btn-xs collapse-link"><i class="fa fa-chevron-up"></i></button>
            </div>
            <div class="ibox-content">
				<form class="form-horizontal" id="frmhgsptth_hl">
                    <div class="form-group row">
                        <label class="col-lg-3 col-form-label">Tanggal Awal Hari Sabtu</label>
                        <div class="col-lg-5">
                            <div class="input-group input-daterange" id="periode">
                                <input type="text" id="start_date" class="form-control">
                                <div class="input-group-addon">
                                    <span class="fa fa-calendar"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-4">
                            <button class="btn btn-primary" type="submit" id="go">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
	<div class="col">
		<div class="ibox ">
			<div class="ibox-content">
				<div class="table-responsive">
					<table id="tblhgsptth_hl" class="table table-striped table-bordered table-hover nowrap" width="100%">
                        <thead>
                            <tr>
								<th>ID</th>
                                <th>Tanggal Awal</th>
                                <th>Tanggal Akhir</th>
                                <th>Dari Tanggal</th>
                            </tr>
                        </thead>
                    </table>
					
					<div class="row">
						<div class="col">
							<div class="ibox collapsed" id="iboxfilter">
								<div class="ibox-title">
									<h5 class="text-navy">Filter</h5>&nbsp
									<button class="btn btn-primary btn-xs collapse-link"><i class="fa fa-chevron-up"></i></button>
								</div>
								<div class="ibox-content">
									<form class="form-horizontal" id="frmhgsemtd_hl">
										<div class="form-group row">
											<label class="col-lg-3 col-form-label">Bagian</label>
											<div class="col-lg-5">
												<select class="form-control" id="select_bagian" name="select_bagian"></select>
											</div>
										</div>
										<div class="form-group row">
											<div class="col-lg-4">
												<button class="btn btn-primary" type="submit" id="go">Submit</button>
											</div>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>

					<div class="tabs-container">
						<ul class="nav nav-tabs" role="tablist">
							<li><a class="nav-link active" data-toggle="tab" href="#tab_sabtu"> Sabtu</a></li>
							<li><a class="nav-link" data-toggle="tab" href="#tab_minggu"> Minggu</a></li>
							<li><a class="nav-link" data-toggle="tab" href="#sen-jum"> Sen-Jum</a></li>
						</ul>
						<div class="tab-content">
							<div role="tabpanel" id="tab_sabtu" class="tab-pane active">	
								<div class="panel-body">
									<div class="row">
										<div class="col-md-4">
											<h3>Shift 1</h3>
											<div class="table-responsive">
												<table id="tblhgsemtd_hl_sabtu_s1" class="table table-striped table-bordered table-hover nowrap" width="100%">
													<thead>
														<tr>
															<th>ID</th>
															<th>id_hgsptth_hl</th>
															<th>Jam</th>
															<th>Nama</th>
														</tr>
													</thead>
												</table>
											</div>
										</div>
										<div class="col-md-4">
											<h3>Shift 2</h3>
											<div class="table-responsive">
												<table id="tblhgsemtd_hl_sabtu_s2" class="table table-striped table-bordered table-hover nowrap" width="100%">
													<thead>
														<tr>
															<th>ID</th>
															<th>id_hgsptth_hl</th>
															<th>Jam</th>
															<th>Nama</th>
														</tr>
													</thead>
		
												</table>
											</div> <!-- end of table -->
										</div>
										<div class="col-md-4">
											<h3>Shift 3</h3>
											<div class="table-responsive">
												<table id="tblhgsemtd_hl_sabtu_s3" class="table table-striped table-bordered table-hover nowrap" width="100%">
													<thead>
														<tr>
															<th>ID</th>
															<th>id_hgsptth_hl</th>
															<th>Jam</th>
															<th>Nama</th>
														</tr>
													</thead>
		
												</table>
											</div> <!-- end of table -->
										</div>
									</div>
								</div>
							</div>
							<div role="tabpanel" id="tab_minggu" class="tab-pane">	
								<div class="panel-body">
									<div class="row">
										<div class="col-md-4">
											<h3>Shift 1</h3>
											<div class="table-responsive">
												<table id="tblhgsemtd_hl_minggu_s1" class="table table-striped table-bordered table-hover nowrap" width="100%">
													<thead>
														<tr>
															<th>ID</th>
															<th>id_hgsptth_hl</th>
															<th>Jam</th>
															<th>Nama</th>
														</tr>
													</thead>
												</table>
											</div>
										</div>
										<div class="col-md-4">
											<h3>Shift 2</h3>
											<div class="table-responsive">
												<table id="tblhgsemtd_hl_minggu_s2" class="table table-striped table-bordered table-hover nowrap" width="100%">
													<thead>
														<tr>
															<th>ID</th>
															<th>id_hgsptth_hl</th>
															<th>Jam</th>
															<th>Nama</th>
														</tr>
													</thead>
		
												</table>
											</div> <!-- end of table -->
										</div>
										<div class="col-md-4">
											<h3>Shift 3</h3>
											<div class="table-responsive">
												<table id="tblhgsemtd_hl_minggu_s3" class="table table-striped table-bordered table-hover nowrap" width="100%">
													<thead>
														<tr>
															<th>ID</th>
															<th>id_hgsptth_hl</th>
															<th>Jam</th>
															<th>Nama</th>
														</tr>
													</thead>
		
												</table>
											</div> <!-- end of table -->
										</div>
									</div>
								</div>
							</div>
							<div role="tabpanel" id="sen-jum" class="tab-pane">
								<div class="panel-body">
									<div class="row">
										<div class="col-md-4">
											<h3>Shift 1</h3>
											<div class="table-responsive">
												<table id="tblhgsemtd_hl_senjum_s1" class="table table-striped table-bordered table-hover nowrap" width="100%">
													<thead>
														<tr>
															<th>ID</th>
															<th>id_hgsptth_hl</th>
															<th>Jam</th>
															<th>Nama</th>
														</tr>
													</thead>
												</table>
											</div>
										</div>
										<div class="col-md-4">
											<h3>Shift 2</h3>
											<div class="table-responsive">
												<table id="tblhgsemtd_hl_senjum_s2" class="table table-striped table-bordered table-hover nowrap" width="100%">
													<thead>
														<tr>
															<th>ID</th>
															<th>id_hgsptth_hl</th>
															<th>Jam</th>
															<th>Nama</th>
														</tr>
													</thead>
		
												</table>
											</div> <!-- end of table -->
										</div>
										<div class="col-md-4">
											<h3>Shift 3</h3>
											<div class="table-responsive">
												<table id="tblhgsemtd_hl_senjum_s3" class="table table-striped table-bordered table-hover nowrap" width="100%">
													<thead>
														<tr>
															<th>ID</th>
															<th>id_hgsptth_hl</th>
															<th>Jam</th>
															<th>Nama</th>
														</tr>
													</thead>
		
												</table>
											</div> <!-- end of table -->
										</div>
									</div>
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
<?php require_once $abs_us_root . $us_url_root . 'usersc/templates/' . $settings->template . '/template_js_setup.php'; ?>
<?php require_once $abs_us_root . $us_url_root . 'usersc/templates/' . $settings->template . '/template_js_datatables_load.php'; ?>
<script src="<?=$us_url_root?>usersc/helpers/hakaksescrud_hd_fn.js"></script>

<?php require_once $abs_us_root . $us_url_root . 'usersc/applications/views/hgsptth_hl/fn/hgsptth_hl_fn.php'; ?>

<!-- BEGIN datatables here -->
<script type="text/javascript">
		// ------------- default variable, do not erase
		var edthgsptth_hl, tblhgsptth_hl, show_inactive_status_hgsptth_hl = 0, id_hgsptth_hl = 0;
        var edthgsemtd_hl_senjum_s1, tblhgsemtd_hl_senjum_s1, show_inactive_status_hgsemtd_hl = 0, id_hgsemtd_hl;
		// ------------- end of default variable
		var id_htsptth_old = 0;
		var id_htsxxmh_old = 0;
		var id_hemxxmh_old = 0;
		var id_htsptth_v3_old = 0;
		var id_hgsptth_hl_old = 0;
		var id_hobxxmh_old = 0;
		var select_bagian = 0;
		var generated_on = null;
		
		// BEGIN datepicker init
		$('#periode').datepicker({
			setDate: new Date(),
			autoclose: true,
			todayHighlight: true,
			clearBtn: true,
			format: "dd M yyyy",
			minViewMode: 'month' 
		});

        // BEGIN select2 init
        $("#select_bagian").select2({
			placeholder: 'Ketik atau TekanTanda Panah Kanan',
			allowClear: true,
			multiple: true,
			ajax: {
				url: "../../models/hobxxmh/hobxxmh_fn_opt.php",
				dataType: 'json',
				data: function (params) {
					var query = {
						id_hobxxmh_old: id_hobxxmh_old,
						search: params.term || '',
						page: params.page || 1
					}
						return query;
				},
				processResults: function (data, params) {
					data.results.push({
						id: '999',  
						text: 'NON SHIFT'
					}, {
						id: '998',  
						text: 'MANAGEMENT TRAINEE'
					});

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
			}
			
		});
        // END select2 init

		$('#start_date').datepicker('setDate', tanggal_hariini_dmy);
		$(document).ready(function() {
			
			//start datatables editor
			edthgsptth_hl = new $.fn.dataTable.Editor( {
				ajax: {
					url: "../../models/hgsptth_hl/hgsptth_hl.php",
					type: 'POST',
					data: function (d){
						d.show_inactive_status_hgsptth_hl = show_inactive_status_hgsptth_hl;
						d.start_date = start_date;
					}
				},
				table: "#tblhgsptth_hl",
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
						def: "hgsptth_hl",
						type: "hidden"
					},	{
						label: "Active Status",
						name: "hgsptth_hl.is_active",
                        type: "hidden",
						def: 1
					},	
					{
						label: "Tanggal Awal <sup class='text-danger'>*<sup>",
						name: "hgsptth_hl.tanggal_awal",
						fieldInfo: "Tanggal Awal wajib hari sabtu",
						type: "datetime",
						def: function () {
							let today = new Date();

							// Jika bukan Sabtu, cari Sabtu berikutnya
							if (today.getDay() !== 6) {
								let daysUntilSaturday = (6 - today.getDay() + 7) % 7;
								today.setDate(today.getDate() + daysUntilSaturday);
							}

							return today;
						},
						opts: {
							minDate: new Date('1900-01-01'),
							firstDay: 0,
							disableDays: [0,1,2,3,4,5]
						},
						format: 'DD MMM YYYY',
						fieldInfo: "Hanya muncul hari Sabtu"
					},	
					{
						label: "Tanggal Akhir ",
						name: "hgsptth_hl.tanggal_akhir",
						fieldInfo: "Tanggal Akhir: Tanggal Awal + 7 Days",
						type: "datetime",
						def: function () { 
							return new Date(); 
						},
						opts:{
							minDate: new Date('1900-01-01'),
							firstDay: 0
						},
						format: 'DD MMM YYYY'
					}, 
					{
						label: "Copy dari Periode Jadwal",
						name: "hgsptth_hl.id_hgsptth_hl",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hgsptth_hl/hgsptth_hl_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_transaksi_h: id_hgsptth_hl,
										id_hgsptth_hl_old: id_hgsptth_hl_old,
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
								minimumResultsForSearch: -1
							}
						}
					},	
					{
						label: "Copy dari Periode Jadwal", //dibuat selection
						name: "hgsptth_hl.dari_tanggal",
						type: "datetime",
						opts:{
							minDate: new Date('1900-01-01'),
							firstDay: 0
						},
						format: 'DD MMM YYYY'
					}, 	
				]
			} );
			
			edthgsptth_hl.on( 'preOpen', function( e, mode, action ) {
				start_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsptth_hl.field('start_on').val(start_on);
				edthgsptth_hl.field('hgsptth_hl.tanggal_akhir').disable();
				edthgsptth_hl.field('hgsptth_hl.dari_tanggal').hide();

				if(action == 'create'){
					tblhgsptth_hl.rows().deselect();
				}
			});

            edthgsptth_hl.on("open", function (e, mode, action) {
				$(".modal-dialog").addClass("modal-lg");
			});
			
			edthgsptth_hl.dependent( 'hgsptth_hl.id_hgsptth_hl', function ( val, data, callback ) {
				if (val > 0) {
					autofillField('hgsptth_hl', val, 'DATE_FORMAT(tanggal_awal, "%d %b %Y") tanggal');
					var tanggal = autofillData.tanggal;

					console.log(tanggal);
					edthgsptth_hl.field('hgsptth_hl.dari_tanggal').val(tanggal);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsptth_hl.dependent( 'hgsptth_hl.tanggal_awal', function ( val, data, callback ) {
				if (val != null) {
					var startDate = moment(val);
					startDate.add(6, 'days');

					var tanggal_akhir = startDate.format('DD MMM YYYY');
					edthgsptth_hl.field('hgsptth_hl.tanggal_akhir').val(tanggal_akhir);
				}
				return {}
			}, {event: 'keyup change'});
			
			edthgsptth_hl.on( 'preSubmit', function (e, data, action) {
				if(action != 'remove'){
					// BEGIN of validasvalidasiSubmit(edt)i hgsptth_hl.tanggal_awal
					if ( ! edthgsptth_hl.field('hgsptth_hl.tanggal_awal').isMultiValue() ) {
						tanggal_awal = edthgsptth_hl.field('hgsptth_hl.tanggal_awal').val();
						if(!tanggal_awal || tanggal_awal == ''){
							edthgsptth_hl.field('hgsptth_hl.tanggal_awal').error( 'Wajib diisi!' );
						}else{
							tanggal_awal_ymd = moment(tanggal_awal).format('YYYY-MM-DD');
						}
					}
					// END of validasi hgsptth_hl.tanggal_awal
				}
				
				if ( edthgsptth_hl.inError() ) {
					return false;
				}
			});

			edthgsptth_hl.on('initSubmit', function(e, action) {
				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsptth_hl.field('finish_on').val(finish_on);
			});
			
			edthgsptth_hl.on( 'postSubmit', function (e, json, data, action, xhr) {
				// event setelah Create atau Edit, dibedakan dari parameter action
				// action : "create" | "edit"
				// do something
				tblhgsptth_hl.ajax.reload(null,false);
			} );
			
			//start datatables
			start_date = moment($('#start_date').val()).format('YYYY-MM-DD');
			tblhgsptth_hl = $('#tblhgsptth_hl').DataTable( {
				ajax: {
					url: "../../models/hgsptth_hl/hgsptth_hl.php",
					type: 'POST',
					data: function (d){
						d.show_inactive_status_hgsptth_hl = show_inactive_status_hgsptth_hl;
						d.start_date = start_date;
					}
				},
				order: [[ 1, "desc" ],[2, "asc"]],
				columns: [
					{ data: "hgsptth_hl.id",visible:false },
					{ data: "hgsptth_hl.tanggal_awal"},
					{ data: "hgsptth_hl.tanggal_akhir"},
					{ data: "hgsptth_hl.dari_tanggal"}
				],
				buttons: [

					// BEGIN breaking generate button
					<?php
						$id_table    = 'id_hgsptth_hl';
						$table       = 'tblhgsptth_hl';
						$edt         = 'edthgsptth_hl';
						$show_status = '_hgsptth_hl';
						$table_name  = $nama_tabel;

						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;
						$arr_buttons_action 	= ['create', 'edit', 'nonaktif_h'];
						$arr_buttons_approve 	= ['approve','cancel_approve','void'];
						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 
					?>
					{
						text: '<i class="fa fa-google"></i>',
						name: 'btnGenJadwal',
						className: 'btn btn-xs btn-outline',
						titleAttr: '',
						action: function ( e, dt, node, config ) {
							e.preventDefault(); 
							var timestamp = moment(timestamp).format('YYYY-MM-DD HH:mm:ss');
							// console.log(dari_tanggal_select);
							notifyprogress = $.notify({
								message: 'Processing ...</br> Jangan tutup halaman sampai notifikasi ini hilang!'
							},{
								z_index: 9999,
								allow_dismiss: false,
								type: 'info',
								delay: 0
							});

							$.ajax( {
								url: "../../models/hgsptth_hl/hgsptth_hl_fn_gen_jadwal_ferry.php",
								dataType: 'json',
								type: 'POST',
								data: {
									id_hgsptth_hl		: id_hgsptth_hl,
									tanggal_awal		: tanggal_awal_select,
									tanggal_akhir		: tanggal_akhir_select,
									dari_tanggal		: dari_tanggal_select,
									timestamp			: timestamp
								},
								success: function ( json ) {

									$.notify({
										message: json.data.message
									},{
										type: json.data.type_message
									});

									tblhgsptth_hl.ajax.reload(function ( json ) {
										notifyprogress.close();
									}, false);
								}
							} );
						}
					}
				],
				rowCallback: function( row, data, index ) {
					if ( data.hgsptth_hl.is_active == 0 ) {
						$('td', row).addClass('text-danger');
					}
				}
			} );

			tblhgsptth_hl.on( 'init', function () {
				// atur hak akses
				tbl_details = [	
								tblhgsemtd_hl_senjum_s1, 
								tblhgsemtd_hl_senjum_s2, 
								tblhgsemtd_hl_senjum_s3,
								tblhgsemtd_hl_sabtu_s1, 
								tblhgsemtd_hl_sabtu_s2, 
								tblhgsemtd_hl_sabtu_s3,
								tblhgsemtd_hl_minggu_s1, 
								tblhgsemtd_hl_minggu_s2, 
								tblhgsemtd_hl_minggu_s3
								];
				CekInitHeaderHD(tblhgsptth_hl, tbl_details);
				tblhgsptth_hl.button( 'btnGenJadwal:name' ).disable();
			} );
			
			tblhgsptth_hl.on( 'select', function( e, dt, type, indexes ) {
				data_hgsptth_hl = tblhgsptth_hl.row( { selected: true } ).data().hgsptth_hl;
				id_hgsptth_hl  = data_hgsptth_hl.id;
				id_transaksi_h   = id_hgsptth_hl; // dipakai untuk general
				is_approve       = data_hgsptth_hl.is_approve;
				is_nextprocess   = data_hgsptth_hl.is_nextprocess;
				is_jurnal        = data_hgsptth_hl.is_jurnal;
				is_active        = data_hgsptth_hl.is_active;
				tanggal_awal_select        = data_hgsptth_hl.tanggal_awal;
				dari_tanggal_select        = data_hgsptth_hl.dari_tanggal;
				tipe        = data_hgsptth_hl.tipe;
				tanggal_akhir_select        = data_hgsptth_hl.tanggal_akhir;
				id_hgsptth_hl_old        = data_hgsptth_hl.id_hgsptth_hl;
				generated_on        = data_hgsptth_hl.generated_on;
				
				// atur hak akses
				tbl_details = [	
								tblhgsemtd_hl_senjum_s1, 
								tblhgsemtd_hl_senjum_s2, 
								tblhgsemtd_hl_senjum_s3,
								tblhgsemtd_hl_sabtu_s1, 
								tblhgsemtd_hl_sabtu_s2, 
								tblhgsemtd_hl_sabtu_s3,
								tblhgsemtd_hl_minggu_s1, 
								tblhgsemtd_hl_minggu_s2, 
								tblhgsemtd_hl_minggu_s3
								];
				CekSelectHeaderHD(tblhgsptth_hl, tbl_details);
				if (dari_tanggal_select != null && generated_on == null) {
					tblhgsptth_hl.button( 'btnGenJadwal:name' ).enable();
				} else {
					tblhgsptth_hl.button( 'btnGenJadwal:name' ).disable();
				}
			} );
			
			tblhgsptth_hl.on( 'deselect', function () {
				// reload dipanggil di function CekDeselectHeader
				id_hgsptth_hl = 0;
				id_htsptth_v3 = 0;
				id_htsptth_old = 0;
				id_htsptth = 0
				tipe = '';

				tanggal_awal_select = null;
				tanggal_akhir_select = null;
				dari_tanggal_select = null;
				id_htsptth_select = 0;
				id_hgsptth_hl_old = 0;
				generated_on = null;

				// atur hak akses
				
				tbl_details = [	
								tblhgsemtd_hl_senjum_s1, 
								tblhgsemtd_hl_senjum_s2, 
								tblhgsemtd_hl_senjum_s3,
								tblhgsemtd_hl_sabtu_s1, 
								tblhgsemtd_hl_sabtu_s2, 
								tblhgsemtd_hl_sabtu_s3,
								tblhgsemtd_hl_minggu_s1, 
								tblhgsemtd_hl_minggu_s2, 
								tblhgsemtd_hl_minggu_s3
								];
				CekDeselectHeaderHD(tblhgsptth_hl, tbl_details);
				tblhgsptth_hl.button( 'btnGenJadwal:name' ).disable();
			} );

			$("#frmhgsptth_hl").submit(function(e) {
				e.preventDefault();
			}).validate({
				rules: {
					
				},
				submitHandler: function(frmhgsptth_hl) {
					start_date 		= moment($('#start_date').val()).format('YYYY-MM-DD');
					
					notifyprogress = $.notify({
						message: 'Processing ...</br> Jangan tutup halaman sampai notifikasi ini hilang!'
					},{
						z_index: 9999,
						allow_dismiss: false,
						type: 'info',
						delay: 0
					});

					tblhgsptth_hl.ajax.reload(function ( json ) {
						notifyprogress.close();
					}, false);
					return false; 
				}
			});

			///sabtu
// --------- start _detail --------------- //

			//start datatables editor
			edthgsemtd_hl_sabtu_s1 = new $.fn.dataTable.Editor( {
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_sabtu_s1.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				table: "#tblhgsemtd_hl_sabtu_s1",
				formOptions: {
					main: {
						focus: 3
					}
				},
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
						def: "hgsemtd_hl",
						type: "hidden"
					},	{
						label: "id_hgsptth_hl",
						name: "hgsemtd_hl.id_hgsptth_hl",
						type: "hidden"
					},	{
						label: "Active Status",
						name: "hgsemtd_hl.is_active",
                        type: "hidden",
						def: 1
					},	{
						label: "Hari",
						name: "hgsemtd_hl.nama",
                        type: "hidden",
						def: "sabtu"
					}, 	{
						label: "Nama <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hemxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hemxxmh/hemxxmh_fn_opt_hl_only.php",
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
						label: "Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.shift",
						type: "select",
						placeholder : "Select",
						options: [
							{ "label": "1", "value": 1 },
							{ "label": "2", "value": 2 },
							{ "label": "3", "value": 3 },
							{ "label": "OFF", "value": 4 },
							{ "label": "NS", "value": 5 },
						],
						def:1
					},
					{
						label: "Grup Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_htsptth_v3",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsptth_v3/htsptth_v3_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsptth_v3_old: id_htsptth_v3_old,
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
						label: "Bagian <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hobxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hobxxmh/hobxxmh_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_hobxxmh_old: id_hobxxmh_old,
										search: params.term || '',
										page: params.page || 1
									}
										return query;
								},
								processResults: function (data, params) {
									data.results.push({
										id: '999',  
										text: 'NON SHIFT'
									}, {
										id: '998',  
										text: 'MANAGEMENT TRAINEE'
									});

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
						label: "Jam",  
						name: "hgsemtd_hl.jam",
						type: "hidden"
					},
					{
						label: "Jam <sup class='text-danger'>*<sup>",    
						name: "hgsemtd_hl.id_htsxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsxxmh/htsxxmh_fn_opt_new.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsxxmh_old: id_htsxxmh_old,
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
					}
				]
			} );
			
			edthgsemtd_hl_sabtu_s1.on( 'preOpen', function( e, mode, action ) {
				edthgsemtd_hl_sabtu_s1.field('hgsemtd_hl.id_hgsptth_hl').val(id_hgsptth_hl);
				
				start_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_sabtu_s1.field('start_on').val(start_on);
				
				if(action == 'create'){
					tblhgsemtd_hl_sabtu_s1.rows().deselect();
					id_hobxxmh_old = select_bagian;
					edthgsemtd_hl_sabtu_s1.field('hgsemtd_hl.id_hobxxmh').val(select_bagian);
				}
			});

            edthgsemtd_hl_sabtu_s1.on("open", function (e, mode, action) {
				$(".modal-dialog").addClass("modal-lg");
			});
			
			edthgsemtd_hl_sabtu_s1.dependent( 'hgsemtd_hl.shift', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_sabtu_s1);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_sabtu_s1.dependent( 'hgsemtd_hl.id_htsptth_v3', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_sabtu_s1);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_sabtu_s1.on( 'preSubmit', function (e, data, action) {
				if(action == 'create'){
					validasiSubmit(action, edthgsemtd_hl_sabtu_s1, 'sabtu');
				}
				
				if ( edthgsemtd_hl_sabtu_s1.inError() ) {
					return false;
				}
			});

			edthgsemtd_hl_sabtu_s1.on('initSubmit', function(e, action) {
				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_sabtu_s1.field('finish_on').val(finish_on);
			});

			
			edthgsemtd_hl_sabtu_s1.on( 'postSubmit', function (e, json, data, action, xhr) {
				// event setelah Create atau Edit, dibedakan dari parameter action
				// action : "create" | "edit"
				// do something
				tblhgsemtd_hl_sabtu_s1.ajax.reload(null,false);
				tblhgsemtd_hl_sabtu_s2.ajax.reload(null,false);
				tblhgsemtd_hl_sabtu_s3.ajax.reload(null,false);
			} );
			
			//start datatables
			tblhgsemtd_hl_sabtu_s1 = $('#tblhgsemtd_hl_sabtu_s1').DataTable( {
				
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_sabtu_s1.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				order: [[ 2, "desc" ]],
				responsive: false,
				colReorder: true,
				columns: [
					{ data: "hgsemtd_hl.id",visible:false },
					{ data: "hgsemtd_hl.id_hgsptth_hl",visible:false },
					{ data: "htsxxmh_data" },
					{ data: "hemxxmh_data" }
				],
				buttons: [
					// BEGIN breaking generate button
					<?php
						$id_table    = 'id_hgsemtd_hl';
						$table       = 'tblhgsemtd_hl_sabtu_s1';
						$edt         = 'edthgsemtd_hl_sabtu_s1';
						$show_status = '_hgsemtd_hl';
						$table_name  = $nama_tabels_d[0];

						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;
						$arr_buttons_action 	= ['create', 'edit', 'remove'];
						$arr_buttons_approve 	= [];
						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 
					?>
					// END breaking generate button
				]
			} );

			tblhgsemtd_hl_sabtu_s1.on( 'draw', function( e, settings ) { 
				// atur hak akses
				cek_c_detail= 1;
				CekDrawDetailHD(tblhgsptth_hl, tblhgsemtd_hl_sabtu_s1, 'hgsemtd_hl' );
				CekDrawDetailHDFinal(tblhgsptth_hl);
			} );

			tblhgsemtd_hl_sabtu_s1.on( 'select', function( e, dt, type, indexes ) {
				data_hgsemtd_hl = tblhgsemtd_hl_sabtu_s1.row( { selected: true } ).data().hgsemtd_hl;
				id_hgsemtd_hl   = data_hgsemtd_hl.id;
				id_transaksi_d    = id_hgsemtd_hl; // dipakai untuk general
				is_active_d       = data_hgsemtd_hl.is_active;
				id_hemxxmh_old       = data_hgsemtd_hl.id_hemxxmh;
				id_htsptth_v3_old       = data_hgsemtd_hl.id_htsptth_v3;
				id_hobxxmh_old       = data_hgsemtd_hl.id_hobxxmh;
				id_htsxxmh_old       = data_hgsemtd_hl.id_htsxxmh;
				
				// atur hak akses
				CekSelectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_sabtu_s1 );
			} );

			tblhgsemtd_hl_sabtu_s1.on( 'deselect', function() {
				id_hgsemtd_hl = '';
				is_active_d = 0;
				id_hobxxmh_old = 0;
				id_hemxxmh_old = 0;
				id_htsxxmh_old = 0;
				id_htsptth_v3_old = 0;
				
				// atur hak akses
				CekDeselectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_sabtu_s1 );
			} );

// --------- end _detail --------------- //		

// --------- start _detail --------------- //

			//start datatables editor
			edthgsemtd_hl_sabtu_s2 = new $.fn.dataTable.Editor( {
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_sabtu_s2.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				table: "#tblhgsemtd_hl_sabtu_s2",
				formOptions: {
					main: {
						focus: 3
					}
				},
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
						def: "hgsemtd_hl",
						type: "hidden"
					},	{
						label: "id_hgsptth_hl",
						name: "hgsemtd_hl.id_hgsptth_hl",
						type: "hidden"
					},	{
						label: "Active Status",
						name: "hgsemtd_hl.is_active",
                        type: "hidden",
						def: 1
					},	{
						label: "Hari",
						name: "hgsemtd_hl.nama",
                        type: "hidden",
						def: "sabtu"
					}, 	{
						label: "Nama <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hemxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hemxxmh/hemxxmh_fn_opt_hl_only.php",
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
						label: "Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.shift",
						type: "select",
						placeholder : "Select",
						options: [
							{ "label": "1", "value": 1 },
							{ "label": "2", "value": 2 },
							{ "label": "3", "value": 3 },
							{ "label": "OFF", "value": 4 },
							{ "label": "NS", "value": 5 },
						],
						def:2
					},
					{
						label: "Grup Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_htsptth_v3",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsptth_v3/htsptth_v3_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsptth_v3_old: id_htsptth_v3_old,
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
						label: "Bagian <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hobxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hobxxmh/hobxxmh_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_hobxxmh_old: id_hobxxmh_old,
										search: params.term || '',
										page: params.page || 1
									}
										return query;
								},
								processResults: function (data, params) {
									data.results.push({
										id: '999',  
										text: 'NON SHIFT'
									}, {
										id: '998',  
										text: 'MANAGEMENT TRAINEE'
									});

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
						label: "Jam",  
						name: "hgsemtd_hl.jam",
						type: "hidden"
					},
					{
						label: "Jam <sup class='text-danger'>*<sup>",    
						name: "hgsemtd_hl.id_htsxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsxxmh/htsxxmh_fn_opt_new.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsxxmh_old: id_htsxxmh_old,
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
					}
				]
			} );
			
			edthgsemtd_hl_sabtu_s2.on( 'preOpen', function( e, mode, action ) {
				edthgsemtd_hl_sabtu_s2.field('hgsemtd_hl.id_hgsptth_hl').val(id_hgsptth_hl);
				
				start_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_sabtu_s2.field('start_on').val(start_on);
				
				if(action == 'create'){
					tblhgsemtd_hl_sabtu_s2.rows().deselect();
					id_hobxxmh_old = select_bagian;
					edthgsemtd_hl_sabtu_s2.field('hgsemtd_hl.id_hobxxmh').val(select_bagian);
				}
			});

            edthgsemtd_hl_sabtu_s2.on("open", function (e, mode, action) {
				$(".modal-dialog").addClass("modal-lg");
			});
			
			edthgsemtd_hl_sabtu_s2.dependent( 'hgsemtd_hl.shift', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_sabtu_s2);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_sabtu_s2.dependent( 'hgsemtd_hl.id_htsptth_v3', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_sabtu_s2);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_sabtu_s2.on( 'preSubmit', function (e, data, action) {
				if(action == 'create'){
					validasiSubmit(action, edthgsemtd_hl_sabtu_s2, 'sabtu');
				}
				
				if ( edthgsemtd_hl_sabtu_s2.inError() ) {
					return false;
				}
			});

			edthgsemtd_hl_sabtu_s2.on('initSubmit', function(e, action) {
				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_sabtu_s2.field('finish_on').val(finish_on);
			});

			
			edthgsemtd_hl_sabtu_s2.on( 'postSubmit', function (e, json, data, action, xhr) {
				// event setelah Create atau Edit, dibedakan dari parameter action
				// action : "create" | "edit"
				// do something
				tblhgsemtd_hl_sabtu_s1.ajax.reload(null,false);
				tblhgsemtd_hl_sabtu_s2.ajax.reload(null,false);
				tblhgsemtd_hl_sabtu_s3.ajax.reload(null,false);
			} );
			
			//start datatables
			tblhgsemtd_hl_sabtu_s2 = $('#tblhgsemtd_hl_sabtu_s2').DataTable( {
				
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_sabtu_s2.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				order: [[ 2, "desc" ]],
				responsive: false,
				colReorder: true,
				columns: [
					{ data: "hgsemtd_hl.id",visible:false },
					{ data: "hgsemtd_hl.id_hgsptth_hl",visible:false },
					{ data: "htsxxmh_data" },
					{ data: "hemxxmh_data" }
				],
				buttons: [
					// BEGIN breaking generate button
					<?php
						$id_table    = 'id_hgsemtd_hl';
						$table       = 'tblhgsemtd_hl_sabtu_s2';
						$edt         = 'edthgsemtd_hl_sabtu_s2';
						$show_status = '_hgsemtd_hl';
						$table_name  = $nama_tabels_d[0];

						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;
						$arr_buttons_action 	= ['create', 'edit', 'remove'];
						$arr_buttons_approve 	= [];
						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 
					?>
					// END breaking generate button
				]
			} );

			tblhgsemtd_hl_sabtu_s2.on( 'draw', function( e, settings ) { 
				// atur hak akses
				cek_c_detail= 1;
				CekDrawDetailHD(tblhgsptth_hl, tblhgsemtd_hl_sabtu_s2, 'hgsemtd_hl' );
				CekDrawDetailHDFinal(tblhgsptth_hl);
			} );

			tblhgsemtd_hl_sabtu_s2.on( 'select', function( e, dt, type, indexes ) {
				data_hgsemtd_hl = tblhgsemtd_hl_sabtu_s2.row( { selected: true } ).data().hgsemtd_hl;
				id_hgsemtd_hl   = data_hgsemtd_hl.id;
				id_transaksi_d    = id_hgsemtd_hl; // dipakai untuk general
				is_active_d       = data_hgsemtd_hl.is_active;
				id_hemxxmh_old       = data_hgsemtd_hl.id_hemxxmh;
				id_htsptth_v3_old       = data_hgsemtd_hl.id_htsptth_v3;
				id_hobxxmh_old       = data_hgsemtd_hl.id_hobxxmh;
				id_htsxxmh_old       = data_hgsemtd_hl.id_htsxxmh;
				
				// atur hak akses
				CekSelectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_sabtu_s2 );
			} );

			tblhgsemtd_hl_sabtu_s2.on( 'deselect', function() {
				id_hgsemtd_hl = '';
				is_active_d = 0;
				id_hobxxmh_old = 0;
				id_hemxxmh_old = 0;
				id_htsxxmh_old = 0;
				id_htsptth_v3_old = 0;
				
				// atur hak akses
				CekDeselectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_sabtu_s2 );
			} );

// --------- end _detail --------------- //		

// --------- start _detail --------------- //

			//start datatables editor
			edthgsemtd_hl_sabtu_s3 = new $.fn.dataTable.Editor( {
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_sabtu_s3.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				table: "#tblhgsemtd_hl_sabtu_s3",
				formOptions: {
					main: {
						focus: 3
					}
				},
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
						def: "hgsemtd_hl",
						type: "hidden"
					},	{
						label: "id_hgsptth_hl",
						name: "hgsemtd_hl.id_hgsptth_hl",
						type: "hidden"
					},	{
						label: "Active Status",
						name: "hgsemtd_hl.is_active",
                        type: "hidden",
						def: 1
					},	{
						label: "Hari",
						name: "hgsemtd_hl.nama",
                        type: "hidden",
						def: "sabtu"
					}, 	{
						label: "Nama <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hemxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hemxxmh/hemxxmh_fn_opt_hl_only.php",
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
						label: "Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.shift",
						type: "select",
						placeholder : "Select",
						options: [
							{ "label": "1", "value": 1 },
							{ "label": "2", "value": 2 },
							{ "label": "3", "value": 3 },
							{ "label": "OFF", "value": 4 },
							{ "label": "NS", "value": 5 },
						],
						def:3
					},
					{
						label: "Grup Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_htsptth_v3",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsptth_v3/htsptth_v3_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsptth_v3_old: id_htsptth_v3_old,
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
						label: "Bagian <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hobxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hobxxmh/hobxxmh_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_hobxxmh_old: id_hobxxmh_old,
										search: params.term || '',
										page: params.page || 1
									}
										return query;
								},
								processResults: function (data, params) {
									data.results.push({
										id: '999',  
										text: 'NON SHIFT'
									}, {
										id: '998',  
										text: 'MANAGEMENT TRAINEE'
									});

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
						label: "Jam",  
						name: "hgsemtd_hl.jam",
						type: "hidden"
					},
					{
						label: "Jam <sup class='text-danger'>*<sup>",    
						name: "hgsemtd_hl.id_htsxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsxxmh/htsxxmh_fn_opt_new.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsxxmh_old: id_htsxxmh_old,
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
					}
				]
			} );
			
			edthgsemtd_hl_sabtu_s3.on( 'preOpen', function( e, mode, action ) {
				edthgsemtd_hl_sabtu_s3.field('hgsemtd_hl.id_hgsptth_hl').val(id_hgsptth_hl);
				
				start_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_sabtu_s3.field('start_on').val(start_on);
				
				if(action == 'create'){
					tblhgsemtd_hl_sabtu_s3.rows().deselect();
					id_hobxxmh_old = select_bagian;
					edthgsemtd_hl_sabtu_s3.field('hgsemtd_hl.id_hobxxmh').val(select_bagian);
				}
			});

            edthgsemtd_hl_sabtu_s3.on("open", function (e, mode, action) {
				$(".modal-dialog").addClass("modal-lg");
			});
			
			edthgsemtd_hl_sabtu_s3.dependent( 'hgsemtd_hl.shift', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_sabtu_s3);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_sabtu_s3.dependent( 'hgsemtd_hl.id_htsptth_v3', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_sabtu_s3);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_sabtu_s3.on( 'preSubmit', function (e, data, action) {
				if(action == 'create'){
					validasiSubmit(action, edthgsemtd_hl_sabtu_s3, 'sabtu');
				}
				
				if ( edthgsemtd_hl_sabtu_s3.inError() ) {
					return false;
				}
			});

			edthgsemtd_hl_sabtu_s3.on('initSubmit', function(e, action) {
				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_sabtu_s3.field('finish_on').val(finish_on);
			});

			
			edthgsemtd_hl_sabtu_s3.on( 'postSubmit', function (e, json, data, action, xhr) {
				// event setelah Create atau Edit, dibedakan dari parameter action
				// action : "create" | "edit"
				// do something
				tblhgsemtd_hl_sabtu_s1.ajax.reload(null,false);
				tblhgsemtd_hl_sabtu_s2.ajax.reload(null,false);
				tblhgsemtd_hl_sabtu_s3.ajax.reload(null,false);
			} );
			
			//start datatables
			tblhgsemtd_hl_sabtu_s3 = $('#tblhgsemtd_hl_sabtu_s3').DataTable( {
				
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_sabtu_s3.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				order: [[ 2, "desc" ]],
				responsive: false,
				colReorder: true,
				columns: [
					{ data: "hgsemtd_hl.id",visible:false },
					{ data: "hgsemtd_hl.id_hgsptth_hl",visible:false },
					{ data: "htsxxmh_data" },
					{ data: "hemxxmh_data" }
				],
				buttons: [
					// BEGIN breaking generate button
					<?php
						$id_table    = 'id_hgsemtd_hl';
						$table       = 'tblhgsemtd_hl_sabtu_s3';
						$edt         = 'edthgsemtd_hl_sabtu_s3';
						$show_status = '_hgsemtd_hl';
						$table_name  = $nama_tabels_d[0];

						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;
						$arr_buttons_action 	= ['create', 'edit', 'remove'];
						$arr_buttons_approve 	= [];
						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 
					?>
					// END breaking generate button
				]
			} );

			tblhgsemtd_hl_sabtu_s3.on( 'draw', function( e, settings ) { 
				// atur hak akses
				cek_c_detail= 1;
				CekDrawDetailHD(tblhgsptth_hl, tblhgsemtd_hl_sabtu_s3, 'hgsemtd_hl' );
				CekDrawDetailHDFinal(tblhgsptth_hl);
			} );

			tblhgsemtd_hl_sabtu_s3.on( 'select', function( e, dt, type, indexes ) {
				data_hgsemtd_hl = tblhgsemtd_hl_sabtu_s3.row( { selected: true } ).data().hgsemtd_hl;
				id_hgsemtd_hl   = data_hgsemtd_hl.id;
				id_transaksi_d    = id_hgsemtd_hl; // dipakai untuk general
				is_active_d       = data_hgsemtd_hl.is_active;
				id_hemxxmh_old       = data_hgsemtd_hl.id_hemxxmh;
				id_htsptth_v3_old       = data_hgsemtd_hl.id_htsptth_v3;
				id_hobxxmh_old       = data_hgsemtd_hl.id_hobxxmh;
				id_htsxxmh_old       = data_hgsemtd_hl.id_htsxxmh;
				
				// atur hak akses
				CekSelectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_sabtu_s3 );
			} );

			tblhgsemtd_hl_sabtu_s3.on( 'deselect', function() {
				id_hgsemtd_hl = '';
				is_active_d = 0;
				id_hobxxmh_old = 0;
				id_hemxxmh_old = 0;
				id_htsxxmh_old = 0;
				id_htsptth_v3_old = 0;
				
				// atur hak akses
				CekDeselectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_sabtu_s3 );
			} );

// --------- end _detail --------------- //		

			///minggu
// --------- start _detail --------------- //

			//start datatables editor
			edthgsemtd_hl_minggu_s1 = new $.fn.dataTable.Editor( {
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_minggu_s1.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				table: "#tblhgsemtd_hl_minggu_s1",
				formOptions: {
					main: {
						focus: 3
					}
				},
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
						def: "hgsemtd_hl",
						type: "hidden"
					},	{
						label: "id_hgsptth_hl",
						name: "hgsemtd_hl.id_hgsptth_hl",
						type: "hidden"
					},	{
						label: "Active Status",
						name: "hgsemtd_hl.is_active",
                        type: "hidden",
						def: 1
					},	{
						label: "Hari",
						name: "hgsemtd_hl.nama",
                        type: "hidden",
						def: "minggu"
					}, 	{
						label: "Nama <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hemxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hemxxmh/hemxxmh_fn_opt_hl_only.php",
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
						label: "Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.shift",
						type: "select",
						placeholder : "Select",
						options: [
							{ "label": "1", "value": 1 },
							{ "label": "2", "value": 2 },
							{ "label": "3", "value": 3 },
							{ "label": "OFF", "value": 4 },
							{ "label": "NS", "value": 5 },
						],
						def:1
					},
					{
						label: "Grup Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_htsptth_v3",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsptth_v3/htsptth_v3_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsptth_v3_old: id_htsptth_v3_old,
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
						label: "Bagian <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hobxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hobxxmh/hobxxmh_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_hobxxmh_old: id_hobxxmh_old,
										search: params.term || '',
										page: params.page || 1
									}
										return query;
								},
								processResults: function (data, params) {
									data.results.push({
										id: '999',  
										text: 'NON SHIFT'
									}, {
										id: '998',  
										text: 'MANAGEMENT TRAINEE'
									});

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
						label: "Jam",  
						name: "hgsemtd_hl.jam",
						type: "hidden"
					},
					{
						label: "Jam <sup class='text-danger'>*<sup>",    
						name: "hgsemtd_hl.id_htsxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsxxmh/htsxxmh_fn_opt_new.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsxxmh_old: id_htsxxmh_old,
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
					}
				]
			} );
			
			edthgsemtd_hl_minggu_s1.on( 'preOpen', function( e, mode, action ) {
				edthgsemtd_hl_minggu_s1.field('hgsemtd_hl.id_hgsptth_hl').val(id_hgsptth_hl);
				
				start_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_minggu_s1.field('start_on').val(start_on);
				
				if(action == 'create'){
					tblhgsemtd_hl_minggu_s1.rows().deselect();
					id_hobxxmh_old = select_bagian;
					edthgsemtd_hl_minggu_s1.field('hgsemtd_hl.id_hobxxmh').val(select_bagian);
				}
			});

            edthgsemtd_hl_minggu_s1.on("open", function (e, mode, action) {
				$(".modal-dialog").addClass("modal-lg");
			});
			
			edthgsemtd_hl_minggu_s1.dependent( 'hgsemtd_hl.shift', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_minggu_s1);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_minggu_s1.dependent( 'hgsemtd_hl.id_htsptth_v3', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_minggu_s1);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_minggu_s1.on( 'preSubmit', function (e, data, action) {
				if(action == 'create'){
					validasiSubmit(action, edthgsemtd_hl_minggu_s1, 'minggu');
				}
				
				if ( edthgsemtd_hl_minggu_s1.inError() ) {
					return false;
				}
			});

			edthgsemtd_hl_minggu_s1.on('initSubmit', function(e, action) {
				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_minggu_s1.field('finish_on').val(finish_on);
			});

			
			edthgsemtd_hl_minggu_s1.on( 'postSubmit', function (e, json, data, action, xhr) {
				// event setelah Create atau Edit, dibedakan dari parameter action
				// action : "create" | "edit"
				// do something
				tblhgsemtd_hl_minggu_s1.ajax.reload(null,false);
				tblhgsemtd_hl_minggu_s2.ajax.reload(null,false);
				tblhgsemtd_hl_minggu_s3.ajax.reload(null,false);
			} );
			
			//start datatables
			tblhgsemtd_hl_minggu_s1 = $('#tblhgsemtd_hl_minggu_s1').DataTable( {
				
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_minggu_s1.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				order: [[ 2, "desc" ]],
				responsive: false,
				colReorder: true,
				columns: [
					{ data: "hgsemtd_hl.id",visible:false },
					{ data: "hgsemtd_hl.id_hgsptth_hl",visible:false },
					{ data: "htsxxmh_data" },
					{ data: "hemxxmh_data" }
				],
				buttons: [
					// BEGIN breaking generate button
					<?php
						$id_table    = 'id_hgsemtd_hl';
						$table       = 'tblhgsemtd_hl_minggu_s1';
						$edt         = 'edthgsemtd_hl_minggu_s1';
						$show_status = '_hgsemtd_hl';
						$table_name  = $nama_tabels_d[0];

						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;
						$arr_buttons_action 	= ['create', 'edit', 'remove'];
						$arr_buttons_approve 	= [];
						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 
					?>
					// END breaking generate button
				]
			} );

			tblhgsemtd_hl_minggu_s1.on( 'draw', function( e, settings ) { 
				// atur hak akses
				cek_c_detail= 1;
				CekDrawDetailHD(tblhgsptth_hl, tblhgsemtd_hl_minggu_s1, 'hgsemtd_hl' );
				CekDrawDetailHDFinal(tblhgsptth_hl);
			} );

			tblhgsemtd_hl_minggu_s1.on( 'select', function( e, dt, type, indexes ) {
				data_hgsemtd_hl = tblhgsemtd_hl_minggu_s1.row( { selected: true } ).data().hgsemtd_hl;
				id_hgsemtd_hl   = data_hgsemtd_hl.id;
				id_transaksi_d    = id_hgsemtd_hl; // dipakai untuk general
				is_active_d       = data_hgsemtd_hl.is_active;
				id_hemxxmh_old       = data_hgsemtd_hl.id_hemxxmh;
				id_htsptth_v3_old       = data_hgsemtd_hl.id_htsptth_v3;
				id_hobxxmh_old       = data_hgsemtd_hl.id_hobxxmh;
				id_htsxxmh_old       = data_hgsemtd_hl.id_htsxxmh;
				
				// atur hak akses
				CekSelectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_minggu_s1 );
			} );

			tblhgsemtd_hl_minggu_s1.on( 'deselect', function() {
				id_hgsemtd_hl = '';
				is_active_d = 0;
				id_hobxxmh_old = 0;
				id_hemxxmh_old = 0;
				id_htsxxmh_old = 0;
				id_htsptth_v3_old = 0;
				
				// atur hak akses
				CekDeselectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_minggu_s1 );
			} );

// --------- end _detail --------------- //		

// --------- start _detail --------------- //

			//start datatables editor
			edthgsemtd_hl_minggu_s2 = new $.fn.dataTable.Editor( {
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_minggu_s2.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				table: "#tblhgsemtd_hl_minggu_s2",
				formOptions: {
					main: {
						focus: 3
					}
				},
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
						def: "hgsemtd_hl",
						type: "hidden"
					},	{
						label: "id_hgsptth_hl",
						name: "hgsemtd_hl.id_hgsptth_hl",
						type: "hidden"
					},	{
						label: "Active Status",
						name: "hgsemtd_hl.is_active",
                        type: "hidden",
						def: 1
					},	{
						label: "Hari",
						name: "hgsemtd_hl.nama",
                        type: "hidden",
						def: "minggu"
					}, 	{
						label: "Nama <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hemxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hemxxmh/hemxxmh_fn_opt_hl_only.php",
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
						label: "Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.shift",
						type: "select",
						placeholder : "Select",
						options: [
							{ "label": "1", "value": 1 },
							{ "label": "2", "value": 2 },
							{ "label": "3", "value": 3 },
							{ "label": "OFF", "value": 4 },
							{ "label": "NS", "value": 5 },
						],
						def:2
					},
					{
						label: "Grup Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_htsptth_v3",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsptth_v3/htsptth_v3_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsptth_v3_old: id_htsptth_v3_old,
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
						label: "Bagian <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hobxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hobxxmh/hobxxmh_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_hobxxmh_old: id_hobxxmh_old,
										search: params.term || '',
										page: params.page || 1
									}
										return query;
								},
								processResults: function (data, params) {
									data.results.push({
										id: '999',  
										text: 'NON SHIFT'
									}, {
										id: '998',  
										text: 'MANAGEMENT TRAINEE'
									});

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
						label: "Jam",  
						name: "hgsemtd_hl.jam",
						type: "hidden"
					},
					{
						label: "Jam <sup class='text-danger'>*<sup>",    
						name: "hgsemtd_hl.id_htsxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsxxmh/htsxxmh_fn_opt_new.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsxxmh_old: id_htsxxmh_old,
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
					}
				]
			} );
			
			edthgsemtd_hl_minggu_s2.on( 'preOpen', function( e, mode, action ) {
				edthgsemtd_hl_minggu_s2.field('hgsemtd_hl.id_hgsptth_hl').val(id_hgsptth_hl);
				
				start_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_minggu_s2.field('start_on').val(start_on);
				
				if(action == 'create'){
					tblhgsemtd_hl_minggu_s2.rows().deselect();
					id_hobxxmh_old = select_bagian;
					edthgsemtd_hl_minggu_s2.field('hgsemtd_hl.id_hobxxmh').val(select_bagian);
				}
			});

            edthgsemtd_hl_minggu_s2.on("open", function (e, mode, action) {
				$(".modal-dialog").addClass("modal-lg");
			});
			
			edthgsemtd_hl_minggu_s2.dependent( 'hgsemtd_hl.shift', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_minggu_s2);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_minggu_s2.dependent( 'hgsemtd_hl.id_htsptth_v3', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_minggu_s2);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_minggu_s2.on( 'preSubmit', function (e, data, action) {
				if(action == 'create'){
					validasiSubmit(action, edthgsemtd_hl_minggu_s2, 'minggu');
				}
				
				if ( edthgsemtd_hl_minggu_s2.inError() ) {
					return false;
				}
			});

			edthgsemtd_hl_minggu_s2.on('initSubmit', function(e, action) {
				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_minggu_s2.field('finish_on').val(finish_on);
			});

			
			edthgsemtd_hl_minggu_s2.on( 'postSubmit', function (e, json, data, action, xhr) {
				// event setelah Create atau Edit, dibedakan dari parameter action
				// action : "create" | "edit"
				// do something
				tblhgsemtd_hl_minggu_s1.ajax.reload(null,false);
				tblhgsemtd_hl_minggu_s2.ajax.reload(null,false);
				tblhgsemtd_hl_minggu_s3.ajax.reload(null,false);
			} );
			
			//start datatables
			tblhgsemtd_hl_minggu_s2 = $('#tblhgsemtd_hl_minggu_s2').DataTable( {
				
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_minggu_s2.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				order: [[ 2, "desc" ]],
				responsive: false,
				colReorder: true,
				columns: [
					{ data: "hgsemtd_hl.id",visible:false },
					{ data: "hgsemtd_hl.id_hgsptth_hl",visible:false },
					{ data: "htsxxmh_data" },
					{ data: "hemxxmh_data" }
				],
				buttons: [
					// BEGIN breaking generate button
					<?php
						$id_table    = 'id_hgsemtd_hl';
						$table       = 'tblhgsemtd_hl_minggu_s2';
						$edt         = 'edthgsemtd_hl_minggu_s2';
						$show_status = '_hgsemtd_hl';
						$table_name  = $nama_tabels_d[0];

						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;
						$arr_buttons_action 	= ['create', 'edit', 'remove'];
						$arr_buttons_approve 	= [];
						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 
					?>
					// END breaking generate button
				]
			} );

			tblhgsemtd_hl_minggu_s2.on( 'draw', function( e, settings ) { 
				// atur hak akses
				cek_c_detail= 1;
				CekDrawDetailHD(tblhgsptth_hl, tblhgsemtd_hl_minggu_s2, 'hgsemtd_hl' );
				CekDrawDetailHDFinal(tblhgsptth_hl);
			} );

			tblhgsemtd_hl_minggu_s2.on( 'select', function( e, dt, type, indexes ) {
				data_hgsemtd_hl = tblhgsemtd_hl_minggu_s2.row( { selected: true } ).data().hgsemtd_hl;
				id_hgsemtd_hl   = data_hgsemtd_hl.id;
				id_transaksi_d    = id_hgsemtd_hl; // dipakai untuk general
				is_active_d       = data_hgsemtd_hl.is_active;
				id_hemxxmh_old       = data_hgsemtd_hl.id_hemxxmh;
				id_htsptth_v3_old       = data_hgsemtd_hl.id_htsptth_v3;
				id_hobxxmh_old       = data_hgsemtd_hl.id_hobxxmh;
				id_htsxxmh_old       = data_hgsemtd_hl.id_htsxxmh;
				
				// atur hak akses
				CekSelectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_minggu_s2 );
			} );

			tblhgsemtd_hl_minggu_s2.on( 'deselect', function() {
				id_hgsemtd_hl = '';
				is_active_d = 0;
				id_hobxxmh_old = 0;
				id_hemxxmh_old = 0;
				id_htsxxmh_old = 0;
				id_htsptth_v3_old = 0;
				
				// atur hak akses
				CekDeselectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_minggu_s2 );
			} );

// --------- end _detail --------------- //		

// --------- start _detail --------------- //

			//start datatables editor
			edthgsemtd_hl_minggu_s3 = new $.fn.dataTable.Editor( {
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_minggu_s3.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				table: "#tblhgsemtd_hl_minggu_s3",
				formOptions: {
					main: {
						focus: 3
					}
				},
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
						def: "hgsemtd_hl",
						type: "hidden"
					},	{
						label: "id_hgsptth_hl",
						name: "hgsemtd_hl.id_hgsptth_hl",
						type: "hidden"
					},	{
						label: "Active Status",
						name: "hgsemtd_hl.is_active",
                        type: "hidden",
						def: 1
					},	{
						label: "Hari",
						name: "hgsemtd_hl.nama",
                        type: "hidden",
						def: "minggu"
					}, 	{
						label: "Nama <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hemxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hemxxmh/hemxxmh_fn_opt_hl_only.php",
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
						label: "Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.shift",
						type: "select",
						placeholder : "Select",
						options: [
							{ "label": "1", "value": 1 },
							{ "label": "2", "value": 2 },
							{ "label": "3", "value": 3 },
							{ "label": "OFF", "value": 4 },
							{ "label": "NS", "value": 5 },
						],
						def:3
					},
					{
						label: "Grup Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_htsptth_v3",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsptth_v3/htsptth_v3_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsptth_v3_old: id_htsptth_v3_old,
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
						label: "Bagian <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hobxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hobxxmh/hobxxmh_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_hobxxmh_old: id_hobxxmh_old,
										search: params.term || '',
										page: params.page || 1
									}
										return query;
								},
								processResults: function (data, params) {
									data.results.push({
										id: '999',  
										text: 'NON SHIFT'
									}, {
										id: '998',  
										text: 'MANAGEMENT TRAINEE'
									});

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
						label: "Jam",  
						name: "hgsemtd_hl.jam",
						type: "hidden"
					},
					{
						label: "Jam <sup class='text-danger'>*<sup>",    
						name: "hgsemtd_hl.id_htsxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsxxmh/htsxxmh_fn_opt_new.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsxxmh_old: id_htsxxmh_old,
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
					}
				]
			} );
			
			edthgsemtd_hl_minggu_s3.on( 'preOpen', function( e, mode, action ) {
				edthgsemtd_hl_minggu_s3.field('hgsemtd_hl.id_hgsptth_hl').val(id_hgsptth_hl);
				
				start_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_minggu_s3.field('start_on').val(start_on);
				
				if(action == 'create'){
					tblhgsemtd_hl_minggu_s3.rows().deselect();
					id_hobxxmh_old = select_bagian;
					edthgsemtd_hl_minggu_s3.field('hgsemtd_hl.id_hobxxmh').val(select_bagian);
				}
			});

            edthgsemtd_hl_minggu_s3.on("open", function (e, mode, action) {
				$(".modal-dialog").addClass("modal-lg");
			});
			
			edthgsemtd_hl_minggu_s3.dependent( 'hgsemtd_hl.shift', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_minggu_s3);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_minggu_s3.dependent( 'hgsemtd_hl.id_htsptth_v3', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_minggu_s3);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_minggu_s3.on( 'preSubmit', function (e, data, action) {
				if(action == 'create'){
					validasiSubmit(action, edthgsemtd_hl_minggu_s3, 'minggu');
				}
				
				if ( edthgsemtd_hl_minggu_s3.inError() ) {
					return false;
				}
			});

			edthgsemtd_hl_minggu_s3.on('initSubmit', function(e, action) {
				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_minggu_s3.field('finish_on').val(finish_on);
			});

			
			edthgsemtd_hl_minggu_s3.on( 'postSubmit', function (e, json, data, action, xhr) {
				// event setelah Create atau Edit, dibedakan dari parameter action
				// action : "create" | "edit"
				// do something
				tblhgsemtd_hl_minggu_s1.ajax.reload(null,false);
				tblhgsemtd_hl_minggu_s2.ajax.reload(null,false);
				tblhgsemtd_hl_minggu_s3.ajax.reload(null,false);
			} );
			
			//start datatables
			tblhgsemtd_hl_minggu_s3 = $('#tblhgsemtd_hl_minggu_s3').DataTable( {
				
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_minggu_s3.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				order: [[ 2, "desc" ]],
				responsive: false,
				colReorder: true,
				columns: [
					{ data: "hgsemtd_hl.id",visible:false },
					{ data: "hgsemtd_hl.id_hgsptth_hl",visible:false },
					{ data: "htsxxmh_data" },
					{ data: "hemxxmh_data" }
				],
				buttons: [
					// BEGIN breaking generate button
					<?php
						$id_table    = 'id_hgsemtd_hl';
						$table       = 'tblhgsemtd_hl_minggu_s3';
						$edt         = 'edthgsemtd_hl_minggu_s3';
						$show_status = '_hgsemtd_hl';
						$table_name  = $nama_tabels_d[0];

						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;
						$arr_buttons_action 	= ['create', 'edit', 'remove'];
						$arr_buttons_approve 	= [];
						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 
					?>
					// END breaking generate button
				]
			} );

			tblhgsemtd_hl_minggu_s3.on( 'draw', function( e, settings ) { 
				// atur hak akses
				cek_c_detail= 1;
				CekDrawDetailHD(tblhgsptth_hl, tblhgsemtd_hl_minggu_s3, 'hgsemtd_hl' );
				CekDrawDetailHDFinal(tblhgsptth_hl);
			} );

			tblhgsemtd_hl_minggu_s3.on( 'select', function( e, dt, type, indexes ) {
				data_hgsemtd_hl = tblhgsemtd_hl_minggu_s3.row( { selected: true } ).data().hgsemtd_hl;
				id_hgsemtd_hl   = data_hgsemtd_hl.id;
				id_transaksi_d    = id_hgsemtd_hl; // dipakai untuk general
				is_active_d       = data_hgsemtd_hl.is_active;
				id_hemxxmh_old       = data_hgsemtd_hl.id_hemxxmh;
				id_htsptth_v3_old       = data_hgsemtd_hl.id_htsptth_v3;
				id_hobxxmh_old       = data_hgsemtd_hl.id_hobxxmh;
				id_htsxxmh_old       = data_hgsemtd_hl.id_htsxxmh;
				
				// atur hak akses
				CekSelectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_minggu_s3 );
			} );

			tblhgsemtd_hl_minggu_s3.on( 'deselect', function() {
				id_hgsemtd_hl = '';
				is_active_d = 0;
				id_hobxxmh_old = 0;
				id_hemxxmh_old = 0;
				id_htsxxmh_old = 0;
				id_htsptth_v3_old = 0;
				
				// atur hak akses
				CekDeselectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_minggu_s3 );
			} );

// --------- end _detail --------------- //		

			///Senjum
// --------- start _detail --------------- //

			//start datatables editor
			edthgsemtd_hl_senjum_s1 = new $.fn.dataTable.Editor( {
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_senjum_s1.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				table: "#tblhgsemtd_hl_senjum_s1",
				formOptions: {
					main: {
						focus: 3
					}
				},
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
						def: "hgsemtd_hl",
						type: "hidden"
					},	{
						label: "id_hgsptth_hl",
						name: "hgsemtd_hl.id_hgsptth_hl",
						type: "hidden"
					},	{
						label: "Active Status",
						name: "hgsemtd_hl.is_active",
                        type: "hidden",
						def: 1
					},	{
						label: "Hari",
						name: "hgsemtd_hl.nama",
                        type: "hidden",
						def: "senjum"
					}, 	{
						label: "Nama <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hemxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hemxxmh/hemxxmh_fn_opt_hl_only.php",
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
						label: "Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.shift",
						type: "select",
						placeholder : "Select",
						options: [
							{ "label": "1", "value": 1 },
							{ "label": "2", "value": 2 },
							{ "label": "3", "value": 3 },
							{ "label": "OFF", "value": 4 },
							{ "label": "NS", "value": 5 },
						],
						def:1
					},
					{
						label: "Grup Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_htsptth_v3",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsptth_v3/htsptth_v3_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsptth_v3_old: id_htsptth_v3_old,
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
						label: "Bagian <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hobxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hobxxmh/hobxxmh_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_hobxxmh_old: id_hobxxmh_old,
										search: params.term || '',
										page: params.page || 1
									}
										return query;
								},
								processResults: function (data, params) {
									data.results.push({
										id: '999',  
										text: 'NON SHIFT'
									}, {
										id: '998',  
										text: 'MANAGEMENT TRAINEE'
									});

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
						label: "Jam",  
						name: "hgsemtd_hl.jam",
						type: "hidden"
					},
					{
						label: "Jam <sup class='text-danger'>*<sup>",    
						name: "hgsemtd_hl.id_htsxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsxxmh/htsxxmh_fn_opt_new.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsxxmh_old: id_htsxxmh_old,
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
					}
				]
			} );
			
			edthgsemtd_hl_senjum_s1.on( 'preOpen', function( e, mode, action ) {
				edthgsemtd_hl_senjum_s1.field('hgsemtd_hl.id_hgsptth_hl').val(id_hgsptth_hl);
				
				start_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_senjum_s1.field('start_on').val(start_on);
				
				if(action == 'create'){
					tblhgsemtd_hl_senjum_s1.rows().deselect();
					id_hobxxmh_old = select_bagian;
					edthgsemtd_hl_senjum_s1.field('hgsemtd_hl.id_hobxxmh').val(select_bagian);
				}
			});

            edthgsemtd_hl_senjum_s1.on("open", function (e, mode, action) {
				$(".modal-dialog").addClass("modal-lg");
			});
			
			edthgsemtd_hl_senjum_s1.dependent( 'hgsemtd_hl.shift', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_senjum_s1);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_senjum_s1.dependent( 'hgsemtd_hl.id_htsptth_v3', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_senjum_s1);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_senjum_s1.on( 'preSubmit', function (e, data, action) {
				if(action == 'create'){
					validasiSubmit(action, edthgsemtd_hl_senjum_s1, 'senjum',);
				}
				
				if ( edthgsemtd_hl_senjum_s1.inError() ) {
					return false;
				}
			});

			edthgsemtd_hl_senjum_s1.on('initSubmit', function(e, action) {
				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_senjum_s1.field('finish_on').val(finish_on);
			});

			
			edthgsemtd_hl_senjum_s1.on( 'postSubmit', function (e, json, data, action, xhr) {
				// event setelah Create atau Edit, dibedakan dari parameter action
				// action : "create" | "edit"
				// do something
				tblhgsemtd_hl_senjum_s1.ajax.reload(null,false);
				tblhgsemtd_hl_senjum_s2.ajax.reload(null,false);
				tblhgsemtd_hl_senjum_s3.ajax.reload(null,false);
			} );
			
			//start datatables
			tblhgsemtd_hl_senjum_s1 = $('#tblhgsemtd_hl_senjum_s1').DataTable( {
				
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_senjum_s1.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				order: [[ 2, "desc" ]],
				responsive: false,
				colReorder: true,
				columns: [
					{ data: "hgsemtd_hl.id",visible:false },
					{ data: "hgsemtd_hl.id_hgsptth_hl",visible:false },
					{ data: "htsxxmh_data" },
					{ data: "hemxxmh_data" }
				],
				buttons: [
					// BEGIN breaking generate button
					<?php
						$id_table    = 'id_hgsemtd_hl';
						$table       = 'tblhgsemtd_hl_senjum_s1';
						$edt         = 'edthgsemtd_hl_senjum_s1';
						$show_status = '_hgsemtd_hl';
						$table_name  = $nama_tabels_d[0];

						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;
						$arr_buttons_action 	= ['create', 'edit', 'remove'];
						$arr_buttons_approve 	= [];
						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 
					?>
					// END breaking generate button
				]
			} );

			tblhgsemtd_hl_senjum_s1.on( 'draw', function( e, settings ) { 
				// atur hak akses
				cek_c_detail= 1;
				CekDrawDetailHD(tblhgsptth_hl, tblhgsemtd_hl_senjum_s1, 'hgsemtd_hl' );
				CekDrawDetailHDFinal(tblhgsptth_hl);
			} );

			tblhgsemtd_hl_senjum_s1.on( 'select', function( e, dt, type, indexes ) {
				data_hgsemtd_hl = tblhgsemtd_hl_senjum_s1.row( { selected: true } ).data().hgsemtd_hl;
				id_hgsemtd_hl   = data_hgsemtd_hl.id;
				id_transaksi_d    = id_hgsemtd_hl; // dipakai untuk general
				is_active_d       = data_hgsemtd_hl.is_active;
				id_hemxxmh_old       = data_hgsemtd_hl.id_hemxxmh;
				id_htsptth_v3_old       = data_hgsemtd_hl.id_htsptth_v3;
				id_hobxxmh_old       = data_hgsemtd_hl.id_hobxxmh;
				id_htsxxmh_old       = data_hgsemtd_hl.id_htsxxmh;
				
				// atur hak akses
				CekSelectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_senjum_s1 );
			} );

			tblhgsemtd_hl_senjum_s1.on( 'deselect', function() {
				id_hgsemtd_hl = '';
				is_active_d = 0;
				id_hobxxmh_old = 0;
				id_hemxxmh_old = 0;
				id_htsxxmh_old = 0;
				id_htsptth_v3_old = 0;
				
				// atur hak akses
				CekDeselectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_senjum_s1 );
			} );

// --------- end _detail --------------- //		

// --------- start _detail --------------- //

			//start datatables editor
			edthgsemtd_hl_senjum_s2 = new $.fn.dataTable.Editor( {
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_senjum_s2.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				table: "#tblhgsemtd_hl_senjum_s2",
				formOptions: {
					main: {
						focus: 3
					}
				},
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
						def: "hgsemtd_hl",
						type: "hidden"
					},	{
						label: "id_hgsptth_hl",
						name: "hgsemtd_hl.id_hgsptth_hl",
						type: "hidden"
					},	{
						label: "Active Status",
						name: "hgsemtd_hl.is_active",
                        type: "hidden",
						def: 1
					},	{
						label: "Hari",
						name: "hgsemtd_hl.nama",
                        type: "hidden",
						def: "senjum"
					}, 	{
						label: "Nama <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hemxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hemxxmh/hemxxmh_fn_opt_hl_only.php",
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
						label: "Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.shift",
						type: "select",
						placeholder : "Select",
						options: [
							{ "label": "1", "value": 1 },
							{ "label": "2", "value": 2 },
							{ "label": "3", "value": 3 },
							{ "label": "OFF", "value": 4 },
							{ "label": "NS", "value": 5 },
						],
						def:2
					},
					{
						label: "Grup Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_htsptth_v3",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsptth_v3/htsptth_v3_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsptth_v3_old: id_htsptth_v3_old,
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
						label: "Bagian <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hobxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hobxxmh/hobxxmh_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_hobxxmh_old: id_hobxxmh_old,
										search: params.term || '',
										page: params.page || 1
									}
										return query;
								},
								processResults: function (data, params) {
									data.results.push({
										id: '999',  
										text: 'NON SHIFT'
									}, {
										id: '998',  
										text: 'MANAGEMENT TRAINEE'
									});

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
						label: "Jam",  
						name: "hgsemtd_hl.jam",
						type: "hidden"
					},
					{
						label: "Jam <sup class='text-danger'>*<sup>",    
						name: "hgsemtd_hl.id_htsxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsxxmh/htsxxmh_fn_opt_new.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsxxmh_old: id_htsxxmh_old,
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
					}
				]
			} );
			
			edthgsemtd_hl_senjum_s2.on( 'preOpen', function( e, mode, action ) {
				edthgsemtd_hl_senjum_s2.field('hgsemtd_hl.id_hgsptth_hl').val(id_hgsptth_hl);
				
				start_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_senjum_s2.field('start_on').val(start_on);
				
				if(action == 'create'){
					tblhgsemtd_hl_senjum_s2.rows().deselect();
					id_hobxxmh_old = select_bagian;
					edthgsemtd_hl_senjum_s2.field('hgsemtd_hl.id_hobxxmh').val(select_bagian);
				}
			});

            edthgsemtd_hl_senjum_s2.on("open", function (e, mode, action) {
				$(".modal-dialog").addClass("modal-lg");
			});
			
			edthgsemtd_hl_senjum_s2.dependent( 'hgsemtd_hl.shift', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_senjum_s2);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_senjum_s2.dependent( 'hgsemtd_hl.id_htsptth_v3', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_senjum_s2);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_senjum_s2.on( 'preSubmit', function (e, data, action) {
				if(action == 'create'){
					validasiSubmit(action, edthgsemtd_hl_senjum_s2, 'senjum');
				}
				
				if ( edthgsemtd_hl_senjum_s2.inError() ) {
					return false;
				}
			});

			edthgsemtd_hl_senjum_s2.on('initSubmit', function(e, action) {
				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_senjum_s2.field('finish_on').val(finish_on);
			});

			
			edthgsemtd_hl_senjum_s2.on( 'postSubmit', function (e, json, data, action, xhr) {
				// event setelah Create atau Edit, dibedakan dari parameter action
				// action : "create" | "edit"
				// do something
				tblhgsemtd_hl_senjum_s1.ajax.reload(null,false);
				tblhgsemtd_hl_senjum_s2.ajax.reload(null,false);
				tblhgsemtd_hl_senjum_s3.ajax.reload(null,false);
			} );
			
			//start datatables
			tblhgsemtd_hl_senjum_s2 = $('#tblhgsemtd_hl_senjum_s2').DataTable( {
				
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_senjum_s2.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				order: [[ 2, "desc" ]],
				responsive: false,
				colReorder: true,
				columns: [
					{ data: "hgsemtd_hl.id",visible:false },
					{ data: "hgsemtd_hl.id_hgsptth_hl",visible:false },
					{ data: "htsxxmh_data" },
					{ data: "hemxxmh_data" }
				],
				buttons: [
					// BEGIN breaking generate button
					<?php
						$id_table    = 'id_hgsemtd_hl';
						$table       = 'tblhgsemtd_hl_senjum_s2';
						$edt         = 'edthgsemtd_hl_senjum_s2';
						$show_status = '_hgsemtd_hl';
						$table_name  = $nama_tabels_d[0];

						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;
						$arr_buttons_action 	= ['create', 'edit', 'remove'];
						$arr_buttons_approve 	= [];
						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 
					?>
					// END breaking generate button
				]
			} );

			tblhgsemtd_hl_senjum_s2.on( 'draw', function( e, settings ) { 
				// atur hak akses
				cek_c_detail= 1;
				CekDrawDetailHD(tblhgsptth_hl, tblhgsemtd_hl_senjum_s2, 'hgsemtd_hl' );
				CekDrawDetailHDFinal(tblhgsptth_hl);
			} );

			tblhgsemtd_hl_senjum_s2.on( 'select', function( e, dt, type, indexes ) {
				data_hgsemtd_hl = tblhgsemtd_hl_senjum_s2.row( { selected: true } ).data().hgsemtd_hl;
				id_hgsemtd_hl   = data_hgsemtd_hl.id;
				id_transaksi_d    = id_hgsemtd_hl; // dipakai untuk general
				is_active_d       = data_hgsemtd_hl.is_active;
				id_hemxxmh_old       = data_hgsemtd_hl.id_hemxxmh;
				id_htsptth_v3_old       = data_hgsemtd_hl.id_htsptth_v3;
				id_hobxxmh_old       = data_hgsemtd_hl.id_hobxxmh;
				id_htsxxmh_old       = data_hgsemtd_hl.id_htsxxmh;
				
				// atur hak akses
				CekSelectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_senjum_s2 );
			} );

			tblhgsemtd_hl_senjum_s2.on( 'deselect', function() {
				id_hgsemtd_hl = '';
				is_active_d = 0;
				id_hobxxmh_old = 0;
				id_hemxxmh_old = 0;
				id_htsxxmh_old = 0;
				id_htsptth_v3_old = 0;
				
				// atur hak akses
				CekDeselectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_senjum_s2 );
			} );

// --------- end _detail --------------- //		

// --------- start _detail --------------- //

			//start datatables editor
			edthgsemtd_hl_senjum_s3 = new $.fn.dataTable.Editor( {
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_senjum_s3.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				table: "#tblhgsemtd_hl_senjum_s3",
				formOptions: {
					main: {
						focus: 3
					}
				},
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
						def: "hgsemtd_hl",
						type: "hidden"
					},	{
						label: "id_hgsptth_hl",
						name: "hgsemtd_hl.id_hgsptth_hl",
						type: "hidden"
					},	{
						label: "Active Status",
						name: "hgsemtd_hl.is_active",
                        type: "hidden",
						def: 1
					},	{
						label: "Hari",
						name: "hgsemtd_hl.nama",
                        type: "hidden",
						def: "senjum"
					}, 	{
						label: "Nama <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hemxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hemxxmh/hemxxmh_fn_opt_hl_only.php",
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
						label: "Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.shift",
						type: "select",
						placeholder : "Select",
						options: [
							{ "label": "1", "value": 1 },
							{ "label": "2", "value": 2 },
							{ "label": "3", "value": 3 },
							{ "label": "OFF", "value": 4 },
							{ "label": "NS", "value": 5 },
						],
						def:3
					},
					{
						label: "Grup Shift <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_htsptth_v3",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsptth_v3/htsptth_v3_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsptth_v3_old: id_htsptth_v3_old,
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
						label: "Bagian <sup class='text-danger'>*<sup>",  
						name: "hgsemtd_hl.id_hobxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/hobxxmh/hobxxmh_fn_opt.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_hobxxmh_old: id_hobxxmh_old,
										search: params.term || '',
										page: params.page || 1
									}
										return query;
								},
								processResults: function (data, params) {
									data.results.push({
										id: '999',  
										text: 'NON SHIFT'
									}, {
										id: '998',  
										text: 'MANAGEMENT TRAINEE'
									});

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
						label: "Jam",  
						name: "hgsemtd_hl.jam",
						type: "hidden"
					},
					{
						label: "Jam <sup class='text-danger'>*<sup>",    
						name: "hgsemtd_hl.id_htsxxmh",
						type: "select2",
						opts: {
							placeholder : "Select",
							allowClear: true,
							multiple: false,
							ajax: {
								url: "../../models/htsxxmh/htsxxmh_fn_opt_new.php",
								dataType: 'json',
								data: function (params) {
									var query = {
										id_htsxxmh_old: id_htsxxmh_old,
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
					}
				]
			} );
			
			edthgsemtd_hl_senjum_s3.on( 'preOpen', function( e, mode, action ) {
				edthgsemtd_hl_senjum_s3.field('hgsemtd_hl.id_hgsptth_hl').val(id_hgsptth_hl);
				
				start_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_senjum_s3.field('start_on').val(start_on);
				
				if(action == 'create'){
					tblhgsemtd_hl_senjum_s3.rows().deselect();
					id_hobxxmh_old = select_bagian;
					edthgsemtd_hl_senjum_s3.field('hgsemtd_hl.id_hobxxmh').val(select_bagian);
				}
			});

            edthgsemtd_hl_senjum_s3.on("open", function (e, mode, action) {
				$(".modal-dialog").addClass("modal-lg");
			});
			
			edthgsemtd_hl_senjum_s3.dependent( 'hgsemtd_hl.shift', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_senjum_s3);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_senjum_s3.dependent( 'hgsemtd_hl.id_htsptth_v3', function ( val, data, callback ) {
				if (val > 0) {
					jamKerja(edthgsemtd_hl_senjum_s3);
				}
				return {}
			}, {event: 'keyup change'});

			edthgsemtd_hl_senjum_s3.on( 'preSubmit', function (e, data, action) {
				if(action == 'create'){
					validasiSubmit(action, edthgsemtd_hl_senjum_s3, 'senjum');
				}
				
				if ( edthgsemtd_hl_senjum_s3.inError() ) {
					return false;
				}
			});

			edthgsemtd_hl_senjum_s3.on('initSubmit', function(e, action) {
				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edthgsemtd_hl_senjum_s3.field('finish_on').val(finish_on);
			});

			
			edthgsemtd_hl_senjum_s3.on( 'postSubmit', function (e, json, data, action, xhr) {
				// event setelah Create atau Edit, dibedakan dari parameter action
				// action : "create" | "edit"
				// do something
				tblhgsemtd_hl_senjum_s1.ajax.reload(null,false);
				tblhgsemtd_hl_senjum_s2.ajax.reload(null,false);
				tblhgsemtd_hl_senjum_s3.ajax.reload(null,false);
			} );
			
			//start datatables
			tblhgsemtd_hl_senjum_s3 = $('#tblhgsemtd_hl_senjum_s3').DataTable( {
				
				ajax: {
					url: "../../models/hgsptth_hl/hgsemtd_hl_senjum_s3.php",
					type: 'POST',
					data: function (d){
						d.select_bagian = select_bagian;
						d.show_inactive_status_hgsemtd_hl = show_inactive_status_hgsemtd_hl;
						d.id_hgsptth_hl = id_hgsptth_hl;
					}
				},
				order: [[ 2, "desc" ]],
				responsive: false,
				colReorder: true,
				columns: [
					{ data: "hgsemtd_hl.id",visible:false },
					{ data: "hgsemtd_hl.id_hgsptth_hl",visible:false },
					{ data: "htsxxmh_data" },
					{ data: "hemxxmh_data" }
				],
				buttons: [
					// BEGIN breaking generate button
					<?php
						$id_table    = 'id_hgsemtd_hl';
						$table       = 'tblhgsemtd_hl_senjum_s3';
						$edt         = 'edthgsemtd_hl_senjum_s3';
						$show_status = '_hgsemtd_hl';
						$table_name  = $nama_tabels_d[0];

						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;
						$arr_buttons_action 	= ['create', 'edit', 'remove'];
						$arr_buttons_approve 	= [];
						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 
					?>
					// END breaking generate button
				]
			} );

			tblhgsemtd_hl_senjum_s3.on( 'draw', function( e, settings ) { 
				// atur hak akses
				cek_c_detail= 1;
				CekDrawDetailHD(tblhgsptth_hl, tblhgsemtd_hl_senjum_s3, 'hgsemtd_hl' );
				CekDrawDetailHDFinal(tblhgsptth_hl);
			} );

			tblhgsemtd_hl_senjum_s3.on( 'select', function( e, dt, type, indexes ) {
				data_hgsemtd_hl = tblhgsemtd_hl_senjum_s3.row( { selected: true } ).data().hgsemtd_hl;
				id_hgsemtd_hl   = data_hgsemtd_hl.id;
				id_transaksi_d    = id_hgsemtd_hl; // dipakai untuk general
				is_active_d       = data_hgsemtd_hl.is_active;
				id_hemxxmh_old       = data_hgsemtd_hl.id_hemxxmh;
				id_htsptth_v3_old       = data_hgsemtd_hl.id_htsptth_v3;
				id_hobxxmh_old       = data_hgsemtd_hl.id_hobxxmh;
				id_htsxxmh_old       = data_hgsemtd_hl.id_htsxxmh;
				
				// atur hak akses
				CekSelectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_senjum_s3 );
			} );

			tblhgsemtd_hl_senjum_s3.on( 'deselect', function() {
				id_hgsemtd_hl = '';
				is_active_d = 0;
				id_hobxxmh_old = 0;
				id_hemxxmh_old = 0;
				id_htsxxmh_old = 0;
				id_htsptth_v3_old = 0;
				
				// atur hak akses
				CekDeselectDetailHD(tblhgsptth_hl, tblhgsemtd_hl_senjum_s3 );
			} );

// --------- end _detail --------------- //		

			$("#frmhgsemtd_hl").submit(function(e) {
				e.preventDefault(); // Prevent the default form submission
			}).validate({
				rules: {
					
				},
				submitHandler: function(frmhgsemtd_hl) {
					select_bagian 		= $('#select_bagian').val();
					
					notifyprogress = $.notify({
						message: 'Processing ...</br> Jangan tutup halaman sampai notifikasi ini hilang!'
					},{
						z_index: 9999,
						allow_dismiss: false,
						type: 'info',
						delay: 0
					});

					tblhgsemtd_hl_sabtu_s1.ajax.reload(function ( json ) {
						notifyprogress.close();
					}, false);
					tblhgsemtd_hl_sabtu_s2.ajax.reload(function ( json ) {
						notifyprogress.close();
					}, false);
					tblhgsemtd_hl_sabtu_s3.ajax.reload(function ( json ) {
						notifyprogress.close();
					}, false);

					tblhgsemtd_hl_senjum_s1.ajax.reload(function ( json ) {
						notifyprogress.close();
					}, false);
					tblhgsemtd_hl_senjum_s2.ajax.reload(function ( json ) {
						notifyprogress.close();
					}, false);
					tblhgsemtd_hl_senjum_s3.ajax.reload(function ( json ) {
						notifyprogress.close();
					}, false);

					tblhgsemtd_hl_minggu_s1.ajax.reload(function ( json ) {
						notifyprogress.close();
					}, false);
					tblhgsemtd_hl_minggu_s2.ajax.reload(function ( json ) {
						notifyprogress.close();
					}, false);
					tblhgsemtd_hl_minggu_s3.ajax.reload(function ( json ) {
						notifyprogress.close();
					}, false);
					return false; 
				}
			});

		} );// end of document.ready
	
	</script>

<!-- END datatables here -->

<!-- end content here -->

<!-- do not erase -->
<?php require_once $abs_us_root.$us_url_root.'users/includes/html_footer.php'; ?>

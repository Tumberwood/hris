<?php
    require_once '../../../../users/init.php';
    require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';
    if (!securePage($_SERVER['PHP_SELF'])) {
        die();
    }
?>

<?php
	$nama_tabel       = 'makan_puasa_h';
    $nama_tabels_d 	= [];
    $nama_tabels_d[0] = 'makan_puasa_d';
?>

<!-- begin content here -->
<div class="row" hidden>
    <div class="col">
        <div class="ibox collapsed" id="iboxfilter">
            <div class="ibox-title">
                <h5 class="text-navy">Filter</h5>&nbsp
                <button class="btn btn-primary btn-xs collapse-link"><i class="fa fa-chevron-up"></i></button>
            </div>
            <div class="ibox-content">
                <form class="form-horizontal" id="frmFilter">
                    <div class="form-group row">
						<label class="col-lg-2 col-form-label">Periode</label>
                        <div class="col-lg-5">
                            <div class="input-group input-daterange" id="periode">
                                <input type="text" id="start_date" class="form-control">
                                <span class="input-group-addon">to</span>
                                <input type="text" id="end_date" class="form-control">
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
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 p-w-xs">
		<div class="ibox ">
			<div class="ibox-content">
				<div class="table-responsive">
                    <table id="tblmakan_puasa_h" class="table table-striped table-bordered table-hover nowrap" width="100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Kode</th>
                                
                                <th>Periode Puasa</th>
                                <th>Nominal per Hari</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

	<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 p-w-xs">
		<div class="ibox ">
			<div class="ibox-title">
				<h5>Peserta</h5>
			</div>
			<div class="ibox-content">
				<div class="alert alert-info">
					<button class="btn btn-link p-0" type="button" data-toggle="collapse" data-target="#ketentuanGeneratePuasa" aria-expanded="false" aria-controls="ketentuanGeneratePuasa">
						<i class="fa fa-info-circle"></i> Petunjuk Generate dan ketentuan perhitungan
						<i class="fa fa-chevron-down"></i>
					</button>
					<div class="collapse" id="ketentuanGeneratePuasa">
						<div class="pt-2">
							<p>Pilih transaksi makan puasa di tabel header, lalu klik <strong>GENERATE</strong>.</p>
							<p>Peserta dihitung berdasarkan ketentuan berikut:</p>
							<ul>
								<li>Beragama Islam dan tanggal presensi berada dalam periode puasa.</li>
								<li>Jadwal mengandung <strong>PAGI</strong> dengan status presensi masuk <strong>HK</strong>.</li>
								<li>Nama tidak mengandung <strong>AGUS PRIYO</strong>.</li>
								<li>Sub tipe bukan <strong>STAFF</strong>.</li>
								<li>Bukan karyawan harian lepas.</li>
							</ul>
						</div>
					</div>
				</div>
				<div class="table-responsive">
                    <table id="tblmakan_puasa_d" class="table table-striped table-bordered table-hover nowrap" width="100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>id_makan_puasa_h</th>
								<th>NIK</th>
								<th>Nama</th>
								<th>Jumlah Hari</th>
								<th>Nominal per Hari</th>
								<th>Sub Tipe</th>
								<th>Total Uang Puasa</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th></th>
                                <th></th>
                                <th colspan="5" class="text-right">Total Uang Puasa</th>
                                <th class="text-right"></th>
                            </tr>
                        </tfoot>
                    </table>
				</div>
				<div class="modal fade" id="modalTanggalPuasa" tabindex="-1" role="dialog" aria-labelledby="modalTanggalPuasaLabel">
					<div class="modal-dialog modal-lg" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
								<h4 class="modal-title" id="modalTanggalPuasaLabel">Tanggal Penerimaan Uang Puasa</h4>
							</div>
							<div class="modal-body">
								<h3 id="namaPesertaPuasa" class="fw-bold"></h3>
								<div class="table-responsive">
									<table class="table table-striped table-bordered" id="tblTanggalPuasa" width="100%">
										<thead><tr><th>Nama</th><th>Tanggal</th><th>Hari</th><th>Shift</th><th>Departemen</th><th>Divisi</th><th>Jabatan</th><th>Unit Kerja</th></tr></thead>
										<tbody></tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

</div> <!-- end of row -->

<!-- BEGIN JS -->
<?php require_once $abs_us_root . $us_url_root . 'usersc/templates/' . $settings->template . '/template_js_load.php'; ?>
<?php require_once $abs_us_root . $us_url_root . 'usersc/templates/' . $settings->template . '/template_js_setup.php'; ?>
<?php require_once $abs_us_root . $us_url_root . 'usersc/templates/' . $settings->template . '/template_js_datatables_load.php'; ?>
<script src="<?=$us_url_root?>usersc/helpers/hakaksescrud_hd_fn.js"></script>


<!-- BEGIN datatables here -->
<script type="text/javascript">
		// ------------- default variable, do not erase
		var edtmakan_puasa_h, tblmakan_puasa_h, show_inactive_status_makan_puasa_h = 0, id_makan_puasa_h;
        var edtmakan_puasa_d, tblmakan_puasa_d, show_inactive_status_makan_puasa_d = 0, id_makan_puasa_d;
		// ------------- end of default variable
		var id_hemxxmh_old = 0;
		var id_hemxxmh_tanggal_puasa = null;
		// BEGIN datepicker init
		$('#periode').datepicker({
			setDate: new Date(),
			autoclose: true,
			todayHighlight: true,
			clearBtn: true,
			format: "dd M yyyy",
			minViewMode: 'month' 
		});
		$('#start_date').datepicker('setDate', awal_bulan_dmy);
		$('#end_date').datepicker('setDate', tanggal_hariini_dmy);
        // END datepicker init

		var tanggal_awal_select = null;
		var tanggal_akhir_select = null;

		$(document).ready(function() {
			start_date = moment($('#start_date').val()).format('YYYY-MM-DD');
			end_date   = moment($('#end_date').val()).format('YYYY-MM-DD');
			
			//start datatables editor
			edtmakan_puasa_h = new $.fn.dataTable.Editor( {
				ajax: {
					url: "../../models/makan_puasa_h/makan_puasa_h.php",
					type: 'POST',
					data: function (d){
						d.start_date = start_date;
						d.end_date = end_date;
						d.show_inactive_status_makan_puasa_h = show_inactive_status_makan_puasa_h;
					}
				},
				table: "#tblmakan_puasa_h",
				fields: [ 
					{
						label: "kategori_dokumen",
						name: "kategori_dokumen",
						type: "hidden"
					},	{
						label: "kategori_dokumen_value",
						name: "kategori_dokumen_value",
						type: "hidden"
					},	{
						label: "field_tanggal",
						name: "field_tanggal",
						type: "hidden"
					},	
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
						def: "makan_puasa_h",
						type: "hidden"
					},	{
						label: "Active Status",
						name: "makan_puasa_h.is_active",
                        type: "hidden",
						def: 1
					},{
						label: "Tanggal Awal Puasa <sup class='text-danger'>*<sup>",
						name: "makan_puasa_h.tanggal_awal",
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
						label: "Tanggal Akhir Puasa <sup class='text-danger'>*<sup>",
						name: "makan_puasa_h.tanggal_akhir",
						type: "datetime",
						def: function () { return new Date(); },
						opts: { minDate: new Date('1900-01-01'), firstDay: 0 },
						format: 'DD MMM YYYY'
					},
					{
						label: "Nominal per Hari",
						name: "makan_puasa_h.nominal",
						def: 4500
					},
					{
						label: "Keterangan",
						name: "makan_puasa_h.keterangan",
						type: "textarea"
					},
				]
			} );
			
			edtmakan_puasa_h.on( 'preOpen', function( e, mode, action ) {
				start_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edtmakan_puasa_h.field('start_on').val(start_on);

				if(action == 'create'){
					tblmakan_puasa_h.rows().deselect();
					edtmakan_puasa_h.field('kategori_dokumen').val('');
					edtmakan_puasa_h.field('kategori_dokumen_value').val('');
					edtmakan_puasa_h.field('field_tanggal').val('created_on');
				}
			});

            edtmakan_puasa_h.on("open", function (e, mode, action) {
				$(".modal-dialog").addClass("modal-lg");
			});
			
			edtmakan_puasa_h.on( 'preSubmit', function (e, data, action) {
				if(action != 'remove'){
var tanggal_awal = edtmakan_puasa_h.field('makan_puasa_h.tanggal_awal').val();
					var tanggal_akhir = edtmakan_puasa_h.field('makan_puasa_h.tanggal_akhir').val();
					var nominal = edtmakan_puasa_h.field('makan_puasa_h.nominal').val();
					if(!tanggal_awal) edtmakan_puasa_h.field('makan_puasa_h.tanggal_awal').error('Wajib diisi!');
					if(!tanggal_akhir) edtmakan_puasa_h.field('makan_puasa_h.tanggal_akhir').error('Wajib diisi!');
					if(tanggal_awal && tanggal_akhir && moment(tanggal_awal, 'DD MMM YYYY').isAfter(moment(tanggal_akhir, 'DD MMM YYYY'))) edtmakan_puasa_h.field('makan_puasa_h.tanggal_akhir').error('Tanggal akhir harus setelah tanggal awal!');
					if(nominal === '' || Number(nominal) < 0) edtmakan_puasa_h.field('makan_puasa_h.nominal').error('Nominal wajib diisi dan tidak boleh negatif!');
				}
				
				if ( edtmakan_puasa_h.inError() ) {
					return false;
				}
			});

			edtmakan_puasa_h.on('initSubmit', function(e, action) {
				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');
				edtmakan_puasa_h.field('finish_on').val(finish_on);
				
				edtmakan_puasa_h.field('kategori_dokumen').val('');
				edtmakan_puasa_h.field('kategori_dokumen_value').val();
				edtmakan_puasa_h.field('field_tanggal').val('created_on');
			});
			
			edtmakan_puasa_h.on( 'postSubmit', function (e, json, data, action, xhr) {
				tblmakan_puasa_h.ajax.reload(null, false);
			} );
			
			//start datatables
			tblmakan_puasa_h = $('#tblmakan_puasa_h').DataTable( {
				ajax: {
					url: "../../models/makan_puasa_h/makan_puasa_h.php",
					type: 'POST',
					data: function (d){
						d.start_date = start_date;
						d.end_date = end_date;
						d.show_inactive_status_makan_puasa_h = show_inactive_status_makan_puasa_h;
					}
				},
				order: [[ 1, "desc" ]],
				columns: [
					{ data: "makan_puasa_h.id",visible:false },
					{ data: "makan_puasa_h.kode"},
					{ 
						data: null ,
						render: function (data, type, row) {
							return row.makan_puasa_h.tanggal_awal + " - " + row.makan_puasa_h.tanggal_akhir;
					   	}
					},
					{ data: "makan_puasa_h.nominal", render: $.fn.dataTable.render.number(',', '.', 0, '', ''), class: 'text-right' },
					{ data: "makan_puasa_h.keterangan" },
				],
				buttons: [

					// BEGIN breaking generate button
					<?php
						$id_table    = 'id_makan_puasa_h';
						$table       = 'tblmakan_puasa_h';
						$edt         = 'edtmakan_puasa_h';
						$show_status = '_makan_puasa_h';
						$table_name  = $nama_tabel;

						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;
						$arr_buttons_action 	= ['create', 'edit', 'remove','approve'];
						$arr_buttons_approve 	= [];
						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 
					?>
					// END breaking generate button
					{
						text: '<i class="fa fa-google"></i>ENERATE',
						name: 'btnGen',
						className: 'btn btn-xs btn-outline',
						titleAttr: '',
						action: function ( e, dt, node, config ) {
							e.preventDefault(); 
							var timestamp = moment(timestamp).format('YYYY-MM-DD HH:mm:ss');

							notifyprogress = $.notify({
								message: 'Processing ...</br> Jangan tutup halaman sampai notifikasi ini hilang!'
							},{
								z_index: 9999,
								allow_dismiss: false,
								type: 'info',
								delay: 0
							});

							$.ajax( {
								url: "../../models/makan_puasa_h/makan_puasa_h_fn_gen.php",
								dataType: 'json',
								type: 'POST',
								data: {
									id_makan_puasa_h		: id_makan_puasa_h,
									timestamp		: timestamp
								},
								success: function ( json ) {

									$.notify({
										message: json.data.message
									},{
										type: json.data.type_message
									});

									tblmakan_puasa_h.ajax.reload(function ( json ) {
										notifyprogress.close();
									}, false);

									tblmakan_puasa_d.ajax.reload(function ( json ) {
									}, false);
								}
							} );
						}
					},
				],
				rowCallback: function( row, data, index ) {
					if ( data.makan_puasa_h.is_active == 0 ) {
						$('td', row).addClass('text-danger');
					}
				}
			} );
			
			tblmakan_puasa_h.on( 'init', function () {
				// atur hak akses
				tbl_details = [tblmakan_puasa_d];
				CekInitHeaderHD(tblmakan_puasa_h, tbl_details);
				tblmakan_puasa_h.button( 'btnGen:name' ).disable();
				
			} );
			
			tblmakan_puasa_h.on( 'select', function( e, dt, type, indexes ) {
				data_makan_puasa_h = tblmakan_puasa_h.row( { selected: true } ).data().makan_puasa_h;
				id_makan_puasa_h  = data_makan_puasa_h.id;
				id_transaksi_h   = id_makan_puasa_h; // dipakai untuk general
				is_approve       = data_makan_puasa_h.is_approve;
				is_nextprocess   = data_makan_puasa_h.is_nextprocess;
				is_jurnal        = data_makan_puasa_h.is_jurnal;
				is_active        = data_makan_puasa_h.is_active;
				tanggal_awal_select        = data_makan_puasa_h.tanggal_awal;
				tanggal_akhir_select        = data_makan_puasa_h.tanggal_akhir;
				
				// atur hak akses
				tbl_details = [tblmakan_puasa_d];
				CekSelectHeaderHD(tblmakan_puasa_h, tbl_details);
				tblmakan_puasa_h.button( 'btnGen:name' ).enable();
				

			} );
			
			tblmakan_puasa_h.on( 'deselect', function () {
				// reload dipanggil di function CekDeselectHeader
				id_makan_puasa_h = '';
				tanggal_awal_select = null;
				tanggal_akhir_select = null;

				// atur hak akses
				tbl_details = [tblmakan_puasa_d];
				CekDeselectHeaderHD(tblmakan_puasa_h, tbl_details);
				tblmakan_puasa_h.button( 'btnGen:name' ).disable();
				
			} );
			
// --------- start _detail --------------- //
			
			//start datatables
			tblmakan_puasa_d = $('#tblmakan_puasa_d').DataTable( {
				ajax: {
					url: "../../models/makan_puasa_h/makan_puasa_d.php",
					type: 'POST',
					data: function (d){
						d.show_inactive_status_makan_puasa_d = show_inactive_status_makan_puasa_d;
						d.id_makan_puasa_h = id_makan_puasa_h;
					}
				},
				order: [[ 2, "asc" ]],
				columns: [
					{ data: "makan_puasa_d.id",visible:false },
					{ data: "makan_puasa_d.id_makan_puasa_h",visible:false },
					{ data: "hemxxmh.kode" },
					{ data: "hemxxmh.nama" },
					{ data: "makan_puasa_d.jumlah_hari", render: $.fn.dataTable.render.number(',', '.', 0, '', ''), class: 'text-right' },
					{ data: "makan_puasa_d.nominal_puasa", render: $.fn.dataTable.render.number(',', '.', 0, '', ''), class: 'text-right' },
					{ data: "makan_puasa_d.sub_tipe" },
					{ data: "makan_puasa_d.total_uang_puasa", render: $.fn.dataTable.render.number(',', '.', 0, '', ''), class: 'text-right' },
				],
				buttons: [
					// BEGIN breaking generate button
					<?php
						$id_table    = 'id_makan_puasa_d';
						$table       = 'tblmakan_puasa_d';
						$edt         = 'edtmakan_puasa_d';
						$show_status = '_makan_puasa_d';
						$table_name  = $nama_tabels_d[0];

						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;
						$arr_buttons_action 	= [];
						$arr_buttons_approve 	= [];
						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 
					?>
					// END breaking generate button
					,{
						text: '<i class="fa fa-calendar"></i> Tanggal Uang Puasa',
						name: 'btnTanggalPuasa',
						className: 'btn btn-xs btn-info',
						action: function() {
							var peserta = tblmakan_puasa_d.row({ selected: true }).data();
							if (!peserta) return;
							$('#namaPesertaPuasa').text(peserta.hemxxmh.nama || '');
							id_hemxxmh_tanggal_puasa = peserta.makan_puasa_d.id_hemxxmh;
							$('#modalTanggalPuasa').modal('show');
							tblTanggalPuasa.ajax.reload();
						}
					},
				],
				rowCallback: function( row, data, index ) {
					if ( data.makan_puasa_d.is_active == 0 ) {
						$('td', row).addClass('text-danger');
					}
				},
				footerCallback: function( row, data, start, end, display ) {
					var api = this.api();
					var total = api.column(7, { search: 'applied' }).data().reduce(function(sum, value) {
						return sum + (parseFloat(value) || 0);
					}, 0);
					$(api.column(7).footer()).html(total.toLocaleString('en-US', { maximumFractionDigits: 0 }));
				}
			} );
			tblmakan_puasa_d.button('btnTanggalPuasa:name').disable();

			var tblTanggalPuasa = $('#tblTanggalPuasa').DataTable({
				processing: true,
				paging: false,
				searching: false,
				info: false,
				ordering: false,
				ajax: function(data, callback) {
					if (!id_makan_puasa_h || !id_hemxxmh_tanggal_puasa) {
						callback({ data: [] });
						return;
					}
					$.ajax({
						url: '../../models/makan_puasa_h/makan_puasa_h_tanggal.php',
						type: 'POST',
						dataType: 'json',
						data: { id_makan_puasa_h: id_makan_puasa_h, id_hemxxmh: id_hemxxmh_tanggal_puasa },
						success: function(json) { callback({ data: json.data || [] }); },
						error: function() { callback({ data: [] }); }
					});
				},
				columns: [
					{ data: 'nama', render: function(data, type, row) {
						if (type !== 'display') return data || '';
						var url = '../dashboard/d_hr_report_presensi.php?id_hemxxmh=' + encodeURIComponent(row.id_hemxxmh) + '&start_date=' + encodeURIComponent(row.tanggal);
						return '<a href="' + url + '" target="_blank">' + $('<div>').text(data || '').html() + '</a>';
					} },
					{ data: 'tanggal', defaultContent: '', render: function(data, type) {
						if (type !== 'display' || !data) return data || '';
						return moment(data, 'YYYY-MM-DD').format('DD MMM YYYY');
					} },
					{ data: 'hari', defaultContent: '', render: $.fn.dataTable.render.text() },
					{ data: 'shift', defaultContent: '-', render: $.fn.dataTable.render.text() },
					{ data: 'departemen', defaultContent: '', render: $.fn.dataTable.render.text() },
					{ data: 'divisi', defaultContent: '', render: $.fn.dataTable.render.text() },
					{ data: 'jabatan', defaultContent: '', render: $.fn.dataTable.render.text() },
					{ data: 'unit_kerja', defaultContent: '', render: $.fn.dataTable.render.text() }
				]
			});
			$('#modalTanggalPuasa').on('shown.bs.modal', function() {
				tblTanggalPuasa.columns.adjust();
			});

			tblmakan_puasa_d.on( 'draw', function( e, settings ) { 
				// atur hak akses
				cek_c_detail= 1;
				CekDrawDetailHD(tblmakan_puasa_h, tblmakan_puasa_d, 'makan_puasa_d' );
				CekDrawDetailHDFinal(tblmakan_puasa_h);
			} );

			tblmakan_puasa_d.on( 'select', function( e, dt, type, indexes ) {
				data_makan_puasa_d = tblmakan_puasa_d.row( { selected: true } ).data().makan_puasa_d;
				id_makan_puasa_d   = data_makan_puasa_d.id;
				id_transaksi_d    = id_makan_puasa_d; // dipakai untuk general
				is_active_d       = data_makan_puasa_d.is_active;
				id_hemxxmh_old       = data_makan_puasa_d.id_hemxxmh;
				tblmakan_puasa_d.button('btnTanggalPuasa:name').enable();
				
				// atur hak akses
				CekSelectDetailHD(tblmakan_puasa_h, tblmakan_puasa_d );
			} );

			tblmakan_puasa_d.on( 'deselect', function() {
				id_makan_puasa_d = '';
				is_active_d = 0;
				id_hemxxmh_old = 0;
				tblmakan_puasa_d.button('btnTanggalPuasa:name').disable();
				
				// atur hak akses
				CekDeselectDetailHD(tblmakan_puasa_h, tblmakan_puasa_d );
			} );

// --------- end _detail --------------- //		
			
			$("#frmFilter").submit(function(e) {
				e.preventDefault();
			}).validate({
				rules: {
					
				},
				submitHandler: function(frmFilter) {
					start_date 		= moment($('#start_date').val()).format('YYYY-MM-DD');
					end_date 		= moment($('#end_date').val()).format('YYYY-MM-DD');
					
					notifyprogress = $.notify({
						message: 'Processing ...</br> Jangan tutup halaman sampai notifikasi ini hilang!'
					},{
						z_index: 9999,
						allow_dismiss: false,
						type: 'info',
						delay: 0
					});

					tblmakan_puasa_h.rows().deselect();
					tblmakan_puasa_d.rows().deselect();
					tblmakan_puasa_h.ajax.reload(function ( json ) {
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

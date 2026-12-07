<?php

    require_once '../../../../users/init.php';

    require_once $abs_us_root.$us_url_root.'users/includes/template/prep.php';

    if (!securePage($_SERVER['PHP_SELF'])) {

        die();

    }

?>



<?php

	$nama_tabel       = 'makan_catering';

    $nama_tabels_d 	= [];

    $nama_tabels_d[0] = 'cetak_makan_d';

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

	<div class="col">

		<div class="ibox ">

			<div class="ibox-content">

				<div class="table-responsive">

                    <table id="tblmakan_catering" class="table table-striped table-bordered table-hover nowrap" width="100%">

                        <thead>

                            <tr>

                                <th>ID</th>

                                <th>Catering</th>

                                <th>Tanggal Awal</th>

                                <th>Tanggal Akhir</th>

                                <th>Keterangan</th>

                            </tr>

                        </thead>

                    </table>

                    <legend>Detail per Tanggal dan Shift</legend>
					<div class="table-responsive">
						<table id="tblcetak_makan_d_pivot" class="table table-striped table-bordered table-hover nowrap" width="100%"></table>
					</div>
					<div class="table-responsive mt-3">
						<table id="tblcatering_v3_footer" class="table table-striped table-bordered" width="100%"></table>
					</div>

					<table id="tblcetak_makan_d"

						class="table table-striped table-bordered table-hover nowrap"

						width="100%" style="position:fixed;left:-10000px;top:0;width:1px;height:1px;overflow:hidden">



						<thead>

							<!-- HEADER GROUP -->

							<tr>

								<th rowspan="2" class="text-center align-middle">

									Tanggal

								</th>



								<th colspan="7" class="text-center">

									Shift 1

								</th>



								<th colspan="7" class="text-center">

									Shift 2

								</th>



								<th colspan="7" class="text-center">

									Shift 3

								</th>



								<th colspan="7" class="text-center">

									Total

								</th>



								<th rowspan="2" class="text-center align-middle">

									Grand Total

								</th>

							</tr>



							<!-- HEADER DETAIL -->

							<tr>

								<th class="text-center">

									Karyawan

								</th>



								<th class="text-center">

									Staff

								</th>



								<th class="text-center">

									HL Umum

								</th>

								<th class="text-center">

									Non Karyawan

								</th>

						<th class="text-center">Supervisor</th>

						<th class="text-center">Koordinator</th>
								<th class="text-center">Tamu</th>



								<th class="text-center">

									Karyawan

								</th>



								<th class="text-center">

									Staff

								</th>



								<th class="text-center">

									HL Umum

								</th>

								<th class="text-center">

									Non Karyawan

								</th>

						<th class="text-center">Supervisor</th>

						<th class="text-center">Koordinator</th>
						<th class="text-center">Tamu</th>



								<th class="text-center">

									Karyawan

								</th>



								<th class="text-center">

									Staff

								</th>



								<th class="text-center">

									HL Umum

								</th>

								<th class="text-center">

									Non Karyawan

								</th>

						<th class="text-center">Supervisor</th>

						<th class="text-center">Koordinator</th>
						<th class="text-center">Tamu</th>



								<th class="text-center">

									Karyawan

								</th>



								<th class="text-center">

									Staff

								</th>



								<th class="text-center">

									HL Umum

								</th>

								<th class="text-center">

									Non Karyawan

								</th>

						<th class="text-center">Supervisor</th>

						<th class="text-center">Koordinator</th>
						<th class="text-center">Tamu</th>

							</tr>

						</thead>



						<tbody>

						</tbody>



<tfoot>

    <!-- TOTAL PORSI -->

    <tr class="font-weight-bold">

        <td class="text-right">Total</td>



        <!-- Shift 1 -->

        <td class="text-center"><span id="sum_shift1_kary">0</span></td>

        <td class="text-center"><span id="sum_shift1_staff">0</span></td>

        <td class="text-center"><span id="sum_shift1_hl">0</span></td>
		
		        <td class="text-center"><span id="sum_shift1_non_kary">0</span></td>
        <td class="text-center"><span id="sum_shift1_spv">0</span></td>
        <td class="text-center"><span id="sum_shift1_koor">0</span></td>
		<td class="text-center"><span id="sum_shift1_tamu">0</span></td>



        <!-- Shift 2 -->

        <td class="text-center"><span id="sum_shift2_kary">0</span></td>

        <td class="text-center"><span id="sum_shift2_staff">0</span></td>

        <td class="text-center"><span id="sum_shift2_hl">0</span></td>
		
		        <td class="text-center"><span id="sum_shift2_non_kary">0</span></td>
        <td class="text-center"><span id="sum_shift2_spv">0</span></td>
        <td class="text-center"><span id="sum_shift2_koor">0</span></td>
		<td class="text-center"><span id="sum_shift2_tamu">0</span></td>



        <!-- Shift 3 -->

        <td class="text-center"><span id="sum_shift3_kary">0</span></td>

        <td class="text-center"><span id="sum_shift3_staff">0</span></td>

        <td class="text-center"><span id="sum_shift3_hl">0</span></td>
		
		        <td class="text-center"><span id="sum_shift3_non_kary">0</span></td>
        <td class="text-center"><span id="sum_shift3_spv">0</span></td>
        <td class="text-center"><span id="sum_shift3_koor">0</span></td>
		<td class="text-center"><span id="sum_shift3_tamu">0</span></td>



        <!-- Total -->

        <td class="text-center"><span id="sum_total_kary">0</span></td>

        <td class="text-center"><span id="sum_total_staff">0</span></td>

        <td class="text-center"><span id="sum_total_hl">0</span></td>
		
		        <td class="text-center"><span id="sum_total_non_kary">0</span></td>
        <td class="text-center"><span id="sum_total_spv">0</span></td>
        <td class="text-center"><span id="sum_total_koor">0</span></td>
		<td class="text-center"><span id="sum_total_tamu">0</span></td>



        <!-- Grand Total -->

        <td class="text-center"><span id="sum_grand_total">0</span></td>

    </tr>



    <!-- JUDUL REKAP -->

    <tr>

        <td colspan="30" class="bg-light font-weight-bold">

            <i class="fa fa-calculator mr-1"></i>

            LAPORAN CATERING <span id="periode_catering"></span>

        </td>

    </tr>



    <!-- KARYAWAN -->

    <tr>

        <td colspan="15" class="font-weight-bold">

            Jumlah Makan Karyawan

        </td>

        <td colspan="10" class="text-center font-weight-bold">

            <span id="footer_jumlah_karyawan">0</span>

            x <span id="footer_harga_catering_karyawan">0</span>

        </td>

        <td colspan="5" class="text-right font-weight-bold">

            Rp <span id="footer_harga_karyawan">0</span>

        </td>

    </tr>



    <!-- STAFF -->

    <tr>

        <td colspan="15" class="font-weight-bold">

            Jumlah Makan Staff

        </td>

        <td colspan="10" class="text-center font-weight-bold">

            <span id="footer_jumlah_staff">0</span>

            x <span id="footer_harga_catering_staff">0</span>

        </td>

        <td colspan="5" class="text-right font-weight-bold">

            Rp <span id="footer_harga_staff">0</span>

        </td>

    </tr>

    </tr>



    <!-- HL -->

    <tr>

        <td colspan="15" class="font-weight-bold">

            Jumlah Makan HL

        </td>

        <td colspan="10" class="text-center font-weight-bold">

            <span id="footer_jumlah_hl">0</span>

            x <span id="footer_harga_catering_hl">0</span>

        </td>

        <td colspan="5" class="text-right font-weight-bold">

            Rp <span id="footer_harga_hl">0</span>

        </td>

    </tr>

    <!-- NON KARYAWAN -->

    <tr>

        <td colspan="15" class="font-weight-bold">

            Jumlah Makan Non Karyawan

        </td>

        <td colspan="10" class="text-center font-weight-bold">

            <span id="footer_jumlah_non_kary">0</span>

            x <span id="footer_harga_catering_non_kary">0</span>

        </td>

        <td colspan="5" class="text-right font-weight-bold">

            Rp <span id="footer_harga_non_kary">0</span>

        </td>

    </tr>



    <!-- SUPERVISOR -->
    <tr>
        <td colspan="15" class="font-weight-bold">Jumlah Makan Supervisor</td>
        <td colspan="10" class="text-center font-weight-bold">
            <span id="footer_jumlah_spv">0</span>
            x <span id="footer_harga_catering_spv">0</span>
        </td>
        <td colspan="5" class="text-right font-weight-bold">
            Rp <span id="footer_harga_spv">0</span>
        </td>
    </tr>

    <!-- KOORDINATOR -->
    <tr>
        <td colspan="15" class="font-weight-bold">Jumlah Makan Koordinator</td>
        <td colspan="10" class="text-center font-weight-bold">
            <span id="footer_jumlah_koor">0</span>
            x <span id="footer_harga_catering_koor">0</span>
        </td>
        <td colspan="5" class="text-right font-weight-bold">
            Rp <span id="footer_harga_koor">0</span>
        </td>
    </tr>

    <tr>
        <td colspan="15" class="font-weight-bold">Jumlah Makan Tamu</td>
        <td colspan="10" class="text-center font-weight-bold">
            <span id="footer_jumlah_tamu">0</span>
            x <span id="footer_harga_catering_tamu">0</span>
        </td>
        <td colspan="5" class="text-right font-weight-bold">
            Rp <span id="footer_harga_tamu">0</span>
        </td>
    </tr>

    <!-- GRAND TOTAL HARGA -->

    <tr>

        <td colspan="25" class="font-weight-bold">Total</td>

        <td colspan="5" class="text-right font-weight-bold">

            Rp <span id="footer_total">0</span>

        </td>

    </tr>

</tfoot>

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



<?php require_once $abs_us_root . $us_url_root . 'usersc/applications/views/makan_catering/fn/makan_catering_fn.php'; ?>



<!-- BEGIN datatables here -->

<script type="text/javascript">

		// ------------- default variable, do not erase

		var edtmakan_catering, tblmakan_catering, show_inactive_status_makan_catering = 0, id_makan_catering;

        var edtcetak_makan_d, tblcetak_makan_d, show_inactive_status_cetak_makan_d = 0, id_cetak_makan_d;

		// ------------- end of default variable

		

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



		$(document).ready(function() {
			var headerPerShift = [
				'Jumlah karyawan dari jadwal makan yang sudah memiliki jam makan. Data Staff tidak ikut dihitung di sini.',
				'Jumlah Staff dari jadwal makan yang sudah memiliki jam makan.',
				'Jumlah HL Umum dari ceklok makan HL Umum, ditambah jumlah yang diinput manual. Ceklok dihitung satu kali per orang dan dikelompokkan menurut jam makan.',
				'Jumlah non-karyawan dari ceklok dengan keterangan makan. Setiap orang dihitung satu kali dan dikelompokkan menurut jam ceklok.',
				'Jumlah Supervisor yang diinput untuk shift ini di data catering.',
				'Jumlah Koordinator yang diinput untuk shift ini di data catering.'
			];
			var headerSumber = headerPerShift.concat(headerPerShift, headerPerShift, [
				'Total karyawan dari jadwal makan Shift 1, 2, dan 3. Hanya yang sudah memiliki jam makan; Staff dihitung terpisah.',
				'Total Staff dari jadwal makan Shift 1, 2, dan 3 yang sudah memiliki jam makan.',
				'Total HL Umum dari ceklok makan HL Umum dan input manual untuk Shift 1, 2, dan 3.',
				'Total non-karyawan dari ceklok makan pada Shift 1, 2, dan 3.',
				'Total Supervisor yang diinput untuk Shift 1, 2, dan 3.',
				'Total Koordinator yang diinput untuk Shift 1, 2, dan 3.'
			]);
			headerSumber.splice(6, 0, 'Jumlah tamu dari kupon makan yang aktif. Karena kupon tidak mencatat shift, semua tamu saat ini masuk Shift 1.');
			headerSumber.splice(13, 0, 'Jumlah tamu Shift 2 saat ini 0. Kupon makan tidak mencatat shift, jadi tamu dialokasikan ke Shift 1.');
			headerSumber.splice(20, 0, 'Jumlah tamu Shift 3 saat ini 0. Kupon makan tidak mencatat shift, jadi tamu dialokasikan ke Shift 1.');
			headerSumber.push('Total tamu dari kupon makan aktif. Semua tamu saat ini dialokasikan ke Shift 1.');
			var headerGrupSumber = [
				'Tanggal rekap mengikuti tanggal jadwal makan. Data ceklok dan input manual dicocokkan ke tanggal ini.',
				'Jumlah makan Shift 1 dari jadwal, ceklok, dan input manual. Semua tamu juga masuk ke shift ini.',
				'Jumlah makan Shift 2 dari jadwal, ceklok, dan input manual. Tamu bernilai 0 karena kupon tidak mencatat shift.',
				'Jumlah makan Shift 3 dari jadwal, ceklok, dan input manual. Tamu bernilai 0 karena kupon tidak mencatat shift.',
				'Jumlah tiap kategori dari Shift 1 + Shift 2 + Shift 3.',
				'Jumlah seluruh kategori makan, termasuk tamu.'
			];
			$('#tblcetak_makan_d thead tr:first th').each(function(index) {
				$(this).attr({'title': headerGrupSumber[index], 'data-toggle': 'tooltip', 'data-placement': 'top', 'data-container': 'body'}).css('cursor', 'help');
			});
			$('#tblcetak_makan_d thead tr:eq(1) th').each(function(index) {
				$(this).attr({'title': headerSumber[index], 'data-toggle': 'tooltip', 'data-placement': 'top', 'data-container': 'body'}).css('cursor', 'help');
			});
			$('[data-toggle="tooltip"]').tooltip();

			function renderCateringPivot(rows) {
				var $pivot = $('#tblcetak_makan_d_pivot');
				var $summary = $('#tblcatering_v3_footer');
				if (!rows || rows.length === 0) {
					$pivot.html('<tbody><tr><td class="text-center">Pilih periode untuk melihat data.</td></tr></tbody>');
					$summary.empty();
					return;
				}

				var categories = [
					{ key: 'kary', label: 'Karyawan', source: 'Jadwal makan yang sudah memiliki jam makan. Staff dihitung terpisah.' },
					{ key: 'staff', label: 'Staff', source: 'Jadwal makan Staff yang sudah memiliki jam makan.' },
					{ key: 'hl', label: 'HL Umum', source: 'Ceklok makan HL Umum ditambah input manual HL Umum.' },
					{ key: 'non_kary', label: 'Non Karyawan', source: 'Ceklok dengan keterangan makan untuk non-karyawan.' },
					{ key: 'spv', label: 'Supervisor', source: 'Jumlah yang diinput untuk Supervisor pada data catering.' },
					{ key: 'koor', label: 'Koordinator', source: 'Jumlah yang diinput untuk Koordinator pada data catering.' },
					{ key: 'tamu', label: 'Tamu', source: 'Kupon makan aktif. Semua tamu saat ini dialokasikan ke Shift 1.' }
				];
				var esc = function(value) {
					return $('<div>').text(value == null ? '' : value).html();
				};
				var fmt = function(value) {
					return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(value) || 0);
				};

				var html = '<thead><tr><th rowspan="2" class="text-center align-middle">Shift</th>'
					+ '<th rowspan="2" class="text-center align-middle">Jenis Makan</th>'
					+ '<th colspan="' + rows.length + '" class="text-center">Tanggal</th>'
					+ '<th rowspan="2" class="text-center align-middle">Total Periode</th></tr><tr>';
				rows.forEach(function(item) {
					html += '<th class="text-center">' + esc(item.tanggal) + '</th>';
				});
				html += '</tr></thead><tbody>';

				var addSection = function(sectionName, prefix, totalSection) {
					categories.forEach(function(category, index) {
						html += '<tr>';
						if (index === 0) {
							html += '<th rowspan="' + categories.length + '" class="align-middle">' + sectionName + '</th>';
						}
						html += '<td class="font-weight-bold" title="' + esc(category.source) + '" data-toggle="tooltip" data-placement="top" data-container="body" style="cursor:help">' + category.label + '</td>';
						var periodTotal = 0;
						rows.forEach(function(item) {
							var field = totalSection ? 'total_' + category.key : prefix + '_' + category.key;
							var amount = Number(item[field]) || 0;
							periodTotal += amount;
							html += '<td class="text-right">' + fmt(amount) + '</td>';
						});
						html += '<td class="text-right font-weight-bold">' + fmt(periodTotal) + '</td>';
						html += '</tr>';
					});
				};

				addSection('Shift 1', 'shift1', false);
				addSection('Shift 2', 'shift2', false);
				addSection('Shift 3', 'shift3', false);
				addSection('Total', '', true);
				html += '<tr class="font-weight-bold"><th colspan="2">Grand Total</th>';
				var grandTotalPeriod = 0;
				rows.forEach(function(item) {
					var amount = Number(item.grand_total) || 0;
					grandTotalPeriod += amount;
					html += '<td class="text-right">' + fmt(amount) + '</td>';
				});
				html += '<td class="text-right">' + fmt(grandTotalPeriod) + '</td></tr></tbody>';
				$pivot.html(html);
				$pivot.find('[data-toggle="tooltip"]').tooltip({ container: 'body' });

				var biayaKategori = [
					{ key: 'kary', label: 'Karyawan' },
					{ key: 'staff', label: 'Staff' },
					{ key: 'hl', label: 'HL Umum' },
					{ key: 'non_kary', label: 'Non Karyawan' },
					{ key: 'spv', label: 'Supervisor' },
					{ key: 'koor', label: 'Koordinator' },
					{ key: 'tamu', label: 'Tamu' }
				];
				var periodLabel = $('#periode_catering').text();
				var summaryHtml = '<thead><tr><th colspan="3" class="bg-light">LAPORAN CATERING ' + esc(periodLabel) + '</th></tr>'
					+ '<tr><th>Jenis Makan</th><th class="text-center">Jumlah x Harga</th><th class="text-right">Total</th></tr></thead><tbody>';
				var grandCost = 0;
				biayaKategori.forEach(function(category) {
					var quantity = rows.reduce(function(sum, item) {
						return sum + (Number(item['total_' + category.key]) || 0);
					}, 0);
					var unitPrice = Number(rows[0]['harga_catering_' + category.key]) || 0;
					var amount = quantity * unitPrice;
					grandCost += amount;
					summaryHtml += '<tr><td class="font-weight-bold">' + category.label + '</td>'
						+ '<td class="text-center">' + fmt(quantity) + ' x ' + fmt(unitPrice) + '</td>'
						+ '<td class="text-right">Rp ' + fmt(amount) + '</td></tr>';
				});
				summaryHtml += '</tbody><tfoot><tr class="font-weight-bold"><td colspan="2">Total</td>'
					+ '<td class="text-right">Rp ' + fmt(grandCost) + '</td></tr></tfoot>';
				$summary.html(summaryHtml);
			}

			start_date = moment($('#start_date').val()).format('YYYY-MM-DD');

			end_date   = moment($('#end_date').val()).format('YYYY-MM-DD');



			//start datatables editor

			edtmakan_catering = new $.fn.dataTable.Editor( {

				ajax: {

					url: "../../models/makan_catering/makan_catering.php",

					type: 'POST',

					data: function (d){

						d.start_date = start_date;

						d.end_date = end_date;

						d.show_inactive_status_makan_catering = show_inactive_status_makan_catering;

					}

				},

				table: "#tblmakan_catering",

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

						def: "makan_catering",

						type: "hidden"

					},	{

						label: "Active Status",

						name: "makan_catering.is_active",

                        type: "hidden",

						def: 1

					},	

					{

						label: "Catering <sup class='text-danger'>*<sup>",

						name: "makan_catering.nama",

					},

					{

						label: "Tanggal Awal <sup class='text-danger'>*<sup>",

						name: "makan_catering.tanggal_awal",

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

						label: "Tanggal Akhir <sup class='text-danger'>*<sup>",

						name: "makan_catering.tanggal_akhir",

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

						label: "Keterangan",

						name: "makan_catering.keterangan",

						type: "textarea"

					},

				]

			} );

			

			edtmakan_catering.on( 'preOpen', function( e, mode, action ) {

				start_on = moment().format('YYYY-MM-DD HH:mm:ss');

				edtmakan_catering.field('start_on').val(start_on);

				

				if(action == 'create'){

					tblmakan_catering.rows().deselect();

				}

			});



            edtmakan_catering.on("open", function (e, mode, action) {

				$(".modal-dialog").addClass("modal-lg");

			});

			

			edtmakan_catering.on( 'preSubmit', function (e, data, action) {

				if(action != 'remove'){

					nama = edtmakan_catering.field('makan_catering.nama').val();

					if(!nama || nama == ''){

						edtmakan_catering.field('makan_catering.nama').error( 'Wajib diisi!' );

					}

					tanggal_awal = edtmakan_catering.field('makan_catering.tanggal_awal').val();

					if(!tanggal_awal || tanggal_awal == ''){

						edtmakan_catering.field('makan_catering.tanggal_awal').error( 'Wajib diisi!' );

					}



					tanggal_akhir = edtmakan_catering.field('makan_catering.tanggal_akhir').val();

					if(!tanggal_akhir || tanggal_akhir == ''){

						edtmakan_catering.field('makan_catering.tanggal_akhir').error( 'Wajib diisi!' );

					}

				}

				

				if ( edtmakan_catering.inError() ) {

					return false;

				}

			});



			edtmakan_catering.on('initSubmit', function(e, action) {

				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');

				edtmakan_catering.field('finish_on').val(finish_on);

			});

			

			edtmakan_catering.on( 'postSubmit', function (e, json, data, action, xhr) {

				// event setelah Create atau Edit, dibedakan dari parameter action

				// action : "create" | "edit"

				// do something

				tblmakan_catering.rows().deselect();

				tblmakan_catering.ajax.reload(null, false);

			} );

			

			//start datatables

			tblmakan_catering = $('#tblmakan_catering').DataTable( {

				ajax: {

					url: "../../models/makan_catering/makan_catering.php",

					type: 'POST',

					data: function (d){

						d.start_date = start_date;

						d.end_date = end_date;

						d.show_inactive_status_makan_catering = show_inactive_status_makan_catering;

					}

				},

				order: [[ 1, "desc" ]],
				fixedColumns:   {
					left: 1
				},

				columns: [

					{ data: "makan_catering.id",visible:false },

					{ data: "makan_catering.nama" },

					{ data: "makan_catering.tanggal_awal" },

					{ data: "makan_catering.tanggal_akhir" },

					{ data: "makan_catering.keterangan" }

				],

				buttons: [



					// BEGIN breaking generate button

					<?php

						$id_table    = 'id_makan_catering';

						$table       = 'tblmakan_catering';

						$edt         = 'edtmakan_catering';

						$show_status = '_makan_catering';

						$table_name  = $nama_tabel;



						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;

						// $arr_buttons_action 	= ['create', 'edit', 'nonaktif_h','approve'];
						$arr_buttons_action 	= [''];

						$arr_buttons_approve 	= [''];

						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 

					?>

					// END breaking generate button

					{

						text: '<i class="fa fa-print"></i>',

						name: 'btnPrint',

						className: 'btn btn-outline',

						titleAttr: 'Print Slip Gaji',

						action: function ( e, dt, node, config ) {

							e.preventDefault(); 

							var url = $(this).attr('href'); 

							window.open('makan_catering_print.php?id_makan_catering=' + id_makan_catering, 'makan_catering');

						}

					}

				],

				rowCallback: function( row, data, index ) {

					if ( data.makan_catering.is_active == 0 ) {

						$('td', row).addClass('text-danger');

					}

				}

			} );

			

			tblmakan_catering.on( 'init', function () {

				// atur hak akses

				tbl_details = [tblcetak_makan_d];

				CekInitHeaderHD(tblmakan_catering, tbl_details);

				tblmakan_catering.button( 'btnPrint:name' ).disable();

			} );

			

			tblmakan_catering.on( 'select', function( e, dt, type, indexes ) {

				data_makan_catering = tblmakan_catering.row( { selected: true } ).data().makan_catering;

				id_makan_catering  = data_makan_catering.id;

				id_transaksi_h   = id_makan_catering; // dipakai untuk general

				is_approve       = data_makan_catering.is_approve;

				is_nextprocess   = data_makan_catering.is_nextprocess;

				is_jurnal        = data_makan_catering.is_jurnal;

				is_active        = data_makan_catering.is_active;

				tanggal_awal        = data_makan_catering.tanggal_awal;

				tanggal_akhir        = data_makan_catering.tanggal_akhir;

				$('#periode_catering').html(`${tanggal_awal} s/d ${tanggal_akhir}`);

				

				// atur hak akses

				tbl_details = [tblcetak_makan_d];

				CekSelectHeaderHD(tblmakan_catering, tbl_details);

				tblmakan_catering.button( 'btnPrint:name' ).enable();



			} );

			

			tblmakan_catering.on( 'deselect', function () {

				// reload dipanggil di function CekDeselectHeader

				id_makan_catering = '';



				// atur hak akses

				tbl_details = [tblcetak_makan_d];

				CekDeselectHeaderHD(tblmakan_catering, tbl_details);

				tblmakan_catering.button( 'btnPrint:name' ).disable();

				$('#periode_catering').empty();

			} );

			

// --------- start _detail --------------- //



			//start datatables editor tes

			edtcetak_makan_d = new $.fn.dataTable.Editor( {

				ajax: {

					url: "../../models/makan_catering/cetak_makan_d.php",

					type: 'POST',

					data: function (d){

						d.show_inactive_status_cetak_makan_d = show_inactive_status_cetak_makan_d;

						d.id_makan_catering = id_makan_catering;

					}

				},

				table: "#tblcetak_makan_d",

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

						def: "cetak_makan_d",

						type: "hidden"

					},	{

						label: "id_makan_catering",

						name: "cetak_makan_d.id_makan_catering",

						type: "hidden"

					},	{

						label: "Active Status",

						name: "cetak_makan_d.is_active",

                        type: "hidden",

						def: 1

					},

					{

						label: "Nama <sup class='text-danger'>*<sup>",

						name: "cetak_makan_d.nama"

					}, 	

					{

						label: "Perusahaan <sup class='text-danger'>*<sup>",

						name: "cetak_makan_d.perusahaan"

					}, 	

					{

						label: "PIC Tamu PMI <sup class='text-danger'>*<sup>",

						name: "cetak_makan_d.pic_tamu"

					}, 

					{

						label: "Catatan",

						name: "cetak_makan_d.keterangan",

						type: "textarea"

					},

					{

						label: "Konfirmasi Kantin",

						name: "cetak_makan_d.konfirmasi",

						type: "select",

						placeholder : "Select",

						options: [

							{ "label": "", "value": "" },

							{ "label": "Makan", "value": "Makan" },

							{ "label": "Tidak Makan", "value": "Tidak Makan" },

						]

					},

				]

			} );

			

			edtcetak_makan_d.on( 'preOpen', function( e, mode, action ) {

				edtcetak_makan_d.field('cetak_makan_d.id_makan_catering').val(id_makan_catering);

				

				start_on = moment().format('YYYY-MM-DD HH:mm:ss');

				edtcetak_makan_d.field('start_on').val(start_on);



				if(action == 'create'){

					tblcetak_makan_d.rows().deselect();

				}

			});



            edtcetak_makan_d.on("open", function (e, mode, action) {

				$(".modal-dialog").addClass("modal-lg");

			});

			

			edtcetak_makan_d.on( 'preSubmit', function (e, data, action) {

				if(action != 'remove'){



					const requiredFields = [

						'nama',

						'perusahaan',

						'pic_tamu'

					];



					requiredFields.forEach(function(fieldName) {



						const value = edtcetak_makan_d

							.field(`cetak_makan_d.${fieldName}`)

							.val();



						if (!value || value === '') {

							edtcetak_makan_d

								.field(`cetak_makan_d.${fieldName}`)

								.error('Wajib diisi!');

						}



					});

				}

				

				if ( edtcetak_makan_d.inError() ) {

					return false;

				}

			});



			edtcetak_makan_d.on('initSubmit', function(e, action) {

				finish_on = moment().format('YYYY-MM-DD HH:mm:ss');

				edtcetak_makan_d.field('finish_on').val(finish_on);

			});

			

			edtcetak_makan_d.on( 'postSubmit', function (e, json, data, action, xhr) {

				// event setelah Create atau Edit, dibedakan dari parameter action

				// action : "create" | "edit"

				// do something

				tblmakan_catering.rows().deselect();

				tblmakan_catering.ajax.reload(null, false);

			} );

			

			//start datatables

			tblcetak_makan_d = $('#tblcetak_makan_d').DataTable( {

				ajax: {

					url: "../../models/makan_catering/cetak_makan_d.php",

					type: 'POST',

					data: function (d){

						d.show_inactive_status_cetak_makan_d = show_inactive_status_cetak_makan_d;

						d.id_makan_catering = id_makan_catering;

					},

					dataSrc: 'data.lembur'

				},

				order: [[ 0, "asc" ]],

				responsive: false,

				columns: [

					{

						data: "tanggal",

						className: "text-center"

					},



					// =========================

					// SHIFT 1

					// =========================

					{

						data: "shift1_kary",

						className: "text-center",

						render: function(data) {

							return data ?? 0;

						}

					},

					{

						data: "shift1_staff",

						className: "text-center",

						render: function(data) {

							return data ?? 0;

						}

					},

					{

						data: "shift1_hl",

						className: "text-center",

						render: function(data) {

							return data ?? 0;

						}

					},

					{

						data: "shift1_non_kary",

						className: "text-center",

						render: function(data) {

							return data ?? 0;

						}

					},

                    {
                        data: "shift1_spv",
                        className: "text-center",
                        render: function(data) { return data ?? 0; }
                    },
                    {
                        data: "shift1_koor",
                        className: "text-center",
                        render: function(data) { return data ?? 0; }
                    },
                    { data: "shift1_tamu", className: "text-center", render: function(data) { return data ?? 0; } },



					// =========================

					// SHIFT 2

					// =========================

					{

						data: "shift2_kary",

						className: "text-center",

						render: function(data) {

							return data ?? 0;

						}

					},

					{

						data: "shift2_staff",

						className: "text-center",

						render: function(data) {

							return data ?? 0;

						}

					},

					{

						data: "shift2_hl",

						className: "text-center",

						render: function(data) {

							return data ?? 0;

						}

					},

					{

						data: "shift2_non_kary",

						className: "text-center",

						render: function(data) {

							return data ?? 0;

						}

					},

                    {
                        data: "shift2_spv",
                        className: "text-center",
                        render: function(data) { return data ?? 0; }
                    },
                    {
                        data: "shift2_koor",
                        className: "text-center",
                        render: function(data) { return data ?? 0; }
                    },
                    { data: "shift2_tamu", className: "text-center", render: function(data) { return data ?? 0; } },



					// =========================

					// SHIFT 3

					// =========================

					{

						data: "shift3_kary",

						className: "text-center",

						render: function(data) {

							return data ?? 0;

						}

					},

					{

						data: "shift3_staff",

						className: "text-center",

						render: function(data) {

							return data ?? 0;

						}

					},

					{

						data: "shift3_hl",

						className: "text-center",

						render: function(data) {

							return data ?? 0;

						}

					},

					{

						data: "shift3_non_kary",

						className: "text-center",

						render: function(data) {

							return data ?? 0;

						}

					},

                    {
                        data: "shift3_spv",
                        className: "text-center",
                        render: function(data) { return data ?? 0; }
                    },
                    {
                        data: "shift3_koor",
                        className: "text-center",
                        render: function(data) { return data ?? 0; }
                    },
                    { data: "shift3_tamu", className: "text-center", render: function(data) { return data ?? 0; } },



					// =========================

					// TOTAL

					// =========================

					{

						data: "total_kary",

						className: "text-center font-weight-bold",

						render: function(data) {

							return data ?? 0;

						}

					},

					{

						data: "total_staff",

						className: "text-center font-weight-bold",

						render: function(data) {

							return data ?? 0;

						}

					},

					{

						data: "total_hl",
						className: "text-center font-weight-bold",

						render: function(data) {

							return data ?? 0;

						}

					},

					{

						data: "total_non_kary",
						className: "text-center font-weight-bold",

						render: function(data) {

							return data ?? 0;

						}

					},

                    {
                        data: "total_spv",
                        className: "text-center font-weight-bold",
                        render: function(data) { return data ?? 0; }
                    },
                    {
                        data: "total_koor",
                        className: "text-center font-weight-bold",
                        render: function(data) { return data ?? 0; }
                    },
                    { data: "total_tamu", className: "text-center font-weight-bold", render: function(data) { return data ?? 0; } },



					// =========================

					// GRAND TOTAL

					// =========================

					{

						data: "grand_total",

						className: "text-center font-weight-bold",

						render: function(data) {

							return data ?? 0;

						}

					}

				],

				buttons: [

					// BEGIN breaking generate button

					<?php

						$id_table    = 'id_cetak_makan_d';

						$table       = 'tblcetak_makan_d';

						$edt         = 'edtcetak_makan_d';

						$show_status = '_cetak_makan_d';

						$table_name  = $nama_tabels_d[0];



						$arr_buttons_tools 		= ['show_hide','copy','excel','colvis'];;

						$arr_buttons_action 	= [];

						$arr_buttons_approve 	= [];

						include $abs_us_root.$us_url_root. 'usersc/helpers/button_fn_generate.php'; 

					?>

					// END breaking generate button

				],

				rowCallback: function( row, data, index ) {

				},



footerCallback: function (row, data, start, end, display) {

    var api = this.api();



    // =====================================================

    // PARSE ANGKA

    // =====================================================

    var toNumber = function (value) {

        if (value === null || value === undefined || value === '') {

            return 0;

        }



        if (typeof value === 'number') {

            return value;

        }



        return parseFloat(

            String(value).replace(/\./g, '').replace(/,/g, '.')

        ) || 0;

    };



    // =====================================================

    // SEMUA DATA YANG TERFILTER

    // =====================================================

    var rows = api.rows({ search: 'applied' }).data();



    // =====================================================

    // AMBIL HARGA DARI 1 DATA

    // =====================================================

    var harga_karyawan = 0;

    var harga_staff = 0;
	
    var harga_hl = 5500;
	
    var harga_non_kary = 5500;
    var harga_spv = 5500;
    var harga_koor = 5500;
    var harga_tamu = 5500;


    if (rows.length > 0) {

        harga_karyawan = toNumber(rows[0].harga_catering_kary);

        harga_staff = toNumber(rows[0].harga_catering_staff);

        harga_hl = toNumber(rows[0].harga_catering_hl);
        harga_non_kary = toNumber(rows[0].harga_catering_non_kary);
        harga_spv = toNumber(rows[0].harga_catering_spv);
        harga_koor = toNumber(rows[0].harga_catering_koor);
        harga_tamu = toNumber(rows[0].harga_catering_tamu);

    }



    // =====================================================

    // VARIABLE SUM

    // =====================================================

    var shift1_kary = 0;

    var shift1_staff = 0;

    var shift1_hl = 0;
	    var shift1_non_kary = 0;
    var shift1_spv = 0;
    var shift1_koor = 0;
    var shift1_tamu = 0;



    var shift2_kary = 0;

    var shift2_staff = 0;

    var shift2_hl = 0;
	    var shift2_non_kary = 0;
    var shift2_spv = 0;
    var shift2_koor = 0;
    var shift2_tamu = 0;



    var shift3_kary = 0;

    var shift3_staff = 0;

    var shift3_hl = 0;
	    var shift3_non_kary = 0;
    var shift3_spv = 0;
    var shift3_koor = 0;
    var shift3_tamu = 0;



    var total_kary = 0;

    var total_staff = 0;

    var total_hl = 0;
	    var total_non_kary = 0;
    var total_spv = 0;
    var total_koor = 0;
    var total_tamu = 0;

    var grand_total = 0;



    // =====================================================

    // LOOP DATA

    // =====================================================

    rows.each(function (item) {

        shift1_kary += toNumber(item.shift1_kary);

        shift1_staff += toNumber(item.shift1_staff);

        shift1_hl += toNumber(item.shift1_hl);
		        shift1_non_kary += toNumber(item.shift1_non_kary);
        shift1_spv += toNumber(item.shift1_spv);
        shift1_koor += toNumber(item.shift1_koor);
        shift1_tamu += toNumber(item.shift1_tamu);



        shift2_kary += toNumber(item.shift2_kary);

        shift2_staff += toNumber(item.shift2_staff);

        shift2_hl += toNumber(item.shift2_hl);
		        shift2_non_kary += toNumber(item.shift2_non_kary);
        shift2_spv += toNumber(item.shift2_spv);
        shift2_koor += toNumber(item.shift2_koor);
        shift2_tamu += toNumber(item.shift2_tamu);



        shift3_kary += toNumber(item.shift3_kary);

        shift3_staff += toNumber(item.shift3_staff);

        shift3_hl += toNumber(item.shift3_hl);
		        shift3_non_kary += toNumber(item.shift3_non_kary);
        shift3_spv += toNumber(item.shift3_spv);
        shift3_koor += toNumber(item.shift3_koor);
        shift3_tamu += toNumber(item.shift3_tamu);



        total_kary += toNumber(item.total_kary);

        total_staff += toNumber(item.total_staff);

        total_hl += toNumber(item.total_hl);
		        total_non_kary += toNumber(item.total_non_kary);
        total_spv += toNumber(item.total_spv);
        total_koor += toNumber(item.total_koor);
        total_tamu += toNumber(item.total_tamu);



        grand_total += toNumber(item.grand_total);

    });



    // =====================================================

    // TOTAL HARGA

    // =====================================================

    var total_harga_karyawan = total_kary * harga_karyawan;

    var total_harga_staff = total_staff * harga_staff;

    var total_harga_hl = total_hl * harga_hl;
    var total_harga_non_kary = total_non_kary * harga_non_kary;
    var total_harga_spv = total_spv * harga_spv;
    var total_harga_koor = total_koor * harga_koor;
    var total_harga_tamu = total_tamu * harga_tamu;



    var total_harga =

        total_harga_karyawan +

        total_harga_staff +

        total_harga_hl +
        total_harga_non_kary +
        total_harga_spv +
        total_harga_koor +
        total_harga_tamu;



    // =====================================================

    // FORMAT ANGKA

    // =====================================================

    var formatNumber = function (angka) {

        return new Intl.NumberFormat('id-ID', {

            maximumFractionDigits: 0

        }).format(angka);

    };



    // =====================================================

    // SHIFT 1

    // =====================================================

    $('#sum_shift1_kary').text(formatNumber(shift1_kary));

    $('#sum_shift1_staff').text(formatNumber(shift1_staff));

    $('#sum_shift1_hl').text(formatNumber(shift1_hl));
	    $('#sum_shift1_non_kary').text(formatNumber(shift1_non_kary));
    $('#sum_shift1_spv').text(formatNumber(shift1_spv));
    $('#sum_shift1_koor').text(formatNumber(shift1_koor));
    $('#sum_shift1_tamu').text(formatNumber(shift1_tamu));



    // =====================================================

    // SHIFT 2

    // =====================================================

    $('#sum_shift2_kary').text(formatNumber(shift2_kary));

    $('#sum_shift2_staff').text(formatNumber(shift2_staff));

    $('#sum_shift2_hl').text(formatNumber(shift2_hl));
	    $('#sum_shift2_non_kary').text(formatNumber(shift2_non_kary));
    $('#sum_shift2_spv').text(formatNumber(shift2_spv));
    $('#sum_shift2_koor').text(formatNumber(shift2_koor));
    $('#sum_shift2_tamu').text(formatNumber(shift2_tamu));



    // =====================================================

    // SHIFT 3

    // =====================================================

    $('#sum_shift3_kary').text(formatNumber(shift3_kary));

    $('#sum_shift3_staff').text(formatNumber(shift3_staff));

    $('#sum_shift3_hl').text(formatNumber(shift3_hl));
	    $('#sum_shift3_non_kary').text(formatNumber(shift3_non_kary));
    $('#sum_shift3_spv').text(formatNumber(shift3_spv));
    $('#sum_shift3_koor').text(formatNumber(shift3_koor));
    $('#sum_shift3_tamu').text(formatNumber(shift3_tamu));



    // =====================================================

    // TOTAL PER JENIS

    // =====================================================

    $('#sum_total_kary').text(formatNumber(total_kary));

    $('#sum_total_staff').text(formatNumber(total_staff));

    $('#sum_total_hl').text(formatNumber(total_hl));
	    $('#sum_total_non_kary').text(formatNumber(total_non_kary));
    $('#sum_total_spv').text(formatNumber(total_spv));
    $('#sum_total_koor').text(formatNumber(total_koor));
    $('#sum_total_tamu').text(formatNumber(total_tamu));



    $('#sum_grand_total').text(formatNumber(grand_total));



    // =====================================================

    // FOOTER KARYAWAN

    // =====================================================

    $('#footer_jumlah_karyawan').text(formatNumber(total_kary));

    $('#footer_harga_catering_karyawan').text(formatNumber(harga_karyawan));

    $('#footer_harga_karyawan').text(formatNumber(total_harga_karyawan));



    // =====================================================

    // FOOTER STAFF

    // =====================================================

    $('#footer_jumlah_staff').text(formatNumber(total_staff));

    $('#footer_harga_catering_staff').text(formatNumber(harga_staff));

    $('#footer_harga_staff').text(formatNumber(total_harga_staff));



    // =====================================================

    // FOOTER HL

    // =====================================================

    $('#footer_jumlah_hl').text(formatNumber(total_hl));

    $('#footer_harga_catering_hl').text(formatNumber(harga_hl));

    $('#footer_harga_hl').text(formatNumber(total_harga_hl));

    $('#footer_jumlah_non_kary').text(formatNumber(total_non_kary));
    $('#footer_harga_catering_non_kary').text(formatNumber(harga_non_kary));
    $('#footer_harga_non_kary').text(formatNumber(total_harga_non_kary));

    $('#footer_jumlah_spv').text(formatNumber(total_spv));
    $('#footer_harga_catering_spv').text(formatNumber(harga_spv));
    $('#footer_harga_spv').text(formatNumber(total_harga_spv));

    $('#footer_jumlah_koor').text(formatNumber(total_koor));
    $('#footer_harga_catering_koor').text(formatNumber(harga_koor));
    $('#footer_harga_koor').text(formatNumber(total_harga_koor));
    $('#footer_jumlah_tamu').text(formatNumber(total_tamu));
    $('#footer_harga_catering_tamu').text(formatNumber(harga_tamu));
    $('#footer_harga_tamu').text(formatNumber(total_harga_tamu));



    // =====================================================

    // GRAND TOTAL HARGA

    // =====================================================

    $('#footer_total').text(formatNumber(total_harga));

}



			} );



			tblcetak_makan_d.on( 'draw', function( e, settings ) { 
				renderCateringPivot(tblcetak_makan_d.rows({ search: 'applied' }).data().toArray());

				// atur hak akses

				cek_c_detail= 1;

				CekDrawDetailHD(tblmakan_catering, tblcetak_makan_d, 'cetak_makan_d' );

				CekDrawDetailHDFinal(tblmakan_catering);

			} );



			tblcetak_makan_d.on( 'select', function( e, dt, type, indexes ) {

				data_cetak_makan_d = tblcetak_makan_d.row( { selected: true } ).data().cetak_makan_d;

				id_cetak_makan_d   = data_cetak_makan_d.id;

				id_transaksi_d    = id_cetak_makan_d; // dipakai untuk general

				is_active_d       = data_cetak_makan_d.is_active;

				

				// atur hak akses

				CekSelectDetailHD(tblmakan_catering, tblcetak_makan_d );

			} );



			tblcetak_makan_d.on( 'deselect', function() {

				id_cetak_makan_d = '';

				is_active_d = 0;

				

				// atur hak akses

				CekDeselectDetailHD(tblmakan_catering, tblcetak_makan_d );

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



					tblmakan_catering.rows().deselect();

					tblcetak_makan_d.rows().deselect();

					tblmakan_catering.ajax.reload(function ( json ) {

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


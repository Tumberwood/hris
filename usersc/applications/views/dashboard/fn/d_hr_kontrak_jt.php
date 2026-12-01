<script>
    /**
     * Untuk load data-data dashboard
     */

    Highcharts.setOptions({
        chart: {
            height: 500
        },
        lang: {
            thousandsSep: ','
        },
        colors: [
            '#058DC7',
            '#50B432',
            '#ED561B',
            '#DDDF00',
            '#24CBE5',
            '#FF9655',
            '#AA46BE',
            '#2F7ED8',
            '#91E8E1',
            '#F15C80'
        ],
        credits: {
            enabled: false
        },
        legend: {
            align: 'center',
            verticalAlign: 'bottom'
        }
    });


    function chartEmpContract() {
        var optionschartEmpContract = {
            chart: {
                type: 'column',
                events: {
                    render() {
                        const chart = this;
                        const total = chart.series[0].data.reduce(
                            (sum, p) => sum + (p.y || 0), 0
                        );

                        $('#total_contract').html(
                            `Total Kontrak Berakhir: <b>${Highcharts.numberFormat(total, 0)}</b>`
                        );
                    }
                }
            },
            title: {
                text: 'Kontrak Berakhir per Bulan',
                align: 'left'
            },
            xAxis: {
                categories: [],
                crosshair: true,
                accessibility: {
                    description: 'Bulan berakhirnya kontrak'
                }
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Jumlah Karyawan'
                },
                allowDecimals: false
            },
            tooltip: {
                valueSuffix: ' orang'
            },
            plotOptions: {
                column: {
                    colorByPoint: true,
                    pointPadding: 0.2,
                    borderWidth: 0,
                    cursor: 'pointer',
                    point: {
                        events: {
                            click: function () {
                                const bulan = this.category;
                                tableKontrak(bulan);
                            }
                        }
                    }
                },
                series: {
                    dataLabels: {
                        enabled: true,
                        style: {
                            fontWeight: 'bold',
                            textOutline: 'none'
                        }
                    }
                }
            },
            series: []
        };

        $.ajax({
            url: "../../models/dashboard/d_hr_profile_kontrak_jt.php",
            dataType: 'json',
            type: 'POST',
            async: false,
            data: {},
            success: function (json) {
                optionschartEmpContract.xAxis.categories = json.data.results_emp_contract[0]['data'];
                optionschartEmpContract.series[0] = json.data.results_emp_contract[1];

                Highcharts.chart('chartEmpContract', optionschartEmpContract);
            }
        });
    }


    function tableKontrak(bulan) {
        $('#kontrak').html(`Table Kontrak Berakhir ${bulan}`);

        $.ajax({
            url: "../../models/dashboard/d_hr_profile_kontrak_jt_table.php",
            dataType: 'json',
            type: 'POST',
            data: {
                bulan: bulan
            },
            success: function (json) {
                if ($.fn.dataTable.isDataTable('#tblkontrak')) {
                    $('#tblkontrak').DataTable().clear().destroy();
                    $('#tblkontrak tbody').empty();
                }

                $('#tblkontrak').DataTable({
                    data: json.data.result,
                    columns: [
                        { data: "kode" },
                        { data: "nama" },
                        { data: "departemen" },
                        { data: "unit_kerja" },
                        { data: "jabatan" },
                        { data: "tanggal_akhir_kontrak" }
                    ],
                    destroy: true,
                    responsive: false,
                    scrollX: true
                });
            }
        });
    }

</script>
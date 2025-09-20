<!-- Core -->
<script src="../../vendor/@popperjs/core/dist/umd/popper.min.js"></script>
<script src="../../vendor/bootstrap/dist/js/bootstrap.min.js"></script>

<!-- Vendor JS -->
<script src="../../vendor/onscreen/dist/on-screen.umd.min.js"></script>

<!-- Slider -->
{{-- <script src="../../vendor/nouislider/distribute/nouislider.min.js"></script> --}}

<!-- Smooth scroll -->
<script src="../../vendor/smooth-scroll/dist/smooth-scroll.polyfills.min.js"></script>

<!-- Charts -->
<script src="../../vendor/chartist/dist/chartist.min.js"></script>
<script src="../../vendor/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js"></script>

<!-- Datepicker -->
<script src="../../vendor/vanillajs-datepicker/dist/js/datepicker.min.js"></script>

<!-- Sweet Alerts 2 -->
<script src="../../vendor/sweetalert2/dist/sweetalert2.all.min.js"></script>

<!-- Moment JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.27.0/moment.min.js"></script>

<!-- Vanilla JS Datepicker -->
<script src="../../vendor/vanillajs-datepicker/dist/js/datepicker.min.js"></script>

<!-- Notyf -->
<script src="../../vendor/notyf/notyf.min.js"></script>

<!-- Simplebar -->
<script src="../../vendor/simplebar/dist/simplebar.min.js"></script>

<!-- Github buttons -->
<script async defer src="https://buttons.github.io/buttons.js"></script>

<!-- Volt JS -->
<script src="../../assets/js/volt.js"></script>

<!-- DataTable -->
<script type="text/javascript" src="/vendor/DataTables/datatables.min.js"></script>

<!-- Select 2 -->
<script src="/vendor/select2/dist/js/select2.min.js"></script>


<!-- Doc Ready Functions-->
<script>
    function printDiv(divName) {
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;

        window.print();

        document.body.innerHTML = originalContents;
    }

    $(document).ready(function() {
        notapending();

        setInterval(notapending, 60000);

        $('[data-toggle="tooltip"]').tooltip();

        $('.select2').select2({
            theme: 'bootstrap-5'
        });

        $('#datatable tfoot th').each(function() {
            var title = $(this).text();
            $(this).html('<input type="text" class="form-control shadow" placeholder="search" />');
        });

        // DataTable
        var table = $('#datatable').DataTable({
            dom: 'Bfrtip'
            , buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ], initComplete: function() {
                this.api()
                    .columns()
                    .every(function() {
                        var that = this;

                        $('input', this.footer()).on('keyup change clear', function() {
                            if (that.search() !== this.value) {
                                that.search(this.value).draw();
                            }
                        });
                    });
            },
        });

        //$('#datatable').DataTable();
        $('#datatables').DataTable();
        $('#datatable2').DataTable();
        $('#datatable3').DataTable();

        $('#datatablekey').DataTable({
            dom: 'Bfrtip'
            , buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });

        $('#datatable-responsive').DataTable({
            responsive: true
        });

        $('.form-select').addClass('form-control');
        $('.form-select').removeClass('form-select-sm');
        $('.form-select').removeClass('form-select');

        window.setTimeout(function() {
            $(".alert").fadeTo(3000, 0).slideUp(3000, function() {
                $(this).remove();
            });
        }, 5000);
    });

    function notapending(){
        $.ajax({
            type: "get",
            url: "/sale-pending",
            success: function (data) {

                var html  = `
                    <table class="table table-striped table-responsive">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>No. Faktur</th>
                        <th>Salesman</th>
                        <th>Nota</th>
                    </tr>
                    </thead>
                    <tbody>
                `;
                var count = 0;

                for (i in data){
                    var tgl = new Date(data[i].Sales_Date);

                    var d = tgl.getDate();
                    if(parseInt(d) < 10){
                        d = '0' + d;
                    }
                    var m = tgl.getMonth();
                    if(parseInt(m) < 10){
                        m = '0' + m;
                    }

                    tanggal =  d + '-' + m + '-' + tgl.getFullYear();
                    count++;
                    html += `
                    <tr>
                        <td>` + count                 + `</td>
                        <td>` + tanggal               + `</td>
                        <td>` + data[i].No_Nota_Sales + `</td>
                        <td>` + data[i].EmployeeName  + `</td>
                        <td>
                            <a href="/sale-invoice?id=` + data[i].Sales_ID + `"><i class="fa fa-newspaper-o"></i></a>
                        </td>
                    </tr>
                    `;
                }

                html += '</tbody></table>';

                $('#countnota').text(count);
                $('#listnotapending').html(html);
            }
        });
    }

    function numberFormat(i){
        return i.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    $('#btn_unlock').on('keyup', function () {
        if ($(this).val() == 'Natalia123'){
            $('.btn-edit').attr('disabled', false);
        } else {
            $('.btn-edit').attr('disabled', true);
        }
    });

</script>

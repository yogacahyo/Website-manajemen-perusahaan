<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- Primary Meta Tags -->
<title>@yield('title')</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<!-- Bootstrap 5 -->
{{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" /> --}}

<!-- Favicon -->
<link rel="apple-touch-icon" sizes="120x120" href="/assets/img/favicon/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/img/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/assets/img/favicon/favicon-16x16.png">
<link rel="manifest" href="/assets/img/favicon/site.webmanifest">
<link rel="mask-icon" href="/assets/img/favicon/safari-pinned-tab.svg" color="#ffffff">
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="theme-color" content="#ffffff">

<!-- Font Awesome -->
<link href="../../vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">

<!-- Sweet Alert -->
<link type="text/css" href="../../vendor/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<link type="text/css" href="../../vendor/notyf/notyf.min.css" rel="stylesheet">

<!-- Volt CSS -->
<link type="text/css" href="../../css/volt.css" rel="stylesheet">

<!-- DataTable -->
<link rel="stylesheet" type="text/css" href="../../vendor/DataTables/datatables.min.css" />

<!-- Select2 -->
<link href="../../vendor/select2/dist/css/select2.min.css" rel="stylesheet" />
<link href="../../vendor/select2/dist/css/select2-bootstrap-5-theme.css" rel="stylesheet" />
<link href="../../vendor/select2/dist/css/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<script src="/vendor/JQuery/JQuery.js"></script>
<script>
    function intToEnglish(number) {

        var NS = [{
                value: 1000000000000000000000
                , str: "sextillion"
            }
            , {
                value: 1000000000000000000
                , str: "quintillion"
            }
            , {
                value: 1000000000000000
                , str: "kuadriliun"
            }
            , {
                value: 1000000000000
                , str: "triliun"
            }
            , {
                value: 1000000000
                , str: "milyar"
            }
            , {
                value: 1000000
                , str: "juta"
            }
            , {
                value: 1000
                , str: "ribu"
            }
            , {
                value: 100
                , str: "ratus"
            }
            , {
                value: 90
                , str: "sembilan puluh"
            }
            , {
                value: 80
                , str: "delapan puuluh"
            }
            , {
                value: 70
                , str: "tujuh puluh"
            }
            , {
                value: 60
                , str: "enam puluh"
            }
            , {
                value: 50
                , str: "lima puluh"
            }
            , {
                value: 40
                , str: "empat puluh"
            }
            , {
                value: 30
                , str: "tiga puluh"
            }
            , {
                value: 20
                , str: "dua puluh"
            }
            , {
                value: 19
                , str: "sembilan belas"
            }
            , {
                value: 18
                , str: "delapan belas"
            }
            , {
                value: 17
                , str: "tujuh belas"
            }
            , {
                value: 16
                , str: "enam belas"
            }
            , {
                value: 15
                , str: "lima belas"
            }
            , {
                value: 14
                , str: "empat belas"
            }
            , {
                value: 13
                , str: "tiga belas"
            }
            , {
                value: 12
                , str: "dua belas"
            }
            , {
                value: 11
                , str: "sebelas"
            }
            , {
                value: 10
                , str: "sepuluh"
            }
            , {
                value: 9
                , str: "sembilan"
            }
            , {
                value: 8
                , str: "delapan"
            }
            , {
                value: 7
                , str: "tujuh"
            }
            , {
                value: 6
                , str: "enam"
            }
            , {
                value: 5
                , str: "lima"
            }
            , {
                value: 4
                , str: "empat"
            }
            , {
                value: 3
                , str: "tiga"
            }
            , {
                value: 2
                , str: "dua"
            }
            , {
                value: 1
                , str: "satu"
            }
        ];

        var result = '';
        for (var n of NS) {
            if (number >= n.value) {
                if (number <= 20) {
                    result += n.str;
                    number -= n.value;
                    if (number > 0) result += ' ';
                } else {
                    var t = Math.floor(number / n.value);
                    var d = number % n.value;
                    if (d > 0) {
                        return intToEnglish(t) + ' ' + n.str + ' ' + intToEnglish(d);
                    } else {
                        return intToEnglish(t) + ' ' + n.str;
                    }

                }
            }
        }

        return result;
    }

    /* $(document).ready(function () {
        $body = $('body');

        $( document ).ajaxStart(function() {
            $body.addClass("loading");
        });

        $( document ).ajaxStop(function() {
            $body.removeClass("loading");
        });
    }); */

    function loading(){
        $('body').addClass("loading");
    }

    function stoploading(){
        $('body').removeClass("loading");
    }

</script>

<style>
    tfoot {
        display: table-header-group;
    }

    .modalL {
        display: none;
        position: fixed;
        z-index: 1000;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        /* background: rgba( 255, 255, 255, .8 )
                    url('https://cdn.dribbble.com/users/4241225/screenshots/14521747/media/d9d6f50e1443ecbdef32497685c0b5eb.gif')
                    50% 50%
                    no-repeat; */
        background: rgba(255, 255, 255, .8) url('/assets/img/loader.gif') 50% 50% no-repeat;
    }

    /* When the body has the loading class, we turn
    the scrollbar off with overflow:hidden */
    body.loading {
        overflow: hidden;
    }

    /* Anytime the body has the loading class, our
    modal element will be visible */
    body.loading .modalL {
        display: block;
    }

    .divider {
        border-bottom: 2px solid black;
        margin: 4px;
    }

    .thinline {
        border-bottom: 2px solid black;
        margin: 2px;
    }

    .dashline {
        border-bottom: 2px dashed black;
        margin: 0px;
    }

    .divider2 {
        border-bottom: 1px solid lightgray;
        margin: 10px;
    }

    .zoom {
        transition: transform .2s;
    }

    .zoom:hover {
        transform: scale(10);
        /* (150% zoom - Note: if the zoom is too large, it will go outside of the viewport) */
    }

    .text-left {
        text-align: left;
    }

    .text-right {
        text-align: right;
    }

    ul.timeline {
        list-style-type: none;
    }

    .mt-70 {
        margin-top: 70px;
    }

    .mb-70 {
        margin-bottom: 70px;
    }

    .card {
        box-shadow: 0 0.46875rem 2.1875rem rgba(4, 9, 20, 0.03), 0 0.9375rem 1.40625rem rgba(4, 9, 20, 0.03), 0 0.25rem 0.53125rem rgba(4, 9, 20, 0.05), 0 0.125rem 0.1875rem rgba(4, 9, 20, 0.03);
        border-width: 0;
        transition: all .2s;
    }

    .card {
        position: relative;
    }

    ul.timeline:before {
        content: ' ';
        background: #d4d9df;
        display: inline-block;
        position: absolute;
        left: 29px;
        width: 2px;
        height: 100%;
        z-index: 400;
    }

    ul.timeline>li {
        margin: 20px 0;
        padding-left: 20px;
    }

    ul.timeline>li:before {
        content: ' ';
        background: white;
        display: inline-block;
        position: absolute;
        border-radius: 50%;
        border: 3px solid #22c0e8;
        left: 20px;
        width: 20px;
        height: 20px;
        z-index: 400;
    }

</style>

@if (!\Session::has('userid'))
    <script>
        window.location.href = '/';
    </script>
@endif
<!DOCTYPE html>
<html>

<head>
    @include('layout.head')
</head>

<body>
    @include('layout.sidebar')

    <main class="content" id="mainContent">
        @include('layout.navbar')

        @include('layout.alert')

        @yield('content')

        <div class="overlay"></div>

        @include('layout.footer')
    </main>

    <div class="modalL"></div>

    @include('layout.script')

</body>

</html>

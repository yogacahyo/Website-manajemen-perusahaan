@if (\Session::has('userid'))
    <script>
        window.location.href = '/dashboard';
    </script>
@endif
<!DOCTYPE html>
<html>

<head>
    @include('layout.head')
</head>

<body>
    <div class="container">
        <div class="card border-0 shadow mb-5 mt-5">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4"></div>
                    <div class="col-md-4 border shadow">
                        <center>
                            {{-- <img src="assets/img/logo.png" alt="Logo Perusahaan" class="img img-fluid mt-4"
                                style="max-height:100px"> --}}
                                <marquee direction="right"><h5 class="text-center mt-5">CV. Bigtool Sukses Sejahtera</h5></marquee>
                        </center>
                        <form action="/login" method="POST" class="mt-5">
                            @csrf
                            <!-- Form -->
                            <div class="form-group mb-4">
                                <label for="email">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text" id="basic-addon1">
                                        <i class="fa fa-user"></i>
                                    </span>
                                    <input type="text" name="username" class="form-control"
                                        value="{{ old('username') }}" autofocus required>
                                </div>
                            </div>
                            <!-- End of Form -->
                            <div class="form-group">
                                <!-- Form -->
                                <div class="form-group mb-4">
                                    <label for="password">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="basic-addon2">
                                            <i class="fa fa-lock"></i>
                                        </span>
                                        <input type="password" name="password" class="form-control"
                                            value="{{ old('password') }}" required>
                                    </div>
                                </div>
                                <!-- End of Form -->
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-gray-800 mb-3">Sign in</button>
                                @if (\Session::has('error'))
                                    <p class="text-danger text-center">{{ session('error') }}</p>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @include('layout.footer')
    </div>

    @include('layout.script')

</body>

</html>

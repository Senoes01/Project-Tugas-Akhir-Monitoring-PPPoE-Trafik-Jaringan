<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('template-dashboard') }}/assets/img/mikrotik.ico" type="image/x-icon"/>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="main-container">
        <div class="left-side">
            <img src="{{ asset('images/network1.png') }}" alt="Monitoring Image">
        </div>
        <div class="right-side">
            <form method="POST" action="{{ route('login.post') }}" class="login-form">
                @csrf
                <div class="text-center mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" width="100">
                    <h4 class="mt-4" style="font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif":>LOGIN</h4>
                    <p class="text-muted" style="font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif">Sistem Monitoring PPPoE dan Trafik Jaringan</p>
                </div>
                <div class="mb-3">
                    <label for="ip" class="form-label" style="font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif">IP Address</label>
                    <input type="text" name="ip" id="ip" class="form-control" style="font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif"  placeholder="Masukkan IP Address" required>
                </div>
                <div class="mb-3">
                    <label for="port" class="form-label" style="font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif">Port API</label>
                    <input type="text" name="port" id="port" class="form-control" style="font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif" placeholder="Masukkan Port API" required>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label" style="font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif">Username</label>
                    <input type="text" name="username" id="username" class="form-control" style="font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif" placeholder="Masukkan Username" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label"style="font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif">Password</label>
                    <input type="password" name="password" id="password" class="form-control" style="font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif" placeholder="Masukkan Password" required>
                </div>
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary">Masuk</button>
                </div>
                <div class="text-muted text-center" style="font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif">
                    <small>Seluruh Parameter diambil dari Mikrotik</small>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if ($errors->has('login'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal',
            text: '{{ $errors->first('login') }}',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
    </script>
    @endif
    <style>
    .swal-title-custom {
    font-family: 'Poppins', sans-serif; /* bisa ganti ke 'Roboto', 'Montserrat', dll */
    font-weight: 700;
    font-size: 1.8rem;
    color: #e74c3c; /* warna merah elegan */
    letter-spacing: 1px;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    </style>
</body>
</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kepegawaian - Login</title>
    <link rel="shortcut icon" href="./assets/compiled/png/kominfo.png" type="image/x-icon">
    <link rel="stylesheet" href="./assets/compiled/css/app.css">
    <link rel="stylesheet" href="./assets/compiled/css/app-dark.css">
    <link rel="stylesheet" href="./assets/compiled/css/auth.css">
    <link rel="stylesheet" href="./assets/extensions/toastify-js/src/toastify.css">
</head>

<body>
    
    <div id="auth">

        <div class="row h-100">
            <div class="col-lg-5 col-12">
                <div id="auth-left">
                    <div class="auth-logo">
                        <a href="index.html" class="fs-2 fw-bold">Sistem Penjagaan</a>
                    </div>
                    <h1 class="auth-title">Selamat Datang!</h1>
                    <p class="auth-subtitle mb-5">Silakan masuk untuk melanjutkan.</p>

                    <form action="{{ route('login.process') }}" method="POST">
                        @csrf
                        <div class="form-group position-relative mb-4">
                            <input type="text" class="form-control form-control-lg" placeholder="Username" name="username" id="username">
                        </div>
                        <div class="form-group position-relative">
                            <input type="password" class="form-control form-control-lg" placeholder="Password" name="password" id="password">
                        </div>
                        <div class="form-check form-check-lg d-flex align-items-end">
                            <input class="form-check-input me-2" type="checkbox" value="" id="flexCheckDefault">
                            <label class="form-check-label text-gray-600" for="flexCheckDefault">
                                Tetap Masuk
                            </label>
                        </div>
                        <button class="btn btn-primary btn-block btn-lg shadow-lg mt-5" type="submit">Log in</button>
                    </form>
                    
                </div>
            </div>
            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-right">
                    <div class="featured-image mb-3 d-flex justify-content-center align-items-center flex-column h-100">
                        <img src="./assets/compiled/png/illustration.png" class="img-fluid">
                        <h2 class="text-white fs-2 mt-3" >DISKOMINFO MALANG</h2>
                       <p class="text-white text-center">Bergabunglah dengan profesional di platform ini.</p>
                   </div> 
                </div>
            </div>
        </div>

    </div>


    <script src="assets/extensions/toastify-js/src/toastify.js"></script>
    <script src="assets/static/js/pages/toastify.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                Toastify({
                    text: "{{ session('success') }}",
                    duration: 3000,
                    close: true,
                    gravity: "top", 
                    position: "center", 
                    backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                }).showToast();
            @endif
    
            @if (session('error'))
                Toastify({
                    text: "{{ session('error') }}",
                    duration: 3000,
                    close: true,
                    gravity: "top", 
                    position: "center", 
                    backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
                }).showToast();
            @endif
        });
    </script>
</body>

</html>

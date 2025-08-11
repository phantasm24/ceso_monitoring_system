<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CESO Monitoring System</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="box">
        <div class="row h-100">
            <div class="col-md-6 d-flex align-items-center justify-content-center text-center left-side">
            <img src="{{ asset('images/ceso_logo3.png') }}" alt="CESO Logo" class="ceso-logo">
            </div>
            <div class="col-md-6 d-flex flex-column align-items-center justify-content-center text-center right-side">
                <img src="{{ asset('images/ceso_logo2.png') }}" alt="Logo" class="logo-img mb-4">
                
                <form action="{{ route('login') }}" method="POST" class="w-75">
                    @csrf  {{-- CSRF token to secure the form --}}
                    
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                    </div>
                    
                    <div class="mb-4 position-relative">
                        <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                        <button type="button" class="toggle-password" id="toggle-password" style="display: none;">
                            <i class="fa fa-eye-slash" id="eye-icon"></i>
                        </button>
                    </div>

                    <button type="submit" class="btn btn-darkgold w-100">Login</button>

                    {{-- Display Error Message if login fails --}}
                    @if(session('error'))
                        <div class="mt-3 text-danger">{{ session('error') }}</div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
</body>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const passwordInput = document.getElementById("password");
    const toggleButton = document.querySelector(".toggle-password");
    const eyeIcon = document.getElementById("eye-icon");

    passwordInput.addEventListener("input", function () {
        if (passwordInput.value.length > 0) {
            toggleButton.style.display = "block";
        } else {
            toggleButton.style.display = "none";
        }
    });

    toggleButton.addEventListener("click", function () {
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeIcon.classList.remove("fa-eye-slash");
            eyeIcon.classList.add("fa-eye");
        } else {
            passwordInput.type = "password";
            eyeIcon.classList.remove("fa-eye");
            eyeIcon.classList.add("fa-eye-slash");
        }
    });
});

window.onload = function () {
    if (performance.getEntriesByType("navigation")[0].type === "back_forward") {
        document.querySelector("form").reset();
    }
};
</script>
</html>

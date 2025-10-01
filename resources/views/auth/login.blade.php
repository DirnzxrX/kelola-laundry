<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - LaundryApp</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #6f42c1, #4b2c91);
    }
    .login-card {
      background: #fff;
      border-radius: 16px;
      padding: 2rem;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 10px 25px rgba(111, 66, 193, 0.2);
    }
    .login-card h2 {
      color: #6f42c1;
      font-weight: 700;
      margin-bottom: .5rem;
    }
    .form-label {
      font-weight: 500;
      margin-bottom: .25rem;
    }
    .form-control {
      border-radius: 10px;
      padding-left: 2.5rem;
    }
    .input-icon {
      position: absolute;
      top: 50%;
      left: 1rem;
      transform: translateY(-50%);
      color: #6c757d;
    }
    .btn-login {
      background: linear-gradient(135deg, #6f42c1, #4b2c91);
      border: none;
      border-radius: 10px;
      padding: .75rem;
      font-weight: 600;
      color: #fff;
      width: 100%;
      transition: .3s;
    }
    .btn-login:hover {
      box-shadow: 0 8px 20px rgba(111, 66, 193, 0.4);
      transform: translateY(-2px);
    }
    .footer-text {
      text-align: center;
      margin-top: 1rem;
      font-size: .9rem;
      color: #6c757d;
    }
    .footer-text a {
      color: #6f42c1;
      text-decoration: none;
      font-weight: 600;
    }
    .footer-text a:hover {
      color: #4b2c91;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="text-center mb-4">
      <i class="bi bi-basket2-fill" style="font-size:3rem; color:#6f42c1;"></i>
    </div>
    <h2 class="text-center">Login</h2>
    <p class="text-center text-muted mb-4">Masuk ke dashboard LaundryApp</p>

    <form method="POST" action="{{ url('/login') }}">
      @csrf
      <div class="mb-3 position-relative">
        <i class="bi bi-person input-icon"></i>
        <input type="text" name="username" class="form-control" placeholder="Username" value="{{ old('username') }}" required autofocus>
        @error('username')
          <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>
      <div class="mb-3 position-relative">
        <i class="bi bi-lock input-icon"></i>
        <input id="password" type="password" name="password" class="form-control" placeholder="Password" required>
        @error('password')
          <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>

      @if($errors->any())
        <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
      @endif

      <button type="submit" class="btn btn-login">
        <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
      </button>
    </form>

    <div class="footer-text">
      @if (Route::has('register'))
        Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
      @else
        &copy; {{ date('Y') }} LaundryApp
      @endif
    </div>
  </div>
</body>
</html>

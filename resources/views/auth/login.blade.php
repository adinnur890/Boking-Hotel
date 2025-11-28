<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Augusta Hotels</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      background: #0f0c29;
      overflow: hidden;
    }

    .login-wrapper {
      display: flex;
      width: 100%;
      height: 100vh;
    }

    /* LEFT SIDE */
    .left-side {
      flex: 1;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }

    #particles-js {
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
    }

    .left-content {
      position: relative;
      z-index: 10;
      text-align: center;
      padding: 40px;
      animation: fadeInScale 1s ease both;
    }

    @keyframes fadeInScale {
      from {
        opacity: 0;
        transform: scale(0.8);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    .logo-wrapper {
      position: relative;
      display: inline-block;
      margin-bottom: 30px;
    }

    .logo-wrapper::before {
      content: '';
      position: absolute;
      width: 150px;
      height: 150px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      filter: blur(30px);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.6; }
      50% { transform: translate(-50%, -50%) scale(1.2); opacity: 0.8; }
    }

    .logo-wrapper img {
      position: relative;
      width: 100px;
      height: auto;
      filter: brightness(0) invert(1);
      animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-15px); }
    }

    .left-content h1 {
      font-size: 48px;
      font-weight: 800;
      color: white;
      margin-bottom: 15px;
      text-shadow: 0 0 30px rgba(0, 0, 0, 0.3);
      letter-spacing: 2px;
      animation: slideInLeft 0.8s ease 0.3s both;
    }

    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .left-content p {
      color: rgba(255, 255, 255, 0.9);
      font-size: 20px;
      font-weight: 300;
      letter-spacing: 1px;
      animation: slideInLeft 0.8s ease 0.5s both;
    }

    /* RIGHT SIDE */
    .right-side {
      flex: 1;
      background: #1a1a2e;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px;
      position: relative;
    }

    .right-side::before {
      content: '';
      position: absolute;
      width: 100%;
      height: 100%;
      background: 
        radial-gradient(circle at 20% 50%, rgba(102, 126, 234, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 50%, rgba(118, 75, 162, 0.1) 0%, transparent 50%);
    }

    .login-container {
      position: relative;
      z-index: 10;
      width: 100%;
      max-width: 450px;
      animation: fadeInUp 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(20px);
      border-radius: 25px;
      padding: 45px 40px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .welcome-text {
      text-align: center;
      margin-bottom: 35px;
      animation: fadeIn 1s ease 0.3s both;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .welcome-text h2 {
      font-size: 28px;
      font-weight: 700;
      color: white;
      margin-bottom: 8px;
      background: linear-gradient(135deg, #fff, #667eea);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: glow 2s ease-in-out infinite;
    }

    @keyframes glow {
      0%, 100% { filter: drop-shadow(0 0 5px rgba(102, 126, 234, 0.5)); }
      50% { filter: drop-shadow(0 0 20px rgba(102, 126, 234, 0.8)); }
    }

    .welcome-text p {
      color: rgba(255, 255, 255, 0.6);
      font-size: 14px;
      animation: fadeIn 1s ease 0.5s both;
    }

    .form-group {
      margin-bottom: 25px;
      animation: slideInRight 0.6s ease both;
    }

    .form-group:nth-child(1) {
      animation-delay: 0.6s;
    }

    .form-group:nth-child(2) {
      animation-delay: 0.7s;
    }

    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(-30px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .form-label {
      display: block;
      font-weight: 600;
      font-size: 14px;
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 10px;
    }

    .form-label i {
      margin-right: 8px;
      color: #667eea;
    }

    .input-wrapper {
      position: relative;
    }

    .form-control {
      width: 100%;
      padding: 15px 18px;
      border: 2px solid rgba(255, 255, 255, 0.1);
      border-radius: 12px;
      font-size: 15px;
      transition: all 0.3s;
      background: rgba(255, 255, 255, 0.05);
      color: white;
    }

    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.4);
    }

    .form-control:focus {
      outline: none;
      border-color: #667eea;
      background: rgba(255, 255, 255, 0.08);
      box-shadow: 0 0 20px rgba(102, 126, 234, 0.3);
    }

    .password-toggle {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: rgba(255, 255, 255, 0.5);
      cursor: pointer;
      font-size: 18px;
      transition: all 0.3s;
    }

    .password-toggle:hover {
      color: #667eea;
    }

    .form-options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 28px;
      font-size: 14px;
      animation: fadeIn 0.6s ease 0.8s both;
    }

    .form-check {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .form-check-input {
      width: 18px;
      height: 18px;
      border: 2px solid rgba(255, 255, 255, 0.2);
      background: rgba(255, 255, 255, 0.05);
      cursor: pointer;
    }

    .form-check-input:checked {
      background-color: #667eea;
      border-color: #667eea;
    }

    .form-check-label {
      color: rgba(255, 255, 255, 0.7);
      cursor: pointer;
    }

    .forgot-link {
      color: #667eea;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s;
    }

    .forgot-link:hover {
      color: #8b9aff;
    }

    .btn-login {
      width: 100%;
      padding: 16px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      border-radius: 12px;
      color: white;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s;
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
      text-transform: uppercase;
      letter-spacing: 1px;
      animation: scaleIn 0.5s ease 0.9s both;
      position: relative;
      overflow: hidden;
    }

    @keyframes scaleIn {
      from {
        opacity: 0;
        transform: scale(0.9);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    .btn-login::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: left 0.5s;
    }

    .btn-login:hover::before {
      left: 100%;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
    }

    .btn-login:active {
      transform: translateY(0);
    }

    .divider {
      display: flex;
      align-items: center;
      margin: 28px 0;
      color: rgba(255, 255, 255, 0.4);
      font-size: 13px;
      animation: fadeIn 0.6s ease 1s both;
    }

    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: rgba(255, 255, 255, 0.1);
    }

    .divider span {
      padding: 0 15px;
      font-weight: 600;
    }

    .register-link {
      text-align: center;
      color: rgba(255, 255, 255, 0.6);
      font-size: 14px;
      animation: fadeIn 0.6s ease 1.1s both;
    }

    .register-link a {
      color: #667eea;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s;
    }

    .register-link a:hover {
      color: #8b9aff;
    }

    .alert {
      border-radius: 12px;
      padding: 14px 18px;
      margin-bottom: 25px;
      border: none;
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .alert-success {
      background: rgba(16, 185, 129, 0.15);
      color: #6ee7b7;
      border-left: 4px solid #10b981;
    }

    .alert-danger {
      background: rgba(239, 68, 68, 0.15);
      color: #fca5a5;
      border-left: 4px solid #ef4444;
    }

    .btn-close {
      margin-left: auto;
      filter: brightness(0) invert(1);
      opacity: 0.6;
    }

    @media (max-width: 992px) {
      .left-side {
        display: none;
      }
    }

    @media (max-width: 576px) {
      .right-side {
        padding: 20px;
      }

      .glass-card {
        padding: 35px 25px;
      }

      .form-options {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
      }
    }
  </style>
</head>
<body>
  <div class="login-wrapper">
    <!-- LEFT SIDE -->
    <div class="left-side">
      <div id="particles-js"></div>
      <div class="left-content">
        <div class="logo-wrapper">
          <img src="https://augustahotels-id.com/wp-content/uploads/2023/10/logo-augusta-100x54.png" alt="Augusta Hotels">
        </div>
        <h1>AUGUSTA HOTELS</h1>
        <p>Pengalaman Menginap Terbaik untuk Anda</p>
      </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="right-side">
      <div class="login-container">
        <div class="glass-card">
          <div class="welcome-text">
            <h2>Selamat Datang</h2>
            <p>Masuk untuk melanjutkan</p>
          </div>

          @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
          @endif

          @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
          @endif

          <form method="POST" action="{{ route('login.proses') }}">
            @csrf
            
            <div class="form-group">
              <label for="email" class="form-label">
                <i class="bi bi-envelope-fill"></i>Email
              </label>
              <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
              <label for="password" class="form-label">
                <i class="bi bi-lock-fill"></i>Password
              </label>
              <div class="input-wrapper">
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                <button type="button" class="password-toggle" id="togglePassword">
                  <i class="bi bi-eye-fill"></i>
                </button>
              </div>
            </div>

            <div class="form-options">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
              </div>
              <a href="#" class="forgot-link">Lupa password?</a>
            </div>

            <button type="submit" class="btn-login">
              <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
          </form>

          <div class="divider">
            <span>ATAU</span>
          </div>

          <div class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
  <script>
    particlesJS('particles-js', {
      particles: {
        number: { value: 60, density: { enable: true, value_area: 800 } },
        color: { value: '#ffffff' },
        shape: { type: 'circle' },
        opacity: { value: 0.4, random: true },
        size: { value: 3, random: true },
        line_linked: {
          enable: true,
          distance: 150,
          color: '#ffffff',
          opacity: 0.3,
          width: 1
        },
        move: {
          enable: true,
          speed: 2,
          direction: 'none',
          out_mode: 'out'
        }
      },
      interactivity: {
        detect_on: 'canvas',
        events: {
          onhover: { enable: true, mode: 'repulse' },
          onclick: { enable: true, mode: 'push' }
        }
      }
    });

    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function() {
      const type = passwordInput.type === 'password' ? 'text' : 'password';
      passwordInput.type = type;
      
      const icon = this.querySelector('i');
      icon.classList.toggle('bi-eye-fill');
      icon.classList.toggle('bi-eye-slash-fill');
    });

    document.querySelector('form').addEventListener('submit', function(e) {
      const btn = this.querySelector('.btn-login');
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
      btn.disabled = true;
    });
  </script>
</body>
</html>

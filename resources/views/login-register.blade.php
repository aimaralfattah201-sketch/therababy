<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login/Register - Thera Baby</title>
  <link rel="stylesheet" href="{{ asset('assets/css/output.css') }}" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"/>
  <style>
    /* Tambahkan CSS custom jika ada */
  </style>
</head>
<body>
  <div id="container" class="container">
    <!-- FORM SECTION -->
    <div class="row">
      <!-- SIGN UP -->
      <div class="col align-items-center flex-col sign-up">
        <div class="form-wrapper align-items-center">
          <div class="form sign-up">
           <form method="POST" action="{{ route('register') }}">
  @csrf
  <div class="input-group">
    <i class='bx bxs-user'></i>
    <input type="text" name="name" placeholder="Full name" required>
  </div>
  <div class="input-group">
    <i class='bx bx-mail-send'></i>
    <input type="email" name="email" placeholder="Email" required>
  </div>
  <div class="input-group">
    <i class='bx bxs-lock-alt'></i>
    <input type="password" name="password" placeholder="Password" required>
  </div>
  <div class="input-group">
    <i class='bx bxs-lock-alt'></i>
    <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
  </div>
  <p>
  <span>Already have an account?</span>
  <b onclick="toggle()" class="pointer">Sign in here</b>
</p>

  <button type="submit">Sign up</button>
</form>

          </div>
        </div>
      </div>

      <!-- SIGN IN -->
      <div class="col align-items-center flex-col sign-in">
        <div class="form-wrapper align-items-center">
          <div class="form sign-in">
            <form method="POST" action="{{ route('login') }}">
  @csrf
  <div class="input-group">
    <i class='bx bx-mail-send'></i>
    <input type="email" name="email" placeholder="Email" required>
  </div>
  <div class="input-group">
    <i class='bx bxs-lock-alt'></i>
    <input type="password" name="password" placeholder="Password" required>
  </div>
  <p>
  <span>Don't have an account?</span>
  <b onclick="toggle()" class="pointer">Sign up here</b>
</p>
  <button type="submit">Sign in</button>
</form>

          </div>
        </div>
      </div>
    </div>

    <!-- CONTENT SECTION -->
    <div class="row content-row">
      <!-- SIGN IN CONTENT -->
      <div class="col align-items-center flex-col">
        <div class="text sign-in">
          <h2>Welcome</h2>
        </div>
        <div class="img sign-in">
          <!-- Tambahkan gambar jika perlu -->
        </div>
      </div>
      <!-- SIGN UP CONTENT -->
      <div class="col align-items-center flex-col">
        <div class="img sign-up">
          <!-- Tambahkan gambar jika perlu -->
        </div>
        <div class="text sign-up">
          <h2>Register</h2>
        </div>
      </div>
    </div>
  </div>

  <!-- SCRIPT -->
  <script>
    let container = document.getElementById('container');
    function toggle() {
      container.classList.toggle('sign-in');
      container.classList.toggle('sign-up');
    }

    setTimeout(() => {
      container.classList.add('sign-in');
    }, 200);
  </script>
</body>
</html> 

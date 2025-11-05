<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login / Registration Form</title>
  <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
  <link rel="stylesheet" href="stylelogin.css">
</head>

<body>

  <!-- Main background video -->
  <video autoplay muted loop id="bg-video">
    <source src="imagelogin/image.mp4" type="video/mp4">
  </video>

  <div class="container" id="container">

    <div class="form-container register-container">
      <form action="includes/signup.inc.php" method="POST">
        <h1>Register as User.</h1>
        <input type="text" placeholder="Name" name="uid" id="uid">
        <input type="password" placeholder="Password" name="pwd" id="pwd">
        <input type="password" placeholder="Repeat Password" name="pwdrepeat" id="pwdrepeat">
        <button type="submit" name="submit">Register</button>
      </form>
    </div>

    <div class="form-container login-container">
      <form action="includes/login.inc.php" method="POST">
        <h1>Login now.</h1>
        <input type="text" placeholder="Name" name="uid" id="uid">
        <input type="password" placeholder="Password" name="pwd" id="pwd">
        <div class="content">
          <div class="pass-link">
            <a href="#">Forgot password?</a>
          </div>
        </div>
        <button type="submit" name="submit">Login</button>
      </form>
    </div>

    <div class="overlay-container">
      <!-- Overlay video -->
      <video autoplay muted loop id="overlay-video">
        <source src="imagelogin/image1.mp4" type="video/mp4">
      </video>

      <div class="overlay">
        <div class="overlay-panel overlay-left">
          <h1 class="title">Hello <br> there</h1>
          <p>If you have an account, login here.</p>
          <button class="ghost" id="login">Login
            <i class="lni lni-arrow-left login"></i>
          </button>
        </div>
        <div class="overlay-panel overlay-right">
          <h1 class="title">Welcome <br>back!</h1>
          <p>If you don't have an account yet, join us and start your management.</p>
          <button class="ghost" id="register">Register
            <i class="lni lni-arrow-right register"></i>
          </button>
        </div>
      </div>
    </div>
  </div>

  <h3><img src="./imagelogin/Logo1.png">EzStock</h3>

  <script src="scriptlogin.js"></script>
</body>

</html>
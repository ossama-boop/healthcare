<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login Page</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <header>
      <div class="logo">🍽️ OussAmal health care</div>
      <nav>
        <a href="page9.html">Home</a>
        <a href="page7.html">About</a>
        <a href="page4.html">Contact</a>
      </nav>
    </header>

    <main class="content">
      <section class="welcome">
        <h1>Welcome!<br><span>To Our New Website.</span></h1>
        <p>Your health, our mission. Balanced meals, better living.</p>
        <div class="socials">
          <a href="https://www.instagram.com/oussmal_health_care/" target="_blank" rel="noopener noreferrer">
            <i class="fab fa-instagram"></i>
          </a>
        </div>
      </section>

      <section class="login-box">
        <h2 id="form-title">Log In</h2>

        <form action="login.php" method="POST">
          <label>Name</label>
          <div class="input-box">
            <i class="fas fa-envelope"></i>
            <input type="name" name="name" placeholder="Enter your name" required />
          </div>
        
        <form action="login.php" method="POST">
          <label>Email</label>
          <div class="input-box">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Enter your email" required />
          </div>

          <label>Password</label>
          <div class="input-box">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Enter your password" required />
          </div>

          <label>Confirm Your Password</label>
          <div class="input-box">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Enter your password" required />
          </div>

          <button type="submit" id="submit-btn">Log In</button>
          <p class="signup">Don't have an account? <a href="#" id="toggle-link">Sign up</a></p>
        </form>
      </section>
    </main>
  </div>

  <script>
  document.addEventListener("DOMContentLoaded", () => {
    const formTitle = document.querySelector(".login-box h2");
    const submitButton = document.querySelector(".login-box button");
    const toggleText = document.querySelector(".signup");
    let isLoginMode = true;

    toggleText.addEventListener("click", (e) => {
      e.preventDefault();
      isLoginMode = !isLoginMode;

      if (isLoginMode) {
        formTitle.textContent = "Log In";
        submitButton.textContent = "Log In";
        toggleText.innerHTML = 'Don\'t have an account? <a href="#">Sign Up</a>';
      } else {
        formTitle.textContent = "Sign Up";
        submitButton.textContent = "Sign Up";
        toggleText.innerHTML = 'Already have an account? <a href="#">Log In</a>';
      }
    });
  });
  </script>
</body>
</html>
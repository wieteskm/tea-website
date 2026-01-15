<?php
session_start();
?>
<!DOCTYPE html>
<html lang="eng">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <!-- Twój CSS -->
  <link rel="stylesheet" href="css/style.css">
</head>

<body class="index_bg_image d-flex flex-column min-vh-100">
  <header>
    <h1>Tea 茶</h1>
  </header>

<nav class="navbar navbar-expand-lg sticky-top my-navbar">
    <div class="container">
      <a class="navbar-brand text-white" href="index.php">Home</a>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <a class="nav-link text-white" href="article_menu.php">Articles</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="shop.php">Shop</a>
        </li>
        <li class="nav-item">
            <?php if (isset($_SESSION['user'])): ?>
                <a class="nav-link text-white" href="profile.php">Profile</a>
            <?php else: ?>
                <a class="nav-link text-white" href="login.php">Login</a>
            <?php endif; ?> 
        </li>
        <li class="nav-item">
            <?php if (isset($_SESSION['user'])): ?>
                <a class="nav-link text-white" href="src/logout.php">Logout</a>
            <?php endif; ?> 
        </li>
      </ul>
    </div>
  </nav>

  <main class = "flex-fill">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
      <div class="card p-4 shadow login-window" style="width: 350px;">
          <h3 class="card-title text-center mb-3 login-text">Register</h3>
          <div id="formError" class="alert alert-danger d-none"></div>
          <form action="src/register_process.php" method="post" id="registerForm"> <!--Register process is handling the registration data -->
            <div class="mb-3">
              <label class="form-label login-text">Username</label>
              <input type="text" class="form-control login-input" name="username" id="username" minlength="5" maxlength="20" pattern="^[a-zA-Z0-9]+$" required> <!--Adding requirements to the data we send -->
            </div>

            <div class="mb-3">
              <label class="form-label login-text">Email</label>
              <input type="email" class="form-control login-input" name="email" id="email" maxlength="50" required>
            </div>

            <div class="mb-3">
              <label class="form-label login-text">Password</label>
              <input type="password" class="form-control login-input" id="password" name="password" minlength="8" maxlength="20" pattern="^[a-zA-Z0-9_\-!@#]+$" required>
            </div>

            <div class="mb-3">
              <label class="form-label login-text">Password again</label>
              <input type="password" class="form-control login-input" id="password_again" name="password_again" minlength="8" maxlength="20" pattern="^[a-zA-Z0-9_\-!@#]+$" required>
            </div>

            <div class="mb-3">
              <label class="form-label login-text">First name</label>
              <input type="text" class="form-control login-input" name="first_name" minlength="2" maxlength="30" required>
            </div>

            <div class="mb-3">
              <label class="form-label login-text">Last name</label>
              <input type="text" class="form-control login-input" name="last_name" minlength="2" maxlength="30" required>
            </div>

            <div class="mb-3">
              <label class="form-label login-text">Date of birth</label>
              <input type="date"
              class="form-control login-input"
              id="date_of_birth"
              name="date_of_birth"
              max="<?= date('Y-m-d') ?>"  
              min="1900-01-01"
              required>
            </div>
            <!-- Limitations of dates a user can choose -->

            <button type="submit" class="btn btn-primary w-100 login-btn">Register</button>
            <!-- Submit button for data-->
          </form>
      </div>
    </div>
  </main>

  <footer class="footer text-center py-3">
    © 2025 Tea Site | Contact: myMail@fmail.com<br>
    All images are from public domain
  </footer>
    
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script> // Script for handling data in the form and additional validation before sending it to the server
  document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("registerForm");
    const errorBox = document.getElementById("formError");

    const pass1 = document.getElementById("password");
    const pass2 = document.getElementById("password_again");
    const birthInput = document.getElementById("date_of_birth");
    const usernameInput = form.querySelector("[name='username']"); // from form, name has usernmane, first & last name and email 
    const emailInput = form.querySelector("[name='email']");

    function showError(msg) { // Error message is displayed in the <div> in the form
      errorBox.innerText = msg;
      errorBox.classList.remove("d-none");
    }

    function hideError() { // Blank error isn't displayed
      errorBox.innerText = "";
      errorBox.classList.add("d-none");
    }

    function validatePasswords() { // checking if passwords match
      if (pass2.value && pass1.value !== pass2.value) {
        showError("Passwords do not match.");
        return false;
      }
      hideError();
      return true;
    }

    function validateBirth() { // validating date of birth
      if (!birthInput.value) return false;
      const birth = new Date(birthInput.value);
      const today = new Date();
      if (birth > today) {
        showError("Date of birth cannot be in the future.");
        return false;
      }
      let age = today.getFullYear() - birth.getFullYear();
      const m = today.getMonth() - birth.getMonth();
      if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
      if (age < 18) {
        showError("You must be at least 18 years old.");
        return false;
      }
      hideError();
      return true;
    }

  async function checkField(field, value) { 
    if (!value) return true; // we do not check empty values

    try {
      const formData = new FormData(); // Form data are stored in the object
      formData.append(field, value);  

      const res = await fetch("src/check_user.php", { // Checking if username or email is already taken using fetch API. Async await is used not to block the page waiting for answer from the server
        method: "POST",
        body: formData
      });
      const data = await res.json();

      if (field === "username" && data.username) { // if username is taken(field == true && data.username == true)
        showError("Username is already taken.");
        return false;
      }
      if (field === "email" && data.email) { // if email is taken(field == true && data.email == true)
        showError("Email is already taken.");
        return false;
      }

      hideError();
      return true;

    } catch (err) {
      console.error(err);
      return false;
    }
  }

    pass1.addEventListener("input", validatePasswords);
    pass2.addEventListener("input", validatePasswords);// Passwords are validated on input
    birthInput.addEventListener("change", validateBirth); // Date of birth is validated on change
    usernameInput.addEventListener("blur", () => checkField("username", usernameInput.value));// When user leaves the username field, we check if the username is taken
    emailInput.addEventListener("blur", () => checkField("email", emailInput.value));// When user leaves the email field, we check if the email is taken

    form.addEventListener("submit", async function (e) {
      const passwordsOk = validatePasswords();
      const birthOk = validateBirth();
      const usernameOk = await checkField("username", usernameInput.value);
      const emailOk = await checkField("email", emailInput.value); // Gathering of validation outcomes

      if (!passwordsOk || !birthOk || !usernameOk || !emailOk) { // If sth is wrong we dont send data to the server
        e.preventDefault();
      }
    });

  });
  </script>
</body>
</html>

<?php

include(__DIR__ . '/../../Controller/UserController.php');
include(__DIR__ . '/../../Controller/VerifyController.php');

$formToShow = $_GET['form'] ?? 'login'; // Default to login if no parameter is set

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'];

  if ($action === 'login') {
    login();
  } elseif ($action === 'register') {
    register();
  }
}

function login()
{
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';

  $controller = new UserController();
  $users = $controller->getUsers(); // Fetch all users
  foreach ($users as $user) {
    if ($user['username'] === $username) {
      if (!password_verify($password, $user['password'])) {
        // Incorrect password
        echo '<script>
                alert("Incorrect password. Please try again.");
                window.location.href = "./login.php";
            </script>';
        exit();
      }

      // Check if the user is not verified
      if (!$user['verified']) {
        $email = urlencode($user['email']); // URL encode the phone number
        echo '<script>
                alert("Your account is not verified. Please verify your email.");
                window.location.href = "./verify.php?email=' . $email . '";
            </script>';
        exit();
      }

      // Check if the user is not active
      if (!$user['active']) {
        echo '<script>
                alert("Your account is deactivated. Please contact support to reactivate.");
                window.location.href = "./login.php";
            </script>';
        exit();
      }

      // Successful login
      session_start();
      $_SESSION['id'] = $user['id'];
      $_SESSION['role'] = $user['role'];
      echo '<script>
            alert("You are logged in successfully.");
            window.location.href = "./index.php";
        </script>';
      exit();
    }
  }

  // If no match for username
  echo '<script>
    alert("No account found with the provided username. Please check your credentials.");
    window.location.href = "./login.php";
</script>';
  exit();
}

function register()
{
  $username = $_POST['username'] ?? '';
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';
  $confirmPassword = $_POST['confirm-password'] ?? '';
  $phoneNumber = $_POST['phone'] ?? '';

  if ($password !== $confirmPassword) {
    echo '<script>alert("Passwords do not match."); window.history.back();</script>';
    return;
  }

  // Hash the password for security
  $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

  try {

    // Fetch all users to check for duplicates
    $userController = new UserController();
    $users = $userController->getUsers(); // Fetch all users

    // Check if username or email already exists
    foreach ($users as $existingUser) {
      if ($existingUser['username'] === $username) {
        echo '<script>
             alert("Username is already taken. Please choose a different one.");
                                     window.location.href = "login.php?form=signup";

           </script>';
        return;
      }

      if ($existingUser['email'] === $email) {
        echo '<script>
                alert("Email is already registered. Please use a different one.");
                                        window.location.href = "login.php?form=signup";

              </script>';
        return;
      }
    }


    // Create user
    $user = new User(NULL, $username, $email, $hashedPassword, 'user', $phoneNumber);
    $userController = new UserController();
    $userController->addUser($user);

    // Generate random verification code
    $verificationCode = random_int(100000, 999999); // A 6-digit random code

    // Store the verification code in the database
    $verifyController = new VerifyController();
    $verifyController->insertCode($email, $verificationCode);

    // API Endpoint
    $url = "https://api.brevo.com/v3/smtp/email";

    // API Key
    //$apiKey = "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";

    // Sender and email content details
    $senderEmail = "no-reply@heritage.com";
    $senderName = "Heritage Tunisie";
    $subject = "Your Verification Code";

    $htmlContent = "<html><head></head><body><p>Hi $username,</p>
<p>Thank you for registering. Your verification code is: <strong>$verificationCode</strong>.</p>
<p>Please use this code to complete your registration.</p>
<p>If you didn't sign up, please ignore this email.</p></body></html>";

    // Email data
    $data = [
      "sender" => [
        "name" => $senderName,
        "email" => $senderEmail
      ],
      "to" => [
        [
          "email" => $email,
          "name" => $username
        ]
      ],
      "subject" => $subject,
      "htmlContent" => $htmlContent
    ];

    // HTTP options
    $options = [
      "http" => [
        "header" => [
          "Content-Type: application/json",
          "accept: application/json",
          "api-key: $apiKey"
        ],
        "method" => "POST",
        "content" => json_encode($data)
      ]
    ];

    // Create a context
    $context = stream_context_create($options);

    // Send the HTTP request
    $response = file_get_contents($url, false, $context);

    if ($response === false) {
      $error = error_get_last();
      echo "<script>alert('Error: " . addslashes($error['message']) . "');</script>";
    } else {

      // Redirect to a verification page
      echo '<script>
      alert("Registration successful! A verification Email has been sent.");
      window.location.href="./verify.php?email=' . urlencode($email) . '";
    </script>';

    }

  } catch (Exception $e) {
    echo '<script>alert("Error: ' . addslashes($e->getMessage()) . '");</script>';
  }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Heritage Tunisie - Login & Registration</title>
  <style>
    :root {
      --background-color: #000000;
      --default-color: #fafafa;
      --heading-color: #ffffff;
      --accent-color: #27a776;
      --surface-color: #1a1a1a;
      --contrast-color: #ffffff;
    }

    /* General styles */
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: var(--background-color);
      color: var(--default-color);
      flex-direction: column;
    }

    /* Website title */
    .site-title {
      font-size: 2.5rem;
      color: var(--heading-color);
      margin-bottom: 1rem;
    }

    /* Container for forms */
    .form-container {
      background-color: var(--surface-color);
      padding: 2rem;
      border-radius: 10px;
      width: 300px;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Headings */
    h2 {
      color: var(--heading-color);
      margin-bottom: 1rem;
    }

    /* Input fields */
    .form-container input[type="text"],
    .form-container input[type="password"],
    .form-container input[type="email"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: none;
      border-radius: 5px;
      background-color: var(--background-color);
      color: var(--default-color);
    }

    /* Error message */
    .error {
      color: red;
      font-size: 0.8rem;
      margin-top: -10px;
      margin-bottom: 10px;
    }

    /* Button */
    .form-container button {
      width: 100%;
      padding: 10px;
      background-color: var(--accent-color);
      border: none;
      border-radius: 5px;
      color: var(--contrast-color);
      font-weight: bold;
      cursor: pointer;
      margin-top: 1rem;
    }

    .form-container button:hover {
      background-color: #239366;
      /* Darken on hover */
    }

    /* Link to toggle forms */
    .form-container .toggle-link {
      display: block;
      color: var(--contrast-color);
      margin-top: 1rem;
      text-decoration: none;
    }

    .form-container .toggle-link:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <!-- Website Title -->
  <div class="site-title">Heritage Tunisie</div>

  <!-- Login Form -->
  <div class="form-container" id="login-form"
    style="display: <?php echo $formToShow === 'login' ? 'block' : 'none'; ?>;">
    <h2>Login</h2>
    <form id="loginForm" method="POST" action="login.php">
      <input type="hidden" name="action" value="login">
      <input type="text" id="username" name="username" placeholder="Username" required>
      <input type="password" id="password" name="password" placeholder="Password" required>

      <button type="submit">Login</button>
    </form>
    <a href="#" class="toggle-link" onclick="toggleForms('signup')">Don't have an account? Register</a>
  </div>

  <!-- Registration Form -->
  <div class="form-container" id="register-form"
    style="display: <?php echo $formToShow === 'signup' ? 'block' : 'none'; ?>;">
    <h2>Register</h2>
    <form id="registerForm" method="POST" action="login.php">
      <!-- Username input -->
      <input type="hidden" name="action" value="register">
      <input type="text" name="username" placeholder="Username" required>
      <span class="error" id="username-error"></span>
      <!-- Email input -->
      <input type="text" name="email" id="email" placeholder="Email" required>
      <span class="error" id="email-error"></span>
      
      <input type="text" name="phone" id="phone" placeholder="Phone Number (e.g., +15017122661)" required>
      <span class="error" id="phone-error"></span>

      <!-- Password input -->
      <input type="password" name="password" id="password" placeholder="Password (min 8 characters)" required>
      <span class="error" id="password-error"></span>

      <!-- Confirm password input -->
      <input type="password" name="confirm-password" id="confirm-password" placeholder="Confirm Password" required>
      <span class="error" id="confirm-error"></span>

      <!-- Submit button -->
      <button type="submit" name="register">Register</button>
    </form>
    <a href="#" class="toggle-link" onclick="toggleForms('login')">Already have an account? Login</a>
  </div>
  <script src="login.js"></script>

  <script>
    function toggleForms(targetForm) {
      const loginForm = document.getElementById('login-form');
      const registerForm = document.getElementById('register-form');

      if (targetForm === 'signup') {
        // Show the signup form and hide the login form
        loginForm.style.display = 'none';
        registerForm.style.display = 'block';
        // Update the URL
        history.pushState(null, null, 'login.php?form=signup');
      } else {
        // Show the login form and hide the signup form
        loginForm.style.display = 'block';
        registerForm.style.display = 'none';
        // Update the URL
        history.pushState(null, null, 'login.php?form=login');
      }
    }

    // On page load, check URL for the 'form' parameter
    document.addEventListener('DOMContentLoaded', () => {
      const urlParams = new URLSearchParams(window.location.search);
      const form = urlParams.get('form');
      if (form === 'signup') {
        toggleForms('signup');
      } else {
        toggleForms('login');
      }
    });
  </script>

</body>

</html>
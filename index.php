<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header("Location: pages/students_add.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Student Management System</title>
  <style>
    /* Base Styles */
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      color: #1a1a1a;
      background-color: #ffffff;
      margin: 0;
      padding: 40px 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 80vh;
    }

    .login-card {
      border: 1px solid #e5e5e5;
      border-radius: 4px;
      padding: 50px 40px;
      width: 100%;
      max-width: 800px; 
      box-sizing: border-box;
      background-color: #ffffff;
    }

    .login-title {
      text-align: center;
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 8px;
      color: #1a1a1a;
      letter-spacing: -0.02em;
    }

    .login-subtitle {
      text-align: center;
      font-size: 1.1rem;
      color: #666666;
      margin-bottom: 40px;
    }

    /* Form Inputs */
    .form-group {
      margin-bottom: 24px;
    }

    label {
      display: block;
      font-size: 0.95rem;
      margin-bottom: 8px;
      color: #1a1a1a;
    }

    input[type="text"], 
    input[type="password"] {
      width: 100%;
      padding: 12px;
      font-size: 1rem;
      border: 1px solid #d1d1d1;
      border-radius: 4px;
      box-sizing: border-box;
      transition: all 0.2s ease;
      font-family: inherit;
    }

    input[type="text"]:focus, 
    input[type="password"]:focus {
      outline: none;
      border-color: #a0c4ff;
      box-shadow: 0 0 0 3px rgba(160, 196, 255, 0.4);
    }

    .btn-container {
      display: flex;
      justify-content: center;
      margin-top: 32px;
    }

    .btn-submit {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 20px;
      background-color: #ffffff;
      color: #1a1a1a;
      border: 1px solid #1a1a1a;
      border-radius: 4px;
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
      font-family: inherit;
      transition: background-color 0.2s;
    }

    .btn-submit:hover {
      background-color: #f9f9f9;
    }

    .btn-submit svg {
      width: 18px;
      height: 18px;
    }
  </style>
</head>
<body>

<div class="login-card">
  <div class="login-title">Welcome to Student Management System</div>
  <div class="login-subtitle">Enter your Credentials to Login!</div>

  <form method="post">
    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required>
    </div>
    
    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
    </div>
    
    <div class="btn-container">
      <button type="submit" class="btn-submit">
        Login
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
        </svg>
      </button>
    </div>
  </form>
</div>

</body>
</html>
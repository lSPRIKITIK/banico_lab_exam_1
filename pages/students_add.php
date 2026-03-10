<?php
include "../db.php";
 
$message = "";
 
if (isset($_POST['save'])) {
  $id_number = $_POST['id_number'];
  $name = $_POST['name'];
  $email = $_POST['email'];
  $course = $_POST['course'];
 
  if ($name == "" || $id_number == "") {
    $message = "ID Number and Name are required!";
  } else {
    $sql = "INSERT INTO students (id_number, name, email, course)
            VALUES ('$id_number', '$name', '$email', '$course')";
    mysqli_query($conn, $sql);
    header("Location: students_list.php");
    exit;
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Student</title>
  <style>
    /* Base Styles */
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; color: #1a1a1a; background-color: #ffffff; margin: 0; padding: 40px 20px; }
    .container { max-width: 600px; margin: 0 auto; }
    h1 { font-size: 2.5rem; font-weight: 800; margin-bottom: 24px; letter-spacing: -0.03em; }
    .error-message { color: #dc2626; font-size: 0.9rem; margin-bottom: 20px; font-weight: 500; }
    
    /* Form Styles */
    .form-group { margin-bottom: 20px; }
    label { display: block; font-size: 1rem; margin-bottom: 8px; color: #1a1a1a; }
    input[type="text"] { width: 100%; padding: 12px; font-size: 1rem; border: 1px solid #d1d1d1; border-radius: 6px; box-sizing: border-box; transition: all 0.2s ease; font-family: inherit; }
    input[type="text"]:focus { outline: none; border-color: #a0c4ff; box-shadow: 0 0 0 3px rgba(160, 196, 255, 0.4); }
    
    /* Button Styles */
    .button-group { display: flex; align-items: center; gap: 16px; margin-top: 32px; }
    .btn-submit { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; background-color: #ffffff; color: #1a1a1a; border: 1px solid #1a1a1a; border-radius: 6px; font-size: 1rem; font-weight: 500; cursor: pointer; font-family: inherit; transition: background-color 0.2s; }
    .btn-submit:hover { background-color: #f9f9f9; }
    .btn-submit svg { width: 18px; height: 18px; }
    .btn-cancel { color: #1a1a1a; text-decoration: none; font-size: 1rem; font-weight: 500; }
    .btn-cancel:hover { text-decoration: underline; }

    .btn-logout {
      position: fixed;
      bottom: 24px;
      left: 24px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: #666666;
      text-decoration: none;
      font-size: 0.95rem;
      font-weight: 500;
      transition: color 0.2s;
    }
    .btn-logout:hover {
      color: #dc2626; 
    }
    .btn-logout svg {
      width: 20px;
      height: 20px;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>Create Student Record</h1>
  
  <?php if ($message != ""): ?>
    <div class="error-message"><?php echo $message; ?></div>
  <?php endif; ?>
 
  <form method="post" autocomplete="on">
    <div class="form-group">
      <label for="id_number">ID Number</label>
      <input type="text" id="id_number" name="id_number" required>
    </div>
    
    <div class="form-group">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" required>
    </div>
    
    <div class="form-group">
      <label for="email">Email</label>
      <input type="text" id="email" name="email">
    </div>
    
    <div class="form-group">
      <label for="course">Course</label>
      <input type="text" id="course" name="course">
    </div>
    
    <div class="button-group">
      <button type="submit" name="save" class="btn-submit">
        Add Student 
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
        </svg>
      </button>
      <a href="students_list.php" class="btn-cancel">Cancel</a>
    </div>
  </form>
</div>

<a href="../index.php" class="btn-logout">
  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0110.5 3h6a2.25 2.25 0 012.25 2.25v13.5A2.25 2.25 0 0116.5 21h-6a2.25 2.25 0 01-2.25-2.25V15m-3 0l-3-3m0 0l3-3m-3 3H15" />
  </svg>
  Log out
</a>

</body>
</html>
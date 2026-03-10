<?php
include "../db.php";
 
$id = intval($_GET['id']);
 
$get = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
$student = mysqli_fetch_assoc($get);
 
$message = "";
 
if (isset($_POST['update'])) {
  $id_number = $_POST['id_number'];
  $name = $_POST['name'];
  $email = $_POST['email'];
  $course = $_POST['course'];
 
  if ($name == "" || $id_number == "") {
    $message = "ID Number and Name are required!";
  } else {
    $sql = "UPDATE students
            SET id_number='$id_number', name='$name', email='$email', course='$course'
            WHERE id=$id";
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
  <title>Edit Student Record</title>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; color: #1a1a1a; background-color: #ffffff; margin: 0; padding: 40px 20px; }
    .container { max-width: 600px; margin: 0 auto; }
    h1 { font-size: 2.5rem; font-weight: 800; margin-bottom: 24px; letter-spacing: -0.03em; }
    .error-message { color: #dc2626; font-size: 0.9rem; margin-bottom: 20px; font-weight: 500; }
    
    .form-group { margin-bottom: 20px; }
    label { display: block; font-size: 1rem; margin-bottom: 8px; color: #1a1a1a; }
    input[type="text"] { width: 100%; padding: 12px; font-size: 1rem; border: 1px solid #d1d1d1; border-radius: 6px; box-sizing: border-box; transition: all 0.2s ease; font-family: inherit; }
    input[type="text"]:focus { outline: none; border-color: #a0c4ff; box-shadow: 0 0 0 3px rgba(160, 196, 255, 0.4); }
    
    .btn-submit { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; background-color: #ffffff; color: #1a1a1a; border: 1px solid #1a1a1a; border-radius: 6px; font-size: 1rem; font-weight: 500; cursor: pointer; font-family: inherit; transition: background-color 0.2s; margin-top: 10px; }
    .btn-submit:hover { background-color: #f9f9f9; }
    .btn-submit svg { width: 18px; height: 18px; fill: currentColor; }
    .btn-cancel { color: #1a1a1a; text-decoration: none; font-size: 1rem; font-weight: 500; margin-left: 16px; }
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
    .btn-logout:hover { color: #dc2626; }
    .btn-logout svg { width: 20px; height: 20px; }
  </style>
</head>
<body>

<div class="container">
  <h1>Edit Student Record</h1>
  
  <?php if ($message != ""): ?>
    <div class="error-message"><?php echo $message; ?></div>
  <?php endif; ?>
 
  <form method="post">
    
    <div class="form-group">
      <label>ID Number*</label>
      <input type="text" name="id_number" value="<?php echo htmlspecialchars($student['id_number']); ?>" required>
    </div>

    <div class="form-group">
      <label>Name*</label>
      <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
    </div>
    
    <div class="form-group">
      <label>Email</label>
      <input type="text" name="email" value="<?php echo htmlspecialchars($student['email']); ?>">
    </div>
    
    <div class="form-group">
      <label>Course</label>
      <input type="text" name="course" value="<?php echo htmlspecialchars($student['course']); ?>">
    </div>
    
    <button type="submit" name="update" class="btn-submit">
      Save Student
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M19 21H5C3.89543 21 3 20.1046 3 19V5C3 3.89543 3.89543 3 5 3H16L21 8V19C21 20.1046 20.1046 21 19 21ZM17 21V14H7V21H17ZM14 3H5V8H14V3Z"/>
      </svg>
    </button>
    <a href="students_list.php" class="btn-cancel">Cancel</a>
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
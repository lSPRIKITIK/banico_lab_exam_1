<?php
include "../db.php";
$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Students</title>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; color: #1a1a1a; background-color: #ffffff; margin: 0; padding: 40px 20px; }
    .container { max-width: 700px; margin: 0 auto; }
    h1 { font-size: 2.5rem; font-weight: 800; margin-bottom: 24px; letter-spacing: -0.03em; }
    
    .btn-add { display: block; width: 100%; padding: 12px; text-align: center; text-decoration: none; color: #1a1a1a; background-color: #ffffff; border: 1px solid #1a1a1a; border-radius: 4px; font-size: 14px; font-weight: 500; transition: background-color 0.2s; margin-bottom: 24px; box-sizing: border-box; }
    .btn-add:hover { background-color: #f9f9f9; }
    
    .card-list { display: flex; flex-direction: column; gap: 16px; }
    .card { border: 1px solid #e5e5e5; border-radius: 4px; padding: 24px; display: flex; justify-content: space-between; align-items: flex-start; background-color: #ffffff; position: relative; }
    .card-content { display: flex; flex-direction: column; gap: 6px; }
    .card-title { font-size: 1.2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 8px; }
    .card-detail { font-size: 0.95rem; color: #666666; }
    
    .dropdown { position: relative; display: inline-block; }
    .dropdown-toggle { background: none; border: 1px solid transparent; border-radius: 6px; cursor: pointer; padding: 4px 8px; font-size: 1.2rem; font-weight: bold; color: #1a1a1a; display: flex; align-items: center; gap: 4px; transition: all 0.2s; }
    .dropdown-toggle svg { width: 12px; height: 12px; fill: currentColor; pointer-events: none; }
    .dropdown-toggle:hover, .dropdown-toggle:focus { outline: none; border-color: #a0c4ff; background-color: #f4f8fc; }
    .dropdown-toggle.active { border-color: #a0c4ff; box-shadow: 0 0 0 3px rgba(160, 196, 255, 0.4); }
    
    .dropdown-menu { display: none; position: absolute; right: 0; top: 100%; margin-top: 4px; background-color: #ffffff; min-width: 140px; border: 1px solid #e5e5e5; border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); z-index: 10; overflow: hidden; }
    .dropdown-menu.show { display: block; }
    .dropdown-item { display: flex; align-items: center; gap: 10px; color: #1a1a1a; padding: 12px 16px; text-decoration: none; font-size: 0.95rem; transition: background-color 0.2s; }
    .dropdown-item:hover { background-color: #f9f9f9; }
    .dropdown-item svg { width: 18px; height: 18px; stroke: #1a1a1a; }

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
  <h1>Student Records</h1>
  
  <a href="students_add.php" class="btn-add">Add Student +</a>

  <div class="card-list">
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
      <div class="card">
        <div class="card-content">
          <div class="card-title"><?php echo htmlspecialchars($row['name']); ?></div>
          <div class="card-detail"><?php echo htmlspecialchars($row['email']); ?></div>
          <div class="card-detail"><?php echo htmlspecialchars($row['id_number']); ?></div>
          <div class="card-detail"><?php echo htmlspecialchars($row['course']); ?></div>
        </div>
        
        <div class="dropdown">
          <button class="dropdown-toggle" onclick="toggleDropdown(event)">
            •••
            <svg viewBox="0 0 10 6" xmlns="http://www.w3.org/2000/svg"><path d="M0 0L5 6L10 0H0Z"/></svg>
          </button>
          
          <div class="dropdown-menu">
            <a href="students_edit.php?id=<?php echo $row['id']; ?>" class="dropdown-item">
              <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.89 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.89l12.683-12.683z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 7.125L16.862 4.487" />
              </svg>
              Edit
            </a>
            <a href="delete_students.php?id=<?php echo $row['id']; ?>" class="dropdown-item" onclick="return confirm('Are you sure you want to delete this student?');">
              <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
              </svg>
              Delete
            </a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<a href="../index.php" class="btn-logout">
  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0110.5 3h6a2.25 2.25 0 012.25 2.25v13.5A2.25 2.25 0 0116.5 21h-6a2.25 2.25 0 01-2.25-2.25V15m-3 0l-3-3m0 0l3-3m-3 3H15" />
  </svg>
  Log out
</a>

<script>
  function toggleDropdown(event) {
    event.stopPropagation();
    let btn = event.target;
    let menu = btn.nextElementSibling;
    closeAllDropdowns();
    if (!menu.classList.contains('show')) {
      menu.classList.add('show');
      btn.classList.add('active');
    }
  }

  function closeAllDropdowns() {
    let menus = document.querySelectorAll('.dropdown-menu');
    let buttons = document.querySelectorAll('.dropdown-toggle');
    menus.forEach(menu => menu.classList.remove('show'));
    buttons.forEach(btn => btn.classList.remove('active'));
  }

  window.onclick = function(event) {
    if (!event.target.matches('.dropdown-toggle')) {
      closeAllDropdowns();
    }
  }
</script>
</body>
</html>
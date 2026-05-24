<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>

  <div class="admin-container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2>Dashboard</h2>
      <ul>
        <li><a href="admin.php">Home</a></li>
        <li><a href="view.php">View Questions</a></li>
        <li><a href="update.php">Update Questions</a></li>
        <li><a href="delete.php">Delete Questions</a></li>
      </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <h1>Admin Panel</h1>
      <div class="card-container">
        <div class="admin-card">
          <a href="view.php">
            <img src="view.webp" alt="View Questions">
            <h3>View Questions</h3>
          </a>
        </div>
        <div class="admin-card">
          <a href="add.php">
            <img src="add.jpg" alt="Add Questions">
            <h3>Add Questions</h3>
          </a>
        </div>
        <div class="admin-card">
          <a href="update.php">
            <img src="update.webp" alt="Update Questions">
            <h3>Update Questions</h3>
          </a>
        </div>
        <div class="admin-card">
          <a href="delete.php">
            <img src="delete.jpg" alt="Delete Questions">
            <h3>Delete Questions</h3>
          </a>
        </div>
      </div>
    </main>
  </div>

</body>
</html>

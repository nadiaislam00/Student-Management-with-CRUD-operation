<?php
require_once 'db.php';


$sql = "SELECT * FROM students ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Student CRUD</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <h1>Student Management</h1>
<br>
<br>
<br>
    <section class="card form-card">
      <h2>Add New Student</h2>
      <form action="create.php" method="post" class="grid">
        <label>Name
          <input type="text" name="name" required maxlength="150">
        </label> <br> <br>
        <label>Email
          <input type="email" name="email" required maxlength="150">
        </label> <br> <br>
        <label>Department
          <input type="text" name="department" maxlength="100">
        </label> <br> <br>
        <div class="actions">
          <button type="submit">Create</button>
        </div>
      </form>
    </section>

    <section class="card table-card">
      <h2>Students</h2>
      <?php if ($result && $result->num_rows): ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo (int)$row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['department']); ?></td>
        
            <td class="nowrap">
              <a class="btn small" href="edit.php?id=<?php echo $row['id']; ?>">Update</a>
              <a class="btn small danger" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this student?');">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
      <?php else: ?>
        <p>No students found yet.</p>
      <?php endif; ?>
    </section>

  </main>
</body>
</html>

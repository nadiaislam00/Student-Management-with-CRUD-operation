<?php
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $department = trim($_POST['department'] ?? null);

    if ($name === '' || $email === '') {
        header("Location: edit.php?id={$id}");
        exit;
    }

    $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, department = ? WHERE id = ?");
    $stmt->bind_param('sssi', $name, $email, $department, $id);
    $stmt->execute();
    $stmt->close();

    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("SELECT id, name, email, department FROM students WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$student = $res->fetch_assoc();
$stmt->close();

if (!$student) {
    header('Location: index.php');
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Student</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <h1>Update Student</h1>

    <section class="card form-card">
      <form action="edit.php?id=<?php echo $student['id']; ?>" method="post" class="grid">
        <label>Name
          <input type="text" name="name" required maxlength="150" value="<?php echo htmlspecialchars($student['name']); ?>">
        </label> <br> <br>
        <label>Email
          <input type="email" name="email" required maxlength="150" value="<?php echo htmlspecialchars($student['email']); ?>">
        </label> <br> <br>
        <label>Department
          <input type="text" name="department" maxlength="100" value="<?php echo htmlspecialchars($student['department']); ?>">
        </label> <br> <br>
        <div class="actions">
          <button type="submit">Save</button>
          <a class="btn" href="index.php">Cancel</a>
        </div>
      </form>
    </section>
  </main>
</body>
</html>


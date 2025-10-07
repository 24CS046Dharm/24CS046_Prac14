<?php
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied. Admins only.");
}

$result = $conn->query("SELECT id, username, email, role, status FROM users");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
</head>
<body>
  <h2>Welcome Admin, <?php echo $_SESSION['username']; ?>!</h2>
  <a href="logout.php">Logout</a>
  <hr>

  <h3>User Management</h3>
  <table border="1" cellpadding="10">
    <tr>
      <th>ID</th>
      <th>Username</th>
      <th>Email</th>
      <th>Role</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['username']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= $row['role'] ?></td>
        <td><?= $row['status'] ?></td>
        <td>
          <a href="update.php?id=<?= $row['id'] ?>">Update</a> | 
          <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete user?');">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
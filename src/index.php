<?php
require 'db.php';
require 'crud.php';

$users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Add User</h2>
<form method="POST">
    <input name="name" placeholder="Name" required>
    <input name="email" type="email" placeholder="Email" required>
    <button type="submit">Add</button>
</form>

<h2>User List</h2>
<ul>
    <?php foreach ($users as $user): ?>
        <li>
            <?= htmlspecialchars($user['name']) ?> (<?= $user['email'] ?>)
            <a href="?delete=<?= $user['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a>
        </li>
    <?php endforeach; ?>
</ul>
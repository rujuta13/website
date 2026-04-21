<?php
// admin.php — simple CMS for managing projects
// Change this to a strong password of your choice
define('ADMIN_PASSWORD', 'changeme123');

session_start();
require 'db.php';

$error = '';

// --- AUTH ---
if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

if (isset($_POST['password'])) {
    if ($_POST['password'] === ADMIN_PASSWORD) {
        $_SESSION['admin'] = true;
    } else {
        $error = 'Wrong password.';
    }
}

if (empty($_SESSION['admin'])) {
    // Show login form
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8" />
      <title>Admin Login</title>
      <link rel="stylesheet" href="style.css" />
    </head>
    <body>
      <header><h1>Admin</h1></header>
      <?php if ($error): ?>
        <p style="color:#c00;"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>
      <form method="post" style="margin-top:1.5rem;">
        <input type="password" name="password" placeholder="Password" autofocus
               style="padding:6px 10px; font-size:1rem; border:1px solid #ddd; margin-right:8px;" />
        <button type="submit">Log in</button>
      </form>
    </body>
    </html>
    <?php
    exit;
}

// --- ACTIONS (logged in) ---

// Delete
if (isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare('DELETE FROM projects WHERE id = ?');
    $stmt->execute([(int) $_POST['delete_id']]);
    header('Location: admin.php');
    exit;
}

// Add or update
if (isset($_POST['save'])) {
    $title  = trim($_POST['title']);
    $stack  = trim($_POST['stack']);
    $desc   = trim($_POST['description']);
    $order  = (int) $_POST['sort_order'];
    $id     = (int) $_POST['id'];

    if ($id) {
        $stmt = $pdo->prepare('UPDATE projects SET title=?, stack=?, description=?, sort_order=? WHERE id=?');
        $stmt->execute([$title, $stack, $desc, $order, $id]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO projects (title, stack, description, sort_order) VALUES (?,?,?,?)');
        $stmt->execute([$title, $stack, $desc, $order]);
    }
    header('Location: admin.php');
    exit;
}

// Load project for editing
$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $editing = $stmt->fetch();
}

// Fetch all projects
$projects = $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, id ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin — Projects</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; font-size: 0.9rem; }
    th, td { text-align: left; padding: 8px 6px; border-bottom: 1px solid #eee; }
    th { color: #aaa; font-weight: normal; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.08em; }
    input[type=text], textarea {
      width: 100%; padding: 6px 8px; font-size: 0.95rem;
      border: 1px solid #ddd; font-family: Georgia, serif;
      margin-bottom: 0.75rem;
    }
    textarea { min-height: 80px; resize: vertical; }
    button { font-size: 0.9rem; padding: 5px 14px; cursor: pointer; }
    .actions { display: flex; gap: 0.75rem; }
    .form-row { display: grid; grid-template-columns: 1fr 80px; gap: 1rem; }
  </style>
</head>
<body>

  <header style="display:flex; justify-content:space-between; align-items:baseline;">
    <h1>Admin — Projects</h1>
    <form method="post" style="margin:0;">
      <button name="logout" value="1">Log out</button>
    </form>
  </header>

  <nav style="margin-bottom:2rem;">
    <a href="index.php">← View site</a>
  </nav>

  <!-- Project list -->
  <h2>All projects</h2>
  <?php if ($projects): ?>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Title</th>
        <th>Stack</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($projects as $p): ?>
      <tr>
        <td><?= (int) $p['sort_order'] ?></td>
        <td><?= htmlspecialchars($p['title']) ?></td>
        <td style="color:#999; font-size:0.8rem;"><?= htmlspecialchars($p['stack']) ?></td>
        <td>
          <div class="actions">
            <a href="admin.php?edit=<?= $p['id'] ?>">Edit</a>
            <form method="post" onsubmit="return confirm('Delete this project?');" style="margin:0;">
              <input type="hidden" name="delete_id" value="<?= $p['id'] ?>" />
              <button type="submit">Delete</button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <p>No projects yet.</p>
  <?php endif; ?>

  <hr />

  <!-- Add / Edit form -->
  <h2><?= $editing ? 'Edit project' : 'Add project' ?></h2>
  <form method="post">
    <input type="hidden" name="id" value="<?= $editing ? (int)$editing['id'] : 0 ?>" />

    <label>Title</label>
    <input type="text" name="title" required
           value="<?= $editing ? htmlspecialchars($editing['title']) : '' ?>" />

    <label>Stack <span style="color:#aaa; font-size:0.8rem;">(e.g. PHP · MySQL · jQuery)</span></label>
    <input type="text" name="stack"
           value="<?= $editing ? htmlspecialchars($editing['stack']) : '' ?>" />

    <label>Description</label>
    <textarea name="description"><?= $editing ? htmlspecialchars($editing['description']) : '' ?></textarea>

    <div class="form-row">
      <div></div>
      <div>
        <label>Sort order</label>
        <input type="text" name="sort_order"
               value="<?= $editing ? (int)$editing['sort_order'] : 0 ?>" />
      </div>
    </div>

    <div class="actions">
      <button type="submit" name="save" value="1"><?= $editing ? 'Save changes' : 'Add project' ?></button>
      <?php if ($editing): ?>
        <a href="admin.php">Cancel</a>
      <?php endif; ?>
    </div>
  </form>

</body>
</html>

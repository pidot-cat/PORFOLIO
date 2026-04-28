<?php
/**
 * 1. HANDLE FORM SUBMISSION (CREATE — INSERT):
 *    When the "Add New Post" form is submitted (POST request), we:
 *    a) Validate that all required fields are filled.
 *    b) Handle the image file upload — move it to the /uploads/ folder.
 *    c) Sanitize text inputs with mysqli_real_escape_string() to prevent
 *       SQL injection attacks.
 *    d) Run an INSERT INTO query to save the record in the database.
 *    e) Redirect back to admin.php to prevent form re-submission on refresh.
 *
 * 2. DISPLAY ALL POSTS (READ — SELECT):
 *    After handling any POST data, we SELECT * FROM posts and display
 *    every row in an HTML table with Edit and Delete action buttons.
 */

require_once 'db_config.php';

$message      = '';
$message_type = ''; // 'success' or 'error'

// ════════════════════════════════════════════════════════════════════════════
//  HANDLE FORM SUBMISSION — CREATE (INSERT)
// ════════════════════════════════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_post'])) {

    // ── 1. Retrieve & Sanitize Inputs ────────────────────────────────────
    // mysqli_real_escape_string escapes special chars (quotes, backslashes)
    // so they can't break out of the SQL string and inject malicious code.
    $title       = mysqli_real_escape_string($conn, trim($_POST['title']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $date        = mysqli_real_escape_string($conn, trim($_POST['date']));

    // ── 2. Basic Validation ──────────────────────────────────────────────
    if (empty($title) || empty($description) || empty($date)) {
        $message      = '⚠ Please fill in all required fields (Title, Description, Date).';
        $message_type = 'error';
    } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $message      = '⚠ Please select a valid image file.';
        $message_type = 'error';
    } else {
        // ── 3. Handle Image Upload ───────────────────────────────────────
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type     = mime_content_type($_FILES['image']['tmp_name']);

        // ── File size check (max 5MB = 5,242,880 bytes) ─────────────────
        // $_FILES['image']['size'] gives the file size in bytes.
        // We reject files larger than 5MB to protect server storage.
        $max_size = 5 * 1024 * 1024; // 5MB in bytes

        if (!in_array($file_type, $allowed_types)) {
            $message      = '⚠ Invalid file type. Only JPG, PNG, GIF, WEBP allowed.';
            $message_type = 'error';
        } elseif ($_FILES['image']['size'] > $max_size) {
            $message      = '⚠ File too large. Maximum allowed size is 5MB.';
            $message_type = 'error';
        } else {
            // Generate a unique filename to avoid overwriting existing images.
            // uniqid() produces a timestamp-based ID; pathinfo() grabs the extension.
            $ext        = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $filename   = uniqid('proj_', true) . '.' . $ext;
            $upload_dir = __DIR__ . '/uploads/';
            $upload_path = $upload_dir . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // ── 4. INSERT into Database ──────────────────────────────
                $sql = "INSERT INTO posts (title, description, image_path, date)
                        VALUES ('$title', '$description', '$filename', '$date')";

                if (mysqli_query($conn, $sql)) {
                    // Redirect (PRG pattern) to prevent duplicate submission on F5
                    header('Location: admin.php?status=created');
                    exit();
                } else {
                    $message      = '✗ Database error: ' . mysqli_error($conn);
                    $message_type = 'error';
                }
            } else {
                $message      = '✗ Failed to move uploaded file. Check folder permissions.';
                $message_type = 'error';
            }
        }
    }
}

// ── Handle redirect status messages ─────────────────────────────────────────
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'created')  { $message = '✔ Post added successfully!';   $message_type = 'success'; }
    if ($_GET['status'] === 'updated')  { $message = '✔ Post updated successfully!'; $message_type = 'success'; }
    if ($_GET['status'] === 'deleted')  { $message = '✔ Post deleted successfully!'; $message_type = 'success'; }
}

// ════════════════════════════════════════════════════════════════════════════
//  READ — Fetch all posts for the table
// ════════════════════════════════════════════════════════════════════════════
$posts_result = mysqli_query($conn, "SELECT * FROM posts ORDER BY date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Portfolio CMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ── Base (reuses portfolio CSS variables concept) ─────── */
        :root {
            --bg-primary:   #0a0a1a;
            --bg-secondary: #12121f;
            --bg-card:      #1a1a2e;
            --bg-hover:     #252538;
            --accent:       #7c3aed;
            --accent-light: #a78bfa;
            --text:         #ffffff;
            --text-muted:   #b4b4b8;
            --border:       rgba(255,255,255,0.1);
            --success:      #10b981;
            --danger:       #ef4444;
            --warning:      #f59e0b;
            --radius:       10px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins',sans-serif; background:var(--bg-primary); color:var(--text); min-height:100vh; }

        /* ── Top Bar ─────────────────────────────────────────── */
        .topbar {
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(124,58,237,0.4);
        }
        .topbar h1 { font-size:1.4rem; letter-spacing:2px; font-weight:800; }
        .topbar a  { color:#fff; font-size:0.9rem; font-weight:600; text-decoration:none; background:rgba(255,255,255,0.15); padding:0.5rem 1rem; border-radius:50px; transition:all .2s; }
        .topbar a:hover { background:rgba(255,255,255,0.25); }

        /* ── Layout ──────────────────────────────────────────── */
        .admin-container { max-width:1200px; margin:2rem auto; padding:0 1.5rem; }

        /* ── Alert Messages ──────────────────────────────────── */
        .alert { padding:1rem 1.5rem; border-radius:var(--radius); margin-bottom:1.5rem; font-weight:600; font-size:0.95rem; }
        .alert-success { background:rgba(16,185,129,0.15); border:1px solid var(--success); color:var(--success); }
        .alert-error   { background:rgba(239,68,68,0.15);  border:1px solid var(--danger);  color:var(--danger);  }

        /* ── Card ────────────────────────────────────────────── */
        .card { background:var(--bg-card); border-radius:var(--radius); border:1px solid var(--border); overflow:hidden; margin-bottom:2rem; }
        .card-header { padding:1.2rem 1.5rem; border-bottom:1px solid var(--border); display:flex; align-items:center; gap:.75rem; }
        .card-header h2 { font-size:1.1rem; font-weight:700; }
        .card-header i  { color:var(--accent-light); }
        .card-body { padding:1.5rem; }

        /* ── Form ────────────────────────────────────────────── */
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
        .form-group { display:flex; flex-direction:column; gap:.5rem; }
        .form-group.full { grid-column:1 / -1; }
        label { font-size:.85rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:.5px; }
        input[type="text"], input[type="date"], textarea, input[type="file"] {
            width:100%; padding:.85rem 1rem;
            background:var(--bg-secondary); border:2px solid var(--border);
            border-radius:8px; color:var(--text); font-family:inherit; font-size:.95rem;
            outline:none; transition:all .2s;
        }
        input:focus, textarea:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(124,58,237,.15); }
        textarea { resize:vertical; min-height:90px; }
        input[type="file"] { cursor:pointer; }
        .btn-submit {
            background:linear-gradient(135deg, var(--accent), var(--accent-light));
            color:#fff; padding:.9rem 2rem; border:none; border-radius:8px;
            font-weight:700; font-size:.95rem; text-transform:uppercase;
            letter-spacing:1px; cursor:pointer; width:100%; margin-top:.5rem;
            box-shadow:0 4px 15px rgba(124,58,237,.3); transition:all .2s;
        }
        .btn-submit:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(124,58,237,.5); }

        /* ── Posts Table ──────────────────────────────────────── */
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; font-size:.9rem; }
        th { background:var(--bg-secondary); padding:.9rem 1rem; text-align:left; font-size:.75rem; text-transform:uppercase; letter-spacing:1px; color:var(--text-muted); font-weight:700; }
        td { padding:.9rem 1rem; border-bottom:1px solid var(--border); vertical-align:middle; }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:var(--bg-hover); }
        .thumb { width:70px; height:50px; object-fit:cover; border-radius:6px; border:2px solid var(--border); }
        .no-thumb { width:70px; height:50px; background:var(--bg-hover); border-radius:6px; display:flex; align-items:center; justify-content:center; color:var(--text-muted); font-size:.7rem; }

        /* ── Action Buttons ───────────────────────────────────── */
        .actions { display:flex; gap:.5rem; }
        .btn { padding:.45rem .9rem; border-radius:6px; font-size:.8rem; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:.35rem; border:none; cursor:pointer; transition:all .2s; }
        .btn-edit   { background:rgba(124,58,237,.2); color:var(--accent-light); }
        .btn-edit:hover   { background:var(--accent); color:#fff; }
        .btn-delete { background:rgba(239,68,68,.15); color:var(--danger); }
        .btn-delete:hover { background:var(--danger); color:#fff; }

        /* ── Empty State ──────────────────────────────────────── */
        .empty-state { text-align:center; padding:3rem; color:var(--text-muted); }
        .empty-state i { font-size:2.5rem; color:var(--accent); margin-bottom:1rem; display:block; }

        /* ── Truncate long text ───────────────────────────────── */
        .truncate { max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }

        @media (max-width:640px) {
            .form-grid { grid-template-columns:1fr; }
            .form-group.full { grid-column:1; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <h1><i class="fas fa-shield-alt"></i> &nbsp;ADMIN PANEL</h1>
    <a href="index.php"><i class="fas fa-eye"></i> View Portfolio</a>
</div>

<div class="admin-container">

    <!-- Alert Message -->
    <?php if (!empty($message)): ?>
        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- ── CREATE: Add New Post Form ──────────────────────────────────── -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-plus-circle"></i>
            <h2>Add New Project / Post</h2>
        </div>
        <div class="card-body">
            <!--
                enctype="multipart/form-data" is REQUIRED for file uploads.
                Without it, $_FILES will be empty and the image won't upload.
            -->
            <form method="POST" action="admin.php" enctype="multipart/form-data">
                <div class="form-grid">

                    <div class="form-group">
                        <label for="title"><i class="fas fa-heading"></i> Project Title *</label>
                        <input type="text" id="title" name="title" placeholder="e.g. UCU Logo Design" required>
                    </div>

                    <div class="form-group">
                        <label for="date"><i class="fas fa-calendar"></i> Date *</label>
                        <input type="date" id="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="form-group full">
                        <label for="description"><i class="fas fa-align-left"></i> Description *</label>
                        <textarea id="description" name="description" placeholder="Briefly describe this project..." required></textarea>
                    </div>

                    <div class="form-group full">
                        <label for="image"><i class="fas fa-image"></i> Project Image * (JPG, PNG, GIF, WEBP)</label>
                        <input type="file" id="image" name="image" accept="image/*" required>
                    </div>

                    <div class="form-group full">
                        <!-- Hidden field identifies which form was submitted -->
                        <input type="hidden" name="add_post" value="1">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-plus"></i> Add Project to Gallery
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- ── READ: All Posts Table ──────────────────────────────────────── -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-table"></i>
            <h2>All Projects
                <span style="color:var(--accent-light);font-weight:400;margin-left:.5rem;">
                    (<?php echo mysqli_num_rows($posts_result); ?> records)
                </span>
            </h2>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <?php if (mysqli_num_rows($posts_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($post = mysqli_fetch_assoc($posts_result)): ?>
                        <tr>
                            <td><?php echo $post['id']; ?></td>
                            <td>
                                <?php if (!empty($post['image_path']) && file_exists('uploads/' . $post['image_path'])): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($post['image_path']); ?>"
                                         class="thumb"
                                         alt="<?php echo htmlspecialchars($post['title']); ?>">
                                <?php else: ?>
                                    <div class="no-thumb"><i class="fas fa-image"></i></div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars($post['title']); ?></strong></td>
                            <td class="truncate"><?php echo htmlspecialchars($post['description']); ?></td>
                            <td><?php echo date('M j, Y', strtotime($post['date'])); ?></td>
                            <td>
                                <div class="actions">
                                    <!-- EDIT: passes id to edit.php -->
                                    <a href="edit.php?id=<?php echo $post['id']; ?>" class="btn btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <!-- DELETE: passes id to delete.php; JS confirm prevents accidents -->
                                    <a href="delete.php?id=<?php echo $post['id']; ?>"
                                       class="btn btn-delete"
                                       onclick="return confirm('Delete this post and its image? This cannot be undone.');">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <p>No projects added yet. Use the form above to add your first post!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div><!-- /.admin-container -->
</body>
</html>
<?php mysqli_close($conn); ?>

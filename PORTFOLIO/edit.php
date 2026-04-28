<?php
/**
 * STAGE 1 — GET request (page load):
 *   We receive the post's `id` from the URL (?id=5).
 *   We SELECT that single record from the database and pre-fill
 *   the form fields so the user can see existing values.
 *
 * STAGE 2 — POST request (form submission):
 *   We sanitize the updated inputs with mysqli_real_escape_string().
 *   If a new image was uploaded, we:
 *     a) Delete the OLD image file from /uploads/.
 *     b) Move the NEW image to /uploads/.
 *     c) Update image_path in the UPDATE query.
 *   If no new image, we keep the existing image_path.
 *   Finally we run UPDATE ... WHERE id = $id and redirect back to admin.
 */

require_once 'db_config.php';

// ── Validate the ID from the URL ─────────────────────────────────────────
// intval() ensures the id is always an integer — prevents SQL injection
// even without mysqli_real_escape_string on numeric values.
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: admin.php');
    exit();
}

$message      = '';
$message_type = '';

// ════════════════════════════════════════════════════════════════════════════
//  STAGE 2 — Handle Form Submission (POST → UPDATE)
// ════════════════════════════════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_post'])) {

    $title       = mysqli_real_escape_string($conn, trim($_POST['title']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $date        = mysqli_real_escape_string($conn, trim($_POST['date']));
    $old_image   = mysqli_real_escape_string($conn, trim($_POST['old_image']));

    if (empty($title) || empty($description) || empty($date)) {
        $message      = '⚠ Title, Description, and Date are required.';
        $message_type = 'error';
    } else {
        // ── Determine final image_path ──────────────────────────────────
        $image_path = $old_image; // Default: keep current image

        // Check if user uploaded a NEW image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type     = mime_content_type($_FILES['image']['tmp_name']);

            // ── File size check (max 5MB = 5,242,880 bytes) ──────────────
            // Rejects uploads larger than 5MB to protect server storage.
            $max_size = 5 * 1024 * 1024; // 5MB in bytes

            if (!in_array($file_type, $allowed_types)) {
                $message      = '⚠ Invalid file type. Only JPG, PNG, GIF, WEBP allowed.';
                $message_type = 'error';
            } elseif ($_FILES['image']['size'] > $max_size) {
                $message      = '⚠ File too large. Maximum allowed size is 5MB.';
                $message_type = 'error';
            } else {
                $ext      = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $filename = uniqid('proj_', true) . '.' . $ext;
                $dest     = __DIR__ . '/uploads/' . $filename;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                    // Delete OLD image file — basename() prevents path traversal
                    $safe_old    = basename($old_image);
                    $old_path    = __DIR__ . '/uploads/' . $safe_old;
                    if (!empty($safe_old) && file_exists($old_path)) {
                        unlink($old_path);
                    }
                    $image_path = $filename; // Use new filename in query
                } else {
                    $message      = '✗ Failed to upload new image.';
                    $message_type = 'error';
                }
            }
        }

        if (empty($message_type) || $message_type !== 'error') {
            // ── Run UPDATE query ──────────────────────────────────────────
            $sql = "UPDATE posts
                    SET title='$title', description='$description',
                        image_path='$image_path', date='$date'
                    WHERE id=$id";

            if (mysqli_query($conn, $sql)) {
                header('Location: admin.php?status=updated');
                exit();
            } else {
                $message      = '✗ Database error: ' . mysqli_error($conn);
                $message_type = 'error';
            }
        }
    }
}

// ════════════════════════════════════════════════════════════════════════════
//  STAGE 1 — Fetch existing record to pre-fill the form
// ════════════════════════════════════════════════════════════════════════════
$sql    = "SELECT * FROM posts WHERE id=$id LIMIT 1";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    // Post not found → redirect back
    header('Location: admin.php');
    exit();
}

$post = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post | Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-primary:#0a0a1a; --bg-secondary:#12121f; --bg-card:#1a1a2e;
            --accent:#7c3aed; --accent-light:#a78bfa; --text:#fff;
            --text-muted:#b4b4b8; --border:rgba(255,255,255,.1);
            --danger:#ef4444; --radius:10px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins',sans-serif; background:var(--bg-primary); color:var(--text); min-height:100vh; }

        .topbar { background:linear-gradient(135deg,var(--accent),var(--accent-light)); padding:1rem 2rem; display:flex; justify-content:space-between; align-items:center; box-shadow:0 4px 20px rgba(124,58,237,.4); }
        .topbar h1 { font-size:1.4rem; letter-spacing:2px; font-weight:800; }
        .topbar a  { color:#fff; font-size:.9rem; font-weight:600; text-decoration:none; background:rgba(255,255,255,.15); padding:.5rem 1rem; border-radius:50px; transition:all .2s; }
        .topbar a:hover { background:rgba(255,255,255,.25); }

        .edit-container { max-width:720px; margin:2.5rem auto; padding:0 1.5rem; }

        .alert { padding:1rem 1.5rem; border-radius:var(--radius); margin-bottom:1.5rem; font-weight:600; }
        .alert-error { background:rgba(239,68,68,.15); border:1px solid var(--danger); color:var(--danger); }

        .card { background:var(--bg-card); border-radius:var(--radius); border:1px solid var(--border); overflow:hidden; }
        .card-header { padding:1.2rem 1.5rem; border-bottom:1px solid var(--border); display:flex; align-items:center; gap:.75rem; }
        .card-header h2 { font-size:1.1rem; font-weight:700; }
        .card-header i  { color:var(--accent-light); }
        .card-body { padding:1.5rem; }

        .form-group { display:flex; flex-direction:column; gap:.5rem; margin-bottom:1.2rem; }
        label { font-size:.82rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:.5px; }
        input[type="text"], input[type="date"], textarea, input[type="file"] {
            width:100%; padding:.85rem 1rem;
            background:var(--bg-secondary); border:2px solid var(--border);
            border-radius:8px; color:var(--text); font-family:inherit; font-size:.95rem;
            outline:none; transition:all .2s;
        }
        input:focus, textarea:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(124,58,237,.15); }
        textarea { resize:vertical; min-height:100px; }

        /* Current image preview */
        .current-img-box { display:flex; align-items:center; gap:1rem; padding:1rem; background:var(--bg-secondary); border-radius:8px; border:1px solid var(--border); margin-bottom:.5rem; }
        .current-img-box img { width:80px; height:60px; object-fit:cover; border-radius:6px; border:2px solid var(--accent); }
        .current-img-box span { font-size:.85rem; color:var(--text-muted); }

        .btn-row { display:flex; gap:1rem; margin-top:.5rem; }
        .btn-update {
            flex:1; background:linear-gradient(135deg,var(--accent),var(--accent-light));
            color:#fff; padding:.9rem 2rem; border:none; border-radius:8px;
            font-weight:700; font-size:.95rem; text-transform:uppercase; letter-spacing:1px;
            cursor:pointer; box-shadow:0 4px 15px rgba(124,58,237,.3); transition:all .2s;
        }
        .btn-update:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(124,58,237,.5); }
        .btn-cancel { flex:0; padding:.9rem 1.5rem; background:rgba(255,255,255,.07); color:var(--text-muted); border:1px solid var(--border); border-radius:8px; font-weight:600; text-decoration:none; display:flex; align-items:center; gap:.4rem; transition:all .2s; white-space:nowrap; font-size:.9rem; }
        .btn-cancel:hover { background:rgba(255,255,255,.12); color:var(--text); }
    </style>
</head>
<body>

<div class="topbar">
    <h1><i class="fas fa-edit"></i> &nbsp;EDIT POST</h1>
    <a href="admin.php"><i class="fas fa-arrow-left"></i> Back to Admin</a>
</div>

<div class="edit-container">

    <?php if (!empty($message)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-pencil-alt"></i>
            <h2>Editing: <?php echo htmlspecialchars($post['title']); ?></h2>
        </div>
        <div class="card-body">
            <form method="POST" action="edit.php?id=<?php echo $id; ?>" enctype="multipart/form-data">

                <div class="form-group">
                    <label for="title">Project Title *</label>
                    <!--
                        htmlspecialchars() prevents XSS when echoing database values
                        back into HTML attributes. Always use it on output!
                    -->
                    <input type="text" id="title" name="title"
                           value="<?php echo htmlspecialchars($post['title']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="date">Date *</label>
                    <input type="date" id="date" name="date"
                           value="<?php echo htmlspecialchars($post['date']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" required><?php echo htmlspecialchars($post['description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Current Image</label>
                    <div class="current-img-box">
                        <?php if (!empty($post['image_path']) && file_exists('uploads/' . $post['image_path'])): ?>
                            <img src="uploads/<?php echo htmlspecialchars($post['image_path']); ?>"
                                 alt="Current image">
                        <?php endif; ?>
                        <span><?php echo htmlspecialchars($post['image_path']); ?></span>
                    </div>
                    <label for="image">Replace Image (optional — leave blank to keep current)</label>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>

                <!-- Hidden fields carry data the user doesn't edit -->
                <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($post['image_path']); ?>">
                <input type="hidden" name="update_post" value="1">

                <div class="btn-row">
                    <a href="admin.php" class="btn-cancel"><i class="fas fa-times"></i> Cancel</a>
                    <button type="submit" class="btn-update">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
</body>
</html>
<?php mysqli_close($conn); ?>

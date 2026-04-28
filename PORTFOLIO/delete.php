<?php
/**
 * STEPS:
 * 1. Receive the post ID from the URL (?id=5).
 * 2. Validate the ID using intval() to ensure it's a safe integer.
 * 3. SELECT the post first to get its image_path before deleting.
 * 4. Run DELETE FROM posts WHERE id = $id.
 * 5. If the delete succeeded, use PHP's unlink() function to remove
 *    the image file from the /uploads/ folder on the server.
 *    This is important — without it, orphaned files would pile up.
 * 6. Redirect back to admin.php with a status message.
 *
 * SECURITY NOTE: We check that id > 0, use intval(), and only
 * delete the image AFTER the database record is confirmed deleted.
 */

require_once 'db_config.php';

// ── Validate ID ──────────────────────────────────────────────────────────
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: admin.php');
    exit();
}

// ── Step 1: Fetch the post (to get image_path before deleting) ───────────
$sql    = "SELECT image_path FROM posts WHERE id=$id LIMIT 1";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    // Post doesn't exist → redirect safely
    header('Location: admin.php?status=notfound');
    exit();
}

$post       = mysqli_fetch_assoc($result);
$image_path = $post['image_path'];

// ── Step 2: Delete the database record ───────────────────────────────────
$delete_sql = "DELETE FROM posts WHERE id=$id";

if (mysqli_query($conn, $delete_sql)) {
    // ── Step 3: Delete the image file from server ─────────────────────
    // basename() strips any directory components from the stored filename,
    // preventing a path traversal attack (e.g. if image_path were '../../config.php').
    // Only delete if the file actually exists — avoids PHP warnings.
    $safe_filename = basename($image_path);
    $file_path     = __DIR__ . '/uploads/' . $safe_filename;
    if (!empty($safe_filename) && file_exists($file_path)) {
        unlink($file_path); // unlink() is PHP's function to delete a file
    }

    header('Location: admin.php?status=deleted');
    exit();
} else {
    // Database error — redirect with generic error
    header('Location: admin.php?status=error');
    exit();
}

mysqli_close($conn);
?>

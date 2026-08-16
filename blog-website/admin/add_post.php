<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';

$message = "";
$error = "";

/* Generate CSRF token */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* Check CSRF token */
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = "Invalid request.";
    } else {

        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $category = filter_input(
            INPUT_POST,
            'category',
            FILTER_VALIDATE_INT
        );

        /* Validate text fields */
        if ($title === '') {
            $error = "Post title is required.";
        } elseif ($content === '') {
            $error = "Post content is required.";
        } elseif ($category === false || $category === null) {
            $error = "Please select a valid category.";
        }

        /* Check that category actually exists */
        if ($error === "") {

            $stmt = $conn->prepare(
                "SELECT id FROM categories WHERE id = ?"
            );

            $stmt->bind_param("i", $category);
            $stmt->execute();

            $categoryResult = $stmt->get_result();

            if ($categoryResult->num_rows === 0) {
                $error = "Selected category does not exist.";
            }

            $stmt->close();
        }

        /* Handle image upload */
        $imageName = null;

        if ($error === "" && isset($_FILES['image'])) {

            if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {

                /* Maximum 5 MB */
                $maxSize = 5 * 1024 * 1024;

                if ($_FILES['image']['size'] > $maxSize) {
                    $error = "Image must be smaller than 5 MB.";
                } else {

                    /* Detect actual MIME type */
                    $finfo = new finfo(FILEINFO_MIME_TYPE);

                    $mimeType = $finfo->file(
                        $_FILES['image']['tmp_name']
                    );

                    $allowedTypes = [
                        'image/jpeg' => 'jpg',
                        'image/png'  => 'png',
                        'image/webp' => 'webp'
                    ];

                    if (!isset($allowedTypes[$mimeType])) {

                        $error = "Only JPG, PNG and WebP images are allowed.";

                    } else {

                        /* Generate random filename */
                        $imageName =
                            bin2hex(random_bytes(16)) .
                            '.' .
                            $allowedTypes[$mimeType];

                        $uploadDirectory =
                            __DIR__ . '/../uploads/';

                        $uploadPath =
                            $uploadDirectory . $imageName;

                        if (
                            !move_uploaded_file(
                                $_FILES['image']['tmp_name'],
                                $uploadPath
                            )
                        ) {
                            $error = "Failed to upload image.";
                            $imageName = null;
                        }
                    }
                }

            } elseif ($_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

                $error = "There was a problem uploading the image.";
            }
        }

        /* Insert post */
        if ($error === "") {

            $stmt = $conn->prepare(
                "INSERT INTO posts
                (title, content, image, category_id)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssi",
                $title,
                $content,
                $imageName,
                $category
            );

            if ($stmt->execute()) {

                $message = "Post published successfully.";

            } else {

                /* Delete uploaded image if database insertion fails */
                if ($imageName !== null) {

                    $uploadedFile =
                        __DIR__ . '/../uploads/' . $imageName;

                    if (file_exists($uploadedFile)) {
                        unlink($uploadedFile);
                    }
                }

                $error = "Error publishing post.";
            }

            $stmt->close();
        }
    }
}

/* Get categories */
$result = $conn->query(
    "SELECT id, name FROM categories ORDER BY name ASC"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Add Post - Admin</title>

</head>

<body>

<h1>Add New Post</h1>

<?php if ($message !== ""): ?>

    <p style="color: green;">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </p>

<?php endif; ?>

<?php if ($error !== ""): ?>

    <p style="color: red;">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </p>

<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars(
            $_SESSION['csrf_token'],
            ENT_QUOTES,
            'UTF-8'
        ) ?>">

    <label for="title">Post Title</label>

    <br>

    <input
        type="text"
        id="title"
        name="title"
        placeholder="Post Title"
        required>

    <br><br>

    <label for="content">Content</label>

    <br>

    <textarea
        id="content"
        name="content"
        rows="10"
        cols="60"
        required></textarea>

    <br><br>

    <label for="category">Category</label>

    <br>

    <select
        id="category"
        name="category"
        required>

        <option value="">Select Category</option>

        <?php while ($row = $result->fetch_assoc()): ?>

            <option value="<?= (int)$row['id'] ?>">
                <?= htmlspecialchars(
                    $row['name'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </option>

        <?php endwhile; ?>

    </select>

    <br><br>

    <label for="image">Post Image</label>

    <br>

    <input
        type="file"
        id="image"
        name="image"
        accept="image/jpeg,image/png,image/webp">

    <br>

    <small>
        JPG, PNG or WebP. Maximum 5 MB.
    </small>

    <br><br>

    <button type="submit">
        Publish Post
    </button>

</form>

<br>

<a href="dashboard.php">
    Back to Dashboard
</a>

</body>

</html>

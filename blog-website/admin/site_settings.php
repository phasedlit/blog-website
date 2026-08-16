<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';

$message = "";
$error = "";

/*
 * Create CSRF token
 */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(
        random_bytes(32)
    );
}


/*
 * Get current homepage background
 */
$stmt = $conn->prepare(
    "SELECT setting_value
     FROM site_setting
     WHERE setting_key = 'homepage_background'
     LIMIT 1"
);

$stmt->execute();

$result = $stmt->get_result();

$currentBackground = "";

if ($row = $result->fetch_assoc()) {
    $currentBackground = $row['setting_value'];
}

$stmt->close();


/*
 * Handle upload
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /*
     * CSRF protection
     */
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token']
        )
    ) {
        $error = "Invalid request.";
    }

    /*
     * Check image
     */
    elseif (
        !isset($_FILES['background']) ||
        $_FILES['background']['error'] !== UPLOAD_ERR_OK
    ) {
        $error = "Please select an image.";
    }

    else {

        $file = $_FILES['background'];

        /*
         * Maximum 5 MB
         */
        if ($file['size'] > 5 * 1024 * 1024) {

            $error = "Image must be smaller than 5 MB.";

        } else {

            /*
             * Detect actual MIME type
             */
            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file(
                $file['tmp_name']
            );

            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowed[$mime])) {

                $error =
                    "Only JPG, PNG and WebP images are allowed.";

            } else {

                /*
                 * Generate random filename
                 */
                $filename =
                    'home-bg-' .
                    bin2hex(random_bytes(16)) .
                    '.' .
                    $allowed[$mime];

                $uploadDirectory =
                    __DIR__ . '/../uploads/';

                $uploadPath =
                    $uploadDirectory . $filename;


                /*
                 * Move uploaded file
                 */
                if (
                    move_uploaded_file(
                        $file['tmp_name'],
                        $uploadPath
                    )
                ) {

                    /*
                     * Save filename in database
                     */
                    $stmt = $conn->prepare(
                        "INSERT INTO site_setting
                        (setting_key, setting_value)
                        VALUES
                        ('homepage_background', ?)
                        ON DUPLICATE KEY UPDATE
                        setting_value = VALUES(setting_value)"
                    );

                    $stmt->bind_param(
                        "s",
                        $filename
                    );

                    if ($stmt->execute()) {

                        /*
                         * Delete old background
                         */
                        if (
                            $currentBackground !== "" &&
                            $currentBackground !== $filename
                        ) {

                            $oldFile =
                                __DIR__ .
                                '/../uploads/' .
                                $currentBackground;

                            if (file_exists($oldFile)) {
                                unlink($oldFile);
                            }
                        }

                        $currentBackground = $filename;

                        $message =
                            "Homepage background updated.";

                    } else {

                        /*
                         * Database failed.
                         * Delete newly uploaded image.
                         */
                        unlink($uploadPath);

                        $error =
                            "Could not save background setting.";
                    }

                    $stmt->close();

                } else {

                    $error =
                        "Failed to upload image.";
                }
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

<title>Site Settings</title>

<style>

body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    margin: 0;
}

.container {
    max-width: 800px;
    margin: 50px auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
}

.success {
    color: green;
}

.error {
    color: red;
}

.preview {
    width: 100%;
    max-height: 350px;
    object-fit: cover;
    border-radius: 10px;
    margin-top: 20px;
}

button {
    padding: 10px 20px;
    cursor: pointer;
}

</style>

</head>

<body>

<div class="container">

<h1>Site Settings</h1>

<?php if ($message !== ""): ?>

<p class="success">
    <?= htmlspecialchars(
        $message,
        ENT_QUOTES,
        'UTF-8'
    ) ?>
</p>

<?php endif; ?>


<?php if ($error !== ""): ?>

<p class="error">
    <?= htmlspecialchars(
        $error,
        ENT_QUOTES,
        'UTF-8'
    ) ?>
</p>

<?php endif; ?>


<h2>Homepage Background</h2>


<?php if ($currentBackground !== ""): ?>

<img
    class="preview"
    src="../uploads/<?= htmlspecialchars(
        $currentBackground,
        ENT_QUOTES,
        'UTF-8'
    ) ?>"
    alt="Homepage background">

<?php endif; ?>


<form
    method="POST"
    enctype="multipart/form-data">

<input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars(
        $_SESSION['csrf_token'],
        ENT_QUOTES,
        'UTF-8'
    ) ?>">


<br><br>

<label>
    Choose new homepage background:
</label>

<br><br>

<input
    type="file"
    name="background"
    accept="image/jpeg,image/png,image/webp"
    required>

<br><br>

<small>
    JPG, PNG or WebP. Maximum 5 MB.
</small>

<br><br>

<button type="submit">
    Update Background
</button>

</form>


<br><br>

<a href="dashboard.php">
    ← Back to Dashboard
</a>

</div>

</body>

</html>

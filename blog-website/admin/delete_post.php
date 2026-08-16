<?php

session_start();


// ==================================================
// AUTHENTICATION
// ==================================================

if (!isset($_SESSION['admin'])) {

    header("Location: ../login.php");
    exit();

}


include '../config/db.php';


// ==================================================
// CSRF TOKEN CHECK
// ==================================================

if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    empty($_POST['csrf_token']) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token']
    )
) {

    http_response_code(403);

    exit("Invalid request.");

}


// ==================================================
// VALIDATE POST ID
// ==================================================

$id = filter_input(
    INPUT_POST,
    'id',
    FILTER_VALIDATE_INT
);


if (
    $id === false ||
    $id === null ||
    $id <= 0
) {

    http_response_code(400);

    exit("Invalid post ID.");

}


// ==================================================
// CHECK THAT POST EXISTS
// ==================================================

$checkStmt = $conn->prepare("
    SELECT id
    FROM posts
    WHERE id = ?
    LIMIT 1
");

$checkStmt->bind_param(
    "i",
    $id
);

$checkStmt->execute();

$checkResult = $checkStmt->get_result();


if ($checkResult->num_rows !== 1) {

    http_response_code(404);

    exit("Post not found.");

}


// ==================================================
// DELETE POST
// ==================================================

$deleteStmt = $conn->prepare("
    DELETE FROM posts
    WHERE id = ?
");

$deleteStmt->bind_param(
    "i",
    $id
);


if (!$deleteStmt->execute()) {

    http_response_code(500);

    exit("Unable to delete the post.");

}


// ==================================================
// REDIRECT
// ==================================================

header("Location: manage_posts.php");

exit();

?>

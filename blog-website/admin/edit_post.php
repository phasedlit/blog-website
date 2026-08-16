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
// CSRF TOKEN
// ==================================================

if (empty($_SESSION['csrf_token'])) {

    $_SESSION['csrf_token'] =
        bin2hex(random_bytes(32));

}


// ==================================================
// GET POST ID
// ==================================================

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);


// If the ID is invalid

if (
    $id === false ||
    $id === null ||
    $id <= 0
) {

    http_response_code(404);

    exit("Post not found.");

}


// ==================================================
// LOAD POST
// ==================================================

$stmt = $conn->prepare("
    SELECT
        id,
        title,
        content,
        category_id
    FROM posts
    WHERE id = ?
    LIMIT 1
");

$stmt->bind_param(
    "i",
    $id
);

$stmt->execute();

$result = $stmt->get_result();


// Post doesn't exist

if ($result->num_rows !== 1) {

    http_response_code(404);

    exit("Post not found.");

}


$post = $result->fetch_assoc();


// ==================================================
// VARIABLES
// ==================================================

$message = "";
$messageType = "";


// ==================================================
// HANDLE UPDATE
// ==================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    // ------------------------------------------------
    // CSRF CHECK
    // ------------------------------------------------

    $csrfToken =
        $_POST['csrf_token'] ?? '';


    if (
        !hash_equals(
            $_SESSION['csrf_token'],
            $csrfToken
        )
    ) {

        $message =
            "Invalid request. Please try again.";

        $messageType = "danger";

    } else {


        // ------------------------------------------------
        // GET FORM DATA
        // ------------------------------------------------

        $title = trim(
            $_POST['title'] ?? ''
        );

        $content = trim(
            $_POST['content'] ?? ''
        );

        $category = filter_input(
            INPUT_POST,
            'category',
            FILTER_VALIDATE_INT
        );


        // ------------------------------------------------
        // VALIDATION
        // ------------------------------------------------

        if ($title === '') {

            $message =
                "Please enter a post title.";

            $messageType = "danger";

        } elseif ($content === '') {

            $message =
                "Please enter some content.";

            $messageType = "danger";

        } elseif (
            $category === false ||
            $category === null ||
            $category <= 0
        ) {

            $message =
                "Please select a valid category.";

            $messageType = "danger";

        } else {


            // ------------------------------------------------
            // CHECK CATEGORY EXISTS
            // ------------------------------------------------

            $categoryStmt = $conn->prepare("
                SELECT id
                FROM categories
                WHERE id = ?
                LIMIT 1
            ");

            $categoryStmt->bind_param(
                "i",
                $category
            );

            $categoryStmt->execute();

            $categoryResult =
                $categoryStmt->get_result();


            if (
                $categoryResult->num_rows !== 1
            ) {

                $message =
                    "Selected category does not exist.";

                $messageType = "danger";

            } else {


                // ------------------------------------------------
                // UPDATE POST
                // ------------------------------------------------

                $updateStmt = $conn->prepare("
                    UPDATE posts
                    SET
                        title = ?,
                        content = ?,
                        category_id = ?
                    WHERE id = ?
                ");

                $updateStmt->bind_param(
                    "ssii",
                    $title,
                    $content,
                    $category,
                    $id
                );


                if ($updateStmt->execute()) {

                    $message =
                        "Post updated successfully.";

                    $messageType = "success";


                    // Update local post data
                    $post['title'] =
                        $title;

                    $post['content'] =
                        $content;

                    $post['category_id'] =
                        $category;

                } else {

                    $message =
                        "Unable to update the post.";

                    $messageType = "danger";

                }

            }

        }

    }

}


// ==================================================
// GET CATEGORIES
// ==================================================

$categoriesResult = $conn->query("
    SELECT id, name
    FROM categories
    ORDER BY name ASC
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Edit Post - My Blog
    </title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- Custom CSS -->

    <link
        rel="stylesheet"
        href="../css/style.css">

</head>


<body>


<!-- ==================================================
     NAVBAR
     ================================================== -->

<nav class="navbar blog-navbar">

    <div class="container">


        <a
            href="../index.php"
            class="navbar-brand
                   blog-brand
                   text-white">

            My<span class="text-primary">
                Blog
            </span>

        </a>


        <div class="d-flex align-items-center">

            <span
                class="text-white
                       me-3
                       d-none d-md-inline">

                Admin

            </span>


            <a
                href="../logout.php"
                class="btn
                       btn-outline-light
                       btn-sm">

                Logout

            </a>

        </div>


    </div>

</nav>



<!-- ==================================================
     MAIN
     ================================================== -->

<main class="container py-5">


    <div class="row justify-content-center">

        <div class="col-lg-9">


            <!-- Header -->

            <div class="mb-4">

                <span
                    class="text-primary
                           fw-semibold">

                    ADMIN PANEL

                </span>


                <h1
                    class="fw-bold
                           mt-2">

                    Edit Post

                </h1>


                <p class="text-muted">

                    Update your article and
                    save the changes.

                </p>

            </div>



            <!-- Message -->

            <?php if ($message !== ""): ?>

                <div
                    class="alert
                           alert-<?= htmlspecialchars(
                               $messageType,
                               ENT_QUOTES,
                               'UTF-8'
                           ) ?>"
                    role="alert">

                    <?= htmlspecialchars(
                        $message,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            <?php endif; ?>



            <!-- Editor -->

            <div
                class="card
                       border-0
                       shadow-sm">


                <div
                    class="card-body
                           p-4
                           p-md-5">


                    <form method="POST">


                        <!-- CSRF -->

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(
                                $_SESSION['csrf_token'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>">



                        <!-- Title -->

                        <div class="mb-4">

                            <label
                                for="title"
                                class="form-label
                                       fw-semibold">

                                Post Title

                            </label>


                            <input
                                type="text"
                                id="title"
                                name="title"
                                class="form-control
                                       form-control-lg"
                                maxlength="255"
                                value="<?= htmlspecialchars(
                                    $post['title'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                required>

                        </div>



                        <!-- Category -->

                        <div class="mb-4">

                            <label
                                for="category"
                                class="form-label
                                       fw-semibold">

                                Category

                            </label>


                            <select
                                id="category"
                                name="category"
                                class="form-select
                                       form-select-lg"
                                required>


                                <option
                                    value=""
                                    disabled>

                                    Select a category

                                </option>


                                <?php while (
                                    $categoryRow =
                                    $categoriesResult
                                    ->fetch_assoc()
                                ): ?>


                                    <option
                                        value="<?= (int)$categoryRow['id'] ?>"
                                        <?= (
                                            (int)$categoryRow['id']
                                            ===
                                            (int)$post['category_id']
                                        )
                                            ? 'selected'
                                            : ''
                                        ?>>

                                        <?= htmlspecialchars(
                                            $categoryRow['name'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </option>


                                <?php endwhile; ?>


                            </select>

                        </div>



                        <!-- Content -->

                        <div class="mb-4">

                            <label
                                for="content"
                                class="form-label
                                       fw-semibold">

                                Content

                            </label>


                            <textarea
                                id="content"
                                name="content"
                                class="form-control"
                                rows="15"
                                required><?= htmlspecialchars(
                                    $post['content'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?></textarea>


                            <div
                                class="form-text">

                                Your text will be safely
                                stored and displayed.

                            </div>

                        </div>



                        <!-- Buttons -->

                        <div
                            class="d-flex
                                   justify-content-between
                                   align-items-center
                                   flex-wrap
                                   gap-2">


                            <a
                                href="manage_posts.php"
                                class="btn
                                       btn-outline-secondary">

                                ← Back to Posts

                            </a>


                            <button
                                type="submit"
                                name="update"
                                class="btn
                                       btn-primary
                                       px-4">

                                Save Changes

                            </button>


                        </div>


                    </form>


                </div>

            </div>


        </div>

    </div>


</main>



<!-- ==================================================
     FOOTER
     ================================================== -->

<footer class="blog-footer">

    <div class="container">

        <p class="mb-0 text-center">

            © <?= date('Y') ?> My Blog ·
            Admin Panel

        </p>

    </div>

</footer>



<!-- Bootstrap JavaScript -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>

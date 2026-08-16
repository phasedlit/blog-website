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


$message = "";
$messageType = "";


// ==================================================
// ADD CATEGORY
// ==================================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['add'])
) {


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
        // GET CATEGORY NAME
        // ------------------------------------------------

        $name = trim(
            $_POST['name'] ?? ''
        );


        // ------------------------------------------------
        // VALIDATION
        // ------------------------------------------------

        if ($name === '') {

            $message =
                "Please enter a category name.";

            $messageType = "danger";

        } elseif (mb_strlen($name) > 100) {

            $message =
                "Category name is too long.";

            $messageType = "danger";

        } else {


            // ------------------------------------------------
            // CHECK FOR DUPLICATE CATEGORY
            // ------------------------------------------------

            $checkStmt = $conn->prepare("
                SELECT id
                FROM categories
                WHERE name = ?
                LIMIT 1
            ");

            $checkStmt->bind_param(
                "s",
                $name
            );

            $checkStmt->execute();

            $checkResult =
                $checkStmt->get_result();


            if ($checkResult->num_rows > 0) {

                $message =
                    "That category already exists.";

                $messageType = "warning";

            } else {


                // ------------------------------------------------
                // INSERT CATEGORY
                // ------------------------------------------------

                $insertStmt = $conn->prepare("
                    INSERT INTO categories (name)
                    VALUES (?)
                ");

                $insertStmt->bind_param(
                    "s",
                    $name
                );


                if ($insertStmt->execute()) {

                    $message =
                        "Category added successfully.";

                    $messageType = "success";

                } else {

                    $message =
                        "Unable to add the category.";

                    $messageType = "danger";

                }

            }

        }

    }

}


// ==================================================
// DELETE CATEGORY
// ==================================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['delete'])
) {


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
        // VALIDATE CATEGORY ID
        // ------------------------------------------------

        $id = filter_input(
            INPUT_POST,
            'delete',
            FILTER_VALIDATE_INT
        );


        if (
            $id === false ||
            $id === null ||
            $id <= 0
        ) {

            $message =
                "Invalid category.";

            $messageType = "danger";

        } else {


            // ------------------------------------------------
            // CHECK WHETHER POSTS USE THIS CATEGORY
            // ------------------------------------------------

            $postCheckStmt = $conn->prepare("
                SELECT COUNT(*) AS total
                FROM posts
                WHERE category_id = ?
            ");

            $postCheckStmt->bind_param(
                "i",
                $id
            );

            $postCheckStmt->execute();

            $postCheckResult =
                $postCheckStmt->get_result();

            $postCount =
                $postCheckResult
                ->fetch_assoc()['total'];


            if ($postCount > 0) {

                $message =
                    "This category cannot be deleted because "
                    . $postCount
                    . " post(s) are using it.";

                $messageType = "warning";

            } else {


                // ------------------------------------------------
                // DELETE CATEGORY
                // ------------------------------------------------

                $deleteStmt = $conn->prepare("
                    DELETE FROM categories
                    WHERE id = ?
                ");

                $deleteStmt->bind_param(
                    "i",
                    $id
                );


                if ($deleteStmt->execute()) {

                    $message =
                        "Category deleted successfully.";

                    $messageType = "success";

                } else {

                    $message =
                        "Unable to delete the category.";

                    $messageType = "danger";

                }

            }

        }

    }

}


// ==================================================
// GET CATEGORIES
// ==================================================

$result = $conn->query("
    SELECT
        id,
        name
    FROM categories
    ORDER BY id DESC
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
        Categories - My Blog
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


            <a
                href="dashboard.php"
                class="btn
                       btn-outline-light
                       btn-sm
                       me-2">

                Dashboard

            </a>


            <a
                href="../logout.php"
                class="btn
                       btn-primary
                       btn-sm">

                Logout

            </a>


        </div>


    </div>

</nav>



<!-- ==================================================
     MAIN CONTENT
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
                           mt-2
                           mb-2">

                    Manage Categories

                </h1>


                <p class="text-muted">

                    Create and organize categories
                    for your blog posts.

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



            <!-- ==================================================
                 ADD CATEGORY
                 ================================================== -->

            <div
                class="card
                       border-0
                       shadow-sm
                       mb-4">


                <div class="card-body p-4">


                    <h2 class="h5 fw-bold mb-3">

                        Add New Category

                    </h2>


                    <form
                        method="POST"
                        class="row g-3">


                        <!-- CSRF -->

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(
                                $_SESSION['csrf_token'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>">


                        <div class="col-md-9">

                            <label
                                for="name"
                                class="visually-hidden">

                                Category Name

                            </label>


                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                placeholder="Category Name"
                                maxlength="100"
                                required>

                        </div>


                        <div class="col-md-3">

                            <button
                                type="submit"
                                name="add"
                                class="btn
                                       btn-primary
                                       w-100">

                                + Add Category

                            </button>

                        </div>


                    </form>


                </div>

            </div>



            <!-- ==================================================
                 CATEGORY LIST
                 ================================================== -->

            <div
                class="card
                       border-0
                       shadow-sm">


                <div
                    class="card-body
                           p-0">


                    <div
                        class="d-flex
                               justify-content-between
                               align-items-center
                               p-4
                               border-bottom">


                        <div>

                            <h2 class="h5 fw-bold mb-1">

                                Categories

                            </h2>


                            <p
                                class="text-muted
                                       small
                                       mb-0">

                                Manage your existing
                                categories.

                            </p>

                        </div>


                        <span
                            class="badge
                                   text-bg-primary">

                            <?= (int)$result->num_rows ?>

                        </span>


                    </div>



                    <?php if (
                        $result->num_rows > 0
                    ): ?>


                        <div
                            class="table-responsive">


                            <table
                                class="table
                                       table-hover
                                       align-middle
                                       mb-0">


                                <thead
                                    class="table-light">

                                    <tr>

                                        <th
                                            class="px-4">

                                            ID

                                        </th>


                                        <th>

                                            Category

                                        </th>


                                        <th
                                            class="text-end
                                                   px-4">

                                            Action

                                        </th>

                                    </tr>

                                </thead>


                                <tbody>


                                    <?php while (
                                        $row =
                                        $result->fetch_assoc()
                                    ): ?>


                                        <tr>


                                            <td
                                                class="px-4">

                                                <span
                                                    class="text-muted">

                                                    #<?= (int)$row['id'] ?>

                                                </span>

                                            </td>


                                            <td>

                                                <strong>

                                                    <?= htmlspecialchars(
                                                        $row['name'],
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    ) ?>

                                                </strong>

                                            </td>


                                            <td
                                                class="text-end
                                                       px-4">


                                                <form
                                                    method="POST"
                                                    class="d-inline"
                                                    onsubmit="
                                                        return confirm(
                                                            'Are you sure you want to delete this category?'
                                                        );
                                                    ">


                                                    <input
                                                        type="hidden"
                                                        name="csrf_token"
                                                        value="<?= htmlspecialchars(
                                                            $_SESSION['csrf_token'],
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>">


                                                    <button
                                                        type="submit"
                                                        name="delete"
                                                        value="<?= (int)$row['id'] ?>"
                                                        class="btn
                                                               btn-sm
                                                               btn-outline-danger">

                                                        Delete

                                                    </button>


                                                </form>


                                            </td>


                                        </tr>


                                    <?php endwhile; ?>


                                </tbody>


                            </table>


                        </div>


                    <?php else: ?>


                        <div
                            class="text-center
                                   py-5
                                   px-4">


                            <div
                                class="dashboard-empty-icon">

                                📂

                            </div>


                            <h3
                                class="h5
                                       fw-bold
                                       mt-3">

                                No categories yet

                            </h3>


                            <p class="text-muted">

                                Create your first category
                                using the form above.

                            </p>


                        </div>


                    <?php endif; ?>


                </div>

            </div>



            <!-- Back -->

            <div class="mt-4">

                <a
                    href="dashboard.php"
                    class="btn
                           btn-outline-secondary">

                    ← Back to Dashboard

                </a>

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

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
// MESSAGE
// ==================================================

$message = "";
$messageType = "";


// ==================================================
// GET POSTS
// ==================================================

$sql = "
    SELECT
        posts.id,
        posts.title,
        posts.created_at,
        categories.name AS category
    FROM posts
    LEFT JOIN categories
        ON posts.category_id = categories.id
    ORDER BY posts.created_at DESC
";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Manage Posts - My Blog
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


    <!-- Header -->

    <div
        class="d-flex
               justify-content-between
               align-items-center
               flex-wrap
               gap-3
               mb-5">


        <div>

            <span
                class="text-primary
                       fw-semibold">

                ADMIN PANEL

            </span>


            <h1
                class="display-6
                       fw-bold
                       mt-2
                       mb-2">

                Manage Posts

            </h1>


            <p class="text-muted mb-0">

                Edit, review and manage your
                published articles.

            </p>

        </div>


        <a
            href="add_post.php"
            class="btn
                   btn-primary">

            + New Post

        </a>


    </div>



    <!-- ==================================================
         POSTS
         ================================================== -->

    <div
        class="card
               border-0
               shadow-sm">


        <div class="card-body p-0">


            <?php if ($result->num_rows > 0): ?>


                <div class="table-responsive">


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

                                    Title

                                </th>


                                <th>

                                    Category

                                </th>


                                <th>

                                    Published

                                </th>


                                <th
                                    class="text-end
                                           px-4">

                                    Actions

                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php while (
                                $row =
                                $result->fetch_assoc()
                            ): ?>


                                <tr>


                                    <!-- ID -->

                                    <td
                                        class="px-4">

                                        <span
                                            class="text-muted">

                                            #<?= (int)$row['id'] ?>

                                        </span>

                                    </td>



                                    <!-- Title -->

                                    <td>

                                        <strong>

                                            <?= htmlspecialchars(
                                                $row['title'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </strong>

                                    </td>



                                    <!-- Category -->

                                    <td>


                                        <?php if (
                                            !empty(
                                                $row['category']
                                            )
                                        ): ?>

                                            <span
                                                class="badge
                                                       text-bg-primary">

                                                <?= htmlspecialchars(
                                                    $row['category'],
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                            </span>

                                        <?php else: ?>

                                            <span
                                                class="badge
                                                       text-bg-secondary">

                                                Uncategorized

                                            </span>

                                        <?php endif; ?>


                                    </td>



                                    <!-- Date -->

                                    <td>

                                        <small
                                            class="text-muted">

                                            <?= !empty(
                                                $row['created_at']
                                            )
                                                ? htmlspecialchars(
                                                    date(
                                                        "d M Y",
                                                        strtotime(
                                                            $row[
                                                                'created_at'
                                                            ]
                                                        )
                                                    ),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                )
                                                : 'Unknown'
                                            ?>

                                        </small>

                                    </td>



                                    <!-- Actions -->

                                    <td
                                        class="text-end
                                               px-4">


                                        <!-- View -->

                                        <a
                                            href="../article.php?id=<?= (int)$row['id'] ?>"
                                            class="btn
                                                   btn-sm
                                                   btn-outline-secondary
                                                   me-1">

                                            View

                                        </a>



                                        <!-- Edit -->

                                        <a
                                            href="edit_post.php?id=<?= (int)$row['id'] ?>"
                                            class="btn
                                                   btn-sm
                                                   btn-outline-primary
                                                   me-1">

                                            Edit

                                        </a>



                                        <!-- Delete -->

                                        <form
                                            method="POST"
                                            action="delete_post.php"
                                            class="d-inline"
                                            onsubmit="
                                                return confirm(
                                                    'Are you sure you want to delete this post? This cannot be undone.'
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


                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int)$row['id'] ?>">


                                            <button
                                                type="submit"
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


                <!-- No Posts -->

                <div
                    class="text-center
                           py-5
                           px-4">


                    <div
                        class="dashboard-empty-icon">

                        📝

                    </div>


                    <h2
                        class="h5
                               fw-bold
                               mt-3">

                        No posts yet

                    </h2>


                    <p class="text-muted">

                        You haven't published any
                        articles yet.

                    </p>


                    <a
                        href="add_post.php"
                        class="btn
                               btn-primary">

                        Create Your First Post

                    </a>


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

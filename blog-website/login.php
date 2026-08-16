<?php

session_start();

include 'config/db.php';


// If already logged in, go to dashboard
if (isset($_SESSION['admin'])) {

    header("Location: admin/dashboard.php");
    exit();

}


$error = "";


// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';


    // Basic validation
    if ($user === '' || $pass === '') {

        $error = "Please enter your username and password.";

    } else {


        // Prepared statement prevents SQL injection
        $stmt = $conn->prepare("
            SELECT id, username, password
            FROM users
            WHERE username = ?
            LIMIT 1
        ");

        $stmt->bind_param("s", $user);

        $stmt->execute();

        $result = $stmt->get_result();


        // Check if user exists
        if ($result->num_rows === 1) {

            $row = $result->fetch_assoc();


            // Verify hashed password
            if (password_verify($pass, $row['password'])) {

                // Regenerate session ID after login
                session_regenerate_id(true);

                $_SESSION['admin'] = $row['username'];
                $_SESSION['admin_id'] = $row['id'];


                header(
                    "Location: admin/dashboard.php"
                );

                exit();

            }

        }


        // Do not reveal whether username or password was wrong
        $error = "Invalid username or password.";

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

    <title>Admin Login - My Blog</title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- Custom CSS -->

    <link
        rel="stylesheet"
        href="css/style.css">

</head>


<body
    class="d-flex
           flex-column
           min-vh-100">


<!-- ==================================================
     NAVBAR
     ================================================== -->

<nav class="navbar blog-navbar">

    <div class="container">

        <a
            class="navbar-brand
                   blog-brand
                   text-white"
            href="index.php">

            My<span class="text-primary">
                Blog
            </span>

        </a>


        <a
            href="index.php"
            class="btn btn-outline-light">

            ← Back to Blog

        </a>

    </div>

</nav>



<!-- ==================================================
     LOGIN
     ================================================== -->

<main
    class="container
           flex-grow-1
           d-flex
           align-items-center
           justify-content-center
           py-5">


    <div
        class="login-card
               w-100">


        <!-- Header -->

        <div class="text-center mb-4">

            <div class="login-icon">

                🔐

            </div>


            <h1 class="fw-bold mt-3">

                Admin Login

            </h1>


            <p class="text-muted">

                Sign in to manage your blog.

            </p>

        </div>



        <!-- Error -->

        <?php if ($error !== ""): ?>

            <div
                class="alert
                       alert-danger"
                role="alert">

                <?= htmlspecialchars(
                    $error,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </div>

        <?php endif; ?>



        <!-- Login Form -->

        <form method="POST">


            <!-- Username -->

            <div class="mb-3">

                <label
                    for="username"
                    class="form-label">

                    Username

                </label>


                <input
                    type="text"
                    id="username"
                    name="username"
                    class="form-control form-control-lg"
                    placeholder="Enter your username"
                    autocomplete="username"
                    required>

            </div>



            <!-- Password -->

            <div class="mb-4">

                <label
                    for="password"
                    class="form-label">

                    Password

                </label>


                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control form-control-lg"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required>

            </div>



            <!-- Submit -->

            <button
                type="submit"
                name="login"
                class="btn btn-primary
                       btn-lg
                       w-100">

                Login

            </button>


        </form>


    </div>

</main>



<!-- ==================================================
     FOOTER
     ================================================== -->

<footer class="blog-footer mt-auto">

    <div class="container">

        <p class="mb-0 text-center">

            © <?= date('Y') ?> My Blog

        </p>

    </div>

</footer>



<!-- Bootstrap JavaScript -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>

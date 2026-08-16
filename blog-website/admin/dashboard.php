<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .dashboard {
            min-height: 100vh;
            padding: 40px 20px;
        }

        .dashboard-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .dashboard-header {
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow:
                0 8px 25px
                rgba(0, 0, 0, 0.08);
        }

        .dashboard-title {
            margin: 0 0 10px;
            font-size: 32px;
        }

        .dashboard-welcome {
            margin: 0;
            color: #666;
        }

        .dashboard-menu {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .dashboard-menu-item {
            margin: 0;
        }

        .dashboard-card {
            display: block;
            background: #ffffff;
            padding: 25px;
            border-radius: 14px;
            text-decoration: none;
            color: #222;
            box-shadow:
                0 6px 20px
                rgba(0, 0, 0, 0.07);

            transition:
                transform 0.2s,
                box-shadow 0.2s;
        }

        .dashboard-card:hover {
            transform: translateY(-4px);

            box-shadow:
                0 12px 28px
                rgba(0, 0, 0, 0.12);
        }

        .dashboard-card-title {
            margin: 0 0 8px;
            font-size: 20px;
        }

        .dashboard-card-description {
            margin: 0;
            color: #777;
            font-size: 14px;
        }

        .dashboard-logout {
            margin-top: 25px;
        }

        .dashboard-logout-link {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 8px;
            background: #dc2626;
            color: white;
            text-decoration: none;
        }

        .dashboard-logout-link:hover {
            background: #b91c1c;
        }

    </style>

</head>

<body>

<div class="dashboard">

    <div class="dashboard-container">


        <!-- Dashboard Header -->

        <header class="dashboard-header">

            <h1 class="dashboard-title">
                Admin Dashboard
            </h1>

            <p class="dashboard-welcome">
                Welcome,
                <?= htmlspecialchars(
                    $_SESSION['admin'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </p>

        </header>


        <!-- Dashboard Menu -->

        <ul class="dashboard-menu">


            <!-- Add Post -->

            <li class="dashboard-menu-item">

                <a
                    class="dashboard-card"
                    href="add_post.php">

                    <h2 class="dashboard-card-title">
                        Add New Post
                    </h2>

                    <p class="dashboard-card-description">
                        Create and publish a new blog post.
                    </p>

                </a>

            </li>


            <!-- Manage Posts -->

            <li class="dashboard-menu-item">

                <a
                    class="dashboard-card"
                    href="manage_posts.php">

                    <h2 class="dashboard-card-title">
                        Manage Posts
                    </h2>

                    <p class="dashboard-card-description">
                        Edit or delete existing posts.
                    </p>

                </a>

            </li>


            <!-- Categories -->

            <li class="dashboard-menu-item">

                <a
                    class="dashboard-card"
                    href="categories.php">

                    <h2 class="dashboard-card-title">
                        Manage Categories
                    </h2>

                    <p class="dashboard-card-description">
                        Add or remove blog categories.
                    </p>

                </a>

            </li>


            <!-- Site Settings -->

            <li class="dashboard-menu-item">

                <a
                    class="dashboard-card"
                    href="site_settings.php">

                    <h2 class="dashboard-card-title">
                        Site Settings
                    </h2>

                    <p class="dashboard-card-description">
                        Change the homepage background
                        and other website settings.
                    </p>

                </a>

            </li>


        </ul>


        <!-- Logout -->

        <div class="dashboard-logout">

            <a
                class="dashboard-logout-link"
                href="../logout.php">

                Logout

            </a>

        </div>


    </div>

</div>

</body>

</html>

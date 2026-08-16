<?php
include 'config/db.php';

/* Hero background */
$hero = "";
$bg = $conn->query(
"SELECT setting_value
 FROM site_setting
 WHERE setting_key='homepage_background'
 LIMIT 1");

if($bg && $row = $bg->fetch_assoc()){
    $hero = $row['setting_value'];
}

/* Latest posts */
$sql = "
SELECT posts.*, categories.name AS category
FROM posts
LEFT JOIN categories
ON posts.category_id = categories.id
ORDER BY created_at DESC
LIMIT 6
";

$result = $conn->query($sql);

/* Categories */
$categories = $conn->query(
"SELECT * FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>My Blog</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@700;800&display=swap"
rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- HERO -->

<section class="hero"

<?php if($hero!=""): ?>

style="
background-image:
linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.55)),
url('uploads/<?= htmlspecialchars($hero) ?>');
"

<?php endif; ?>

>

<header class="navbar">

<div class="logo">
My Blog
</div>

<nav>

<a href="index.php">Home</a>

<a href="#latest">Articles</a>

<a href="#categories">Categories</a>

</nav>

</header>

<div class="hero-text">

<p class="welcome">
WELCOME
</p>

<h1>
Thoughts, stories and ideas.
</h1>

<p class="subtitle">

Explore articles on technology, travel,
lifestyle and more.

</p>

<a class="hero-btn" href="#latest">

Explore Articles →

</a>

</div>

</section>

<!-- ARTICLES -->

<section class="section" id="latest">

<div class="section-head">

<h2>Latest Articles</h2>

</div>

<div class="grid">

<?php while($row = $result->fetch_assoc()): ?>

<article class="card">

<?php if($row['image']): ?>

<img
src="uploads/<?= htmlspecialchars($row['image']) ?>"
alt="<?= htmlspecialchars($row['title']) ?>">

<?php endif; ?>

<div class="content">

<a
class="tag"
href="category.php?id=<?= $row['category_id'] ?>">

<?= htmlspecialchars($row['category']) ?>

</a>

<h3>

<a href="article.php?id=<?= $row['id'] ?>">

<?= htmlspecialchars($row['title']) ?>

</a>

</h3>

<p>

<?= htmlspecialchars(substr($row['content'],0,120)) ?>...

</p>

<div class="meta">

<?= date("M d, Y",
strtotime($row['created_at'])) ?>

</div>

</div>

</article>

<?php endwhile; ?>

</div>

</section>

<!-- CATEGORIES -->

<section class="section" id="categories">

<h2>Categories</h2>

<div class="category-grid">

<?php while($cat = $categories->fetch_assoc()): ?>

<a
class="category-box"
href="category.php?id=<?= $cat['id'] ?>">

<h4>

<?= htmlspecialchars($cat['name']) ?>

</h4>

</a>

<?php endwhile; ?>

</div>

</section>

<footer>

© <?= date("Y") ?> My Blog

</footer>

</body>
</html>

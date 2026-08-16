<?php
include 'config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if(!$id){
    die("Invalid article.");
}

$stmt = $conn->prepare(
"SELECT posts.*, categories.name AS category
 FROM posts
 LEFT JOIN categories
 ON posts.category_id = categories.id
 WHERE posts.id=?");

$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows==0){
    die("Article not found.");
}

$post = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($post['title']) ?></title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:wght@700;800&display=swap"
rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
font-family:'Inter',sans-serif;
background:#eef2f7;
color:#111827;
}

/* NAV */

.topbar{

position:fixed;

top:0;

width:100%;

padding:18px 50px;

display:flex;

justify-content:space-between;

align-items:center;

z-index:100;

background:rgba(0,0,0,.25);

backdrop-filter:blur(10px);

}

.topbar a{

color:white;

text-decoration:none;

}

.logo{

font-family:'Playfair Display',serif;

font-size:30px;

font-weight:700;

}

/* HERO */

.hero{

height:70vh;

background-size:cover;

background-position:center;

display:flex;

align-items:end;

}

.overlay{

width:100%;

padding:70px 60px;

background:
linear-gradient(
rgba(0,0,0,.15),
rgba(0,0,0,.78));

color:white;

}

.badge{

display:inline-block;

padding:6px 14px;

background:#2563eb;

border-radius:30px;

font-size:12px;

margin-bottom:18px;

text-transform:uppercase;

letter-spacing:1px;

}

.overlay h1{

font-family:'Playfair Display',serif;

font-size:64px;

max-width:850px;

line-height:1.1;

margin-bottom:20px;

}

.meta{

color:#d1d5db;

font-size:15px;

}

/* ARTICLE */

.wrapper{

max-width:900px;

margin:-60px auto 70px;

padding:0 20px;

position:relative;

z-index:5;

}

.article{

background:white;

padding:50px;

border-radius:18px;

box-shadow:
0 20px 40px rgba(0,0,0,.10);

}

.article p{

font-size:18px;

line-height:2;

color:#374151;

margin-bottom:24px;

white-space:pre-wrap;

}

.back{

display:inline-block;

margin-top:30px;

padding:13px 22px;

background:#111827;

color:white;

text-decoration:none;

border-radius:10px;

}

.back:hover{

background:#2563eb;

}

/* MOBILE */

@media(max-width:768px){

.topbar{

padding:18px 20px;

}

.overlay{

padding:35px 20px;

}

.overlay h1{

font-size:40px;

}

.hero{

height:45vh;

}

.article{

padding:28px;

}

}

</style>

</head>

<body>

<nav class="topbar">

<div class="logo">
My Blog
</div>

<a href="index.php">
Home
</a>

</nav>

<header class="hero"

<?php if($post['image']): ?>

style="background-image:
url('uploads/<?= htmlspecialchars($post['image']) ?>')"

<?php endif; ?>

>

<div class="overlay">

<div class="badge">

<?= htmlspecialchars($post['category']) ?>

</div>

<h1>

<?= htmlspecialchars($post['title']) ?>

</h1>

<div class="meta">

<?= date("F d, Y",
strtotime($post['created_at'])) ?>

</div>

</div>

</header>

<main class="wrapper">

<article class="article">

<p><?= nl2br(htmlspecialchars($post['content'])) ?></p>

<a
class="back"
href="index.php">

← Back to Articles

</a>

</article>

</main>

</body>

</html>

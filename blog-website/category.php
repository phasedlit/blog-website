<?php
include 'config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if(!$id){
    die("Invalid category.");
}

/* Category information */
$stmt = $conn->prepare(
"SELECT * FROM categories WHERE id=?");

$stmt->bind_param("i",$id);
$stmt->execute();

$cat = $stmt->get_result()->fetch_assoc();

if(!$cat){
    die("Category not found.");
}

/* Posts */
$stmt = $conn->prepare(
"SELECT *
 FROM posts
 WHERE category_id=?
 ORDER BY created_at DESC");

$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

$count = $result->num_rows;
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($cat['name']) ?></title>

<link rel="preconnect"
href="https://fonts.googleapis.com">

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
background:#f8fafc;
color:#111827;
}

/* NAV */

.nav{

padding:22px 60px;

display:flex;

justify-content:space-between;

align-items:center;

background:white;

box-shadow:
0 2px 12px rgba(0,0,0,.05);

}

.logo{

font-family:'Playfair Display',serif;

font-size:30px;

font-weight:700;

}

.nav a{

text-decoration:none;

color:#111827;

}

/* HERO */

.hero{

background:
linear-gradient(
135deg,
#2563eb,
#1d4ed8);

padding:90px 60px;

color:white;

}

.hero h1{

font-family:'Playfair Display',serif;

font-size:58px;

margin-bottom:15px;

}

.hero p{

font-size:19px;

opacity:.9;

}

/* MAIN */

.main{

padding:60px;

}

.grid{

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(330px,1fr));

gap:30px;

}

/* CARD */

.card{

background:white;

border-radius:18px;

overflow:hidden;

box-shadow:
0 10px 30px rgba(0,0,0,.08);

transition:.25s;

}

.card:hover{

transform:translateY(-8px);

}

.card img{

width:100%;

height:220px;

object-fit:cover;

}

.content{

padding:22px;

}

.date{

font-size:13px;

color:#9ca3af;

margin-bottom:10px;

}

.content h3{

font-family:'Playfair Display',serif;

font-size:28px;

line-height:1.25;

margin-bottom:12px;

}

.content h3 a{

text-decoration:none;

color:#111827;

}

.content p{

color:#6b7280;

line-height:1.7;

margin-bottom:18px;

}

.read{

color:#2563eb;

text-decoration:none;

font-weight:600;

}

.empty{

text-align:center;

padding:80px;

font-size:22px;

color:#6b7280;

}

/* FOOTER */

footer{

background:#111827;

color:#d1d5db;

text-align:center;

padding:30px;

margin-top:60px;

}

/* MOBILE */

@media(max-width:768px){

.nav,
.hero,
.main{

padding:20px;

}

.hero h1{

font-size:42px;

}

}

</style>

</head>

<body>

<header class="nav">

<div class="logo">
My Blog
</div>

<a href="index.php">
← Home
</a>

</header>

<section class="hero">

<h1>

<?= htmlspecialchars($cat['name']) ?>

</h1>

<p>

<?= $count ?> article<?= $count!=1?'s':'' ?>

available in this category

</p>

</section>

<main class="main">

<?php if($count>0): ?>

<div class="grid">

<?php while($row=$result->fetch_assoc()): ?>

<article class="card">

<?php if($row['image']): ?>

<img
src="uploads/<?= htmlspecialchars($row['image']) ?>"
alt="<?= htmlspecialchars($row['title']) ?>">

<?php endif; ?>

<div class="content">

<div class="date">

<?= date(
"F d, Y",
strtotime($row['created_at'])
) ?>

</div>

<h3>

<a href="article.php?id=<?= $row['id'] ?>">

<?= htmlspecialchars($row['title']) ?>

</a>

</h3>

<p>

<?= htmlspecialchars(substr($row['content'],0,130)) ?>...

</p>

<a
class="read"
href="article.php?id=<?= $row['id'] ?>">

Read Article →

</a>

</div>

</article>

<?php endwhile; ?>

</div>

<?php else: ?>

<div class="empty">

No articles found.

</div>

<?php endif; ?>

</main>

<footer>

© <?= date("Y") ?> My Blog

</footer>

</body>

</html>

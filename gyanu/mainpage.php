<?php
include "admin/admin-config.php";

// Fetch latest 4 destinations
$result = $conn->query("SELECT * FROM destinations ORDER BY id DESC LIMIT 4");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="./css/style.css">

<style>
.signup-op a{
  text-decoration:none;
  border:2px solid #000;
  background-color:rgba(68,241,154,1);
  padding:8px 20px;
  color:black;
  transition:.8s;
}
.signup-op a:hover{ background:#fff; }

.list{
  display:flex;
  align-items:center;
  gap:15px;
}

/* LOGO + SEARCH SAME LINE */
.logo{
  display:flex;
  align-items:center;
  gap:10px;
}

.search-box{
  display:flex;
  align-items:center;
  gap:5px;
}

.search-box input{
  padding:5px;
  border:1px solid #ccc;
  border-radius:4px;
}

.search-box button{
  padding:5px 8px;
  cursor:pointer;
  border:none;
  background:#000;
  color:#fff;
  border-radius:4px;
}
</style>
</head>

<body>

<header>
<div class="slideshow-container">

<div class="mySlides">
  <img src="./images/coverpage/cover2.jpg" style="width:100%">
</div>

<div class="mySlides">
  <img src="./images/coverpage/cover1.jpg" style="width:100%">
</div>

<div class="mySlides">
  <img src="./images/coverpage/cover3.jpg" style="width:100%">
</div>

<div class="main">
<ul>

<!-- 🔹 LOGO + SEARCH (SAME LINE) -->
<ul class="list">
  <li class="logo">
    <a href="mainPage.php">
      <img src="./images/logo/logo.png" style="width:50px;height:50px">
    </a>

    <form action="search.php" method="GET" class="search-box">
      <input type="text" name="query" placeholder="Search..." required>
      <button type="submit">🔍</button>
    </form>
  </li>
</ul>

<!-- 🔹 MENU (UNCHANGED) -->
<ul class="list2">
  <li class="active-menu"><a href="mainPage.php">Home</a></li>
  <li><a href="destination.php">Destination</a></li>
  <li><a href="gallery.html">Gallery</a></li>
  <li><a href="feedback.php">Feedback</a></li>
  <li><a href="logout.php">Logout</a></li>
</ul>

</ul>
</div>

<a class="prev" onclick="plusSlides(-1)">&#10094;</a>
<a class="next" onclick="plusSlides(1)">&#10095;</a>

</div>
</header>

<br>

<div style="text-align:center">
<span class="dot" onclick="currentSlide(1)"></span>
<span class="dot" onclick="currentSlide(2)"></span>
<span class="dot" onclick="currentSlide(3)"></span>
</div>

<!-- 🌍 DESTINATIONS -->
<div class="contain">
<div class="heading">
<h2>Places to Visit</h2>
</div>

<?php while($row = $result->fetch_assoc()) { ?>
<div class="box">
<div class="imgBox">
<img src="./images/destination/<?php echo htmlspecialchars($row['image']); ?>" style="height:270px;">
</div>
<div class="name-text">
<h2><?php echo htmlspecialchars($row['name']); ?></h2>
<a href="destination-detail.php?id=<?php echo $row['id']; ?>" class="btn">Visit</a>
</div>
</div>
<?php } ?>

<div class="destination-btn">
<a href="destination.php">View All</a>
</div>
</div>

<br><br><br>

<!-- 🔻 FOOTER -->
<footer class="tguide-footer">
<div class="footer-container">

<div class="footer-section brand">
<img src="./images/logo/logo.png" class="footer-logo">
<p>Discover Nepal.</p>
</div>

<div class="footer-section">
<h3>Explore</h3>
<a href="#">Places</a>
<a href="#">Hotels</a>
<a href="#">Locations</a>
</div>

<div class="footer-section">
<h3>Community</h3>
<a href="#">Share Experience</a>
<a href="#">Join Us</a>
<a href="#">Blog</a>
</div>

<div class="footer-section">
<h3>Connect</h3>
<a href="#">Instagram</a>
<a href="#">Facebook</a>
<a href="#">YouTube</a>
</div>

</div>

<p class="footer-bottom">
© 2025 TGuide. Made for travelers exploring Nepal.
</p>
</footer>

<!-- 🎞 SLIDER SCRIPT -->
<script>
var slideIndex = 1;
showSlides(slideIndex);

function plusSlides(n){ showSlides(slideIndex += n); }
function currentSlide(n){ showSlides(slideIndex = n); }

function showSlides(n){
  var i;
  var slides=document.getElementsByClassName("mySlides");
  var dots=document.getElementsByClassName("dot");
  if(n>slides.length){slideIndex=1}
  if(n<1){slideIndex=slides.length}
  for(i=0;i<slides.length;i++){slides[i].style.display="none"}
  for(i=0;i<dots.length;i++){dots[i].className=dots[i].className.replace(" active","")}
  slides[slideIndex-1].style.display="block";
  dots[slideIndex-1].className+=" active";
}
</script>

</body>
</html>

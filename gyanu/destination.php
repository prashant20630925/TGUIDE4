<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinations | TGuide</title>
    <link rel="stylesheet" href="./css/destination.css">
</head>
<body>
	<header>
        <div class="main">
            <ul>
              <ul class="list">
                
                  <li class="logo"><a href="mainPage.html"><img src="./images/logo/logo.png" alt="Logo" style="width:50px;height:50px ; border-radius: 50%; left: 10px;";></a></li>
                  <div class="search">
                    <form method="POST" action="info.php">
                      <input type="text" name="search_p" placeholder="Search.." size="50">
                  
                    </form>
                  </div>
              </ul>
              <ul class="list2">
                <li class="active"><a href="mainPage.html">Home</a></li>
                <li class="active-menu"><a id="long" href="destination.html">Destination</a></li>
                <li><a href="gallery.html">Gallery</a></li>
                <li><a href="feedback.php">Feedback</a></li>
                <li><a href="index.html">Logout</a></li>
              </ul>
            </ul>
        
      

	</header>

	<section class="things-section">
    <div class="things-container">

       
        <div class="things-image">
            <img src="images/destination/pokhara.jpg" alt="Nepal Image">
        </div>

        <div class="things-content">
            <h1>Top Things to Do in Nepal</h1>
        </div>
       

    </div>
</section>


    <section class="destination-section">
        <div class="heading">
            <h2>Explore Destinations</h2>
            <p>Find the best places to visit in Nepal</p>
        </div>
        
		<div class="category">
			<h3 class="cat-title">Popular Cities in Nepal</h3>
			<div class="destination-container">

				<div class="card">
					<div class="imgBox">
						<img src="./images/destination/kathmadu.jpg" alt="kathmandu">
					 </div>
                    <div class="content">
                        <h4>kathmandu</h4>
                        <p>Central Region,Nepal.</p>
                    </div>
                </div>

                <div class="card">
                    <div class="imgBox">
                        <img src="./images/destination/pokhara.jpg" alt="pokhara">
                    </div>
                    <div class="content">
                        <h4>Pokhara</h4>
                        <p>Western Region , Nepal .</p>
                    </div>
                </div>

                <div class="card">
                    <div class="imgBox">
                        <img src="./images/destination/lumbini.jpg" alt="lumbini">
                    </div>
                    <div class="content">
                        <h4>lumbini</h4>
                        <p>Southern Region, Nepal</p>
                    </div>
                </div>

            </div>
        </div>
		  		
		</div>

        <div class="category">
            <h3 class="cat-title">Most Visited Places</h3>

            <div class="destination-container">

                <div class="card">
                    <div class="imgBox">
                        <img src="./images/destination/boudha.jpg" alt="Boudhanath">
                    </div>
                    <div class="content">
                        <h4>Boudhanath Stupa</h4>
                        <p>One of the largest stupas in the world and a UNESCO World Heritage Site.</p>
                    </div>
                </div>

                <div class="card">
                    <div class="imgBox">
                        <img src="./images/destination/pashupati.jpg" alt="Pashupatinath">
                    </div>
                    <div class="content">
                        <h4>Pashupatinath Temple</h4>
                        <p>A sacred Hindu temple located along the Bagmati River.</p>
                    </div>
                </div>

                <div class="card">
                    <div class="imgBox">
                        <img src="./images/destination/fewalake.jpg" alt="Fewa Lake">
                    </div>
                    <div class="content">
                        <h4>Fewa Lake, Pokhara</h4>
                        <p>Popular for boating and the reflection of Machhapuchhre Mountain.</p>
                    </div>
                </div>

            </div>
        </div>


        
        <div class="category">
            <h3 class="cat-title">Other Recommended Places</h3>

            <div class="destination-container">

                <div class="card">
                    <div class="imgBox">
                        <img src="./images/destination/bandipur.jpg" alt="Bandipur">
                    </div>
                    <div class="content">
                        <h4>Bandipur</h4>
                        <p>A beautiful hilltop town with preserved cultural heritage.</p>
                    </div>
                </div>

                <div class="card">
                    <div class="imgBox">
                        <img src="./images/destination/gorkha.jpg" alt="Gorkha">
                    </div>
                    <div class="content">
                        <h4>Gorkha Durbar</h4>
                        <p>Historic palace of King Prithvi Narayan Shah.</p>
                    </div>
                </div>

                <div class="card">
                    <div class="imgBox">
                        <img src="./images/destination/illam.jpg" alt="Illam">
                    </div>
                    <div class="content">
                        <h4>Illam</h4>
                        <p>Famous for tea gardens, lush hills, and peaceful environment.</p>
                    </div>
                </div>

            </div>
        </div>



        <div class="category">
            <h3 class="cat-title">Places for Trekking</h3>

            <div class="destination-container">

                <div class="card">
                    <div class="imgBox">
                        <img src="./images/destination/annapurna.jpg" alt="Annapurna Base Camp">
                    </div>
                    <div class="content">
                        <h4>Annapurna Base Camp</h4>
                        <p>One of Nepal’s most scenic trekking destinations.</p>
                    </div>
                </div>

                <div class="card">
                    <div class="imgBox">
                        <img src="./images/destination/everest.jpg" alt="Everest Base Camp">
                    </div>
                    <div class="content">
                        <h4>Everest Base Camp</h4>
                        <p>A bucket-list trek with breathtaking Himalayan views.</p>
                    </div>
                </div>

                <div class="card">
                    <div class="imgBox">
                        <img src="./images/destination/langtang.jpg" alt="Langtang">
                    </div>
                    <div class="content">
                        <h4>Langtang Valley</h4>
                        <p>Short, beautiful trek close to Kathmandu.</p>
                    </div>
                </div>

            </div>
        </div>

    </section>

</body>
</html> -->

<?php
include "config.php";
$result = $conn->query("SELECT * FROM destinations");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="./css/destination.css">
</head>
<body>

<h2>Explore Destinations</h2>

<div class="destination-container">
<?php while($row=$result->fetch_assoc()): ?>
    <div class="card">
        <img src="./images/destination/<?php echo $row['image']; ?>">
        <h4><?php echo $row['name']; ?></h4>
        <p><?php echo $row['location']; ?></p>
    </div>
<?php endwhile; ?>
</div>

</body>
</html>


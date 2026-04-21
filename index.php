<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include('includes/navbar.php'); ?>

      <!--Home-->
      <section id="home">
        <div class="container">
          <span>NEW ARRIVALS</span>
          <h1>Best Prices This Season</h1>
          <button onclick="window.location.href='shop.php'">Shop Now</button>
        </div>
      </section>



      <!-- Fashion Parallax Banner -->
<section id="fashion-banner">
  <img src="assets/imgs/brand.jpg" alt="fashion-bfanner" class="banner-img">
  <div class="banner-content">
    <h1>Your Style, Your Brand</h1>
    <p>Discover Fashion Trends</p>
  </div>
</section>




<!-- New Arrivals Section -->
<section id="new" class="w-100">
  <div class="container-fluid">
    <div class="row g-0 justify-content-center"> <!-- Ensures proper spacing and centering -->
      
      <!-- Item 1 (Shoes) -->
      <div class="item col-lg-4 col-md-6 col-sm-12">
        <img class="img-fluid" src="assets/imgs/1.jpg" alt="Shoes">
        <div class="details">
          <h2>Awesome Shoes</h2>
          <a href="shop.php?product_category=shoes" class="shop-btn">Shop Now</a> <!-- Link to Shoes category -->
        </div>
      </div>

      <!-- Item 2 (Jackets) -->
      <div class="item col-lg-4 col-md-6 col-sm-12">
        <img class="img-fluid" src="assets/imgs/2.jpg" alt="Jacket">
        <div class="details">
          <h2>Unique Jackets</h2>
          <a href="shop.php?product_category=clothing" class="shop-btn">Shop Now</a> <!-- Link to Jackets (Clothing) category -->
        </div>
      </div>

      <!-- Item 3 (Watches) -->
      <div class="item col-lg-4 col-md-12 col-sm-12 d-md-flex justify-content-center">
        <img class="img-fluid" src="assets/imgs/3.jpg" alt="Watches">
        <div class="details text-center">
          <h2>Classy Watches</h2>
          <a href="shop.php?product_category=watches" class="shop-btn">Shop Now</a> <!-- Link to Watches category -->
        </div>
      </div>

    </div>
  </div>
</section>






      <!--Featured-->
      <section id="featured" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
          <h3>Our Featured Products</h3>
          <hr class="mx-auto">
          <p>Here You Can Check Out Our New Featured Products</p>
        </div>
      
        <div class="container-fluid">
          <div class="row mx-auto">

        <?php include('server/get_featured_products.php');?> 
        
        <?php while($row = $featured_products->fetch_assoc()){ ?>


            <div class="product text-center col-lg-3 col-md-6 col-sm-12">
              <div class="image-container">
                <img class="img-fluid" src="assets/imgs/<?php echo $row['product_image'];?>" />
              </div>
              <div class="star">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
              <h5 class="p-name"><?php echo $row['product_name'];?></h5>
              <h4 class="p-price">Rs <?php echo $row['product_price'];?> </h4>
              <a href="single_product.php?product_id=<?php echo $row['product_id'];?>"><button class="buy-btn">Buy Now</button></a>
            </div>
      
            <?php } ?>
        </div>
      </section>


    <!--Banner-->
    <section id="banner" class="my-5 py-5"> 
      <div class="container">
        <h4>MID SEASON'S SALE</h4>
        <h1>Autumn Collection</h1>
        <button class="text-uppercase" onclick="location.href='shop.php'">shop now</button>
      </div>
    </section>
      
      
    <!--Clothes-->
    <section id="clothes" class="my-5">
      <div class="container text-center mt-5">
        <h3>Dresses & Coats</h3>
        <hr class="mx-auto">
        <p>Here You Can Check Out Our Amazing Clothes</p>
      </div>
    
      <div class="container-fluid">
        <div class="row mx-auto">
          <div class="product text-center col-lg-3 col-md-6 col-sm-12">
            <div class="image-container">
              <img class="img-fluid" src="assets/imgs/clothes1.jpg" />
            </div>
            <div class="star">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <h5 class="p-name">Men Coat</h5>
            <h4 class="p-price">Rs 2000</h4>
            <a href="single_product.php?product_id=5"><button class="buy-btn">Buy Now</button></a>
          </div>
    
          <div class="product text-center col-lg-3 col-md-6 col-sm-12">
            <div class="image-container">
              <img class="img-fluid" src="assets/imgs/clothes2.jpg" />
            </div>
            <div class="star">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <h5 class="p-name">Red Dress</h5>
            <h4 class="p-price">Rs 1000</h4>
            <a href="single_product.php?product_id=6"><button class="buy-btn">Buy Now</button></a>
          </div>
    
          <div class="product text-center col-lg-3 col-md-6 col-sm-12">
            <div class="image-container">
              <img class="img-fluid" src="assets/imgs/clothes3.jpg" />
            </div>
            <div class="star">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <h5 class="p-name">Women Casual Coat</h5>
            <h4 class="p-price">Rs 2000</h4>
            <a href="single_product.php?product_id=7"><button class="buy-btn">Buy Now</button></a>
          </div>
    
          <div class="product text-center col-lg-3 col-md-6 col-sm-12">
            <div class="image-container">
              <img class="img-fluid" src="assets/imgs/clothes4.jpg" />
            </div>
            <div class="star">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <h5 class="p-name">Stylish Coat</h5>
            <h4 class="p-price">Rs 3000</h4>
            <a href="single_product.php?product_id=8"><button class="buy-btn">Buy Now</button></a>
          </div>
    
        </div>
      </div>
    </section>

      <!--Brand Story-->
<section class="brand-story">
    <div class="container">
        <div class="brand-story-header">
            <h2>Our Story</h2>
            <p>Learn about the mission that drives us to bring old-money elegance to life.</p>
        </div>
        <div class="brand-story-content">
            <div class="story-text">
                <h3>Our Journey</h3>
                <p>At <strong>Evercart</strong>, we began with a singular vision: to make refined style accessible to everyone. 
                Founded in <strong>Mauritius</strong>, our journey has always been fueled by the desire to bring luxury closer 
                to the everyday person. Inspired by the elegance of <strong>Old Money</strong>, we sought to challenge the idea that 
                true sophistication must come at a high price.</p>
                <p>Over the years, we've stayed true to our mission—to offer timeless, affordable luxury for those 
                who appreciate fine taste. Our commitment to making style attainable for all is at the heart of everything 
                we do, from curating our collections to designing an exceptional experience for you.</p>
                <p>Looking ahead, we're excited to continue offering more ways to bring classic elegance to your life. 
                Join us on our journey and see how <strong>Evercart</strong> can redefine your everyday style.</p>
            </div>
            <div class="story-image">
                <img src="assets/imgs/teamwork.jpg" alt="Teamwork and collaboration at Evercart">
            </div>
        </div>
        <div class="call-to-action">
            <h4>Why Choose Us?</h4>
            <p>We believe in quality, transparency, and service. When you shop with us, you are not just getting a product 
            — you are getting a partnership built on trust.</p>
            <a href="shop.php" class="cta-button">Start Shopping</a>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html> 
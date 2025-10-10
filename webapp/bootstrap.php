<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Shop - Bootstrap</title>

  <!-- Bootstrap CSS (comment out to see plain HTML) -->
  <link href="./dist/styles.css" rel="stylesheet">
</head>
<body>

  <!-- NAVBAR -->
 <div id="navbarContainer"></div>
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(function() {
    $("#navbarContainer").load("navbar.html");
  });
</script>

  <!-- HERO -->
  <header class="position-relative text-center text-white py-5" 
        style="background:url('images/flowersbg.jpg') center/cover no-repeat;">
  
  <!-- Dark overlay -->
  <div class="position-absolute top-0 start-0 w-100 h-100" 
       style="background: rgba(0, 0, 0, 0.5);"></div>

  <!-- Content -->
  <div class="container position-relative">
    <h1 class="display-4">Welcome to Daisy Daze</h1>
    <p class="lead">Color your days with <i class="heroFlower">Flowers</i></p>
  </div>
</header>


  <!-- PRODUCTS -->
  <section class="py-5">
    <div class="container">
      <h2 class="text-center mb-4">Our Featured Products</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100">
            <img src="images/rose.jpg" class="card-img-top" alt="Roses">
          <div class="card-body text-center">
            <h5 class="card-title">Red Roses</h5>
            <p class="card-text">₱499 – Perfect for romantic moments.</p>
            <a href="./cart.html" class="btn btn-cart">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100">
            <img src="images/sunflowers.webp" class="card-img-top" alt="Sunflowers">
            <div class="card-body text-center">
              <h5 class="card-title">Sunflowers</h5>
              <p class="card-text">₱399 – Brighten up any room.</p>
              <a href="./cart.html" class="btn btn-cart">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100">
            <img src="images/daisies.jpg" class="card-img-top" alt="Daisies">
            <div class="card-body text-center">
              <h5 class="card-title">Daisies</h5>
              <p class="card-text">₱299 – Cheerful and bright.</p>
              <a href="./cart.html" class="btn btn-cart">Add to Cart</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">&copy; 2024 Daisy Daze. All rights reserved.</p>
</footer>


</body>
</html>

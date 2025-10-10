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

  <!-- Product List -->
  <section class="container py-5">
    <h2 class="text-center mb-4">Our Flower Collection</h2>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card">
          <img src="images/tulips.jpg" class="card-img-top" alt="Tulips">
          <div class="card-body text-center">
            <h5 class="card-title">Tulips</h5>
            <p class="card-text">₱459 - Elegant and vibrant</p>
            <a href="./cart.html" class="btn btn-cart">Add to Cart</a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card">
          <img src="images/daffodil.jpg" class="card-img-top" alt="Daffodils">
          <div class="card-body text-center">
            <h5 class="card-title">Daffodils</h5>
            <p class="card-text">₱300 - Bright and cheerful</p>
            <a href="./cart.html" class="btn btn-cart">Add to Cart</a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card">
          <img src="images/carnation.jpg" class="card-img-top" alt="Carnations">
          <div class="card-body text-center">
            <h5 class="card-title">Carnations</h5>
            <p class="card-text">₱350 - Sweet and fragrant</p>
            <a href="./cart.html" class="btn btn-cart">Add to Cart</a>
          </div>
        </div>
      </div>
        <div class="col-md-3">
        <div class="card">
          <img src="images/hydrangea.jpg" class="card-img-top" alt="Hydrangeas">
          <div class="card-body text-center">
            <h5 class="card-title">Hydrangeas</h5>
            <p class="card-text">₱400 - Lush and full</p>
            <a href="./cart.html" class="btn btn-cart">Add to Cart</a>
          </div>
        </div>
      </div>
    </div>
    
     <nav aria-label="Product pages">
      <ul class="pagination justify-content-center mt-4">
        <li class="page-item disabled">
          <a class="page-link" href="#" aria-label="Previous">
            <span aria-hidden="true">&laquo;</span>
          </a>
        </li>
        <li class="page-item active"><a class="page-link" href="./product.html">1</a></li>
        <li class="page-item"><a class="page-link" href="./product2.html">2</a></li>
        <li class="page-item">
          <a class="page-link" href="./product2.html" aria-label="Next">
            <span aria-hidden="true">&raquo;</span>
          </a>
        </li>
      </ul>
    </nav>

  </div>
</section>

<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">&copy; 2024 Daisy Daze. All rights reserved.</p>
</footer>

</body>
</html>

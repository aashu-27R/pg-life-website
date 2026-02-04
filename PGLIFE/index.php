<?php
  session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Best PG's in Mumbai | PG Life</title>

    <link href="css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://use.fontawesome.com/releases/v5.11.2/css/all.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="css/common.css" rel="stylesheet" />
    <link href="css/index.css" rel="stylesheet" />
</head>

<body>
  <!-- Header Section -->
  <?php require "./includes/header.php"; ?>

  <div id="loading">
  </div>

  <div class="container-fluid pg-search-container">
    <div class="row justify-content-center mb-3 text-white">
      <div class="col-auto">
        <h2>&nbsp Happiness per Square Foot</h2>
      </div>
    </div>
    <!-- Search Bar -->
    <form class="" action="property_list.php" method="GET">
      <div class="row justify-content-center">
        <div class="col-md-6 col-sm-8">
          <div class="input-group md-form form-sm form-2 pl-0">
            <input name="city" class="form-control my-0 py-1 red-border" type="text" placeholder="Enter your city to search for PGs" aria-label="Search">
            <div class="input-group-append">
              <button type="submit" class="btn btn-dark">
                <!-- <span class="input-group-text red lighten-3" id="basic-text1"> -->
                  <i class="fas fa-search text-grey" aria-hidden="true"></i>
                <!-- </span> -->
              </button>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>

  <div class="feature-section">
    <div class="container">
      <div class="feature-header">
        <h2>All the comfort of home, without the hassle</h2>
        <p>Smart filters, verified listings, and amenities that make your stay feel premium.</p>
      </div>
      <div class="feature-grid">
        <div class="feature-card">
          <img src="./img/amenities/wifi.svg" alt="Fast Wi-Fi">
          <h5>Fast Wi-Fi</h5>
          <p>Stream, study, and work without dropouts.</p>
        </div>
        <div class="feature-card">
          <img src="./img/amenities/cctv.svg" alt="Secure Access">
          <h5>Secure Access</h5>
          <p>24x7 monitored spaces with smart entry.</p>
        </div>
        <div class="feature-card">
          <img src="./img/amenities/dining.svg" alt="Healthy Meals">
          <h5>Healthy Meals</h5>
          <p>Nutritious dining plans to power your day.</p>
        </div>
        <div class="feature-card">
          <img src="./img/amenities/parking.svg" alt="Parking">
          <h5>Parking</h5>
          <p>Safe two-wheeler and four-wheeler zones.</p>
        </div>
      </div>
    </div>
  </div>

  <div class="showcase-section">
    <div class="container">
      <div class="showcase-header">
        <h2>Popular stays right now</h2>
        <p>Handpicked PGs with top ratings and quick move-in dates.</p>
      </div>
      <div class="showcase-grid">
        <div class="showcase-card">
          <img src="./img/properties/1/1d4f0757fdb86d5f.jpg" alt="Sunrise PG">
          <div class="showcase-body">
            <h5>Sunrise PG</h5>
            <span>Modern rooms · Metro access</span>
          </div>
        </div>
        <div class="showcase-card">
          <img src="./img/properties/1/46ebbb537aa9fb0a.jpg" alt="Lotus Living">
          <div class="showcase-body">
            <h5>Lotus Living</h5>
            <span>Quiet neighborhood · Power backup</span>
          </div>
        </div>
        <div class="showcase-card">
          <img src="./img/properties/1/eace7b9114fd6046.jpg" alt="Urban Nest">
          <div class="showcase-body">
            <h5>Urban Nest</h5>
            <span>Breakfast included · 5 min to campus</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="city-container">
    <div class="city-caption">
      <h2>Major Cities</h2>
    </div>
    <div class="city-box">

      <div class="city-img">
        <a href="property_list.php?city=Delhi">
          <img src="./img/delhi.png" alt="Delhi">
        </a>
      </div>
      <div class="city-img">
        <a href="property_list.php?city=Mumbai">
          <img src="./img/mumbai.png" alt="Mumbai">
        </a>
      </div>
      <div class="city-img">
        <a href="property_list.php?city=Hyderabad">
          <img src="./img/hyderabad.png" alt="Hyderabad">
        </a>
      </div>
      <div class="city-img">
        <a href="property_list.php?city=Bengaluru">
          <img src="./img/bangalore.png" alt="Bengaluru">
        </a>
      </div>

    </div>
  </div>

  <!-- Modal Pages -->
  <?php require "./includes/signup_modal.php"; ?>
  <?php require "./includes/login_modal.php" ?>


  <!-- Footer -->
  <?php require "./includes/footer.php" ?>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script type="text/javascript" src="/js/bootstrap.min.js"></script>
  <script type="text/javascript" src="/js/common.js"></script>
</body>

</html>

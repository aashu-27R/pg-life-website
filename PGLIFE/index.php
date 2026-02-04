<?php
  session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PG Life | Curated Stays</title>

    <link href="css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://use.fontawesome.com/releases/v5.11.2/css/all.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="css/common.css" rel="stylesheet" />
    <link href="css/index.css" rel="stylesheet" />
</head>

<body>
  <?php require "./includes/header.php"; ?>

  <div id="loading"></div>

  <section class="hero">
    <div class="hero-rail">
      <div class="hero-rail-line"></div>
      <div class="hero-rail-copy">
        <span class="hero-tag">Curated PG Living</span>
        <h1>Live close to campus, work, and the city’s best energy.</h1>
        <p>Handpicked PGs with reliable Wi‑Fi, healthy meals, and safe communities. Book with confidence and move in faster.</p>
        <form class="hero-search" action="property_list.php" method="GET">
          <input name="city" type="text" placeholder="Search by city (Hyderabad, Mumbai, Delhi)" required>
          <button type="submit">Find your stay</button>
        </form>
        <div class="hero-metrics">
          <div>
            <h3>1.2k+</h3>
            <span>Verified beds</span>
          </div>
          <div>
            <h3>4.6/5</h3>
            <span>Average rating</span>
          </div>
          <div>
            <h3>24/7</h3>
            <span>Support desk</span>
          </div>
        </div>
      </div>
    </div>
    <div class="hero-gallery">
      <div class="hero-card tall">
        <img src="./img/properties/1/1d4f0757fdb86d5f.jpg" alt="Bright PG rooms">
      </div>
      <div class="hero-card">
        <img src="./img/properties/1/46ebbb537aa9fb0a.jpg" alt="Modern study space">
      </div>
      <div class="hero-card wide">
        <img src="./img/properties/1/eace7b9114fd6046.jpg" alt="Comfortable lounges">
      </div>
      <div class="hero-note">
        <h4>Move‑in ready</h4>
        <p>Zero brokerage, curated amenities, flexible schedules.</p>
      </div>
    </div>
  </section>

  <section class="editorial">
    <div class="editorial-left">
      <h2>Why students and professionals love PG Life</h2>
      <p>We verify listings, surface the best rooms, and give you clear pricing — so you can focus on settling in, not chasing landlords.</p>
      <div class="editorial-list">
        <div>
          <h5>Verified listings</h5>
          <p>Every PG is checked for safety, hygiene, and amenities.</p>
        </div>
        <div>
          <h5>Flexible stays</h5>
          <p>Weekly, monthly, or semester-long stays with fair policies.</p>
        </div>
        <div>
          <h5>Community first</h5>
          <p>Meet like‑minded flatmates and unlock shared experiences.</p>
        </div>
      </div>
    </div>
    <div class="editorial-right">
      <div class="editorial-strip">
        <img src="./img/amenities/wifi.svg" alt="WiFi">
        <span>Fast Wi‑Fi</span>
      </div>
      <div class="editorial-strip">
        <img src="./img/amenities/cctv.svg" alt="Security">
        <span>Secure access</span>
      </div>
      <div class="editorial-strip">
        <img src="./img/amenities/dining.svg" alt="Meals">
        <span>Healthy meals</span>
      </div>
      <div class="editorial-strip">
        <img src="./img/amenities/powerbackup.svg" alt="Backup">
        <span>Power backup</span>
      </div>
    </div>
  </section>

  <section class="city-section">
    <div class="city-header">
      <h2>Top cities</h2>
      <p>Explore curated PGs in the cities with the strongest student and tech communities.</p>
    </div>
    <div class="city-grid">
      <a class="city-tile" href="property_list.php?city=Delhi">
        <img src="./img/delhi.png" alt="Delhi">
        <span>Delhi</span>
      </a>
      <a class="city-tile" href="property_list.php?city=Mumbai">
        <img src="./img/mumbai.png" alt="Mumbai">
        <span>Mumbai</span>
      </a>
      <a class="city-tile" href="property_list.php?city=Hyderabad">
        <img src="./img/hyderabad.png" alt="Hyderabad">
        <span>Hyderabad</span>
      </a>
      <a class="city-tile" href="property_list.php?city=Bengaluru">
        <img src="./img/bangalore.png" alt="Bengaluru">
        <span>Bengaluru</span>
      </a>
    </div>
  </section>

  <?php require "./includes/signup_modal.php"; ?>
  <?php require "./includes/login_modal.php"; ?>
  <?php require "./includes/footer.php"; ?>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script type="text/javascript" src="/js/bootstrap.min.js"></script>
  <script type="text/javascript" src="/js/common.js"></script>
</body>

</html>

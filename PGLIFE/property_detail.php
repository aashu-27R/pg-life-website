<?php
session_start();

function api_get_json($url) {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($status >= 200 && $status < 300 && $response) {
            return json_decode($response, true);
        }
        return null;
    }

    $response = @file_get_contents($url);
    if ($response === false) {
        return null;
    }
    return json_decode($response, true);
}

if (!isset($_GET['property_id'])) {
    header('location: index.php');
    exit();
}

$propertyId = $_GET['property_id'];
$detailResponse = api_get_json('http://localhost:4003/listings/' . urlencode($propertyId));
$listing = $detailResponse['listing'] ?? null;

if (!$listing) {
    header('location: index.php');
    exit();
}

$reviewsResponse = api_get_json('http://localhost:4005/reviews?propertyId=' . urlencode($propertyId));
$summaryResponse = api_get_json('http://localhost:4005/reviews/summary?propertyId=' . urlencode($propertyId));
$reviews = $reviewsResponse['reviews'] ?? [];
$summary = $summaryResponse['summary'] ?? ['average' => 0, 'count' => 0];

$pg_name = $listing['name'];
$pg_address = $listing['address'];
$pg_city = $listing['city'];
$pg_description = $listing['description'] ?: 'A cozy and secure PG stay with all essential amenities.';
$pg_rent = (int) $listing['rent'];
$pg_rating_overall = (float) ($summary['average'] ?? 0);
$review_count = (int) ($summary['count'] ?? 0);
$gender_allowed = $listing['gender'] ?? 'any';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($pg_name); ?> | PG Life</title>

    <link href="css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://use.fontawesome.com/releases/v5.11.2/css/all.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="/css/common.css" rel="stylesheet" />
    <link href="/css/property_detail.css" rel="stylesheet" />
</head>

<body>
  <?php require './includes/header.php'; ?>

  <div id="loading"></div>

  <nav aria-label="breadcrumb">
      <ol class="breadcrumb py-2">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="property_list.php?city=<?php echo urlencode($pg_city); ?>"><?php echo htmlspecialchars($pg_city); ?></a></li>
          <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($pg_name); ?></li>
      </ol>
  </nav>

  <div id="property-images" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
        <li data-target="#property-images" data-slide-to="0" class="active"></li>
        <li data-target="#property-images" data-slide-to="1"></li>
        <li data-target="#property-images" data-slide-to="2"></li>
    </ol>
    <div class="carousel-inner">
        <div class="carousel-item active"><img class="d-block w-100" src="img/properties/1/1d4f0757fdb86d5f.jpg" alt="slide"></div>
        <div class="carousel-item"><img class="d-block w-100" src="img/properties/1/46ebbb537aa9fb0a.jpg" alt="slide"></div>
        <div class="carousel-item"><img class="d-block w-100" src="img/properties/1/eace7b9114fd6046.jpg" alt="slide"></div>
    </div>
    <a class="carousel-control-prev" href="#property-images" role="button" data-slide="prev"><span class="carousel-control-prev-icon"></span></a>
    <a class="carousel-control-next" href="#property-images" role="button" data-slide="next"><span class="carousel-control-next-icon"></span></a>
  </div>

  <div class="property-summary page-container">
    <div class="row no-gutters justify-content-between">
      <div class="star-container" title="<?php echo htmlspecialchars((string) $pg_rating_overall); ?>">
        <?php for ($i = 0; $i < 5; $i++) { ?>
          <?php if ($i < floor($pg_rating_overall)) { ?><i class="fas fa-star"></i><?php } else { ?><i class="far fa-star"></i><?php } ?>
        <?php } ?>
      </div>
      <div class="interested-container">
        <i class="fas fa-heart"></i>
        <div class="interested-text"><?php echo $review_count; ?> reviews</div>
      </div>
    </div>

    <div class="detail-container">
      <div class="property-name"><?php echo htmlspecialchars($pg_name); ?></div>
      <div class="property-address"><?php echo htmlspecialchars($pg_address); ?>, <?php echo htmlspecialchars($pg_city); ?></div>
      <div class="property-gender">
        <?php if ($gender_allowed === 'male') { ?><img src="img/male.png" alt="male" /><?php } elseif ($gender_allowed === 'female') { ?><img src="img/female.png" alt="female" /><?php } else { ?><img src="img/unisex.png" alt="any" /><?php } ?>
      </div>
    </div>

    <div class="row no-gutters align-items-center">
      <div class="rent-container col-md-4">
        <div class="rent">Rs <?php echo $pg_rent; ?>/-</div>
        <div class="rent-unit">per month</div>
      </div>
      <div class="button-container col-md-8 text-right">
        <button id="book-now-btn" class="btn btn-primary">Book Now</button>
      </div>
    </div>
  </div>

  <div class="property-amenities page-container mt-4">
    <h1>Amenities</h1>
    <div class="row">
      <div class="col-md-3 amenity-container"><img src="img/amenities/wifi.svg" alt="wifi"/> High-speed WiFi</div>
      <div class="col-md-3 amenity-container"><img src="img/amenities/cctv.svg" alt="cctv"/> CCTV Security</div>
      <div class="col-md-3 amenity-container"><img src="img/amenities/dining.svg" alt="dining"/> Dining Area</div>
      <div class="col-md-3 amenity-container"><img src="img/amenities/powerbackup.svg" alt="power"/> Power Backup</div>
    </div>
    <p class="mt-3"><?php echo htmlspecialchars($pg_description); ?></p>
  </div>

  <div class="property-testimonials page-container">
    <h1>Reviews</h1>
    <hr />
    <?php if (!empty($reviews)) { ?>
      <?php foreach ($reviews as $review) { ?>
        <div class="testimonial-block">
          <div class="testimonial-image-container"><img class="testimonial-img" src="img/man.png" alt="user"></div>
          <div class="testimonial-text"><i class="fa fa-quote-left" aria-hidden="true"></i><p><?php echo htmlspecialchars($review['comment'] ?: 'Great stay, clean rooms and smooth move-in.'); ?></p></div>
          <div class="testimonial-name">Rating: <?php echo (int) $review['rating']; ?>/5</div>
        </div>
      <?php } ?>
    <?php } else { ?>
      <div class="testimonial-block">
        <div class="testimonial-text"><p>No reviews yet. Be the first to review this property.</p></div>
      </div>
    <?php } ?>

    <div class="mt-4">
      <button id="add-review-btn" class="btn btn-primary">Add Review</button>
    </div>
  </div>

  <?php require './includes/signup_modal.php'; ?>
  <?php require './includes/login_modal.php'; ?>
  <?php require './includes/footer.php'; ?>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script type="text/javascript" src="/js/bootstrap.min.js"></script>
  <script type="text/javascript" src="/js/common.js"></script>
  <script>
    (function () {
      const propertyId = <?php echo json_encode($propertyId); ?>;
      const STORAGE_KEY = 'pgLifeAuth';

      const getToken = () => {
        try {
          const auth = JSON.parse(localStorage.getItem(STORAGE_KEY));
          return auth && auth.token ? auth.token : null;
        } catch (err) {
          return null;
        }
      };

      const callApi = async (url, payload) => {
        const token = getToken();
        if (!token) {
          alert('Please login first.');
          return;
        }

        const response = await fetch(url, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            Authorization: 'Bearer ' + token
          },
          body: JSON.stringify(payload)
        });

        const data = await response.json();
        if (!response.ok) {
          throw new Error((data.error && data.error.message) || 'Request failed');
        }
        return data;
      };

      const bookingBtn = document.getElementById('book-now-btn');
      if (bookingBtn) {
        bookingBtn.addEventListener('click', async () => {
          const moveInDate = prompt('Enter move-in date (YYYY-MM-DD):', '2026-03-01');
          if (!moveInDate) return;
          try {
            await callApi('http://localhost:4004/bookings', { propertyId, moveInDate });
            alert('Booking request created successfully.');
          } catch (err) {
            alert(err.message);
          }
        });
      }

      const reviewBtn = document.getElementById('add-review-btn');
      if (reviewBtn) {
        reviewBtn.addEventListener('click', async () => {
          const rating = prompt('Give rating between 1 and 5:', '5');
          if (!rating) return;
          const comment = prompt('Write a short review:', 'Great stay!');
          try {
            await callApi('http://localhost:4005/reviews', { propertyId, rating: Number(rating), comment });
            alert('Review submitted. Refresh the page to view it.');
          } catch (err) {
            alert(err.message);
          }
        });
      }
    })();
  </script>
</body>
</html>

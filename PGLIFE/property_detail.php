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
$pg_description = $listing['description'] ?: 'A calm, well‑managed PG with thoughtful amenities.';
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

  <section class="detail-hero">
    <div class="detail-hero-text">
      <span class="detail-tag"><?php echo htmlspecialchars($pg_city); ?> · Verified stay</span>
      <h1><?php echo htmlspecialchars($pg_name); ?></h1>
      <p><?php echo htmlspecialchars($pg_address); ?>, <?php echo htmlspecialchars($pg_city); ?></p>
      <div class="detail-meta">
        <span><?php echo number_format($pg_rating_overall, 1); ?> ★</span>
        <span><?php echo $review_count; ?> reviews</span>
        <span><?php echo ucfirst($gender_allowed); ?> only</span>
      </div>
    </div>
    <div class="detail-hero-media">
      <img src="img/properties/1/1d4f0757fdb86d5f.jpg" alt="<?php echo htmlspecialchars($pg_name); ?>">
      <img src="img/properties/1/46ebbb537aa9fb0a.jpg" alt="<?php echo htmlspecialchars($pg_name); ?>">
      <img src="img/properties/1/eace7b9114fd6046.jpg" alt="<?php echo htmlspecialchars($pg_name); ?>">
    </div>
  </section>

  <section class="detail-layout">
    <div class="detail-main">
      <div class="detail-block">
        <h2>About this stay</h2>
        <p><?php echo htmlspecialchars($pg_description); ?></p>
      </div>

      <div class="detail-block">
        <h2>Amenities</h2>
        <div class="amenity-grid">
          <div><img src="img/amenities/wifi.svg" alt="wifi"/> High-speed WiFi</div>
          <div><img src="img/amenities/cctv.svg" alt="cctv"/> CCTV security</div>
          <div><img src="img/amenities/dining.svg" alt="dining"/> Dining area</div>
          <div><img src="img/amenities/powerbackup.svg" alt="backup"/> Power backup</div>
        </div>
      </div>

      <div class="detail-block">
        <h2>Reviews</h2>
        <div class="review-grid">
          <?php if (!empty($reviews)) { ?>
            <?php foreach ($reviews as $review) { ?>
              <div class="review-card">
                <strong><?php echo (int) $review['rating']; ?>/5</strong>
                <p><?php echo htmlspecialchars($review['comment'] ?: 'Comfortable and clean stay.'); ?></p>
              </div>
            <?php } ?>
          <?php } else { ?>
            <div class="review-card">
              <p>No reviews yet. Be the first to share your experience.</p>
            </div>
          <?php } ?>
        </div>
        <button id="add-review-btn" class="btn btn-primary">Add Review</button>
      </div>
    </div>

    <aside class="detail-aside">
      <div class="booking-card">
        <h3>Rs <?php echo $pg_rent; ?>/month</h3>
        <p>Move-in ready rooms with verified safety checks.</p>
        <button id="book-now-btn" class="btn btn-primary">Book now</button>
        <div class="booking-meta">
          <span>Instant confirmation</span>
          <span>No brokerage fee</span>
        </div>
      </div>
      <div class="booking-card alt">
        <h4>Need help?</h4>
        <p>Talk to our stay advisors for a custom shortlist.</p>
        <button class="btn btn-outline">Chat with us</button>
      </div>
    </aside>
  </section>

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

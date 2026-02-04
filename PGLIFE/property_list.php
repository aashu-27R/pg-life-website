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

if (!isset($_GET['city'])) {
    header('location: index.php');
    exit();
}

$city = ucwords(strtolower(trim($_GET['city'])));
$filter = $_GET['filter'] ?? null;

$listApi = 'http://localhost:4003/listings?' . http_build_query([
    'city' => $city,
    'limit' => 100
]);
$listResponse = api_get_json($listApi);
$listings = $listResponse['listings'] ?? [];

if ($filter === 'rent_desc') {
    usort($listings, fn($a, $b) => $b['rent'] <=> $a['rent']);
} elseif ($filter === 'rent_asc') {
    usort($listings, fn($a, $b) => $a['rent'] <=> $b['rent']);
} elseif ($filter === 'rating_desc') {
    usort($listings, fn($a, $b) => strcmp($b['id'], $a['id']));
}

$sampleImages = [
    'img/properties/1/1d4f0757fdb86d5f.jpg',
    'img/properties/1/46ebbb537aa9fb0a.jpg',
    'img/properties/1/eace7b9114fd6046.jpg'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PGs in <?php echo htmlspecialchars($city); ?> | PG Life</title>

    <link href="/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://use.fontawesome.com/releases/v5.11.2/css/all.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="css/common.css" rel="stylesheet" />
    <link href="css/property_list.css" rel="stylesheet" />
</head>

<body>
  <?php require './includes/header.php'; ?>

  <div id="loading"></div>

  <section class="list-hero">
    <div class="list-hero-copy">
      <span class="list-tag">Curated in <?php echo htmlspecialchars($city); ?></span>
      <h1>Find the calmest corners to live, study, and reset.</h1>
      <p>We handpick PGs with clean rooms, reliable Wi‑Fi, and honest pricing. Filters help you move fast.</p>
    </div>
    <div class="list-hero-card">
      <div>
        <h3><?php echo count($listings); ?>+</h3>
        <span>Stays listed</span>
      </div>
      <div>
        <h3>24/7</h3>
        <span>Support team</span>
      </div>
      <div>
        <h3>Zero</h3>
        <span>Brokerage</span>
      </div>
    </div>
  </section>

  <section class="filter-row">
    <a href="property_list.php?city=<?php echo urlencode($city); ?>&filter=rent_desc" class="filter-chip">
      Highest rent
    </a>
    <a href="property_list.php?city=<?php echo urlencode($city); ?>&filter=rent_asc" class="filter-chip">
      Lowest rent
    </a>
    <a href="property_list.php?city=<?php echo urlencode($city); ?>&filter=rating_desc" class="filter-chip">
      Newest
    </a>
  </section>

  <section class="listing-grid">
    <?php if (!empty($listings)) { ?>
      <?php foreach ($listings as $index => $listing) {
        $image = $sampleImages[$index % count($sampleImages)];
        $gender = $listing['gender'] ?? 'any';
        $summary = api_get_json('http://localhost:4005/reviews/summary?propertyId=' . urlencode($listing['id']));
        $avg = $summary['summary']['average'] ?? 0;
        $count = $summary['summary']['count'] ?? 0;
      ?>
        <article class="listing-card">
          <div class="listing-media">
            <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($listing['name']); ?>" />
            <span class="listing-badge"><?php echo htmlspecialchars(ucfirst($gender)); ?></span>
          </div>
          <div class="listing-body">
            <div class="listing-head">
              <h3><?php echo htmlspecialchars($listing['name']); ?></h3>
              <span><?php echo number_format((int) $listing['rent']); ?> /mo</span>
            </div>
            <p><?php echo htmlspecialchars($listing['address']); ?></p>
            <div class="listing-meta">
              <div>
                <strong><?php echo number_format((float) $avg, 1); ?></strong>
                <span><?php echo (int) $count; ?> reviews</span>
              </div>
              <a class="btn btn-primary" href="property_detail.php?property_id=<?php echo urlencode($listing['id']); ?>">View stay</a>
            </div>
          </div>
        </article>
      <?php } ?>
    <?php } else { ?>
      <div class="no-results">
        <h2>No PGs listed yet in <?php echo htmlspecialchars($city); ?>.</h2>
        <p>Seed a few listings or explore a different city.</p>
      </div>
    <?php } ?>
  </section>

  <?php require './includes/signup_modal.php'; ?>
  <?php require './includes/login_modal.php'; ?>
  <?php require './includes/footer.php'; ?>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script type="text/javascript" src="/js/bootstrap.min.js"></script>
  <script type="text/javascript" src="/js/common.js"></script>
</body>
</html>

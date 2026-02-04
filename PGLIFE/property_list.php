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
    <title>Best PG's in <?php echo htmlspecialchars($city); ?> | PG Life</title>

    <link href="/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://use.fontawesome.com/releases/v5.11.2/css/all.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="css/common.css" rel="stylesheet" />
    <link href="css/property_list.css" rel="stylesheet" />

    <style>
      .filter-link, .filter-link:hover {
        text-decoration: none;
        color: inherit;
      }
    </style>
</head>

<body>
  <?php require './includes/header.php'; ?>

  <div id="loading"></div>

  <nav aria-label="breadcrumb">
      <ol class="breadcrumb py-2">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($city); ?></li>
      </ol>
  </nav>

  <section class="list-hero">
    <div class="container">
      <div class="list-hero-content">
        <h1>Stays in <?php echo htmlspecialchars($city); ?></h1>
        <p>Discover colorful, fully-managed PGs with modern amenities and quick move-in.</p>
      </div>
    </div>
  </section>

  <div class="page-container">
    <div class="filter-bar row justify-content-around">
        <div class="col-auto">
            <a class="filter-link" href="property_list.php?city=<?php echo urlencode($city); ?>&filter=rent_desc">
              <img src="img/desc.png" alt="sort-rent-desc" />
              <span>Highest rent first</span>
            </a>
        </div>
        <div class="col-auto">
            <a class="filter-link" href="property_list.php?city=<?php echo urlencode($city); ?>&filter=rent_asc">
              <img src="img/asc.png" alt="sort-rent-asc" />
              <span>Lowest rent first</span>
            </a>
        </div>
        <div class="col-auto">
            <a class="filter-link" href="property_list.php?city=<?php echo urlencode($city); ?>&filter=rating_desc">
              <img src="img/desc.png" alt="sort-rating-desc" />
              <span>Newest</span>
            </a>
        </div>
    </div>

    <?php if (!empty($listings)) { ?>
      <?php foreach ($listings as $index => $listing) {
        $image = $sampleImages[$index % count($sampleImages)];
        $gender = $listing['gender'] ?? 'any';
        $summary = api_get_json('http://localhost:4005/reviews/summary?propertyId=' . urlencode($listing['id']));
        $avg = $summary['summary']['average'] ?? 0;
        $count = $summary['summary']['count'] ?? 0;
        $fullStars = (int) floor($avg);
      ?>
        <div class="property-card row">
            <div class="image-container col-md-4">
                <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($listing['name']); ?>" />
            </div>
            <div class="content-container col-md-8">
                <div class="row no-gutters justify-content-between">
                    <div class="star-container" title="<?php echo htmlspecialchars((string) $avg); ?>">
                        <?php for ($i = 0; $i < 5; $i++) { ?>
                            <?php if ($i < $fullStars) { ?><i class="fas fa-star"></i><?php } else { ?><i class="far fa-star"></i><?php } ?>
                        <?php } ?>
                    </div>
                    <div class="interested-container">
                        <i class="fas fa-heart"></i>
                        <div class="interested-text"><?php echo (int) $count; ?> reviews</div>
                    </div>
                </div>
                <div class="detail-container">
                    <div class="property-name"><?php echo htmlspecialchars($listing['name']); ?></div>
                    <div class="property-address"><?php echo htmlspecialchars($listing['address']); ?></div>
                    <div class="property-gender">
                        <?php if ($gender === 'male') { ?><img src="img/male.png" alt="male" /><?php } elseif ($gender === 'female') { ?><img src="img/female.png" alt="female" /><?php } else { ?><img src="img/unisex.png" alt="any" /><?php } ?>
                    </div>
                </div>
                <div class="row no-gutters">
                    <div class="rent-container col-6">
                        <div class="rent">Rs <?php echo (int) $listing['rent']; ?>/-</div>
                        <div class="rent-unit">per month</div>
                    </div>
                    <div class="button-container col-6">
                        <a href="property_detail.php?property_id=<?php echo urlencode($listing['id']); ?>" class="btn btn-primary">View</a>
                    </div>
                </div>
            </div>
        </div>
      <?php } ?>
    <?php } else { ?>
      <div class="no-pg mx-4 my-5">
        <h2>Currently, there are no PGs in <?php echo htmlspecialchars($city); ?> listed yet.</h2>
        <hr>
        <p>Try another city, or create a new listing from the admin API flow.</p>
      </div>
    <?php } ?>
  </div>

  <?php require './includes/signup_modal.php'; ?>
  <?php require './includes/login_modal.php'; ?>
  <?php require './includes/footer.php'; ?>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script type="text/javascript" src="/js/bootstrap.min.js"></script>
  <script type="text/javascript" src="/js/common.js"></script>
</body>
</html>

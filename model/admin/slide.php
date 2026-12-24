<?php
    require_once __DIR__ . '/connect.php';

    $slides = [];
    if (isset($conn)) {
        $sql = "SELECT id, image, status FROM slides WHERE status = 3 ORDER BY id ASC";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $slides[] = $row;
            }
            mysqli_free_result($result);
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Carousel Dynamic</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

 <style>
  body {
    background: #eef2f6; /* Nền trang dịu để khung slide tách hẳn ra */
  }

  .container h2 {
    color: #0f172a;
    font-weight: 700;
    margin-bottom: 16px;
  }

  #myCarousel {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 14px 34px rgba(15, 23, 42, 0.16);
    border: 1px solid #cbd5e1;
    background: #ffffff;
  }

  .carousel-inner .item {
    height: 360px;
    background: #ffffff;
  }

  .carousel-inner .item img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 28px;
    margin: 0 auto;
  }

  /* Chấm indicator nổi hơn trên nền trắng */
  .carousel-indicators li {
    border-color: #334155;
    background: rgba(51, 65, 85, 0.25);
  }
  .carousel-indicators .active {
    background: #d9534f;
    border-color: #d9534f;
  }

  /* Nút trái/phải gọn và rõ hơn */
  .carousel-control.left,
  .carousel-control.right {
    background-image: none;
    color: #0f172a;
    opacity: 0.75;
    text-shadow: none;
  }
  .carousel-control:hover {
    opacity: 1;
    color: #d9534f;
  }
</style>
</head>
<body>

<div class="container">
  <h2>Carousel Example</h2>

  <?php if (!empty($slides)): ?>
    <div id="myCarousel" class="carousel slide" data-ride="carousel">
      <!-- Indicators -->
      <ol class="carousel-indicators">
        <?php foreach ($slides as $i => $slide): ?>
          <li data-target="#myCarousel" data-slide-to="<?php echo $i; ?>" class="<?php echo $i === 0 ? 'active' : ''; ?>"></li>
        <?php endforeach; ?>
      </ol>

      <!-- Wrapper for slides -->
      <div class="carousel-inner">
        <?php foreach ($slides as $i => $slide): ?>
          <?php
            $img = trim((string)$slide['image']);
            if ($img !== '' && strpos($img, '../') !== 0) {
                $img = '../' . ltrim($img, '/');
            }
          ?>
          <div class="item <?php echo $i === 0 ? 'active' : ''; ?>">
            <img src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>"
                 alt="Slide <?php echo (int)$slide['id']; ?>"
                 style="width:100%;">
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Left and right controls -->
      <a class="left carousel-control" href="#myCarousel" data-slide="prev">
        <span class="glyphicon glyphicon-chevron-left"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a class="right carousel-control" href="#myCarousel" data-slide="next">
        <span class="glyphicon glyphicon-chevron-right"></span>
        <span class="sr-only">Next</span>
      </a>
    </div>
  <?php else: ?>
    <p>Chưa có slide nào để hiển thị.</p>
  <?php endif; ?>
</div>

</body>
</html>
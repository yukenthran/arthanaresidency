<?php
$servername = "localhost";
$username   = "u845421989_resort"; 
$password   = "RESORt123@"; 
$dbname     = "u845421989_resort";

// Database connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

// Handle booking form
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $checkin  = $_POST['checkin'] ?? '';
    $checkout = $_POST['checkout'] ?? '';
    $rooms    = $_POST['rooms'] ?? 0;
    $adults   = $_POST['adults'] ?? 0;
    $children = $_POST['children'] ?? 0;
    $email    = $_POST['email'] ?? '';
    $phone    = $_POST['phone'] ?? '';
    $room_no  = $_POST['room_no'] ?? '';
    $price    = $_POST['price'] ?? 0;

    $stmt = $conn->prepare("INSERT INTO bookings 
        (checkin, checkout, rooms, adults, children, email, phone, room_no, price) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiiisssi", 
        $checkin, $checkout, $rooms, $adults, $children, 
        $email, $phone, $room_no, $price
    );

    if ($stmt->execute()) {
        echo "<script>alert('✅ Booking saved successfully!');</script>";
    } else {
        echo "<script>alert('❌ Error: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}

/* ===== Load 8 cards from room_rates ===== */
$room_cards = [];
$res = $conn->query("SELECT room_no, price, discount_type, discount_value, net_amount 
                     FROM room_rates ORDER BY room_no ASC LIMIT 8");
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        // Image sets (3 per room)
        $images = [];
       if ($row['room_no'] == 101) $images = ["/gallery assets/single.JPG","/gallery assets/singlebathroom.JPG","/gallery assets/single3.JPG"];
if ($row['room_no'] == 102) $images = ["/gallery assets/single.JPG","/gallery assets/single2.JPG","/gallery assets/single3.JPG"];
if ($row['room_no'] == 103) $images = ["/gallery assets/single2.JPG","/gallery assets/single.JPG","/gallery assets/singlebathroom.JPG"];
if ($row['room_no'] == 104) $images = ["/gallery assets/single3.JPG","/gallery assets/singlebathroom.JPG","/gallery assets/single.JPG"];
if ($row['room_no'] == 105) $images = ["/gallery assets/Deluxe.JPG","/gallery assets/dulexbathroom.JPG","/gallery assets/Deluxe3.JPG"];
if ($row['room_no'] == 106) $images = ["/gallery assets/Deluxe2.JPG","/gallery assets/Deluxe.JPG","/gallery assets/dulexbathroom.JPG"];
if ($row['room_no'] == 107) $images = ["/gallery assets/Suite.JPG","/gallery assets/Suite1.JPG","/gallery assets/suitebathrom1.JPG"];
if ($row['room_no'] == 112) $images = ["/gallery assets/Suite1.JPG","/gallery assets/suitebathroom2.JPG","/gallery assets/Suite2.JPG"];

        $room_cards[] = [
            'room_no'  => $row['room_no'],
            'images'   => $images,
            'price'    => $row['price'],
            'discount' => $row['discount_value'],
            'net'      => $row['net_amount'],
            'type'     => $row['discount_type']
        ];
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Room Grid</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Inter',sans-serif;}
    .navbar-custom{background-color:#007bff;}
    .navbar-brand{font-size:1.5rem;font-weight:bold;color:#fff;}
    .nav-link{color:#ffffff !important;font-weight:500;margin-left:20px;}
    .nav-link:hover{text-decoration:underline;}
    .room-card img{border-radius:10px;object-fit:cover;height:200px;width:100%;}
    .badge-discount{background-color:#ff6b00;color:#fff;font-size:0.75rem;padding:0.3rem 0.6rem;border-radius:0.3rem;}
    .feature-icons{font-size:0.9rem;color:#555;}
    .price{font-weight:bold;font-size:1.2rem;}
    .btn-book{background-color:#0066ff;color:#fff;font-weight:600;}
    .btn-book:hover{background-color:#0052cc;}
    .footer{background-color:#032b5a;color:#fff;padding:60px 0;}
    .footer a{color:#cbd5e1;text-decoration:none;}
    .footer a:hover{color:#ffffff;}
    .footer .footer-logo{display:flex;align-items:center;gap:10px;}
    .footer .footer-logo img{width:40px;}
    .footer .footer-description{margin:20px 0;color:#cbd5e1;font-size:15px;line-height:1.6;}
    .social-icons a{display:inline-block;margin-right:10px;color:#cfcccc;font-size:24px;}
    .social-icons a:hover{color:#ff0000;}
    .footer .list-unstyled li{margin-bottom:12px;}
    .footer .contact i{width:25px;}
    @media (max-width:767.98px){.footer{text-align:center;}.footer .footer-logo{justify-content:center;}.footer .social-icons{justify-content:center;}}
    .modal-content{border-radius:15px;padding:30px;}
    .modal-header{border-bottom:none;text-align:center;width:100%;display:block;}
    .form-control{border-radius:10px;}
    .btn-primary{border-radius:10px;padding:8px 20px;}
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
      <a class="navbar-brand" href="#"><img class="rounded-2" src="/assets/WhatsApp Image 2025-08-16 at 11.46.28_7f3c1635.jpg" alt="" style="width: 50px; height: 50px;"></a>
        <h5 class="mb-0 fw-bold"  style="color:white;">Arthana Residency Hotel</h5>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="/index.html">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="/gallery/gallery.html">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="about/about.html">About us</a></li>
          <li class="nav-item"><a class="nav-link" href="contact/contact.html">Contact us</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container py-5">
    <div class="row g-4">
      <?php foreach($room_cards as $r): ?>
      <div class="col-md-6 col-lg-3">
        <div class="room-card">
          <!-- Carousel -->
          <div id="carousel<?= $r['room_no'] ?>" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
              <?php foreach($r['images'] as $i => $img): ?>
                <div class="carousel-item <?= $i===0?'active':'' ?>">
                  <img src="<?= $img ?>" alt="Room <?= $r['room_no'] ?>" class="d-block w-100"/>
                </div>
              <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carousel<?= $r['room_no'] ?>" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carousel<?= $r['room_no'] ?>" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
            </button>
          </div>

          <div class="mt-2">
            <?php if($r['type']==='%'): ?>
              <span class="badge-discount"><i class="fa fa-tags"></i> <?= $r['discount'] ?>% OFF</span>
            <?php else: ?>
              <span class="badge-discount"><i class="fa fa-tags"></i> ₹<?= $r['discount'] ?> OFF</span>
            <?php endif; ?>
            <h6 class="fw-bold mt-2">Deluxe Room No. <?= $r['room_no'] ?></h6>
            <div class="feature-icons mb-2">
              <i class="fa fa-bed"></i> Queen Bed &nbsp;&nbsp;
              <i class="fa fa-wifi"></i> Free WiFi &nbsp;&nbsp;
              <i class="fa fa-snowflake"></i> AC
            </div>
            <div class="mb-2">
              <del class="text-muted">₹<?= $r['price'] ?></del>
              <span class="price">₹<?= $r['net'] ?></span> <small>/ night</small>
            </div>
            <button type="button" class="btn btn-book w-100" 
                    data-bs-toggle="modal"
                    data-bs-target="#bookingModal"
                    data-room="<?= $r['room_no'] ?>"
                    data-price="<?= $r['net'] ?>">
              Book Now
            </button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Booking Modal -->
  <div class="modal fade" id="bookingModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content text-center">
        <div class="modal-header">
          <h5 class="modal-title w-100">Request to book</h5>
        </div>
        <div class="modal-body">
          <form method="post">
            <input type="hidden" name="checkin" value="<?php echo $_GET['checkin'] ?? ''; ?>">
            <input type="hidden" name="checkout" value="<?php echo $_GET['checkout'] ?? ''; ?>">
            <input type="hidden" name="rooms" value="<?php echo $_GET['rooms'] ?? ''; ?>">
            <input type="hidden" name="adults" value="<?php echo $_GET['adults'] ?? ''; ?>">
            <input type="hidden" name="children" value="<?php echo $_GET['children'] ?? ''; ?>">
            <input type="hidden" name="room_no" id="modalRoomNo">
            <input type="hidden" name="price" id="modalPrice">

            <div class="mb-3 text-start">
              <label for="email" class="form-label">E-Mail</label>
              <input type="email" class="form-control" name="email" placeholder="example@gmail.com" required>
            </div>
            <div class="mb-3 text-start">
              <label for="phone" class="form-label">Phone</label>
              <input type="tel" class="form-control" name="phone" placeholder="123-456-7890" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>

    <!-- footer -->
    <section>
        <footer class="footer">
            <div class="container">
                <div class="row gy-5">
                    <!-- Column 1 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-logo">
                            <img src="/assets/WhatsApp Image 2025-08-16 at 11.46.28_7f3c1635.jpg" alt="Logo" />
                            <h5 class="mb-0 fw-bold">Arthana Residency Hotel</h5>
                        </div>
                        <p class="footer-description">
                        <pre>
                            
                            
                        </pre>
                        </p>
                        <div class="social-icons">
                            <a href="https://www.facebook.com"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.twitter.com"><i class="fab fa-twitter"></i></a>
                            <a href="https://www.instagram.com"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-6"></div>

                    <div class="col-lg-2 col-md-6">
                        <h6 class="fw-bold mb-3">Pages</h6>
                        <ul class="list-unstyled">
                            <li ><a  href="/index.html">Home</a></li>
                            <li ><a  href="/gallery/gallery.html">Gallery</a></li>
                            <li ><a  href="about/about.html">About us</a></li>
                            <li ><a  href="contact/contact.html">Contact us</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <h6 class="fw-bold mb-3">Contact</h6>
                        <ul class="list-unstyled contact">
                            <li class="mb-2"><i class="fas fa-phone"></i>+91 63801 66754  +91 95669 92118</li>
                            <li class="mb-2"><i class="fas fa-envelope"></i> arathanaresidency @gmail.com</li>
                            <li><i class="fas fa-map-marker-alt"></i> No 4 /144/ 39, Dhali Road, Pallapalayam, Udumalpet, 642 112, Tiruppir Dt.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
    </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const bookingModal = document.getElementById('bookingModal');
    bookingModal.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget;
      const roomNo = button.getAttribute('data-room');
      const price = button.getAttribute('data-price');
      document.getElementById('modalRoomNo').value = roomNo;
      document.getElementById('modalPrice').value = price;
    });
  </script>
</body>
</html>

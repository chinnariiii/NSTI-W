<?php
// DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "college_db");

if (!$conn) {
    die("<div class='alert alert-danger m-3'>Critical Server Error: Local database link down.</div>");
}

$msg = "";
$msg_type = "";

// FORM SUBMIT HANDLING WITH SANITIZATION
if (isset($_POST['submit'])) {
    $name    = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email   = mysqli_real_escape_string($conn, trim($_POST['email']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        $sql = "INSERT INTO contacts(name, email, subject, message) 
                VALUES('$name', '$email', '$subject', '$message')";

        if (mysqli_query($conn, $sql)) {
            $msg = "Inquiry Sent Successfully! Our administrative staff will contact you shortly.";
            $msg_type = "success";
        } else {
            $msg = "Internal pipeline transmission error. Please attempt submission again.";
            $msg_type = "danger";
        }
    } else {
        $msg = "Validation Error: All tracking query fields are strictly mandatory.";
        $msg_type = "warning";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us & FAQ | NSTI-Women College</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
  --primary-blue: #001f5c;
  --accent-yellow: #ffb400;
  --accent-yellow-hover: #e09e00;
  --bg-light: #f5f7fb;
  --transition-smooth: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}

body {
  font-family: 'Poppins', sans-serif;
  background-color: var(--bg-light);
  color: #333;
}

/* TOP BAR */
.top-bar {
  background-color: var(--primary-blue);
  color: #fff;
  font-size: 13px;
  padding: 8px 0;
  border-bottom: 1px solid rgba(255,255,255,0.1);
}
.top-bar a {
  color: rgba(255, 255, 255, 0.85);
  text-decoration: none;
  transition: var(--transition-smooth);
}
.top-bar a:hover {
  color: var(--accent-yellow);
}

/* NAVBAR */
.navbar {
  background: #ffffff !important;
  padding: 15px 0;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
}
.navbar-brand {
  font-weight: 700;
  font-size: 24px;
  color: var(--primary-blue) !important;
  letter-spacing: -0.5px;
}
.navbar-brand span {
  color: var(--accent-yellow);
}
.nav-link {
  color: #444 !important;
  margin: 0 8px;
  font-weight: 500;
  transition: var(--transition-smooth);
  position: relative;
}
.nav-link::after {
  content: '';
  position: absolute;
  width: 0;
  height: 2px;
  bottom: -4px;
  left: 0;
  background-color: var(--accent-yellow);
  transition: var(--transition-smooth);
}
.nav-link:hover::after, .nav-link.active::after {
  width: 100%;
}
.nav-link:hover, .nav-link.active {
  color: var(--primary-blue) !important;
}

/* HERO SECTION */
.hero {
  height: 40vh;
  background: linear-gradient(rgba(0, 20, 70, 0.75), rgba(0, 20, 70, 0.85)), url('https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=1920') center/cover no-repeat;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: white;
}
.hero h1 {
  font-size: calc(2rem + 2vw);
  font-weight: 700;
  margin-bottom: 10px;
}
.hero p {
  font-size: calc(1rem + 0.2vw);
  color: rgba(255,255,255,0.85);
}

/* CONTACT INFO CARDS */
.contact-section {
  padding: 60px 0 30px 0;
}
.contact-box {
  background: white;
  padding: 35px 25px;
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.02);
  border: 1px solid rgba(0,0,0,0.03);
  text-align: center;
  height: 100%;
  transition: var(--transition-smooth);
}
.contact-box:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 25px rgba(0, 31, 92, 0.06);
}
.contact-box .icon-wrapper {
  width: 60px;
  height: 60px;
  background: rgba(0, 31, 92, 0.05);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px auto;
  font-size: 24px;
  color: var(--primary-blue);
}
.contact-box h4 {
  font-weight: 600;
  color: var(--primary-blue);
  margin-bottom: 12px;
}

/* FORM SECTION */
.form-section {
  background: white;
  padding: 40px;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.02);
  border: 1px solid rgba(0,0,0,0.03);
}
.form-section h3 {
  font-weight: 700;
  color: var(--primary-blue);
}
.form-control {
  padding: 12px 16px;
  border-radius: 8px;
  background-color: #f8fafc;
  border: 1px solid #e2e8f0;
}
.form-control:focus {
  background-color: #fff;
  border-color: var(--accent-yellow);
  box-shadow: 0 0 0 3px rgba(255, 180, 0, 0.15);
}
.btn-custom {
  background-color: var(--primary-blue);
  color: white;
  padding: 14px 30px;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  width: 100%;
  transition: var(--transition-smooth);
}
.btn-custom:hover {
  background-color: var(--accent-yellow);
  color: #000;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(255, 180, 0, 0.2);
}

/* FAQ ACCORDION INTERFACE UI */
.faq-container-block .accordion-item {
  border-radius: 12px !important;
  border: 1px solid #e2e8f0 !important;
  overflow: hidden;
  margin-bottom: 12px;
}
.faq-container-block .accordion-button:not(.collapsed) {
  background-color: rgba(0, 31, 92, 0.03);
  color: var(--primary-blue);
  box-shadow: none;
}
.faq-container-block .accordion-button:focus {
  box-shadow: none;
}

/* MAP WRAPPER */
.map-section iframe {
  width: 100%;
  height: 380px;
  border: none;
  border-radius: 16px;
  box-shadow: 0 10px 25px rgba(0, 31, 92, 0.04);
}

/* FOOTER */
footer {
  background: var(--primary-blue);
  color: rgba(255, 255, 255, 0.8);
  padding: 50px 0 20px 0;
  margin-top: 60px;
}
footer h4 {
  color: #fff;
  font-weight: 700;
}
  footer a.social-link {
  color: rgba(255,255,255,0.7);
  font-size: 18px;
  width: 40px;
  height: 40px;
  line-height: 40px;
  display: inline-block;
  background: rgba(255,255,255,0.05);
  border-radius: 50%;
  margin: 0 6px;
  text-align: center;
  transition: var(--transition-smooth);
}
footer a.social-link:hover {
  color: #000;
  background-color: var(--accent-yellow);
  transform: translateY(-3px);
}
</style>
</head>

<body>

<div class="top-bar d-none d-sm-block">
  <div class="container d-flex justify-content-between align-items-center">
    <div>
      <span class="me-3"><i class="bi bi-telephone-fill text-warning me-1"></i> +91 9876543210</span>
      <span><i class="bi bi-envelope-fill text-warning me-1"></i> info@nstiwomen.com</span>
    </div>
    <div>
      <a href="index.html" class="fw-medium"><i class="bi bi-house-door-fill me-1"></i> Return Home</a>
    </div>
  </div>
</div>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.html">NSTI-<span>Women</span></a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center mb-3 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
        <li class="nav-item"><a class="nav-link" href="courses.html">Trades</a></li>
        <li class="nav-item"><a class="nav-link" href="events.html">Events</a></li>
        <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="hero">
  <div class="hero-content">
    <h1>Contact Us</h1>
    <p>We are here to help you build your future</p>
  </div>
</section>

<section class="contact-section">
  <div class="container">
    <div class="row g-4">
      
      <div class="col-md-4">
        <div class="contact-box">
          <div class="icon-wrapper"><i class="bi bi-geo-alt-fill"></i></div>
          <h4>Our Address</h4>
          <p class="text-muted mb-0">
            National Skill Training Institute for Women,<br>
            Shivam Road, Vidyanagar,<br>
            Hyderabad, Telangana - 500007
          </p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="contact-box">
          <div class="icon-wrapper"><i class="bi bi-telephone-fill"></i></div>
          <h4>Call Us</h4>
          <p class="text-muted mb-0">
            +91 9876543210<br>
            040 - 29701475
          </p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="contact-box">
          <div class="icon-wrapper"><i class="bi bi-envelope-fill"></i></div>
          <h4>Email Us</h4>
          <p class="text-muted mb-0">
            info@nstiwomen.com<br>
            admissions@nstiwomen.com
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="py-4">
  <div class="container">
    <div class="row align-items-stretch g-4">

      <div class="col-lg-6 d-none d-lg-block">
        <div class="contact-image h-100">
          <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1200" alt="College Students On Campus" class="rounded-4 w-100 h-100 shadow-sm" style="object-fit: cover;">
        </div>
      </div>

      <div class="col-lg-6">
        <div class="form-section h-100 d-flex flex-column justify-content-center">
          <h3 class="mb-2">Send Us a Message</h3>
          <p class="text-muted small mb-4">Have questions about admissions or active trades? Send your inquiry records instantly.</p>

          <?php if ($msg != ""): ?>
            <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
              <div class="d-flex align-items-center">
                <i class="bi <?php echo ($msg_type === 'success') ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?> me-2 fs-5"></i>
                <div><?php echo $msg; ?></div>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          <?php endif; ?>

          <form method="POST" class="needs-validation" novalidate>
            <div class="row g-3">
              <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Your Full Name" required>
              </div>
              <div class="col-md-6">
                <input type="email" name="email" class="form-control" placeholder="Your Email Address" required>
              </div>
            </div>

            <div class="my-3">
              <input type="text" name="subject" class="form-control" placeholder="Inquiry Topic / Subject" required>
            </div>

            <div class="mb-4">
              <textarea name="message" rows="4" class="form-control" placeholder="Write your specific questions here..." required></textarea>
            </div>

            <button type="submit" name="submit" class="btn-custom text-uppercase tracking-wide">
              Send Message <i class="bi bi-send ms-2"></i>
            </button>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="py-5 bg-white border-top border-bottom mt-5">
  <div class="container faq-container-block">
    <div class="text-center mb-5">
      <h3 class="fw-bold" style="color: var(--primary-blue);">Frequently Asked Questions</h3>
      <div class="mx-auto bg-warning" style="height: 3px; width: 50px; margin-top: 10px;"></div>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="accordion" id="faqAccordionLayout">
          
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                What is the structural difference between CTS and CITS programs?
              </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordionLayout">
              <div class="accordion-body text-muted small">
                CTS (Craftsmen Training Scheme) provides baseline technical certifications targeting direct entry employment. CITS (Craft Instructor Training Scheme) is specifically structured for prospective trainers aiming to work as instructors inside industrial training institutes.
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                Are there secure hostel facilities available for outstation candidates?
              </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordionLayout">
              <div class="accordion-body text-muted small">
                Yes, NSTI-Women provides fully secure on-campus hostel housing complete with modern amenities, student mess systems, and 24/7 facility monitoring checkpoints.
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>


<footer class="text-center text-md-start">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-6 text-center text-md-start">
                <h4 class="mb-1">NSTI-Women</h4>
                <p class="small text-white-50 mb-0">Under Ministry of Skill Development & Entrepreneurship (MSDE).</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <div class="mb-2">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="row text-white-50 small align-items-center">
            <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                <p class="mb-0">&copy; 2026 National Skill Training Institute for Women. All Rights Reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="mb-0 tracking-wide text-white-50" style="font-size: 12px; letter-spacing: 0.5px;">
                    Designed By: <span class="text-white fw-medium">Hemanth</span> &amp; <span class="text-white fw-medium">Manvitha</span>
                </p>
            </div>
        </div>
    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})()
</script>

</body>
</html>
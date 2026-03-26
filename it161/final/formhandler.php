<?php

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: booking.html');
    exit();
}

$name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
$email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
$phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
$service = isset($_POST['service']) ? htmlspecialchars(trim($_POST['service'])) : '';
$contact_method = isset($_POST['contact_method']) ? htmlspecialchars(trim($_POST['contact_method'])) : '';
$event_date = isset($_POST['event_date']) ? htmlspecialchars(trim($_POST['event_date'])) : '';
$comments = isset($_POST['comments']) ? htmlspecialchars(trim($_POST['comments'])) : '';

$extras = '';
if (!empty($_POST['extras']) && is_array($_POST['extras'])) {
    $safe_extras = array_map(function ($item) {
        return htmlspecialchars(trim($item));
    }, $_POST['extras']);
    $extras = implode(', ', $safe_extras);
}

$to = "Lorraine.Hlungwane@Seattlecolleges.edu";
$subject = "New Makeup Booking Request";

$message = "New Booking Request

Name: $name
Email: $email
Phone: $phone

Service Requested: $service
Preferred Contact Method: $contact_method
Additional Services: $extras
Preferred Date: $event_date

Message:
$comments
";

$headers = "From: $email\r\n";
$headers .= "Reply-To: $email\r\n";

@mail($to, $subject, $message, $headers);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Thank You | Lorraine's Luxe Beauty</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
</head>

<body>

<div id="top"></div>

<div id="wrapper">

<header>
<a href="index.html">
<img src="images/logo.png" alt="Lorraine's Luxe Beauty Logo" class="logo-img">
</a>
</header>

<nav>
<ul>
<li><a href="index.html">Home</a></li>
<li class="nav-divider">♥</li>
<li><a href="about.html">About</a></li>
<li class="nav-divider">♥</li>
<li><a href="services.html">Services</a></li>
<li class="nav-divider">♥</li>
<li><a href="gallery.html">Gallery</a></li>
<li class="nav-divider">♥</li>
<li><a href="booking.html">Booking</a></li>
<li class="nav-divider">♥</li>
<li><a href="contact.html">Contact</a></li>
</ul>
</nav>

<div class="main-aside">

<main class="main-580">

<h2>Thank You for Your Booking Request</h2>

<p>Thank you <strong><?php echo $name ? $name : 'for your submission'; ?></strong>. Your request has been successfully submitted.</p>

<p>We will review your request and contact you soon to confirm your appointment.</p>

<p><strong>Service:</strong> <?php echo $service ? $service : 'Not selected'; ?></p>
<p><strong>Preferred Contact Method:</strong> <?php echo $contact_method ? $contact_method : 'Not selected'; ?></p>
<p><strong>Additional Services:</strong> <?php echo $extras ? $extras : 'None selected'; ?></p>
<p><strong>Preferred Appointment Date:</strong> <?php echo $event_date ? $event_date : 'Not provided'; ?></p>

<br>

<a href="index.html" class="btn">Return Home</a>

</main>

<aside class="aside-340">

<h3>&#10022; Request Received</h3>

<p>
Your booking request has been sent to Lorraine’s Luxe Beauty.
You will receive a response once your appointment availability
has been confirmed.
</p>

<a href="booking.html" class="aside-cta">Back to Booking</a>

</aside>

</div>

<footer>

<p class="footer-logo">Lorraine&#8217;s Luxe Beauty</p>

<ul>
<li>&copy; 2026 Lorraine Hlungwane</li>
<li>Web Design by Lorraine Hlungwane</li>
<li><a href="terms.html">Terms &amp; Conditions</a></li>
<li><a href="../index.html">Back to Portal</a></li>
</ul>

</footer>

</div>

</body>
</html>
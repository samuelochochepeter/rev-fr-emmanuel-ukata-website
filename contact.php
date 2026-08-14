<?php
include 'includes/header.php';

$msg = "";

if($_SERVER['REQUEST_METHOD']=="POST"){

    $name = clean($_POST['name']);
    $email = clean($_POST['email']);
    $subject = clean($_POST['subject']);
    $message = clean($_POST['message']);

    $stmt = $pdo->prepare("INSERT INTO messages(name,email,subject,message)
                           VALUES(?,?,?,?)");

    $stmt->execute([$name,$email,$subject,$message]);

    $msg = "Thank you for contacting Rev. Fr. Dr. Emmanuel Ukata. Your message has been received successfully.";
}
?>

<!-- HERO -->

<section class="contact-hero">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-7">

<span class="hero-badge">

<i class="bi bi-envelope-paper-heart-fill"></i>

CONTACT & INVITATIONS

</span>

<h1>

Contact

<span>

Rev. Fr. Dr. Emmanuel Ukata

</span>

</h1>

<p>

For Retreats, Conferences, Parish Missions,

Book Launches, Academic Lectures,

Seminars and Spiritual Direction.

</p>

<div class="hero-buttons">

<a href="#contactForm" class="btn btn-gold btn-lg">

<i class="bi bi-send-fill"></i>

Send Message

</a>

<a href="books.php" class="btn btn-outline-light btn-lg">

<i class="bi bi-book"></i>

Browse Books

</a>

</div>

</div>

<div class="col-lg-5 text-center">

        <img src="./images/Fr Emma.png"
     class="img-fluid hero-priest"
     alt="Rev. Fr. Emmanuel Ukata">

        </div>

</div>

</div>

</section>



<!-- CONTACT CARDS -->

<section class="contact-info-section">

<div class="container">

<div class="row g-4">

<div class="col-md-6 col-lg-3">

<div class="info-card">

<div class="icon">

<i class="bi bi-geo-alt-fill"></i>

</div>

<h5>Office</h5>

<p>

C/O. St Stephen's Asase

North Bank

Makurdi

Benue State

Nigeria

</p>

</div>

</div>



<div class="col-md-6 col-lg-3">

<div class="info-card">

<div class="icon">

<i class="bi bi-telephone-fill"></i>

</div>

<h5>Phone</h5>

<p>

+234 703 051 8160

<br>

+234 907 842 8975

</p>

</div>

</div>



<div class="col-md-6 col-lg-3">

<div class="info-card">

<div class="icon">

<i class="bi bi-envelope-fill"></i>

</div>

<h5>Email</h5>

<p>

eukata7777@gmail.com

</p>

</div>

</div>



<div class="col-md-6 col-lg-3">

<div class="info-card">

<div class="icon">

<i class="bi bi-whatsapp"></i>

</div>

<h5>WhatsApp</h5>

<p>

Chat Directly

</p>

<a

href="https://wa.me/2347030518160"

target="_blank"

class="btn btn-success btn-sm">

Open WhatsApp

</a>

</div>

</div>

</div>

</div>

</section>



<!-- CONTACT FORM -->

<section class="contact-form-section py-5">

<div class="container">

<div class="row">

<div class="col-lg-7">

<div class="contact-form-card" id="contactForm">

<h2>

<i class="bi bi-chat-left-dots-fill text-warning"></i>

Send a Message

</h2>

<p>

Complete the form below and you will receive a response shortly.

</p>

<?php

if($msg){

echo '<div class="alert alert-success">'.$msg.'</div>';

}

?>

<form method="POST">

<div class="row">

<div class="col-md-6">

<div class="mb-4">

<label>

Full Name

</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-person"></i>

</span>

<input

type="text"

name="name"

class="form-control"

required>

</div>

</div>

</div>

<div class="col-md-6">

<div class="mb-4">

<label>

Email Address

</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-envelope"></i>

</span>

<input

type="email"

name="email"

class="form-control"

required>

</div>

</div>

</div>

</div>

<div class="mb-4">

<label>

Subject

</label>

<div class="input-group">

<span class="input-group-text">

<i class="bi bi-bookmark-fill"></i>

</span>

<input

type="text"

name="subject"

class="form-control"

required>

</div>

</div>

<div class="mb-4">

<label>

Message

</label>

<textarea

name="message"

class="form-control"

rows="7"

required></textarea>

</div>

<button class="btn btn-gold btn-lg">

<i class="bi bi-send-fill"></i>

Send Message

</button>

</form>

</div>

</div>

<div class="col-lg-5">

<div class="booking-card">

<h2>

Invite Rev. Fr. Emmanuel

</h2>

<p>

Available for:

</p>

<ul>

<li><i class="bi bi-check-circle-fill"></i> Priests' Retreats</li>

<li><i class="bi bi-check-circle-fill"></i> Religious Retreats</li>

<li><i class="bi bi-check-circle-fill"></i> Parish Missions</li>

<li><i class="bi bi-check-circle-fill"></i> Conferences</li>

<li><i class="bi bi-check-circle-fill"></i> Book Launches</li>

<li><i class="bi bi-check-circle-fill"></i> Academic Lectures</li>

<li><i class="bi bi-check-circle-fill"></i> Spiritual Direction</li>

</ul>

<a

href="mailto:eukata7777@gmail.com"

class="btn btn-outline-gold w-100">

Book an Invitation

</a>

</div>

</div>

</div>

</div>

</section>

<!-- ===============================
GOOGLE MAP
================================ -->

<section class="map-section">

    <div class="container-fluid p-0">

        <iframe
            src="https://maps.google.com/maps?q=North%20Bank%20Makurdi&t=&z=14&ie=UTF8&iwloc=&output=embed"
            width="100%"
            height="500"
            style="border:0;"
            loading="lazy"
            allowfullscreen>
        </iframe>

    </div>

</section>


<!-- ===============================
WHY CONTACT
================================ -->

<section class="why-contact py-5">

<div class="container">

<div class="text-center mb-5">

<span class="section-subtitle">

WHY CONTACT REV. FR. DR. EMMANUEL UKATA

</span>

<h2 class="display-5 fw-bold">

Serving the Church Through Faith,

Scholarship and Evangelization

</h2>

</div>

<div class="row g-4">

<div class="col-lg-4">

<div class="service-card">

<div class="service-icon">

<i class="bi bi-book-half"></i>

</div>

<h4>Academic Lectures</h4>

<p>

Invite Rev. Fr. Emmanuel for keynote speeches,

seminars, conferences, workshops and

academic presentations.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="service-card">

<div class="service-icon">

<i class="bi bi-cross"></i>

</div>

<h4>Retreat Ministry</h4>

<p>

Available for priests' retreats,

religious congregations,

parish missions,

days of recollection

and spiritual renewal.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="service-card">

<div class="service-icon">

<i class="bi bi-journal-richtext"></i>

</div>

<h4>Books & Publications</h4>

<p>

Learn about his books,

research publications,

journal articles

and theological writings.

</p>

</div>

</div>

</div>

</div>

</section>



<!-- ===============================
STATISTICS
================================ -->

<section class="contact-stats">

<div class="container">

<div class="row text-center">

<div class="col-md-3">

<div class="stat-item">

<h2>27+</h2>

<p>Published Books</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-item">

<h2>76+</h2>

<p>Retreats Preached</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-item">

<h2>16+</h2>

<p>Research Publications</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-item">

<h2>10</h2>

<p>Academic Qualifications</p>

</div>

</div>

</div>

</div>

</section>



<!-- ===============================
OFFICE HOURS
================================ -->

<section class="office-hours py-5">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

      <img src="./images/Fr_Emma_office.png"

      class="img-fluid rounded shadow-lg"

      alt="Office">

</div>

<div class="col-lg-6">

<span class="section-subtitle">

OFFICE INFORMATION

</span>

<h2 class="fw-bold mb-4">

Office Hours & Response Time

</h2>

<table class="table table-borderless office-table">

<tr>

<td>Monday - Friday</td>

<td>9:00 AM - 5:00 PM</td>

</tr>

<tr>

<td>Saturday</td>

<td>Appointment Only</td>

</tr>

<tr>

<td>Sunday</td>

<td>Pastoral Activities</td>

</tr>

<tr>

<td>Email Response</td>

<td>Within 24-48 Hours</td>

</tr>

<tr>

<td>WhatsApp</td>

<td>Quick Response</td>

</tr>

</table>

</div>

</div>

</div>

</section>



<!-- ===============================
CALL TO ACTION
================================ -->

<section class="cta-contact">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-8">

<h2>

Let's Journey Together in Faith,

Knowledge and Service.

</h2>

<p>

Whether you wish to invite Rev. Fr. Emmanuel

for a retreat,

conference,

academic lecture,

or spiritual formation,

we would be delighted to hear from you.

</p>

</div>

<div class="col-lg-4 text-lg-end">

<a href="mailto:eukata7777@gmail.com"

class="btn btn-light btn-lg">

<i class="bi bi-envelope-paper"></i>

Contact Now

</a>

</div>

</div>

</div>

</section>

<!-- ===============================
FAQ SECTION
================================ -->

<section class="faq-section py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<span class="section-subtitle">
FREQUENTLY ASKED QUESTIONS
</span>

<h2 class="display-5 fw-bold">
How Can We Help You?
</h2>

<p class="text-muted">
Find answers to some of the most common enquiries.
</p>

</div>

<div class="accordion shadow" id="faqAccordion">

<div class="accordion-item">

<h2 class="accordion-header">

<button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">

Can I invite Rev. Fr. Emmanuel for a retreat?

</button>

</h2>

<div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">

<div class="accordion-body">

Yes. Retreats, parish missions, recollections, conferences and spiritual formation programmes are welcomed.

</div>

</div>

</div>

<div class="accordion-item">

<h2 class="accordion-header">

<button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">

How can I purchase his books?

</button>

</h2>

<div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">

<div class="accordion-body">

Visit the Books page to explore available titles and publication details.

</div>

</div>

</div>

<div class="accordion-item">

<h2 class="accordion-header">

<button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">

How quickly are enquiries answered?

</button>

</h2>

<div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">

<div class="accordion-body">

Most enquiries receive a response within 24–48 hours.

</div>

</div>

</div>

</div>

</div>

</section>



<!-- ===============================
LATEST BOOKS PREVIEW
================================ -->

<section class="latest-books py-5">

<div class="container">

<div class="text-center mb-5">

<span class="section-subtitle">
PUBLICATIONS
</span>

<h2 class="display-5 fw-bold">

Recent Books

</h2>

</div>

<div class="row">

<div class="col-md-4">

<div class="book-preview">

<img src="images/book1.jpg" class="img-fluid">

<h5 class="mt-3">

Metaphysics and Human Existence

</h5>

</div>

</div>

<div class="col-md-4">

<div class="book-preview">

<img src="images/book2.jpg" class="img-fluid">

<h5 class="mt-3">

The Mystery of Faith

</h5>

</div>

</div>

<div class="col-md-4">

<div class="book-preview">

<img src="images/book3.jpg" class="img-fluid">

<h5 class="mt-3">

Christian Anthropology

</h5>

</div>

</div>

</div>

</div>

</section>



<!-- ===============================
FLOATING WHATSAPP
================================ -->

<a href="https://wa.me/2347030518160"

class="floating-whatsapp"

target="_blank">

<i class="bi bi-whatsapp"></i>

</a>



<!-- ===============================
BACK TO TOP
================================ -->

<button id="topBtn">

<i class="bi bi-arrow-up"></i>

</button>

<?php include 'includes/footer.php'; ?>
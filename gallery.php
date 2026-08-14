<?php include 'includes/header.php'; ?>

<!-- =========================================
GALLERY HERO
========================================== -->

<section class="gallery-hero">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-7">

<span class="hero-badge">

<i class="bi bi-images"></i>

PHOTO GALLERY

</span>

<h1>

Moments of

<span class="gold-text">

Faith,

Service & Ministry

</span>

</h1>

<p class="hero-text">

Explore memorable moments from the priestly ministry,
academic life,
retreats,
conferences,
book launches,
parish celebrations,
and pastoral activities of

Rev. Fr. Dr. Emmanuel Ukata.

</p>

<div class="hero-buttons">

<a href="contact.php"

class="btn btn-gold btn-lg">

Invite Fr. Emmanuel

</a>

<a href="books.php"

class="btn btn-outline-light btn-lg">

Browse Books

</a>

</div>

</div>

<div class="col-lg-5 text-center">

<img

src="images/Fr Emma.png"

class="img-fluid hero-priest"

alt="Gallery Hero">

</div>

</div>

</div>

</section>



<!-- =========================================
STATISTICS
========================================== -->

<section class="hero-stats">

<div class="container">

<div class="row text-center">

<div class="col-lg-3 col-md-6 mb-4">

<div class="hero-stat-card">

<i class="bi bi-camera-fill"></i>

<h2>500+</h2>

<p>Ministry Photos</p>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="hero-stat-card">

<i class="bi bi-cross"></i>

<h2>76+</h2>

<p>Retreats & Conferences</p>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="hero-stat-card">

<i class="bi bi-book-half"></i>

<h2>27</h2>

<p>Published Books</p>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="hero-stat-card">

<i class="bi bi-people-fill"></i>

<h2>1000+</h2>

<p>Lives Impacted</p>

</div>

</div>

</div>

</div>

</section>



<!-- =========================================
INTRODUCTION
========================================== -->

<section class="py-5">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-5">

<img

src="images/gallery/gallery-intro.jpg"

class="img-fluid rounded-4 shadow-lg"

alt="Gallery">

</div>

<div class="col-lg-7">

<span class="section-subtitle">

PHOTO COLLECTION

</span>

<h2 class="section-title">

A Visual Journey Through Ministry

</h2>

<p>

Every photograph tells a story of faith,
service,
leadership,
education,
and evangelization.

This gallery captures some of the most memorable moments
from Rev. Fr. Emmanuel Ukata's priestly life and mission.

</p>

<p>

From celebrating the Holy Eucharist
to teaching in lecture halls,
leading retreats,
speaking at conferences,
launching books,
and serving local communities,
these moments reflect a lifelong commitment to God and His people.

</p>

<div class="row mt-4">

<div class="col-6">

<div class="mini-stat">

<h3>20+</h3>

<p>Years of Formation</p>

</div>

</div>

<div class="col-6">

<div class="mini-stat">

<h3>1000+</h3>

<p>People Inspired</p>

</div>

</div>

</div>

</div>

</div>

</div>

</section>

<!-- =========================================
FEATURED GALLERY
========================================== -->

<section class="gallery-section py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<span class="section-subtitle">

FEATURED PHOTOS

</span>

<h2 class="section-title">

Moments Captured in Ministry

</h2>

<p class="lead">

A collection of memorable moments from priestly ministry,
academic service,
retreats,
pastoral care,
and community engagement.

</p>

</div>

<?php

$gallery = [

[
"image"=>"images/gallery/gallery1.jpg",
"title"=>"Priestly Anniversary Thanksgiving",
"category"=>"Holy Mass",
"description"=>"Priestly Anniversary Thanksgiving at Church of the Assumption, Asokoro, Abuja."
],

[
"image"=>"images/gallery/gallery2.jpg",
"title"=>"Blessing After Holy Mass",
"category"=>"Pastoral Ministry",
"description"=>"Blessing the faithful after the Eucharistic celebration."
],

[
"image"=>"images/gallery/gallery3.jpg",
"title"=>"Chair of Celebration",
"category"=>"Liturgical Celebration",
"description"=>"A moment of reflection following the liturgical celebration."
],

[
"image"=>"images/Fr Annivary.jpeg",
"title"=>"Preaching the Gospel",
"category"=>"Homily",
"description"=>"Proclaiming the Word of God during Holy Mass."
],

[
"image"=>"images/Fr_Emma_school.png",
"title"=>"Teaching Philosophy",
"category"=>"Academic",
"description"=>"Teaching Philosophy and Theology to seminarians and students."
],

[
"image"=>"images/Fr_Emma_preaching.png",
"title"=>"Retreat Conference",
"category"=>"Retreat",
"description"=>"Facilitating a Catholic retreat and spiritual formation programme."
],

[
"image"=>"images/gallery/gallery7.jpg",
"title"=>"Book Presentation",
"category"=>"Books",
"description"=>"Sharing published works during a book presentation."

],

[
"image"=>"images/gallery/gallery8.jpg",
"title"=>"Conference Speaker",
"category"=>"Conference",
"description"=>"Delivering a keynote address at an academic conference."

],

[
"image"=>"images/gallery/gallery9.jpg",
"title"=>"Community Outreach",
"category"=>"Mission",
"description"=>"Serving and engaging with members of the local community."

]

];

?>

<div class="row g-4">

<?php foreach($gallery as $photo): ?>

<div class="col-lg-4 col-md-6">

<div class="gallery-card">

<div class="gallery-image">

<img

src="<?= $photo['image']; ?>"

class="img-fluid"

alt="<?= htmlspecialchars($photo['title']); ?>">

<span class="gallery-category">

<?= $photo['category']; ?>

</span>

</div>

<div class="gallery-content">

<h4>

<?= $photo['title']; ?>

</h4>

<p>

<?= $photo['description']; ?>

</p>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

</section>

<!-- =========================================
MINISTRY CATEGORIES
========================================== -->

<section class="gallery-categories py-5">

<div class="container">

<div class="text-center mb-5">

<span class="section-subtitle">

MINISTRY AREAS

</span>

<h2 class="section-title">

Serving Through Many Apostolates

</h2>

<p class="lead">

Every photograph reflects a different aspect of
Rev. Fr. Emmanuel Ukata's mission and priestly vocation.

</p>

</div>

<div class="row g-4">

<div class="col-lg-4">

<div class="category-card">

<div class="category-icon">

<i class="bi bi-cross"></i>

</div>

<h4>Priestly Ministry</h4>

<p>

Holy Mass,
Sacraments,
Pastoral Care,
Parish Celebrations,
Blessings and Evangelization.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="category-card">

<div class="category-icon">

<i class="bi bi-mortarboard-fill"></i>

</div>

<h4>Teaching & Formation</h4>

<p>

Lectures,
Seminars,
Academic Conferences,
Student Formation,
Research and Scholarship.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="category-card">

<div class="category-icon">

<i class="bi bi-mic-fill"></i>

</div>

<h4>Retreats & Conferences</h4>

<p>

Spiritual Retreats,
Leadership Conferences,
Catholic Workshops,
Guest Speaking,
Faith Formation.

</p>

</div>

</div>

</div>

</div>

</section>



<!-- =========================================
MINISTRY HIGHLIGHTS
========================================== -->

<section class="py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<span class="section-subtitle">

MINISTRY HIGHLIGHTS

</span>

<h2 class="section-title">

Captured Moments of Service

</h2>

</div>

<div class="row g-4">

<div class="col-lg-6">

<div class="highlight-photo">

<img

src="images/Annivary.png"

class="img-fluid"

alt="Priestly Anniversary">

<div class="highlight-overlay">

</div>

</div>

</div>

<div class="col-lg-6">

<div class="row g-4">

<div class="col-12">

<div class="mini-highlight">

<i class="bi bi-book-half"></i>

<div>

<h5>

27 Published Books

</h5>

<p>

Academic books and Catholic publications.

</p>

</div>

</div>

</div>

<div class="col-12">

<div class="mini-highlight">

<i class="bi bi-mortarboard-fill"></i>

<div>

<h5>

Teaching Ministry

</h5>

<p>

Teaching Philosophy,
Theology,
Anthropology
and Seminary Formation.

</p>

</div>

</div>

</div>

<div class="col-12">

<div class="mini-highlight">

<i class="bi bi-people-fill"></i>

<div>

<h5>

Pastoral Leadership

</h5>

<p>

Serving God's people through parish ministry,
retreats,
and spiritual guidance.

</p>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</section>

<!-- =========================================
INSPIRATIONAL QUOTE
========================================== -->

<section class="gallery-quote">

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-10 text-center">

<i class="bi bi-quote quote-icon"></i>

<h2>

"Every moment captured is a testimony of God's grace,
a journey of faith,
and a life dedicated to serving Christ and His Church."

</h2>

<p>

— Rev. Fr. Dr. Emmanuel Ukata

</p>

</div>

</div>

</div>

</section>



<!-- =========================================
PHOTO INVITATION
========================================== -->

<section class="py-5 bg-light">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<img

src="images/gallery/gallery12.jpg"

class="img-fluid rounded-4 shadow-lg"

alt="Fr Emmanuel">

</div>

<div class="col-lg-6">

<span class="section-subtitle">

MINISTRY CONTINUES

</span>

<h2 class="section-title">

Every Event is an Opportunity to Serve

</h2>

<p>

Whether celebrating the Holy Eucharist,

teaching future priests,

facilitating retreats,

launching books,

or speaking at conferences,

Rev. Fr. Emmanuel Ukata remains committed to proclaiming Christ through faith,

knowledge,

and service.

</p>

<p>

These photographs represent only a small glimpse into a ministry dedicated to God,

the Church,

and humanity.

</p>

<a href="contact.php"

class="btn btn-gold btn-lg mt-3">

Invite Rev. Fr. Emmanuel

</a>

</div>

</div>

</div>

</section>



<!-- =========================================
CALL TO ACTION
========================================== -->

<section class="homepage-cta">

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-9 text-center">

<span class="section-subtitle">

CONNECT WITH US

</span>

<h2 class="display-4 fw-bold text-white">

Experience the Ministry

</h2>

<p class="lead text-light mt-4">

For retreats,

seminars,

Holy Mass,

book presentations,

academic lectures,

leadership conferences,

or spiritual programmes,

feel free to get in touch.

</p>

<div class="mt-5">

<a href="contact.php"

class="btn btn-gold btn-lg me-3">

<i class="bi bi-envelope-fill"></i>

Contact Now

</a>

<a href="books.php"

class="btn btn-outline-light btn-lg">

<i class="bi bi-book-fill"></i>

Browse Books

</a>

</div>

</div>

</div>

</div>

</section>

<?php include 'includes/footer.php'; ?>
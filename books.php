<?php include 'includes/header.php'; ?>

<!-- =====================================================
BOOKS HERO SECTION
====================================================== -->

<section class="books-hero">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-10 text-center">

                <span class="section-subtitle">

                    DIGITAL LIBRARY

                </span>

                <h1 class="display-2 fw-bold mt-3">

                    Books by

                    <span class="gold">

                        Rev. Fr. Dr. Emmanuel Ukata

                    </span>

                </h1>

                <p class="lead mt-4">

                    Explore all published books, Catholic teachings,

                    philosophy, theology, spirituality, research,

                    leadership, evangelization and pastoral ministry.

                </p>

            </div>

        </div>

    </div>

</section>





<!-- =====================================================
BOOK STATISTICS
====================================================== -->

<section class="py-5 bg-light">

    <div class="container">

        <div class="row g-4 text-center">

            <div class="col-md-3">

                <div class="stat-card">

                    <i class="bi bi-book-fill"></i>

                    <h2>27</h2>

                    <p>Published Books</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="stat-card">

                    <i class="bi bi-journal-richtext"></i>

                    <h2>16+</h2>

                    <p>Research Publications</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="stat-card">

                    <i class="bi bi-globe"></i>

                    <h2>1000+</h2>

                    <p>Readers Reached</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="stat-card">

                    <i class="bi bi-award-fill"></i>

                    <h2>20+</h2>

                    <p>Years of Ministry</p>

                </div>

            </div>

        </div>

    </div>

</section>





<!-- =====================================================
SEARCH BAR
====================================================== -->

<section class="py-5">

    <div class="container">

        <div class="search-library">

            <div class="row align-items-center">

                <div class="col-lg-8">

                    <h2>

                        <i class="bi bi-search"></i>

                        Search the Library

                    </h2>

                    <p>

                        Search by title,

                        doctrine,

                        spirituality,

                        Eucharist,

                        marriage,

                        prayer,

                        Mary,

                        leadership,

                        philosophy and more.

                    </p>

                </div>

                <div class="col-lg-4">

                    <form action="search.php" method="GET">

                        <div class="input-group">

                            <input

                                type="text"

                                name="q"

                                class="form-control form-control-lg"

                                placeholder="Search books...">

                            <button class="btn btn-gold">

                                <i class="bi bi-search"></i>

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>





<!-- =====================================================
BOOK CATEGORIES
====================================================== -->

<section class="pb-5">

<div class="container">

<div class="text-center mb-5">

<h2 class="section-title">

Browse Categories

</h2>

</div>

<div class="row g-3">

<?php

$categories=[

"Spirituality",

"Prayer",

"Eucharist",

"Marriage",

"Leadership",

"Mary",

"Philosophy",

"Theology",

"Pastoral Ministry",

"Faith Formation",

"Retreats",

"Evangelization"

];

foreach($categories as $cat):

?>

<div class="col-lg-2 col-md-3 col-6">

<a href="#"

class="topic-card text-decoration-none">

<i class="bi bi-bookmark-heart-fill"></i>

<h6 class="mt-3">

<?= $cat ?>

</h6>

</a>

</div>

<?php endforeach; ?>

</div>

</div>

</section>





<!-- =====================================================
BOOKS
====================================================== -->

<section class="pb-5">

    <div class="container">

        <div class="row g-4">

<?php

$books = [

[
"title"=>"In the Company of a Legend",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"The Struggle of an Honest Man",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"The Destiny",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"All Hail the King",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"Knowledge My Compass",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"African Stories and Their Lessons",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"Praying with Mary",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"Pilgrims with Mary",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"Care: The Love of Christ Urges Us",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"The Footprints of a Mentor",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"Mary Our Advocate",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"The Memorabilia",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"Patience: The Daughter of Fortitude",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"Becoming the Eucharist, We Celebrate",
"image"=>"images/Fr.jpeg"
],

[
"title"=>"Work Out Your Salvation",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"Eucharist: The Hue and the Heritage of the Catholic Faith",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"Stepping Apart to Seek the Lord",
"image"=>"images/Fr Emma.png"
],

[
"title"=>"Hate Speech: The Root of Incivility",
"image"=>"images/books/hate-speech-the-root-of-incivility.jpg"
],

[
"title"=>"Anger Management for Healthy Living",
"image"=>"images/books/anger-management-for-healthy-living.jpg"
],

[
"title"=>"The Spirituality of Synodality",
"image"=>"images/books/the-spirituality-of-synodality.jpg"
],

[
"title"=>"The History and Mission of Claretians in Nigeria (Co-Authored)",
"image"=>"images/books/the-history-and-mission-of-claretians.jpg"
],

[
"title"=>"The Rock and the Corner Stone (Co-Authored)",
"image"=>"images/books/the-rock-and-the-corner-stone.jpg"
],

[
"title"=>"A Guide to Sacramental Confession / Called and Chosen",
"image"=>"images/Fr5.jpeg"
],

[
"title"=>"Called by Grace",
"image"=>"images/books/called-by-grace.jpg"
],

[
"title"=>"The Heart that Cares",
"image"=>"images/books/the-heart-that-cares.jpg"
],

[
"title"=>"Boast Your Public Speaking",
"image"=>"images/Fr3.jpeg"
],

[
"title"=>"Mary: A Vessel of Grace",
"image"=>"images/Fr2.jpeg"
]

];

foreach($books as $i=>$book):
?>

<div class="col-lg-4 col-md-6">

    <div class="library-book">

        <div class="book-cover">

            <img src="<?= $book['image']; ?>"
                 alt="<?= htmlspecialchars($book['title']); ?>"
                 class="img-fluid">

        </div>

        <div class="book-content">

            <span class="book-badge">

                Book <?= $i + 1 ?>

            </span>

            <h4>

                <?= htmlspecialchars($book['title']); ?>

            </h4>

            <div class="book-meta">

                <span>

                    <i class="bi bi-bookmark-check-fill"></i>

                    Published Book

                </span>

                <span>

                    <i class="bi bi-star-fill"></i>

                    Catholic Library

                </span>

            </div>

            <p>

                Explore this publication by Rev. Fr. Dr. Emmanuel Ukata,
                covering Catholic theology, spirituality, philosophy,
                leadership and pastoral ministry.

            </p>

            <div class="book-buttons">

                <a href="#"
                   class="btn btn-gold">

                    <i class="bi bi-book-fill"></i>

                    Read Details

                </a>

                <a href="contact.php"
                   class="btn btn-outline-primary">

                    <i class="bi bi-cart-fill"></i>

                    Request a Copy

                </a>

            </div>

        </div>

    </div>

</div>

<?php endforeach; ?>

        </div>

    </div>

</section>

<!-- =====================================================
WHY READ THESE BOOKS
====================================================== -->

<section class="why-books py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-subtitle">

                WHY READ THESE BOOKS?

            </span>

            <h2 class="display-5 fw-bold">

                Catholic Wisdom for Everyday Life

            </h2>

            <p class="lead">

                Every publication is written to strengthen faith,
                deepen knowledge and encourage authentic Christian living.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-4">

                <div class="service-card">

                    <div class="service-icon">

                        <i class="bi bi-book-fill"></i>

                    </div>

                    <h4>Catholic Teaching</h4>

                    <p>

                        Learn authentic Catholic doctrine,
                        spirituality and Church traditions
                        through practical and inspiring books.

                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="service-card">

                    <div class="service-icon">

                        <i class="bi bi-mortarboard-fill"></i>

                    </div>

                    <h4>Academic Research</h4>

                    <p>

                        Explore philosophical,
                        theological and pastoral research
                        written for students,
                        seminarians and researchers.

                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="service-card">

                    <div class="service-icon">

                        <i class="bi bi-heart-fill"></i>

                    </div>

                    <h4>Spiritual Growth</h4>

                    <p>

                        Discover reflections that
                        inspire prayer,
                        strengthen faith
                        and transform everyday Christian living.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
CALL TO ACTION
====================================================== -->

<section class="homepage-cta">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-9 text-center">

                <span class="section-subtitle">

                    BUILD YOUR LIBRARY

                </span>

                <h2 class="display-4 fw-bold text-white">

                    Start Reading Today

                </h2>

                <p class="lead text-light mt-4">

                    Interested in obtaining any of Rev. Fr.
                    Dr. Emmanuel Ukata's books?

                    Contact us to request printed copies,
                    invite him for book presentations,
                    conferences or retreats.

                </p>

                <div class="mt-5">

                    <a href="contact.php"

                    class="btn btn-gold btn-lg me-3">

                        <i class="bi bi-envelope-fill"></i>

                        Contact Now

                    </a>

                    <a href="about.php"

                    class="btn btn-outline-light btn-lg">

                        <i class="bi bi-person-fill"></i>

                        About the Author

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<?php include 'includes/footer.php'; ?>
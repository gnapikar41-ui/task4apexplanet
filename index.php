<?php include "includes/header.php"; ?>

<section class="hero">

    <div class="container">

        <h1>Welcome to Online BookStore</h1>

        <p>Discover thousands of books at affordable prices.</p>

        <a href="books.php" class="btn btn-warning btn-lg mt-3">
            Browse Books
        </a>

    </div>

</section>

<div class="container mt-5">

    <h2 class="text-center mb-4">
        Featured Books
    </h2>

    <div class="row">

        <div class="col-md-4 mb-4">

            <div class="card">

                <img src="https://picsum.photos/300/250?1" class="card-img-top">

                <div class="card-body">

                    <h5>Python Programming</h5>

                    <p class="text-success fw-bold">
                        ₹499
                    </p>

                    <a href="book_details.php" class="btn btn-primary">
                        View Details
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card">

                <img src="https://picsum.photos/300/250?2" class="card-img-top">

                <div class="card-body">

                    <h5>Java Complete Guide</h5>

                    <p class="text-success fw-bold">
                        ₹599
                    </p>

                    <a href="book_details.php" class="btn btn-primary">
                        View Details
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card">

                <img src="https://picsum.photos/300/250?3" class="card-img-top">

                <div class="card-body">

                    <h5>Web Development</h5>

                    <p class="text-success fw-bold">
                        ₹699
                    </p>

                    <a href="book_details.php" class="btn btn-primary">
                        View Details
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "includes/footer.php"; ?>
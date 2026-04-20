<?php include("includes/header.php"); ?>

<div class="main-content">

<!-- HERO SECTION -->
<section class="hero-section text-center text-white d-flex align-items-center">
    <div class="container">
        <h1 class="fw-bold display-4">Transform Your Life with Yoga </h1>
        <p class="lead">Mind • Body • Soul — All in One Platform</p>

        <div class="mt-4">
            <a href="signup.php" class="btn btn-light px-4 rounded-pill me-2 shadow">
                Get Started
            </a>
            <a href="#plans" class="btn btn-outline-light px-4 rounded-pill shadow">
                View Plans
            </a>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="mb-4 fw-bold">Why Choose Us</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card p-4 shadow border-0">
                    <i class="fa-solid fa-user-doctor fa-2x mb-3 text-success"></i>
                    <h5>Expert Trainers</h5>
                    <p>Learn from certified yoga professionals.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 shadow border-0">
                    <i class="fa-solid fa-heart-pulse fa-2x mb-3 text-danger"></i>
                    <h5>Personalized Diet</h5>
                    <p>Custom diet plans for your fitness goals.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 shadow border-0">
                    <i class="fa-solid fa-laptop fa-2x mb-3 text-primary"></i>
                    <h5>Online Sessions</h5>
                    <p>Practice anytime, anywhere.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- PLANS -->
<section id="plans" class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Choose Your Plan</h2>
        <p class="text-muted">Flexible plans designed for your lifestyle</p>

        <div class="row mt-4 g-4">

            <!-- BASIC -->
            <div class="col-md-4">
                <div class="card p-4 shadow border-0">
                    <h4>Basic Plan</h4>
                    <h3 class="my-3">₹999/month</h3>
                    <p>Recorded sessions</p>
                    <p>Weekly live classes</p>
                    <p>Basic diet guidance</p>
                    <a href="signup.php?plan=Basic" class="btn btn-success rounded-pill w-100 mt-2">Choose Plan</a>
                </div>
            </div>

            <!-- PREMIUM -->
            <div class="col-md-4">
                <div class="card p-4 shadow border-0 border-warning position-relative">
                    <span class="badge bg-warning position-absolute top-0 start-50 translate-middle px-3 py-2">
                        Most Popular
                    </span>
                    <h4 class="text-warning">Premium Plan ⭐</h4>
                    <h3 class="my-3">₹1499/month</h3>
                    <p>Daily live sessions</p>
                    <p>Personalized diet</p>
                    <p>Trainer support</p>
                    <a href="signup.php?plan=Premium" class="btn btn-warning rounded-pill w-100 mt-2">Choose Plan</a>
                </div>
            </div>

            <!-- PRO -->
            <div class="col-md-4">
                <div class="card p-4 shadow border-0">
                    <h4>Pro Plan</h4>
                    <h3 class="my-3">₹1999/month</h3>
                    <p>All features included</p>
                    <p>1-on-1 coaching</p>
                    <p>Priority support</p>
                    <a href="signup.php?plan=Pro" class="btn btn-danger rounded-pill w-100 mt-2">Choose Plan</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">What Our Users Say</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card p-3 shadow border-0">
                    <p>"Amazing experience! I feel healthier."</p>
                    <strong>- Rahul</strong>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3 shadow border-0">
                    <p>"Best yoga platform online."</p>
                    <strong>- Priya</strong>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3 shadow border-0">
                    <p>"Loved the diet and sessions."</p>
                    <strong>- Aman</strong>
                </div>
            </div>

        </div>
    </div>
</section>

</div>

<?php include("includes/footer.php"); ?>
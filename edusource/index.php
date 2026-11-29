<?php

// Store the resource categories in an array.

$categories = [

    [
        "name" => "Mathematics",
        "icon" => "MA",
        "description" => "Worksheets and practice exercises."
    ],

    [
        "name" => "Science",
        "icon" => "SC",
        "description" => "Experiments, notes and activities."
    ],

    [
        "name" => "English Language",
        "icon" => "EN",
        "description" => "Grammar, reading and literacy."
    ],

    [
        "name" => "Social Studies",
        "icon" => "SS",
        "description" => "History, culture and society."
    ],

    [
        "name" => "Information Technology",
        "icon" => "IT",
        "description" => "Computing and digital skills."
    ],

    [
        "name" => "Integrated Studies",
        "icon" => "IS",
        "description" => "Cross-curricular learning materials."
    ]

];

// Include the reusable header.

include("includes/header.php");

?>

<main>

    <!-- Hero Section -->

    <section class="hero">

        <div class="container hero-content">

            <div class="hero-text">

                <p class="eyebrow">
                    YOUR DIGITAL TEACHING PARTNER
                </p>

                <h1>
                    Better resources.
                    <span>Brighter futures.</span>
                </h1>

                <p>
                    Discover quality teaching resources,
                    lesson plans, worksheets and tutorials
                    designed to support educators and learners.
                </p>

                <div class="hero-buttons">

                    <a href="resources.php" class="btn">
                        Explore Resources
                    </a>

                    <a href="pricing.php" class="btn-outline">
                        View Subscription Plans
                    </a>

                </div>

            </div>

            <div class="school">

                <img src="image/hero.jpg"
                     alt="Teacher classroom resources">

            </div>

        </div>

    </section>


    <!-- Resource Categories -->

    <section class="section">

  <div class="container">

  <div class="section-heading">

 <p class="eyebrow">RESOURCE LIBRARY</p>

 <h2>Explore Our Resources</h2>

<p>
       Find the right teaching materials
           for your classroom.
  </p>

            </div>

            <div class="category-grid">

                <?php foreach ($categories as $category) { ?>

                    <a class="category-card"
                       href="resources.php?category=<?php
                           echo urlencode($category['name']);
                       ?>">

                        <div class="category-icon">
                            <?php echo $category["icon"]; ?>
                        </div>

                        <h3>
                            <?php echo htmlspecialchars(
                                $category["name"]
                            ); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars(
                                $category["description"]
                            ); ?>
                        </p>

                        <span class="card-link">
                            Explore Resources &rarr;
                        </span>

                    </a>

                <?php } ?>

            </div>

        </div>

    </section>


    <!-- Benefits Section -->

    <section class="section benefits">

        <div class="container">

            <div class="section-heading">
                <h2>Why Choose EduSource Jamaica?</h2>
                <p>
                    Supporting educators at every step
                    of their teaching journey.
                </p>
            </div>

            <div class="benefits-grid">

                <div class="benefit-card">
                    <h3>Quality Resources</h3>
                    <p>
                        Access organized learning materials
                        across multiple subject areas.
                    </p>
                </div>

                <div class="benefit-card">
                    <h3>Flexible Subscriptions</h3>
                    <p>
                        Choose a subscription plan
                        suited to your teaching needs.
                    </p>
                </div>

                <div class="benefit-card">
                    <h3>Convenient Access</h3>
                    <p>
                        Browse and download resources
                        whenever you need them.
                    </p>
                </div>

            </div>

        </div>

    </section>


    <!-- Call to Action -->

    <section class="cta">

        <div class="container">

            <h2>Ready to transform your classroom?</h2>

            <p>
                Join EduSource Jamaica and discover
                a world of teaching resources.
            </p>

            <a href="register.php" class="btn">
                Create Your Account
            </a>

        </div>

    </section>

</main>

<?php include("includes/footer.php"); ?>


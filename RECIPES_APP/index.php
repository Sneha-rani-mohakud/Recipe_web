<?php 
include 'db.php'; 

// Handle Feedback Submission
$feedback_status = "";
if (isset($_POST['submit_feedback'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if (!empty($name) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO feedback (name, message) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $message);
        if ($stmt->execute()) {
            $feedback_status = "Thank you for your feedback!";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taste of Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Main Navigation Bar -->
    <header>
        <nav>
            <div class="logo">
                <a href="index.php">Taste of Home</a>
            </div>
            <style>
                .logo a{
                    color: black;
                    font-size: 32px;
                    font-family: "Brush Script MT", "Lucida Handwriting", cursive;
                    font-weight: bold;
                    text-decoration: none;
                }
                </style>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#about">About</a></li>
                <li><a href="recipes.html">Recipes</a></li>
                <li><a href="register.html">Register</a></li>
                <li><a href="login.html">Login</a></li>
            </ul>
            <style>
                .nav-links a{
                    color: black;
                    font-size: 20px;
                    font-family: Georgia, "Times New Roman", serif;
                    font-style: italic;
                    font-weight: bold;
                    text-decoration: none;
                    letter-spacing: 1px;
                }
                </style>
        </nav>
    </header>

    <!-- 1. Center Header Line with Styled Font and Background Image -->
    <div class="hero-slider">
    <!--<h1>TASTE OF HOME</h1>-->
</div>

<style>
.hero-slider {
    width: 100%;
    height: 400px;
    background-image: url("images/toh.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    /* Center the heading */
    display: flex;
    justify-content: center;
    align-items: center;
}

.hero-slider h1 {
    color: white;
    font-size: 50px;
    font-family: Georgia, serif;
    text-shadow: 2px 2px 5px black;
}
</style>

    <!-- About Section -->
    <section id="about" class="container">
        <h2 class="section-title">About Us</h2>
        <p style="text-align: center; max-width: 750px; margin: 0 auto; line-height: 1.8;">
            Welcome to Taste of Home. We aim to make cooking simple, warm, and delightful. Discover handcrafted recipes, regional classics, and wholesome meals designed for every time of day.
        </p>
    </section>

    <!-- 2. Discovering Latest Recipes -->
    <section class="container">
        <h2 class="section-title">Discover Latest Recipes</h2>
        <div class="card-grid">
            <div class="recipe-card">
                <img src="./Tasty Recipes_files/breakfast.jpg" alt="Breakfast">
                <div class="recipe-content">
                    <h3>BREAKFAST</h3>
                    <p>Time Required: 30 Mins</p>
                </div>
            </div>
            <div class="recipe-card">
                <img src="./Tasty Recipes_files/lunch.jpg" alt="Lunch">
                <div class="recipe-content">
                    <h3>LUNCH</h3>
                    <p>Time Required: 30 Mins</p>
                </div>
            </div>
            <div class="recipe-card">
                <img src="./Tasty Recipes_files/dinner.jpg" alt="Dinner">
                <div class="recipe-content">
                    <h3>DINNER</h3>
                    <p>Time Required: 30 Mins</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Blogs Section -->
<section class="container blog-preview-section">
    <h2 class="section-title">Latest Blogs</h2>
    <div class="card-grid">
        <?php
        // Fetch only the 3 latest blog posts for homepage preview
        $blogs = $conn->query("SELECT * FROM blogs ORDER BY id DESC LIMIT 3");
        
        if ($blogs && $blogs->num_rows > 0) {
            while($row = $blogs->fetch_assoc()):
        ?>
            <div class="recipe-card">
                <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                <div class="recipe-content">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p><?php echo htmlspecialchars($row['snippet']); ?></p>
                    <a href="blogs.php?id=<?php echo $row['id']; ?>" class="read-more-btn">Read More</a>
                </div>
            </div>
        <?php 
            endwhile;
        } else {
            echo "<p style='text-align:center;'>No blog posts found.</p>";
        }
        ?>
    </div>

    <!-- Link to full blogs page -->
    <div style="text-align: center; margin-top: 25px;">
        <a href="blogs.php" class="read-more-btn" style="background-color: #333;">View All Blogs</a>
    </div>
</section>

    <!-- Footer with 3. Feedback From Customer Section -->
    <footer>
        <div class="container footer-content">
            <div class="footer-section">
                <h3>Taste of Home</h3>
                <p style="color: #bbb;">Your ultimate resource for simple, heartwarming home recipes.</p>
            </div>
            <div class="footer-section">
                <h3>Feedback From Customer</h3>
                <?php if($feedback_status != ""): ?>
                    <p style="color: #4CAF50; margin-bottom: 1rem;"><?php echo $feedback_status; ?></p>
                <?php endif; ?>
                <form action="index.php" method="POST">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <textarea name="message" rows="3" placeholder="Write your feedback or comments..." required></textarea>
                    </div>
                    <button type="submit" name="submit_feedback" class="btn">Submit Feedback</button>
                </form>
            </div>
        </div>
        <p style="text-align: center; margin-top: 2rem; color: #777;">&copy; 2025 Taste of Home. All Rights Reserved.</p>
    </footer>

</body>
</html>
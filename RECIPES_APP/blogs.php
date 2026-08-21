<?php 
require_once 'db.php'; 

// Check if a specific blog ID was requested in the URL
$blog_id = isset($_GET['id']) ? intval($_GET['id']) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Taste of Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main class="container blog-page-container" style="max-width: 800px; margin: 40px auto; padding: 0 20px;">
        <div style="margin-bottom: 20px;">
            <a href="index.php" style="text-decoration: none; color: #ff6b6b; font-weight: bold;">← Back to Home</a>
        </div>

        <?php
        if ($blog_id) {
            // Fetch single blog post if ID is provided
            $stmt = $conn->prepare("SELECT * FROM blogs WHERE id = ?");
            $stmt->bind_param("i", $blog_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $blog = $result->fetch_assoc();
                ?>
                <article class="full-blog-post">
                    <h1 class="page-title" style="font-size: 2.2rem; color: #222; text-align: left;"><?php echo htmlspecialchars($blog['title']); ?></h1>
                    <div class="post-meta" style="color: #888; font-size: 0.9rem; margin-bottom: 20px;">
                        Published on <?php echo date('F j, Y', strtotime($blog['created_at'])); ?>
                    </div>
                    <img src="<?php echo htmlspecialchars($blog['image_url']); ?>" alt="Blog Image" style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 8px; margin-bottom: 20px;">
                    <div class="post-content" style="font-size: 1.1rem; line-height: 1.8; color: #444;">
                        <p><?php echo nl2br(htmlspecialchars($blog['content'])); ?></p>
                    </div>
                </article>
                <div style="margin-top: 30px;">
                    <a href="blogs.php" class="read-more-btn" style="background-color: #333; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;">View All Blogs</a>
                </div>
                <?php
            } else {
                echo "<h2>Blog Post Not Found</h2><p>The requested blog article does not exist.</p>";
            }
        } else {
            // Fetch all blogs if no ID is provided
            ?>
            <h1 class="page-title" style="text-align: center; margin-bottom: 30px;">Kitchen Chronicles & Cooking Tips</h1>
            <?php
            $blogs = $conn->query("SELECT * FROM blogs ORDER BY id DESC");
            if ($blogs && $blogs->num_rows > 0) {
                while($row = $blogs->fetch_assoc()):
            ?>
                <article class="full-blog-post" style="margin-bottom: 40px;">
                    <h2 style="font-size: 1.8rem; color: #222; margin-bottom: 5px;"><?php echo htmlspecialchars($row['title']); ?></h2>
                    <div class="post-meta" style="color: #888; font-size: 0.85rem; margin-bottom: 15px;">
                        Published on <?php echo date('F j, Y', strtotime($row['created_at'])); ?>
                    </div>
                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="Blog Image" style="width: 100%; max-height: 300px; object-fit: cover; border-radius: 8px; margin-bottom: 15px;">
                    <div class="post-content" style="font-size: 1rem; line-height: 1.6; color: #444; margin-bottom: 15px;">
                        <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
                    </div>
                </article>
                <hr style="border: 0; height: 1px; background: #ddd; margin: 40px 0;">
            <?php 
                endwhile;
            } else {
                echo "<p>No blog posts found.</p>";
            }
        }
        ?>
    </main>

</body>
</html>
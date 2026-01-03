<?php 
$page_title = "Jefferson Justus | Official Website";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<body>
    <section class="hero-section">
        <div class="video-background">
            <video autoplay muted loop playsinline id="hero-video">
                <source src="assets/videos/hero-bg.mp4" type="video/mp4">
                <img src="assets/images/hero-fallback.jpg" alt="Jefferson Justus Background">
            </video>
            <div class="video-overlay"></div>
        </div>
        
        <div class="hero-content">
            <div class="container">
                <h1 class="hero-title">DEEJAY PIMPIM</h1>
                <p class="hero-subtitle">NEON FUTURE</p>
                <a href="#music" class="cta-button">WATCH THIS</a>
            </div>
        </div>
        
        <div class="scroll-indicator">
            <span class="scroll-text">SCROLL</span>
            <div class="scroll-line"></div>
        </div>
    </section>
    
    <section id="music" class="music-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">MUSIC</h2>
                <div class="section-line"></div>
            </div>
            
            <div class="music-grid">
                <?php
                $music_tracks = [
                    ['title' => 'Just Hold On', 'year' => '2023', 'cover' => 'track1.jpg'],
                    ['title' => 'Waste It On Me', 'year' => '2022', 'cover' => 'track2.jpg'],
                    ['title' => 'Lie To Me', 'year' => '2023', 'cover' => 'track3.jpg'],
                    ['title' => 'Play It Cool', 'year' => '2021', 'cover' => 'track4.jpg'],
                ];
                
                foreach ($music_tracks as $track) {
                    echo "
                    <div class='music-card'>
                        <div class='album-cover'>
                            <img src='assets/images/albums/{$track['cover']}' alt='{$track['title']}'>
                            <div class='play-overlay'>
                                <span class='play-icon'>▶</span>
                            </div>
                        </div>
                        <div class='track-info'>
                            <h3>{$track['title']}</h3>
                            <p>{$track['year']}</p>
                        </div>
                    </div>";
                }
                ?>
            </div>
        </div>
    </section>
    
    <section class="foundation-section">
        <div class="container">
            <div class="foundation-content">
                <h2 class="section-title">THE JUSTUS FOUNDATION</h2>
                <div class="foundation-text">
                    <p>Spinning the hottest tracks and vibes for Nairobi's squad; Elevating music, elevating you</p>
                    <p>To be the Top go-to DJ hub, connecting fans and creating unforgettable moments, beat by beat</p>
                </div>
                <a href="#" class="foundation-button">LEARN MORE</a>
            </div>
        </div>
    </section>
    
    <section class="newsletter-section">
        <div class="container">
            <h3>STAY CONNECTED</h3>
            <form action="subscribe.php" method="POST" class="newsletter-form">
                <input type="email" name="email" placeholder="Enter your email" required>
                <button type="submit" class="subscribe-btn">SUBSCRIBE</button>
            </form>
        </div>
    </section>

    
    <script src="assets/js/script.js"></script>
</body>
</html>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($page_title) ? $page_title : 'Steve Aoki'; ?></title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">

<link rel="stylesheet" href="assets/css/style.css">
<nav class="main-nav">
    <div class="container nav-container">
        <a href="/" class="logo">
            <span class="logo-text">DEEJAY PIMPIM</span>
        </a>
        
        <div class="nav-menu">
            <ul class="nav-list">
                <li><a href="#music" class="nav-link">MUSIC</a></li>
                <li><a href="#shows" class="nav-link">SHOWS</a></li>
                <li><a href="#foundation" class="nav-link">FOUNDATION</a></li>
                <li><a href="#shop" class="nav-link">SHOP</a></li>
                <li><a href="#contact" class="nav-link">CONTACT</a></li>
            </ul>
            
            <div class="mobile-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
</nav>
<footer class="main-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-logo">
                <span class="logo-text">DEEJAY PIMPIM</span>
            </div>
            
            <div class="footer-social">
                <a href="#" class="social-link">INSTAGRAM - https://www.instagram.com/deejaypimpim254?igsh=amFkaHNwYXM4bTh3</a>
                <a href="#" class="social-link">YOUTUBE - https://www.youtube.com/@deejaypimpim</a>
                <a href="#" class="social-link">FACEBOOK - https://www.facebook.com/profile.php?id=61580129341444</a>
                <a href="#" class="social-link">SPOTIFY - </a>
                <a href="#" class="social-link">TWITTER - </a>
            </div>
            
            <div class="footer-links">
                <a href="#" class="footer-link">PRIVACY POLICY</a>
                <a href="#" class="footer-link">TERMS OF USE</a>
                <a href="#" class="footer-link">CONTACT</a>
            </div>
            
            <div class="copyright">
                &copy; <?php echo date('Y'); ?> JEFFERSON JUSTUS. ALL RIGHTS RESERVED.
            </div>
        </div>
    </div>
</footer>
<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Styled Page</title>

    <style>
        body {
            font-family: sans-serif;
            color: white;
            background: #5c4600ff;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .hero-section {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .video-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .video-background video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(223, 154, 5, 0.3), rgba(119, 81, 0, 0.7));
        }

        .hero-content {
            text-align: center;
            z-index: 2;
            padding: 20px;
        }

        .hero-title {
            font-size: 8rem;
            font-weight: 800;
            letter-spacing: 10px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .hero-subtitle {
            font-size: 2rem;
            font-weight: 300;
            letter-spacing: 5px;
            margin-bottom: 40px;
            text-transform: uppercase;
        }

        .cta-button {
            display: inline-block;
            padding: 15px 40px;
            background: transparent;
            border: 2px solid white;
            color: white;
            text-decoration: none;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .cta-button:hover {
            background: white;
            color: black;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(145, 82, 0, 0.1);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 4rem;
                letter-spacing: 5px;
            }

            .hero-subtitle {
                font-size: 1.5rem;
            }

            .music-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }

            .nav-list {
                display: none; 
            }

            .newsletter-form {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <section class="hero-section">
            <div class="hero-content">
                <h1 class="hero-title">Welcome</h1>
                <p class="hero-subtitle">This is The Music section</p>
                <a href="#music" class="cta-button">Learn More</a>
            </div>
        </section>
    </div>

    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    header('Content-Type: application/json');

    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $servername = "localhost";
        $username   = "your_username";
        $password   = "your_password";
        $dbname     = "deejaypimpim_db";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            error_log("Connection failed: " . $conn->connect_error);

            $file = 'subscribers.txt';
            $data = $email . " - " . date('Y-m-d H:i:s') . PHP_EOL;
            file_put_contents($file, $data, FILE_APPEND | LOCK_EX);

            echo json_encode(['success' => true, 'message' => 'Thank you for subscribing!']);
        } else {
            $stmt = $conn->prepare("INSERT INTO subscribers (email, subscribed_at) VALUES (?, NOW())");
            $stmt->bind_param("s", $email);

            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Thank you for subscribing!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Database error.']);
            }

            $stmt->close();
            $conn->close();
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Video with JS</title>
</head>
<body>
    <div class="video-background">
        <video id="hero-video" autoplay muted loop>
            <source src="your-video.mp4" type="video/mp4">
        </video>
    </div>
    <form class="newsletter-form" method="POST">
        <input type="email" name="email" placeholder="jeffersonjustus599@gmail.com" required>
        <button type="submit">Subscribe</button>
    </form>

    <script>
        
        const heroVideo = document.getElementById('hero-video');
        if (heroVideo) {
        
            heroVideo.play().catch(error => {
                console.log("Video autoplay failed:", error);
            });
        }
        let lastScroll = 0;
        const nav = document.querySelector('.main-nav');

        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;

            if (nav) {
                if (currentScroll <= 0) {
                    nav.style.background = 'rgba(0,0,0,0.8)';
                    nav.style.boxShadow = 'none';
                } else {
                    if (currentScroll > lastScroll) {
                        nav.style.transform = 'translateY(-100%)';
                    } else {
                        nav.style.transform = 'translateY(0)';
                        nav.style.background = 'rgba(0,0,0,0.95)';
                        nav.style.boxShadow = '0 5px 20px rgba(0,0,0,0.3)';
                    }
                }
            }

            lastScroll = currentScroll;
        });
        const newsletterForm = document.querySelector('.newsletter-form');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(newsletterForm);

                try {
                    const response = await fetch('test.php', {
                        method: 'POST',
                        body: formData
                    });

                    const result = await response.json();
                    alert(result.message);

                    if (result.success) {
                        newsletterForm.reset();
                    }

                } catch (error) {
                    console.error('Error:', error);
                    alert('Network error. Please try again later.');
                }
            });
        }

        const mobileToggle = document.querySelector('.mobile-toggle');
        if (mobileToggle) {
            mobileToggle.addEventListener('click', () => {
                const navList = document.querySelector('.nav-list');
                if (navList) {
                    navList.classList.toggle('active');
                    mobileToggle.classList.toggle('active');
                }
            });
        }

        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('.hero-section');
            if (hero) {
                const rate = scrolled * 0.5;
                hero.style.transform = `translate3d(0, ${rate}px, 0)`;
            }
        });
    </script>
</body>
</html>


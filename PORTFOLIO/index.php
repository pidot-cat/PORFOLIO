<?php
/**
 * index.php — Main Portfolio Page (Dynamic Gallery)
 * 
 * LOGIC EXPLANATION (for presentation):
 * This was originally a static index.html. We renamed it to index.php so
 * PHP can run server-side code inside it.
 * 
 * The key change is in the Gallery section:
 *   1. We include db_config.php to get the $conn variable.
 *   2. We run a SELECT query to fetch all rows from the `posts` table.
 *   3. We use a while loop to iterate over every row and echo HTML for
 *      each project card — so the gallery updates automatically whenever
 *      you add/edit/delete posts in admin.php.
 */

require_once 'db_config.php';

// ── Fetch all posts from the database (newest first) ──────────────────────
$query  = "SELECT * FROM posts ORDER BY date DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>John Paul D. Arellano | Front-End Developer Portfolio</title>
    <link rel="stylesheet" href="Porfolio - Web.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ── Gallery Card Info Overlay ─────────────────────────── */
        .gallery-item .gallery-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(10,10,26,0.95));
            padding: 1.5rem 1rem 1rem;
            transform: translateY(100%);
            transition: var(--transition-normal);
            z-index: 2;
        }
        .gallery-item:hover .gallery-info {
            transform: translateY(0);
        }
        .gallery-info h3 {
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 0.25rem;
        }
        .gallery-info p {
            font-size: 0.8rem;
            color: var(--text-secondary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .gallery-info .date-badge {
            font-size: 0.7rem;
            color: var(--accent-secondary);
            margin-top: 0.3rem;
        }
        /* ── Empty Gallery Message ─────────────────────────────── */
        .gallery-empty {
            text-align: center;
            color: var(--text-muted);
            padding: 3rem;
            border: 2px dashed var(--border-color);
            border-radius: var(--border-radius-md);
            width: 100%;
        }
        .gallery-empty i { font-size: 3rem; margin-bottom: 1rem; color: var(--accent-primary); }
        .gallery-empty a {
            display: inline-block;
            margin-top: 1rem;
            padding: 0.7rem 1.5rem;
            background: linear-gradient(135deg, #7c3aed, #a78bfa);
            color: #fff;
            border-radius: var(--border-radius-sm);
            font-weight: 600;
            font-size: 0.9rem;
        }
        /* ── Admin Link (top-right corner) ────────────────────── */
        .admin-link {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: linear-gradient(135deg, #7c3aed, #a78bfa);
            color: #fff !important;
            padding: 0.8rem 1.4rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 4px 20px rgba(124,58,237,0.4);
            z-index: 999;
            transition: var(--transition-normal);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .admin-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(124,58,237,0.6);
        }
    </style>
</head>
<body>

    <!-- Fixed Admin Button -->
    <a href="admin.php" class="admin-link">
        <i class="fas fa-lock"></i> Admin Panel
    </a>

    <!-- Header & Navigation -->
    <header>
        <nav class="container">
            <div class="logo">PORTFOLIO</div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#gallery">Gallery</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="menu-toggle" id="mobile-menu">
                <i class="fas fa-bars"></i>
            </div>
        </nav>
    </header>

    <main>
        <!-- Hero Section -->
        <section id="home" class="hero">
            <div class="container hero-content">
                <div class="hero-text">
                    <h1>JOHN PAUL D. ARELLANO</h1>
                    <h2 class="accent-text">And I'm a Front-End Developer</h2>
                    <p>I'm a professional Front-End Developer with strong skills in HTML, CSS, Java, Blender, SketchUp, Figma, Adobe Photoshop, Adobe Illustrator, etc. I have working in this field since 3 years and all projects are completed successfully with 100% client satisfaction.</p>
                </div>
                <div class="hero-image">
                    <div class="image-placeholder">
                        <img src="PAUL.png" alt="John Paul D. Arellano">
                    </div>
                </div>
            </div>
        </section>

        <!-- About Me Section -->
        <section id="about" class="about">
            <div class="container">
                <h2 class="section-title">About <span class="accent-text">Me</span></h2>
                <div class="about-grid">
                    <div class="about-card">
                        <div class="card-image">
                            <img src="HERO SECTION/ME.png" alt="Profile">
                        </div>
                        <h3>JOHN PAUL D. ARELLANO</h3>
                        <p>Front-End Developer</p>
                    </div>
                    <div class="about-info">
                        <p>I am a hard working, honest individual. I am a good timekeeper, always willing to learn new skills. I am friendly, helpful and polite, have a good sense of humour. I am able to work independently in busy environments and also within a team setting.</p>
                        <div class="education">
                            <h3>Education Qualification</h3>
                            <p><strong>Institute:</strong> Urdaneta City University</p>
                            <p><strong>Session:</strong> 2027 - 2028</p>
                            <p><strong>Result:</strong> CGPA 2.83 out of 4.00</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Skills Section -->
        <section id="skills" class="skills">
            <div class="container">
                <h2 class="section-title">My <span class="accent-text">Skills</span></h2>
                <div class="skills-grid">
                    <div class="skill-item">
                        <div class="skill-icon"><i class="fab fa-html5"></i></div>
                        <div class="skill-info">
                            <div class="skill-name"><span>HTML</span><span>90%</span></div>
                            <div class="progress-bar"><div class="progress" style="width: 90%;"></div></div>
                        </div>
                    </div>
                    <div class="skill-item">
                        <div class="skill-icon"><i class="fas fa-code"></i></div>
                        <div class="skill-info">
                            <div class="skill-name"><span>C++</span><span>80%</span></div>
                            <div class="progress-bar"><div class="progress" style="width: 80%;"></div></div>
                        </div>
                    </div>
                    <div class="skill-item">
                        <div class="skill-icon"><i class="fab fa-java"></i></div>
                        <div class="skill-info">
                            <div class="skill-name"><span>Java</span><span>80%</span></div>
                            <div class="progress-bar"><div class="progress" style="width: 80%;"></div></div>
                        </div>
                    </div>
                    <div class="skill-item">
                        <div class="skill-icon"><i class="fas fa-cube"></i></div>
                        <div class="skill-info">
                            <div class="skill-name"><span>Blender</span><span>60%</span></div>
                            <div class="progress-bar"><div class="progress" style="width: 60%;"></div></div>
                        </div>
                    </div>
                    <div class="skill-item">
                        <div class="skill-icon"><i class="fas fa-pencil-ruler"></i></div>
                        <div class="skill-info">
                            <div class="skill-name"><span>SketchUp</span><span>60%</span></div>
                            <div class="progress-bar"><div class="progress" style="width: 60%;"></div></div>
                        </div>
                    </div>
                    <div class="skill-item">
                        <div class="skill-icon"><i class="fab fa-figma"></i></div>
                        <div class="skill-info">
                            <div class="skill-name"><span>Figma</span><span>90%</span></div>
                            <div class="progress-bar"><div class="progress" style="width: 90%;"></div></div>
                        </div>
                    </div>
                    <div class="skill-item">
                        <div class="skill-icon"><i class="fas fa-palette"></i></div>
                        <div class="skill-info">
                            <div class="skill-name"><span>Adobe Photoshop</span><span>65%</span></div>
                            <div class="progress-bar"><div class="progress" style="width: 65%;"></div></div>
                        </div>
                    </div>
                    <div class="skill-item">
                        <div class="skill-icon"><i class="fas fa-pen-nib"></i></div>
                        <div class="skill-info">
                            <div class="skill-name"><span>Adobe Illustrator</span><span>70%</span></div>
                            <div class="progress-bar"><div class="progress" style="width: 70%;"></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================
             GALLERY SECTION — Dynamic PHP/MySQL (CRUD READ)
             ================================================================
             LOGIC: mysqli_num_rows() checks if any posts exist.
             If yes → the while loop runs once per database row, 
             outputting a gallery-item card for each project.
             If no posts → we show a friendly empty-state message.
        ================================================================ -->
        <section id="gallery" class="gallery">
            <div class="container">
                <h2 class="section-title">My <span class="accent-text">Gallery</span></h2>
                <div class="gallery-grid">

                    <?php if ($result && mysqli_num_rows($result) > 0): ?>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <div class="gallery-item">
                                <img 
                                    src="uploads/<?php echo htmlspecialchars($row['image_path']); ?>"
                                    alt="<?php echo htmlspecialchars($row['title']); ?>"
                                >
                                <div class="gallery-info">
                                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                                    <div class="date-badge">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?php echo date('F j, Y', strtotime($row['date'])); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>

                    <?php else: ?>
                        <!-- Empty state when no posts are in the database -->
                        <div class="gallery-empty">
                            <i class="fas fa-images"></i>
                            <h3>No Projects Yet</h3>
                            <p>Go to the Admin Panel to add your first project.</p>
                            <a href="admin.php"><i class="fas fa-plus"></i> Add Project</a>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact">
            <div class="container">
                <h2 class="section-title">Contact <span class="accent-text">Me</span></h2>
                <div class="contact-grid">
                    <div class="contact-info">
                        <p>I am a professional Front-End Developer. I have designed more than 50 projects for my clients. You can hire me for design your personal, business or other website templates. You can trust me, I completed your work with your full satisfaction.</p>
                        <div class="contact-details">
                            <div class="contact-item"><i class="fas fa-user"></i><span>Paul Arellano</span></div>
                            <div class="contact-item"><i class="fas fa-envelope"></i><span>arellanojohnpaul0306@gmail.com</span></div>
                            <div class="contact-item"><i class="fas fa-phone"></i><span>+639920250774</span></div>
                        </div>
                    </div>
                    <form class="contact-form">
                        <div class="form-row">
                            <input type="text" placeholder="First Name" required>
                            <input type="text" placeholder="Last Name" required>
                        </div>
                        <input type="email" placeholder="Email" required>
                        <input type="text" placeholder="Subject" required>
                        <textarea placeholder="Message" rows="5" required></textarea>
                        <button type="submit" class="btn-submit">Submit</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2026 John Paul D. Arellano. All rights reserved.</p>
        </div>
    </footer>

    <script>
        const menuToggle = document.getElementById('mobile-menu');
        const navLinks   = document.querySelector('.nav-links');
        menuToggle.addEventListener('click', () => navLinks.classList.toggle('active'));
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({ behavior: 'smooth' });
                if (navLinks.classList.contains('active')) navLinks.classList.remove('active');
            });
        });
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>

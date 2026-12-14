
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THE TRIO | Creative Portfolio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<header class="navbar">
    <a href="#home" class="logo">THE <span>TRIO.</span></a>

    <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation">
        ☰
    </button>

    <nav class="nav-links" id="navLinks">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#members">Members</a>
        <a href="#skills">Skills</a>
        <a href="#projects">Projects</a>
        <a href="#contact" class="nav-contact">Contact Us</a>
    </nav>
</header>

<main>

<section class="hero" id="home">
    <div class="hero-content reveal">
        <p class="eyebrow"><span class="status-dot"></span> CREATIVE STUDENT DEVELOPERS</p>

        <h1>
            Three Minds.<br>
            One Creative <span>Vision.</span>
        </h1>

        <p class="hero-description">
            We are THE TRIO — three individuals combining creativity,
            technology, and teamwork to build meaningful digital experiences.
        </p>

        <div class="hero-buttons">
            <a href="#members" class="btn btn-primary">Meet Our Team ↗</a>
            <a href="#projects" class="btn btn-outline">Explore Projects</a>
        </div>

        <div class="hero-note">
            <span>✦</span> Building ideas together, one project at a time.
        </div>
    </div>

    <div class="hero-visual reveal">
        <div class="orbit orbit-one"></div>
        <div class="orbit orbit-two"></div>

        <div class="hero-glow"></div>

        <div class="hero-card">
            <div class="hero-card-top">
                <span>THE TRIO</span>
                <span class="online-dot"></span>
            </div>

            <div class="hero-symbol">✦</div>

            <h2>CREATIVITY<br>MEETS TECHNOLOGY</h2>
            <p>Three Minds. One Vision.</p>

            <div class="hero-card-bottom">
                <span>01 — 03</span>
                <span>TEAM PORTFOLIO</span>
            </div>
        </div>

        <div class="floating-tag tag-one">✦ Creativity</div>
        <div class="floating-tag tag-two">⌘ Development</div>
        <div class="floating-tag tag-three">♡ Teamwork</div>
    </div>
</section>

<section class="about section" id="about">
    <div class="section-heading reveal">
        <p class="eyebrow">GET TO KNOW US</p>
        <h2>More Than Just <span>Three People.</span></h2>
        <p>We are a team with different ideas, skills, and goals working toward one vision.</p>
    </div>

    <div class="about-grid">
        <div class="about-main glass-card reveal">
            <span class="card-number">01 / ABOUT US</span>
            <h3>Who Are We?</h3>
            <p>
                THE TRIO is a collaborative group of three students who share
                an interest in technology, creativity, and system development.
                We work together to turn ideas into digital projects while
                continuously improving our knowledge and skills.
            </p>
            <p>
                Through teamwork and learning, we aim to create simple,
                useful, and meaningful solutions.
            </p>
        </div>

        <div class="about-small glass-card reveal">
            <span class="about-icon">◎</span>
            <h3>Our Mission</h3>
            <p>
                To develop our skills, share ideas, and create useful digital
                solutions through creativity and collaboration.
            </p>
        </div>

        <div class="about-small glass-card reveal">
            <span class="about-icon">✧</span>
            <h3>Our Vision</h3>
            <p>
                To become a capable and creative team that uses technology
                to make a positive difference.
            </p>
        </div>

        <div class="about-small glass-card reveal">
            <span class="about-icon">⌘</span>
            <h3>Our Values</h3>
            <p>
                Creativity, teamwork, responsibility, continuous learning,
                and dedication.
            </p>
        </div>
    </div>
</section>

<section class="members section" id="members">
    <div class="section-heading reveal">
        <p class="eyebrow">THE PEOPLE BEHIND THE IDEAS</p>
        <h2>Meet the <span>Members.</span></h2>
        <p>Different personalities, different strengths, and one team.</p>
    </div>

    <div class="member-layout">
        <div class="member-sidebar glass-card">
            <div class="sidebar-heading">
                <span>OUR TEAM</span>
                <span>03 MEMBERS</span>
            </div>

            <?php foreach ($members as $index => $member): ?>
                <button
                    class="member-tab <?= $index === 0 ? 'active' : '' ?>"
                    type="button"
                    data-member="<?= esc($member['id']) ?>"
                >
                    <span class="tab-avatar">
                        <?= esc($member['initials']) ?>
                    </span>

                    <span class="tab-info">
                        <strong><?= esc($member['name']) ?></strong>
                        <small><?= esc($member['role']) ?></small>
                    </span>

                    <span class="tab-arrow">↗</span>
                </button>
            <?php endforeach; ?>

            <div class="sidebar-footer">
                <span class="status-dot"></span>
                ALL MEMBERS ACTIVE
            </div>
        </div>

        <div class="member-details">
            <?php foreach ($members as $index => $member): ?>
                <article
                    class="member-profile glass-card <?= $index === 0 ? 'active' : '' ?>"
                    data-profile="<?= esc($member['id']) ?>"
                >
                    <div class="profile-top">
                        <span class="profile-label">TEAM MEMBER / 0<?= $index + 1 ?></span>
                        <span class="profile-symbol">✦</span>
                    </div>

                    <div class="profile-content">
                        <div class="profile-image-wrap">
                            <img
                                src="<?= base_url('assets/images/' . $member['image']) ?>"
                                alt="<?= esc($member['name']) ?>"
                                class="profile-image"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >
                            <div class="image-fallback">
                                <?= esc($member['initials']) ?>
                            </div>
                        </div>

                        <div class="profile-information">
                            <p class="eyebrow"><?= esc($member['nickname']) ?></p>
                            <h3><?= esc($member['name']) ?></h3>
                            <span class="role-tag"><?= esc($member['role']) ?></span>

                            <p class="profile-bio"><?= esc($member['bio']) ?></p>

                            <blockquote>
                                “<?= esc($member['quote']) ?>”
                            </blockquote>
                        </div>
                    </div>

                    <div class="profile-bottom">
                        <div>
                            <span class="mini-label">SKILLS</span>
                            <div class="tag-list">
                                <?php foreach ($member['skills'] as $skill): ?>
                                    <span class="skill-tag"><?= esc($skill) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div>
                            <span class="mini-label">INTERESTS</span>
                            <div class="tag-list">
                                <?php foreach ($member['hobbies'] as $hobby): ?>
                                    <span class="skill-tag"><?= esc($hobby) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="skills section" id="skills">
    <div class="section-heading reveal">
        <p class="eyebrow">WHAT WE CAN DO</p>
        <h2>Our Technical <span>Toolkit.</span></h2>
        <p>Tools and technologies we explore and use in our development journey.</p>
    </div>

    <div class="skills-grid">
        <div class="skill-card glass-card reveal">
            <span class="skill-icon">&lt;/&gt;</span>
            <h3>Frontend Development</h3>
            <p>Creating website layouts and interactive user interfaces.</p>
            <div class="tag-list">
                <span class="skill-tag">HTML</span>
                <span class="skill-tag">CSS</span>
                <span class="skill-tag">JavaScript</span>
            </div>
        </div>

        <div class="skill-card glass-card reveal">
            <span class="skill-icon">⌘</span>
            <h3>Backend Development</h3>
            <p>Building the functionality and logic behind web applications.</p>
            <div class="tag-list">
                <span class="skill-tag">PHP</span>
                <span class="skill-tag">CodeIgniter 4</span>
            </div>
        </div>

        <div class="skill-card glass-card reveal">
            <span class="skill-icon">▤</span>
            <h3>Database Management</h3>
            <p>Organizing and managing information through databases.</p>
            <div class="tag-list">
                <span class="skill-tag">MySQL</span>
                <span class="skill-tag">Database Design</span>
            </div>
        </div>

        <div class="skill-card glass-card reveal">
            <span class="skill-icon">✧</span>
            <h3>Creative Design</h3>
            <p>Planning clean layouts and user-friendly digital experiences.</p>
            <div class="tag-list">
                <span class="skill-tag">UI Design</span>
                <span class="skill-tag">Creativity</span>
                <span class="skill-tag">Teamwork</span>
            </div>
        </div>
    </div>
</section>

<section class="projects section" id="projects">
    <div class="section-heading reveal">
        <p class="eyebrow">OUR WORK</p>
        <h2>Ideas Turned Into <span>Projects.</span></h2>
        <p>A look at the projects and concepts we have worked on as a team.</p>
    </div>

    <div class="projects-grid">
        <?php foreach ($projects as $project): ?>
            <article class="project-card glass-card reveal">
                <div class="project-top">
                    <span class="project-number"><?= esc($project['number']) ?></span>
                    <span class="project-category"><?= esc($project['category']) ?></span>
                </div>

                <div class="project-art">
                    <span>✦</span>
                    <div class="project-art-ring"></div>
                </div>

                <h3><?= esc($project['title']) ?></h3>
                <p><?= esc($project['description']) ?></p>

                <div class="tag-list">
                    <?php foreach ($project['technologies'] as $technology): ?>
                        <span class="skill-tag"><?= esc($technology) ?></span>
                    <?php endforeach; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="process section" id="process">
    <div class="section-heading reveal">
        <p class="eyebrow">HOW WE WORK</p>
        <h2>From Ideas to <span>Reality.</span></h2>
        <p>Our simple approach to working together and creating projects.</p>
    </div>

    <div class="process-grid">
        <div class="process-step reveal">
            <span>01</span>
            <h3>Brainstorm</h3>
            <p>We share ideas, discuss goals, and plan what we want to create.</p>
        </div>

        <div class="process-step reveal">
            <span>02</span>
            <h3>Plan</h3>
            <p>We organize tasks and decide how the project should work.</p>
        </div>

        <div class="process-step reveal">
            <span>03</span>
            <h3>Develop</h3>
            <p>We work together to build and improve the project.</p>
        </div>

        <div class="process-step reveal">
            <span>04</span>
            <h3>Improve</h3>
            <p>We test our work, fix issues, and learn from the process.</p>
        </div>
    </div>
</section>

<section class="contact section" id="contact">
    <div class="contact-card reveal">
        <p class="eyebrow">LET'S CONNECT</p>
        <h2>Have an Idea?<br><span>Let's Build It Together.</span></h2>
        <p>
            We are always open to learning, sharing ideas, and exploring
            opportunities to create something meaningful.
        </p>
        <a href="mailto:thetrio@example.com" class="btn btn-primary">
            Get in Touch ↗
        </a>
    </div>
</section>

</main>

<footer class="footer">
    <a href="#home" class="logo">THE <span>TRIO.</span></a>
    <p>Three Minds. One Vision. Infinite Ideas.</p>
    <span>© <?= date('Y') ?> THE TRIO. All rights reserved.</span>
</footer>

<script src="<?= base_url('assets/js/script.js') ?>"></script>
</body>
</html>

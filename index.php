<?php
require 'db.php';
$projects = $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, id ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rujuta Budke — Web Developer</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <header>
    <h1>Rujuta Budke</h1>
    <p>Web Developer · Raleigh, NC</p>
  </header>

  <nav>
    <a href="#about">About</a>
    <a href="#skills">Skills</a>
    <a href="#experience">Experience</a>
    <a href="#projects">Projects</a>
    <a href="#contact">Contact</a>
  </nav>

  <section id="about">
    <h2>About</h2>
    <p>Computer Science graduate student at NC State with a background in software engineering, databases, and full-stack development. I build web applications from the ground up — clean HTML/CSS frontends, PHP backends, and database-driven features — with experience across shared hosting environments and cloud platforms.</p>
  </section>

  <hr />

  <section id="skills">
    <h2>Skills</h2>
    <div class="skills">
      <span class="skill">Python</span>
      <span class="skill">SQL</span>
      <span class="skill">C</span>
      <span class="skill">C++</span>
      <span class="skill">Java</span>
      <span class="skill">Julia</span>
      <span class="skill">MongoDB</span>
      <span class="skill">Scikit-learn</span>
      <span class="skill">PyTorch</span>
      <span class="skill">Streamlit</span>
      <span class="skill">Git</span>
      <span class="skill">Azure</span>
      <span class="skill">Computer Vision</span>
    </div>
  </section>

  <hr />

  <section id="experience">
    <h2>Experience</h2>

    <div class="project">
      <div class="project-title">NC State Student Centers</div>
      <div class="project-meta">Operations Assistant · Raleigh, NC · Aug 2025 – Present</div>
      <ul class="project-list">
        <li>Set up, broke down, and maintained meeting rooms per SOPs</li>
        <li>Prepared rooms using 7PointOps and Prismm specifications</li>
        <li>Inspected rooms and reported maintenance issues</li>
        <li>Set up and tested AV equipment (laptops, projectors, touch panels)</li>
        <li>Assisted clients and handled real-time setup changes</li>
      </ul>
    </div>

    <div class="project">
      <div class="project-title">Citi</div>
      <div class="project-meta">Software Engineering Intern · Jun 2024 – Jul 2024</div>
      <ul class="project-list">
        <li>Migrated large-scale payments data to cloud, enabling scalable operations across 90+ countries and 19,000 institutions</li>
        <li>Built an onboarding utility to automate database setup and MongoDB collection creation for scalable cloud deployment</li>
      </ul>
    </div>

  </section>

  <hr />

  <section id="projects">
    <h2>Projects</h2>

    <?php if ($projects): ?>
      <?php foreach ($projects as $p): ?>
        <div class="project">
          <div class="project-title"><?= htmlspecialchars($p['title']) ?></div>
          <div class="project-meta"><?= htmlspecialchars($p['stack']) ?></div>
          <p class="project-desc"><?= htmlspecialchars($p['description']) ?></p>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>No projects yet.</p>
    <?php endif; ?>

  </section>

  <hr />

  <section id="contact">
    <h2>Contact</h2>
    <ul class="contact-list">
      <li><span>Email</span> <a href="mailto:budkerujuta@gmail.com">budkerujuta@gmail.com</a></li>
      <li><span>LinkedIn</span> <a href="https://linkedin.com/in/rujuta-budke" target="_blank">Rujuta Budke</a></li>
      <li><span>GitHub</span> <a href="https://github.com/rujuta13" target="_blank">github.com/rujuta13</a></li>
    </ul>
  </section>

  <footer>© 2026 Rujuta Budke</footer>

</body>
</html>

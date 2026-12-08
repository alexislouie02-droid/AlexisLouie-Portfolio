<?php
// Update these details with the contact information you want to display.
$heroGreeting = 'HELLO'; // Greeting displayed in the hero section.
$contactEmail = 'alexislouie02@gmail.com';
$contactPhone = '09975241607';
$contactLocation = 'Subic Ibaba, Agoncillo, Batangas ';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#f1f0ec">
  <meta name="description" content="Alexis Louie De Leon — Information Technology professional portfolio.">
  <title>Alexis Louie De Leon — Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <div class="topbar"><span>Independent portfolio · 2026</span><span>Based in Batangas, Philippines</span></div>
  <div class="wrap">
    <header>
      <a class="brand" href="#home">ALEXIS <span>LOUIE DE LEON</span></a>
      <button class="menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">MENU <span>＋</span></button><nav class="nav" aria-label="Main navigation"><a href="#about">About</a><a href="#skills">Skills</a><a href="#experience">Experience</a><a href="#education">Background</a><a class="contact-link" href="#contact">Let's talk ↗</a></nav>
    </header>
    <main>
      <section class="hero" id="home" style="padding-top:0;padding-bottom:0">
        <div class="hero-copy"><div class="eyebrow">IT graduate · Aspiring IT professional</div><h1><span><?= htmlspecialchars($heroGreeting, ENT_QUOTES, 'UTF-8') ?>,</span><span class="outline">I'M ALEXIS.</span></h1><p class="hero-desc">A motivated Information Technology graduate with experience in administrative support, data management, and day-to-day technology assistance. I enjoy solving problems, learning new tools, and making work run more smoothly.</p><div class="hero-actions"><a class="btn dark" href="#about">Discover more ↘</a><a class="btn" href="#experience">View experience</a></div></div>
        <div class="hero-visual"><img src="assets/alexis-fullbody.webp" alt="Alexis wearing a red polo shirt and jeans" /><div class="vertical-note">CURIOUS MIND · PRACTICAL THINKER · ALWAYS LEARNING</div></div>
      </section>
    </main>
  </div>
  <div class="ticker"><div class="ticker-track">INFORMATION TECHNOLOGY <b>✳</b> ADMINISTRATIVE SUPPORT <b>✳</b> IT SUPPORT <b>✳</b> DATA MANAGEMENT <b>✳</b> INFORMATION TECHNOLOGY <b>✳</b> ADMINISTRATIVE SUPPORT <b>✳</b> IT SUPPORT <b>✳</b> DATA MANAGEMENT <b>✳</b></div></div>
  <div class="wrap">
    <section id="about"><div class="section-head"><div><div class="section-kicker">01 / A little introduction</div><h2 class="section-title">ABOUT ME<span style="color:#999">.</span></h2></div><div class="section-number">WHO I AM</div></div>
      <div class="about-grid"><div class="about-photo">
        <img src="assets/alexis-portrait.webp" alt="Portrait of Alexis Louie De Leon"/><div class="photo-label">ALEXIS LOUIE DE LEON</div></div><div class="about-copy"><p class="lead">I bring together a foundation in technology and a practical approach to getting things done.</p><p>I am an Information Technology graduate with experience in hospital administration and virtual assistance-related tasks. My background includes data encoding, documentation, basic technical support, records management, and working with information systems. I am eager to grow in an entry-level IT support or service desk role where I can apply my technical, communication, and problem-solving skills.</p><p>I value being organized, dependable, and open to learning. Whether supporting users, handling records, or exploring new technology, I aim to deliver accurate and thoughtful work.</p><div class="facts"><div class="fact"><small>Education</small><strong>BS in Information Technology</strong></div><div class="fact"><small>Location</small><strong>Batangas, Philippines</strong></div><div class="fact"><small>Career interest</small><strong>IT Support · Service Desk</strong></div><div class="fact"><small>Approach</small><strong>Adaptable & detail-oriented</strong></div></div></div></div>
    </section>
    <section class="skills-section" id="skills"><div class="section-head"><div><div class="section-kicker">02 / What I bring</div><h2 class="section-title">SKILLS & TOOLS<span style="color:#777">.</span></h2></div><div class="section-number">MY TOOLKIT</div></div><div class="skills-grid">
      <article class="skill"><div class="n">01 — PRODUCTIVITY</div><h3>Office Tools</h3><p>Microsoft Word, Excel, PowerPoint, and Outlook; documentation and productivity tasks.</p></article>
      <article class="skill"><div class="n">02 — TECHNICAL</div><h3>IT Support</h3><p>Basic computer troubleshooting, system support, and technical assistance.</p></article>
      <article class="skill"><div class="n">03 — OPERATIONS</div><h3>Data & Records</h3><p>Data entry, encoding, documentation, record keeping, and file organization.</p></article>
      <article class="skill"><div class="n">04 — CLOUD</div><h3>AWS Foundations</h3><p>AWS Cloud Foundations and Cloud Architecture training.</p></article>
      <article class="skill"><div class="n">05 — SYSTEMS</div><h3>Business Software</h3><p>Exposure to Xero, QuickBooks, and Field Service Management software.</p></article>
      <article class="skill"><div class="n">06 — ADMIN</div><h3>Office Administration</h3><p>Scheduling support, coordination, procurement documentation, and organization.</p></article>
      <article class="skill"><div class="n">07 — COMMUNICATION</div><h3>Team Support</h3><p>Coordinating with staff and providing reliable day-to-day assistance.</p></article>
      <article class="skill"><div class="n">08 — LEARNING</div><h3>Continuous Growth</h3><p>Curious, adaptable, and actively building technical and professional skills.</p></article>
    </div></section>
    <section id="experience"><div class="section-head"><div><div class="section-kicker">03 / Where I've worked</div><h2 class="section-title">EXPERIENCE<span style="color:#999">.</span></h2></div><div class="section-number">PRACTICAL EXPERIENCE</div></div>
      <div class="experience-list">
        <article class="experience-item"><div class="date">APRIL 2026 — OCTOBER 2026<br>ASSISTANT ROLE</div><div class="role"><h3>Assistant Administrative Virtual Assistant</h3><div class="company">Crescenia Business Consultancy & Services</div><ul><li>Worked with Field Service Management software (JIMPRO).</li><li>Used cloud-based accounting and bookkeeping software, including Xero.</li><li>Handled accounting and financial management tasks using QuickBooks.</li><li>Assisted with procurement, supplier sourcing, purchase requests, and contract management.</li><li>Supported accounts payable, accounts receivable, debt collection, and bank statement reconciliation.</li></ul></div></article>
        <article class="experience-item"><div class="date">FEBRUARY 2025 — MAY 2025<br>INTERNSHIP</div><div class="role"><h3>Assistant Administrative Intern</h3><div class="company">Metro Lemery Medical Center</div><ul><li>Assisted with data encoding and documentation.</li><li>Provided basic system and IT support.</li><li>Used the Hospital Information Management System (HIMS).</li><li>Coordinated with staff on daily administrative tasks.</li><li>Maintained accurate records and files.</li></ul></div></article>
      </div>
    </section>
    <section id="education"><div class="section-head"><div><div class="section-kicker">04 / Learning & development</div><h2 class="section-title">BACKGROUND<span style="color:#999">.</span></h2></div><div class="section-number">EDUCATION & ACHIEVEMENTS</div></div>
      <div class="education-grid"><div class="edu-card"><div class="section-kicker">Education</div><h3>Batangas State University – TNEU</h3><p>College · 2025</p><div class="cert-list"><div class="cert">Dean's Lister — First Semester<span>Academic Year 2023–2024</span></div></div></div><div class="edu-card"><div class="section-kicker">Certificates of completion</div><div class="cert-list"><div class="cert">AWS Academy Graduate — Cloud Architecting<span>Amazon Web Services Training and Certification · April 2025</span></div><div class="cert">AWS Academy Graduate — Cloud Foundations<span>Amazon Web Services Training and Certification · March 2025</span></div></div></div></div>
    </section>
  </div>
  <section class="contact" id="contact"><div class="wrap contact-grid">
    <div class="contact-intro"><div class="contact-kicker">HAVE A PROJECT OR OPPORTUNITY?</div><h2>LET'S START A<br><em>CONVERSATION.</em></h2><p>I'm open to opportunities where I can contribute, learn, and grow professionally. Feel free to reach out through my contact details.</p><a class="contact-cta" href="mailto:<?= rawurlencode($contactEmail) ?>">CONTACT ME <span>↗</span></a></div>
    <div class="contact-details">
      <div class="contact-detail"><span>EMAIL</span><strong><?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?></strong></div>
      <div class="contact-detail"><span>PHONE</span><strong><?= htmlspecialchars($contactPhone, ENT_QUOTES, 'UTF-8') ?></strong></div>
      <div class="contact-detail"><span>LOCATION</span><strong><?= htmlspecialchars($contactLocation, ENT_QUOTES, 'UTF-8') ?></strong></div>
    </div>
  </div></section>
  <footer><div class="wrap footer-inner"><strong>ALEXIS LOUIE DE LEON</strong><span>PORTFOLIO · <?= date('Y') ?></span><span>BUILT WITH CURIOSITY.</span></div></footer>
  

  <script src="js/script.js" defer></script>
</body>
</html>

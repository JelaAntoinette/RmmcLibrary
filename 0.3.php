<?php
require_once 'config/layout.php';
renderPublicHead('About', 'about');
?>
  <style>
    .content-page { max-width: 820px; margin: 0 auto; padding: 40px 24px; }
    .content-page h1 { font-size: 1.8rem; color: var(--primary); margin-bottom: 6px; }
    .content-page .subtitle { color: var(--text-muted); margin-bottom: 28px; font-size: .95rem; }
    .content-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(0,0,0,.08);
      padding: 32px;
      margin-bottom: 24px;
    }
    .content-card p { margin-bottom: 14px; line-height: 1.75; color: #444; }
    .content-card p:last-child { margin-bottom: 0; }
    .about-banner {
      background: linear-gradient(135deg, var(--primary), #3d5a80);
      color: #fff;
      border-radius: 12px;
      padding: 32px;
      text-align: center;
      margin-bottom: 24px;
    }
    .about-banner img { width: 90px; height: 90px; border-radius: 50%; background: #fff; padding: 6px; margin-bottom: 14px; }
    .about-banner h2 { font-size: 1.4rem; margin-bottom: 6px; }
    .about-banner p  { opacity: .85; font-size: .95rem; }
  </style>
</head>
<body>
<?php renderPublicNav('about'); ?>

<div class="content-page">
  <div class="about-banner">
    <img src="pictures/high_quality_logo.png" alt="RMMC Logo">
    <h2>About RMMC Library</h2>
    <p>Ramon Magsaysay Memorial Colleges — General Santos City</p>
  </div>

  <div class="content-card">
    <p>
      The Ramon Magsaysay Memorial Colleges (RMMC) Library is committed to providing quality resources and services
      that support the academic and research needs of students, faculty, and staff. As a vital part of the institution,
      the library serves as a hub for learning, discovery, and innovation.
    </p>
    <p>
      Our library houses an extensive collection of books, journals, digital resources, and research materials.
      It also provides access to online databases, e-books, and academic references to enhance learning experiences
      and promote independent study.
    </p>
    <p>
      Beyond resources, the RMMC Library offers a conducive environment for studying, group discussions,
      and collaborative projects. It is designed to nurture a culture of reading, critical thinking, and lifelong learning.
    </p>
    <p>
      With dedicated librarians and staff, the library continuously strives to adapt to technological advancements,
      ensuring that every user gains access to reliable information and efficient library services.
    </p>
  </div>

  <div style="text-align:center;">
    <a href="0.1.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Log In to Access Resources</a>
    &nbsp;
    <a href="0.2.php" class="btn btn-accent"><i class="fas fa-user-plus"></i> Register Now</a>
  </div>
</div>

<?php renderFooter(); ?>
</body>
</html>

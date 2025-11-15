<?php
ob_start();
include("admin/inc/config.php");
include("admin/inc/functions.php");
include("admin/inc/CSRF_Protect.php");
$csrf = new CSRF_Protect(); 

?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Notre équipe — EMPIRE BUILDER</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root{
      --bg: #1a1a1a;
      --card: #222;
      --muted: #9aa0a6;
      --accent: #4a9eff;
      --text: #f3f4f6;
      --gap: 14px;
    }

    /* Page / container */
    html,body{
      height:100%;
      margin:0;
      font-family: "Segoe UI", Roboto, system-ui, -apple-system, "Helvetica Neue", Arial;
      background-color: var(--bg);
      color: var(--text);
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }
    .container{
      max-width:1100px;
      margin: 0 auto;
      padding: 28px;
    }

    .hero-text h1{
      font-size:1.6rem;
      margin: 0 0 10px 0;
    }
    .back-to-projects{
      display:inline-block;
      color:var(--text);
      text-decoration:none;
      margin-bottom:16px;
      opacity:0.95;
    }
    .btn{
      background: transparent;
      border:1px solid var(--accent);
      color:var(--text);
      padding:8px 12px;
      border-radius:6px;
      text-decoration:none;
      cursor:pointer;
    }

    /* Team list: column so each .person spans full width */
    .team{
      display:flex;
      flex-direction:column;
      gap:var(--gap);
      margin-top:18px;
    }

    /* Person card: full-width */
    .person{
      width:100%;
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius:10px;
      padding:14px;
      box-sizing:border-box;
      display:flex;
      align-items:flex-start;
      gap:12px;
      border:1px solid rgba(255,255,255,0.04);
      cursor:pointer; /* whole card clickable */
      outline: none;
      transition: transform 150ms ease, box-shadow 150ms ease;
    }
    .person:focus,
    .person:hover{
      transform: translateY(-3px);
      box-shadow: 0 6px 18px rgba(0,0,0,0.6);
    }

    .person .photo{
      flex: 0 0 96px;
      height:96px;
      border-radius:8px;
      overflow:hidden;
      position:relative;
      background: #111;
    }
    .person .photo img{
      width:100%;
      height:100%;
      object-fit:cover;
      display:block;
    }

    /* Main info */
    .person .meta{
      flex:1 1 auto;
      display:flex;
      flex-direction:column;
      gap:6px;
    }
    .person .name{
      font-weight:700;
      font-size:1.05rem;
    }
    .person .role{
      color:var(--muted);
      font-size:0.92rem;
    }
    .person .toggle-icon{
      flex:0 0 36px;
      display:flex;
      align-items:center;
      justify-content:center;
      color:var(--muted);
    }

    /* Collapsible details (hidden by default) */
    .person-details{
      width:100%;
      box-sizing:border-box;
      overflow:hidden;
      transition: max-height 260ms cubic-bezier(.2,.9,.3,1), opacity 200ms ease;
      max-height:0;
      opacity:0;
      padding:0 14px;
    }
    .person.open + .person-details{
      /* handled by JS to set max-height */
    }

    .person-details .inner{
      padding:12px 0 18px 0;
      color: #dfe6ea;
      line-height:1.45;
    }

    /* small layout tweak to place details under person (full width) */
    .person-wrapper{
      display:flex;
      flex-direction:column;
      width:100%;
    }

    /* Responsive: on wide screens show photo left, meta center, icon right */
    @media(min-width:880px){
      .person{ padding:18px; }
      .person .meta{ padding-right:8px; }
      .person .photo{ flex-basis:110px; height:110px; }
    }

    /* Muted text */
    .muted{ color:var(--muted); margin-top:4px; }

    /* accessibility focus style for keyboard */
    .person:focus{
      box-shadow: 0 0 0 3px rgba(74,158,255,0.12), 0 8px 20px rgba(0,0,0,0.6);
    }
  </style>
</head>
<body>
  <main class="container">
    <section id="about-page">
      <div class="hero">
        <div>
          <a href="index.php" class="back-to-projects">
            <i class="fas fa-arrow-left"></i> Retour à l'accueil
          </a>
          <div class="hero-text">
            <h1>Les membres qui font bouger EMPIRE BUILDER</h1>
            <div style="display:flex;gap:12px;align-items:center;margin-top:10px">
              <button class="btn" style="color:#fff;">Voir la présentation</button>
              <a class="btn" href="media.php?categ=Tchomdja">Voir nos Médias</a>
            </div>
          </div>
        </div>

        <section style="margin-top:34px">
          <h2>Notre équipe</h2>
          <p class="muted">Une équipe pluridisciplinaire mêlant designers, ingénieurs et coordinateurs.</p>

          <div class="team" id="team">

            <?php
              $statement = $pdo->prepare("SELECT * FROM tbl_team ");
              $statement->execute();
              $result = $statement->fetchAll(PDO::FETCH_ASSOC);
              foreach ($result as $row) {
                  // sanitize output when echoing in production
                  $name = htmlspecialchars($row['team_name']);
                  $post = htmlspecialchars($row['team_post']);
                  $photo = htmlspecialchars($row['team_photo']);
                  $about = nl2br(htmlspecialchars($row['team_about']));
                  ?>
                  <div class="person-wrapper">
                    <div class="person" role="button" tabindex="0"
                         aria-expanded="false"
                         aria-controls="details-<?php echo $row['Id'] ?? uniqid(); ?>">
                      <div class="photo" aria-hidden="true">
                        <img src="assets/uploads/<?php echo $photo; ?>" alt="<?php echo $name; ?>">
                      </div>

                      <div class="meta">
                        <div class="name"><?php echo $name; ?></div>
                        <div class="role"><?php echo $post; ?></div>
                        <div class="muted" style="margin-top:8px; font-size:0.92rem;">
                          <!-- short preview : first 100 chars -->
                          <?php
                            $preview = strip_tags($row['team_about']);
                            if (strlen($preview) > 120) {
                              echo htmlspecialchars(substr($preview,0,120)) . '...';
                            } else {
                              echo htmlspecialchars($preview);
                            }
                          ?>
                        </div>
                      </div>

                      <div class="toggle-icon" aria-hidden="true">
                        <i class="fas fa-chevron-down"></i>
                      </div>
                    </div>

                    <div id="details-<?php echo $row['Id'] ?? uniqid(); ?>" class="person-details" aria-hidden="true">
                      <div class="inner">
                        <div style="font-weight:700; margin-bottom:6px;"><?php echo $name; ?> — <span style="font-weight:600; color:var(--muted)"><?php echo $post; ?></span></div>
                        <div><?php echo $about; ?></div>
                        <!-- example additional fields: email / phone if present -->
                        <?php if(!empty($row['team_email'])): ?>
                          <div style="margin-top:10px; font-size:0.95rem;"><strong>Contact :</strong> <?php echo htmlspecialchars($row['team_email']); ?></div>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                  <?php
              }
            ?>

          </div>
        </section>
      </div>
    </section>
  </main>

  <script>
    // Script pour gérer l'accordion d'expansion (accessible)
    (function(){
      const persons = Array.from(document.querySelectorAll('.person'));
      persons.forEach(person => {
        const wrapper = person.parentElement; // .person-wrapper
        const details = wrapper.querySelector('.person-details');
        const detailsInner = details.querySelector('.inner');

        // ensure details collapsed initially
        details.style.maxHeight = '0px';
        details.style.opacity = '0';
        details.setAttribute('aria-hidden','true');

        function open() {
          person.classList.add('open');
          person.setAttribute('aria-expanded','true');
          details.setAttribute('aria-hidden','false');
          // compute height for smooth animation
          details.style.maxHeight = detailsInner.scrollHeight + 20 + 'px';
          details.style.opacity = '1';
          // rotate icon
          const icon = person.querySelector('.toggle-icon i');
          if(icon) icon.style.transform = 'rotate(180deg)';
        }
        function close() {
          person.classList.remove('open');
          person.setAttribute('aria-expanded','false');
          details.setAttribute('aria-hidden','true');
          details.style.maxHeight = '0px';
          details.style.opacity = '0';
          const icon = person.querySelector('.toggle-icon i');
          if(icon) icon.style.transform = 'rotate(0deg)';
        }
        function toggle() {
          const expanded = person.getAttribute('aria-expanded') === 'true';
          if(expanded) close(); else open();
        }

        // Click
        person.addEventListener('click', function(e){
          // avoid toggling when clicking on links inside (if any)
          toggle();
        });

        // Keyboard: Enter or Space toggles
        person.addEventListener('keydown', function(e){
          if(e.key === 'Enter' || e.key === ' '){
            e.preventDefault();
            toggle();
          }
          // ESC to close
          if(e.key === 'Escape'){
            close();
            person.blur();
          }
        });

        // Close when clicking outside a person? Optional - not implemented by default.
      });

      // Optional: close all when clicking outside any person (uncomment if wanted)
      /*
      document.addEventListener('click', function(e){
        if(!e.target.closest('.person') && !e.target.closest('.person-details')) {
          document.querySelectorAll('.person.open').forEach(p=>{
            p.click(); // toggle close
          });
        }
      });
      */
    })();
  </script>
</body>
</html>

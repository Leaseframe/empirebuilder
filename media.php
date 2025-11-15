<?php
ob_start();
include("admin/inc/config.php");
include("admin/inc/functions.php");
include("admin/inc/CSRF_Protect.php");
$csrf = new CSRF_Protect(); 

      if(!isset($_REQUEST['categ'])) {
          header('location: index.php');
          exit;
      } else {
          $statement = $pdo->prepare("SELECT * FROM tbl_medias WHERE categ_m= ?");
          $statement->execute(array($_REQUEST['categ']));
          $result = $statement->fetchAll(PDO::FETCH_ASSOC);


          $statement = $pdo->prepare("SELECT * FROM tbl_video WHERE categ_m= ?");
          $statement->execute(array($_REQUEST['categ']));
          $result_vide = $statement->fetchAll(PDO::FETCH_ASSOC);

      }


 ?>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Médias</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && (e.key === 'u' || e.key === 'U')) {
          e.preventDefault();
        }
    });

    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    });
</script>

<style>
    :root{
      --bg:#0f1724; --card:#0b1220; --muted:#94a3b8; --accent:#e6b450; --glass:rgba(255,255,255,0.06);
      --maxw:1200px; --gap:24px; --radius:14px; --transition:.28s;
      font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
    }
    *{box-sizing:border-box}
    body{
    	margin:0;
    	/*background:linear-gradient(180deg,#071122 0%, #081427 60%);*/
        background-color: #1a1a1a;
    	color: #e6eef8;
    	line-height:1.5
    }
    a{color:inherit;text-decoration:none}
    .container{max-width:var(--maxw);margin:0 auto;padding:40px 24px}

    /* Header */
    header{display:flex;align-items:center;justify-content:space-between;padding:22px 24px;background:transparent;position:sticky;top:0;z-index:40}
    .logo{font-weight:700;letter-spacing:1px;font-size:20px}
    nav{display:flex;gap:18px;align-items:center}
    .nav-item{position:relative;padding:8px 12px;border-radius:10px;cursor:pointer}
    .nav-item:hover{background:var(--glass)}
    /* submenu - horizontal mega */
    .submenu{position:absolute;left:50%;transform:translateX(-50%);top:calc(100% + 12px);min-width:720px;background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));backdrop-filter:blur(6px);border-radius:12px;padding:18px;display:none;box-shadow:0 8px 30px rgba(2,6,23,0.6)}
    .nav-item:hover .submenu{display:block}
    .submenu-grid{display:flex;gap:12px}
    .submenu-col{flex:1}
    .submenu .item{padding:8px 10px;border-radius:8px;display:block}
    .submenu .item:hover{background:rgba(255,255,255,0.02)}

    /* Hero */
    .hero{display:grid;grid-template-columns:1fr 420px;gap:30px;align-items:center;padding:40px 0}
    .hero-visual{height:420px;border-radius:14px;background-image:linear-gradient(135deg, rgba(230,180,80,0.06), rgba(12,18,28,0.03)), url('https://images.unsplash.com/photo-1523413651479-597eb2da0ad6?q=80&w=1600&auto=format&fit=crop&ixlib=rb-4.0.3&s=');background-size:cover;background-position:center;box-shadow:0 20px 50px rgba(2,6,23,0.6)}
    .hero-text h1{font-size:42px;margin:0 0 12px}
    .hero-text p{color:var(--muted);margin:0 0 18px}

    /* About content */
    .cards{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:22px}
    .card{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));border-radius:12px;padding:18px}
    .meta{font-size:13px;color:var(--muted);margin-bottom:6px}

    /* Team */
    .team{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-top:26px}
    .person{background:var(--card);padding:14px;border-radius:12px}
    .person img{width:100%;height:220px;object-fit:cover;border-radius:8px;margin-bottom:10px}
    .name{font-weight:600}
    .role{font-size:13px;color:var(--muted)}

    /* Media page */
    .media-toolbar{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin:18px 0}
    .btn{padding:8px 14px;border-radius:999px;background:transparent;border:1px solid rgba(255,255,255,0.06);cursor:pointer}
    .btn.active{background:var(--accent);color:#0c0f12}
    .media-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
    .media-card{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));border-radius:12px;overflow:hidden}
    .media-card img{width:100%;height:200px;object-fit:cover}
    .media-card .info{padding:12px}
    .media-card .title{font-weight:600}
    .media-card .date{font-size:13px;color:var(--muted)}

    /* footer */
    footer{padding:36px 0;color:var(--muted);text-align:center}

    /* responsive */
    @media (max-width:1000px){
      .hero{grid-template-columns:1fr}
      .team{grid-template-columns:repeat(2,1fr)}
      .cards{grid-template-columns:repeat(2,1fr)}
      .media-grid{grid-template-columns:repeat(2,1fr)}
      .submenu{min-width:90%;left:50%;transform:translateX(-50%)}
    }
    @media (max-width:620px){
      header{padding:12px}
      .team{grid-template-columns:1fr}
      .cards{grid-template-columns:1fr}
      .media-grid{grid-template-columns:1fr}
      .hero-visual{height:260px}
      .hero-text h1{font-size:28px}
      nav{display:none}
    }

    /* Simple lightbox */
    .lightbox{position:fixed;inset:0;background:rgba(0,0,0,0.75);display:flex;align-items:center;justify-content:center;z-index:60;opacity:0;pointer-events:none;transition:var(--transition)}
    .lightbox.open{opacity:1;pointer-events:auto}
    .lightbox img{max-width:90%;max-height:80%;border-radius:8px}

    video {
      width: 300px;
      height: 100%;
      display: block;
      background: #fff;
      box-shadow: 1px 1px 5px rgba(0, 0, 0, 0.5);
    }

    .footer-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 20px 0;
    }

    .social-links {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .social-link {
        color: #666;
        text-decoration: none;
        font-size: 15px;
        transition: all 0.3s ease;
        padding: 4px;
        border-radius: 60%;
        background: #f8f9fa;
    }

    .social-link:hover {
        transform: translateY(-2px);
    }

    .facebook:hover { color: #1877F2; background: #1877F222; }
    .linkedin:hover { color: #0077B5; background: #0077B522; }
    .youtube:hover { color: #FF0000; background: #FF000022; }
    .tiktok:hover { color: #000000; background: #00000022; }
    .instagram:hover { color: #E4405F; background: #E4405F22; }

    /* Responsive Mobile */
    @media (max-width: 768px) {
        .footer-container {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }
        
        .social-links {
            justify-content: center;
            gap: 10px;
        }
        
        .social-link {
            font-size: 18px;
            padding: 6px;
        }
    }

    @media (max-width: 480px) {
        .social-links {
            gap: 8px;
        }
        
        .social-link {
            font-size: 16px;
            padding: 5px;
        }
    }
  </style>
</head>
<body>

<main class="container">
  <section id="media-page">
    <a href="index.php" class="back-to-projects">
      <i class="fas fa-arrow-left"></i> Retour à l'accueil
    </a>
    <h2>Médias & Publications</h2>
    <p class="muted">Découvrez nos médias <?php echo $_REQUEST['categ']; ?> sur vos écrans</p>

    <div class="media-toolbar" >
      <button class="btn active" data-filter="all" style="color:#fff;">Tous</button>
      <button class="btn" data-filter="press" style="color:#fff;">Images</button>
      <button class="btn" data-filter="video" style="color:#fff;">Vidéos</button>
    </div>

    <div class="media-grid" id="mediaGrid">
      <?php foreach($result as $item): ?>
        <article class="media-card" data-type="press" data-title="Entretien fondateur">
          <img src="assets/uploads/<?php echo htmlspecialchars($item['img_m']); ?>" alt="media" id="medias">
          <div class="info">
            <div class="title">
              <?php echo htmlspecialchars($item['title_m']); ?>
            </div>
            <div class="date">
              <?php echo htmlspecialchars(date("M Y", strtotime($item['date_m']))); ?> — <?php echo htmlspecialchars($item['categ_m']); ?>
            </div>
            <p><?php echo htmlspecialchars(substr($item['desc_m'], 0, 80) . (strlen($item['desc_m']) > 80 ? '...' : '')); ?></p>
            <button type="submit" class="btn" style="background: lightyellow;">
              <a href="detailsmedia.php?m_id=<?= $item['id_m'].'&categ='.$item['categ_m'] ?>">
                Voir plus
              </a>
            </button>
          </div> 
        </article>
      <?php endforeach; ?>

      <?php foreach($result_vide as $item): ?>
        <article class="media-card" data-type="video" data-title="Conférence climatique">
          <video id="vides" loop="true" controls controlsList = "nodownload" disablePictureInPicture = true>
              <source src="<?php echo htmlspecialchars($item['link_video']); ?>" type="video/mp4" />
          </video>
        </article>
      <?php endforeach; ?>
    </div>

  </section>
</main>
  <footer class="container footer-container">
        <div>
            © <?php echo date('Y'); ?> Développé par leaseframe. Tous droits réservés.
        </div>
        
        <div class="social-links">
            <?php
            $statement = $pdo->prepare("SELECT * FROM tbl_social ");
            $statement->execute();
            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
            foreach ($result as $row) {
                ?>
                <?php if($row['social_url'] != ''): ?>
                    <li style="list-style: none;">
                        <?php if ($row['social_name'] == 'Facebook'): ?>
                            <a href="<?php echo $row['social_url']; ?>" target="_blank" class="social-link facebook">
                                <i class="<?php echo $row['social_icon']; ?>"></i>
                            </a>
                        <?php elseif($row['social_name'] == 'LinkedIn') : ?>
                            <a href="<?php echo $row['social_url']; ?>" target="_blank" class="social-link linkedin">
                                <i class="<?php echo $row['social_icon']; ?>"></i>
                            </a>
                        <?php elseif($row['social_name'] == 'YouTube') : ?>
                            <a href="<?php echo $row['social_url']; ?>" target="_blank" class="social-link youtube">
                                <i class="<?php echo $row['social_icon']; ?>"></i>
                            </a>
                        <?php elseif($row['social_name'] == 'TikTok') : ?>
                            <a href="<?php echo $row['social_url']; ?>" target="_blank" class="social-link tiktok">
                                <i class="<?php echo $row['social_icon']; ?>"></i>
                            </a>
                        <?php elseif($row['social_name'] == 'Instagram') : ?>
                            <a href="<?php echo $row['social_url']; ?>" target="_blank" class="social-link instagram">
                                <i class="<?php echo $row['social_icon']; ?>"></i>
                            </a>
                        <?php endif ?>
                        
                    </li>
                <?php endif; ?>
                <?php
            }
            ?>

        </div>
    </footer>

  <script>
    // simple inter-page helpers
    const vides = document.getElementById('vides');

    vides.addEventListener("contextmenu", e => e.preventDefault());

    const media = document.getElementById('medias');

    media.addEventListener("contextmenu", e => e.preventDefault());

    function showMedia(){
      document.getElementById('media-page').scrollIntoView({behavior:'smooth'});
    }
    function scrollToTeam(){
      document.getElementById('team').scrollIntoView({behavior:'smooth'});
    }

    // media filtering
    const buttons = document.querySelectorAll('.media-toolbar .btn');
    const grid = document.getElementById('mediaGrid');
    const items = Array.from(grid.querySelectorAll('.media-card'));
    buttons.forEach(b=>b.addEventListener('click', ()=>{
      buttons.forEach(x=>x.classList.remove('active'));
      b.classList.add('active');
      const f = b.dataset.filter;
      filterMedia(f);
    }));
    function filterMedia(filter){
      items.forEach(it=>{
        if(filter==='all' || it.dataset.type===filter) it.style.display='block'; else it.style.display='none';
      });
    }

    // search
    const search = document.getElementById('searchMedia');
    search.addEventListener('input', ()=>{
      const q = search.value.trim().toLowerCase();
      items.forEach(it=>{
        const title = it.dataset.title.toLowerCase();
        it.style.display = title.includes(q) ? 'block' : 'none';
      });
    });

    // lightbox on click
    items.forEach(it=>{
      it.addEventListener('click', ()=>{
        const img = it.querySelector('img').src;
        const lb = document.getElementById('lightbox');
        const lbImg = document.getElementById('lightboxImg');
        lbImg.src = img; lb.classList.add('open');
      })
    });
    function closeLightbox(e){
      if(e.target.id==='lightbox' || e.target.id==='lightboxImg'){
        document.getElementById('lightbox').classList.remove('open');
      }
    }

    // small progressive enhancement: keyboard escape
    document.addEventListener('keydown', (e)=>{ if(e.key==='Escape') document.getElementById('lightbox').classList.remove('open'); });

  </script>
</body>
</html>
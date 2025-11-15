<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>About</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <meta name="description" content="About & Media — studio d'architecture inspiré par SAOTA. Pages About et Media responsives." />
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
  </style>
</head>
<main class="container">
<section id="about-page">
<div class="hero">
<div>
  <a href="index.php" class="back-to-projects">
    <i class="fas fa-arrow-left"></i> Retour à l'accueil
 </a>
<div class="hero-text">
<h1>Entre art & fonction — l'architecture réinventée</h1>
<p>Nous concevons des espaces qui dialoguent avec leur contexte, alliant audace, élégance et pertinence.</p>
<div style="display:flex;gap:12px;align-items:center">
<button class="btn" onclick="scrollToTeam()" style="color:#fff;">Rencontrez l'équipe</button>
<a class="btn" href="media.php">Voir nos Médias</a>
</div>
</div>
<div class="cards" style="margin-top:20px">
<div class="card">
<div class="meta">Design</div>
<h3>Approche conceptuelle</h3>
<p>Sculptons la lumière, la matérialité et la relation à l’environnement pour façonner des lieux mémorables.</p>
</div>
<div class="card">
<div class="meta">Technique</div>
<h3>Ingénierie intégrée</h3>
<p>Coordination structurelle et systèmes complexes pour une exécution sans faille.</p>
</div>
<div class="card">
<div class="meta">Durabilité</div>
<h3>Conception responsable</h3>
<p>Stratégies passives, matériaux locaux et optimisation énergétique.</p>
</div>
</div>
</div>


<div>
<div class="hero-visual"></div>
<div style="margin-top:14px;color:var(--muted)"><strong>Chiffres clés</strong><br/>+45 projets — 3 continents — 12 récompenses</div>
</div>
</div>


<section style="margin-top:34px">
<h2>Notre équipe</h2>
<p class="muted">Une équipe pluridisciplinaire mêlant designers, ingénieurs et coordinateurs.</p>
<div class="team" id="team">
<div class="person"><img src="img/team1.jpg" alt="person"><div class="name">Amina Diallo</div><div class="role">Fondatrice / Directrice</div></div>
<div class="person"><img src="img/team2.jpg" alt="person"><div class="name">Jean Koulibaly</div><div class="role">Chef de projet</div></div>
<div class="person"><img src="img/team3.jpg" alt="person"><div class="name">Sofia Conte</div><div class="role">Architecte principale</div></div>
<div class="person"><img src="img/team4.jpg" alt="person"><div class="name">Marc T.</div><div class="role">Ingénieur structure</div></div>
</div>
</section>


<section style="margin-top:34px;display:flex;gap:20px;align-items:flex-start">
<div style="flex:1;background:var(--card);padding:18px;border-radius:12px">
<h3>Notre histoire</h3>
<p>Fondée en 20XX, notre agence est née d'une volonté de concilier design contemporain et sens du lieu. Nous avons évolué du résidentiel local vers des projets internationaux tout en conservant une approche contextuelle.</p>
</div>
<!-- <div style="width:320px;background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));padding:18px;border-radius:12px">
<h4>Nos engagements</h4>
<ul>
<li>Réduction de l'empreinte carbone</li>
<li>Soutien aux artisans locaux</li>
<li>Transparence & qualité</li>
</ul>
</div> -->
</section>
</section>
</main>
<footer class="container">
        © <?php echo date('Y'); ?> Développé par leaseframe. Tous droits réservés.
    </footer>

  <script>
    // simple inter-page helpers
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
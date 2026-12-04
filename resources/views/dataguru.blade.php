<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Direktori Guru — Jurusan PPLG SMKN 4 Tasikmalaya</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-teal: #0f766e;
      --primary-dark: #115e59;
      --teal-light: #f0fdfa;
      --teal-border: #ccfbf1;
      --bg-page: #f8fafc;
      --card-bg: #ffffff;
      --text-main: #0f172a;
      --text-muted: #64748b;
      --border-color: #e2e8f0;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
    body { background-color: var(--bg-page); color: var(--text-main); display: flex; flex-direction: column; min-height: 100vh; }
    .container { max-width: 1200px; width: 100%; margin: 0 auto; padding: 0 24px; }
    
    /* Navbar */
    .navbar { background-color: var(--primary-teal); color: #fff; padding: 14px 0; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 8px rgba(15, 118, 110, 0.15); }
    .nav-content { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
    .brand { display: flex; align-items: center; gap: 12px; }
    .brand-logo { background: #fff; color: var(--primary-teal); font-weight: 700; font-size: 13px; padding: 8px 10px; border-radius: 8px; }
    .brand-text small { display: block; font-size: 10px; letter-spacing: 0.8px; opacity: 0.85; }
    .brand-text h1 { font-size: 16px; font-weight: 600; }
    .nav-links { display: flex; gap: 8px; }
    .nav-btn { background: transparent; border: none; color: rgba(255, 255, 255, 0.85); padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; text-decoration: none; transition: 0.2s; }
    .nav-btn:hover { background: rgba(255, 255, 255, 0.12); color: #fff; }
    .nav-btn.active { background: #fff; color: var(--primary-teal); font-weight: 600; }

    /* Main Content */
    .main-content { flex: 1; padding: 32px 24px; }
    .card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.03); }
    
    .directory-header { margin-bottom: 24px; }
    .dir-top { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 18px; }
    .dir-top h2 { font-size: 19px; }
    .subtitle { font-size: 13px; color: var(--text-muted); margin-top: 4px; }
    
    .search-box { display: flex; align-items: center; gap: 10px; }
    .search-box input { padding: 9px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13px; width: 240px; outline: none; }
    .search-box input:focus { border-color: var(--primary-teal); }
    .count-badge { background: var(--primary-teal); color: #fff; font-size: 12px; font-weight: 600; padding: 9px 14px; border-radius: 8px; }

    .filter-tabs { display: flex; flex-wrap: wrap; gap: 8px; padding-top: 14px; border-top: 1px solid var(--border-color); }
    .tab-btn { background: var(--bg-page); border: 1px solid var(--border-color); color: var(--text-muted); padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 500; cursor: pointer; }
    .tab-btn.active { background: var(--primary-teal); color: #fff; border-color: var(--primary-teal); }

    .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
    .guru-card { display: flex; flex-direction: column; padding: 20px; }
    .guru-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
    .avatar { width: 40px; height: 40px; border-radius: 10px; background: var(--teal-light); color: var(--primary-teal); border: 1px solid var(--teal-border); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; }
    .nip-tag { font-size: 11px; color: var(--text-muted); background: var(--bg-page); padding: 3px 8px; border-radius: 4px; }
    .guru-card h4 { font-size: 14px; margin-bottom: 4px; }
    .nip-text { font-size: 11px; color: var(--text-muted); margin-bottom: 16px; }
    .guru-mapel { margin-top: auto; padding-top: 12px; border-top: 1px dashed var(--border-color); }
    .guru-mapel small { display: block; font-size: 9px; font-weight: 600; color: var(--text-muted); margin-bottom: 6px; letter-spacing: 0.4px; }
    .mapel-pill { display: block; background: var(--teal-light); color: var(--primary-teal); font-size: 11px; font-weight: 600; padding: 6px 10px; border-radius: 6px; }

    /* Footer */
    .footer { background: #fff; border-top: 1px solid var(--border-color); padding: 16px 0; font-size: 12px; color: var(--text-muted); }
    .footer-content { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }

    @media (max-width: 960px) { .grid-4 { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 560px) { .grid-4 { grid-template-columns: 1fr; } }
  </style>
</head>
<body>

  <header class="navbar">
    <div class="container nav-content">
      <div class="brand">
        <div class="brand-logo"><span>PPLG</span></div>
        <div class="brand-text">
          <small>SISTEM INFORMASI KOMPETENSI KEAHLIAN</small>
          <h1>Jurusan PPLG — SMKN 4 Tasikmalaya</h1>
        </div>
      </div>
      <nav class="nav-links">
        <a href="index.html" class="nav-btn">Beranda</a>
        <a href="guru.html" class="nav-btn active">Direktori Guru</a>
        <a href="profil.html" class="nav-btn">Profil & Arsitektur</a>
      </nav>
    </div>
  </header>

  <main class="container main-content">
    <div class="card directory-header">
      <div class="dir-top">
        <div>
          <h2>Direktori Guru Produktif PPLG</h2>
          <p class="subtitle">Daftar tenaga pendidik produktif beserta mata pelajaran yang diampu.</p>
        </div>
        <div class="search-box">
          <input type="text" id="searchInput" placeholder="Cari nama guru atau NIP..." onkeyup="filterGuru()">
          <span class="count-badge" id="guruCount">7 Guru Aktif</span>
        </div>
      </div>

      <div class="filter-tabs">
        <button class="tab-btn active" onclick="filterMapel('all', this)">Semua Mapel (7)</button>
        <button class="tab-btn" onclick="filterMapel('PPLG-01', this)">PPLG-01 · Pemrograman Web</button>
        <button class="tab-btn" onclick="filterMapel('PPLG-02', this)">PPLG-02 · Basis Data</button>
        <button class="tab-btn" onclick="filterMapel('PPLG-03', this)">PPLG-03 · PBO</button>
        <button class="tab-btn" onclick="filterMapel('PPLG-04', this)">PPLG-04 · Gim & Multimedia</button>
      </div>
    </div>

    <div class="grid-4" id="guruGrid">
      <div class="card guru-card" data-mapel="PPLG-01">
        <div class="guru-top"><div class="avatar">AR</div><span class="nip-tag">19850412...</span></div>
        <h4>Asep Rakhmat, S.Kom.</h4>
        <p class="nip-text">NIP. 19850412 201001 1 012</p>
        <div class="guru-mapel"><small>MATA PELAJARAN DIAMPU</small><span class="mapel-pill">PPLG-01 · Pemrograman Web</span></div>
      </div>
      <div class="card guru-card" data-mapel="PPLG-02">
        <div class="guru-top"><div class="avatar">AI</div><span class="nip-tag">19880719...</span></div>
        <h4>Adi Irawan, S.T.</h4>
        <p class="nip-text">NIP. 19880719 201402 1 004</p>
        <div class="guru-mapel"><small>MATA PELAJARAN DIAMPU</small><span class="mapel-pill">PPLG-02 · Basis Data</span></div>
      </div>
      <div class="card guru-card" data-mapel="PPLG-04">
        <div class="guru-top"><div class="avatar">DM</div><span class="nip-tag">19900321...</span></div>
        <h4>Deni Maulana, S.Kom.</h4>
        <p class="nip-text">NIP. 19900321 201503 1 008</p>
        <div class="guru-mapel"><small>MATA PELAJARAN DIAMPU</small><span class="mapel-pill">PPLG-04 · Gim & Multimedia</span></div>
      </div>
      <div class="card guru-card" data-mapel="PPLG-03">
        <div class="guru-top"><div class="avatar">AR</div><span class="nip-tag">19891105...</span></div>
        <h4>Andi Riyadi, S.Pd.</h4>
        <p class="nip-text">NIP. 19891105 201903 1 009</p>
        <div class="guru-mapel"><small>MATA PELAJARAN DIAMPU</small><span class="mapel-pill">PPLG-03 · PBO</span></div>
      </div>
      <div class="card guru-card" data-mapel="PPLG-01">
        <div class="guru-top"><div class="avatar">SU</div><span class="nip-tag">19920114...</span></div>
        <h4>Suliswati, S.Kom.</h4>
        <p class="nip-text">NIP. 19920114 202012 2 011</p>
        <div class="guru-mapel"><small>MATA PELAJARAN DIAMPU</small><span class="mapel-pill">PPLG-01 · Pemrograman Web</span></div>
      </div>
      <div class="card guru-card" data-mapel="PPLG-04">
        <div class="guru-top"><div class="avatar">BA</div><span class="nip-tag">19930618...</span></div>
        <h4>Bintang Anugrah, M.Kom.</h4>
        <p class="nip-text">NIP. 19930618 202221 1 005</p>
        <div class="guru-mapel"><small>MATA PELAJARAN DIAMPU</small><span class="mapel-pill">PPLG-04 · Gim & Multimedia</span></div>
      </div>
      <div class="card guru-card" data-mapel="PPLG-02">
        <div class="guru-top"><div class="avatar">IM</div><span class="nip-tag">19940927...</span></div>
        <h4>Imas Suryani, S.Kom.</h4>
        <p class="nip-text">NIP. 19940927 202221 2 007</p>
        <div class="guru-mapel"><small>MATA PELAJARAN DIAMPU</small><span class="mapel-pill">PPLG-02 · Basis Data</span></div>
      </div>
    </div>
  </main>

  <footer class="footer">
    <div class="container footer-content">
      <span>© 2026 Jurusan PPLG — SMK Negeri 4 Tasikmalaya</span>
      <span>Dikembangkan oleh <strong>Nanda Dhevy Alfhanny (XI PPLG 2)</strong></span>
    </div>
  </footer>

  <script>
    function filterMapel(kodeMapel, btnElement) {
      document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
      btnElement.classList.add('active');
      const cards = document.querySelectorAll('.guru-card');
      let visibleCount = 0;
      cards.forEach(card => {
        if (kodeMapel === 'all' || card.dataset.mapel === kodeMapel) {
          card.style.display = 'flex';
          visibleCount++;
        } else {
          card.style.display = 'none';
        }
      });
      document.getElementById('guruCount').textContent = visibleCount + ' Guru Aktif';
    }

    function filterGuru() {
      const keyword = document.getElementById('searchInput').value.toLowerCase();
      const cards = document.querySelectorAll('.guru-card');
      let visibleCount = 0;
      cards.forEach(card => {
        if (card.innerText.toLowerCase().includes(keyword)) {
          card.style.display = 'flex';
          visibleCount++;
        } else {
          card.style.display = 'none';
        }
      });
      document.getElementById('guruCount').textContent = visibleCount + ' Guru Aktif';
    }
  </script>
</body>
</html>

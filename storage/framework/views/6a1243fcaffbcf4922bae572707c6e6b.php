<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil & Arsitektur — Jurusan PPLG SMKN 4 Tasikmalaya</title>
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
      --dark-slate: #1e293b;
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
    .badge-teal { display: inline-block; background: var(--teal-light); color: var(--primary-teal); border: 1px solid var(--teal-border); font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 999px; }

    .grid-profil { display: grid; grid-template-columns: 380px 1fr; gap: 24px; align-items: start; }
    .profil-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .school-tag { font-size: 12px; font-weight: 600; color: var(--text-muted); }
    .profil-identity { display: flex; align-items: center; gap: 14px; margin-bottom: 20px; }
    .avatar-lg { width: 52px; height: 52px; border-radius: 12px; background: var(--teal-light); color: var(--primary-teal); border: 1px solid var(--teal-border); display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: 700; flex-shrink: 0; }
    .profil-identity h3 { font-size: 16px; margin-bottom: 4px; }
    .kelas-text { font-size: 12px; color: var(--text-muted); }

    .info-box { background: var(--bg-page); border: 1px solid var(--border-color); border-radius: 8px; padding: 12px 14px; margin-bottom: 12px; }
    .info-box small { display: block; font-size: 10px; color: var(--text-muted); font-weight: 600; margin-bottom: 2px; }
    .info-box p { font-size: 13px; font-weight: 500; }

    .btn-github { display: block; background: var(--primary-teal); color: #fff; text-decoration: none; padding: 12px 14px; border-radius: 8px; transition: 0.2s; }
    .btn-github:hover { background: var(--primary-dark); }
    .btn-github small { display: block; font-size: 10px; opacity: 0.85; margin-bottom: 2px; }
    .btn-github span { font-size: 12px; font-weight: 600; word-break: break-all; }

    .db-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; }
    .db-header h3 { font-size: 17px; }
    .subtitle { font-size: 13px; color: var(--text-muted); margin-top: 4px; }
    .badge-outline { border: 1px solid var(--teal-border); background: var(--teal-light); color: var(--primary-teal); font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 6px; }

    .schema-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px; }
    .schema-box { border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden; }
    .schema-title { padding: 10px 14px; color: #fff; font-size: 12px; font-weight: 600; display: flex; justify-content: space-between; }
    .title-teal { background: var(--primary-teal); }
    .title-dark { background: var(--dark-slate); }
    .schema-list { list-style: none; padding: 10px 14px; }
    .schema-list li { display: flex; justify-content: space-between; font-size: 12px; padding: 7px 0; border-bottom: 1px solid var(--bg-page); }
    .schema-list li:last-child { border-bottom: none; }
    .schema-list span { color: var(--text-muted); font-family: monospace; font-size: 11px; }

    .db-note { background: var(--bg-page); border: 1px solid var(--border-color); border-radius: 8px; padding: 14px; font-size: 12px; line-height: 1.5; color: var(--text-muted); }
    .db-note strong { color: var(--text-main); display: block; margin-bottom: 4px; }
    .db-note code { background: #e2e8f0; color: var(--text-main); padding: 1px 5px; border-radius: 4px; }

    /* Footer */
    .footer { background: #fff; border-top: 1px solid var(--border-color); padding: 16px 0; font-size: 12px; color: var(--text-muted); }
    .footer-content { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }

    @media (max-width: 960px) { .grid-profil { grid-template-columns: 1fr; } }
    @media (max-width: 560px) { .schema-grid { grid-template-columns: 1fr; } }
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
        <a href="guru.html" class="nav-btn">Direktori Guru</a>
        <a href="profil.html" class="nav-btn active">Profil & Arsitektur</a>
      </nav>
    </div>
  </header>

  <main class="container main-content">
    <div class="grid-profil">
      <div class="card profil-card">
        <div class="profil-header">
          <span class="school-tag">SMK Negeri 4 Tasikmalaya</span>
          <span class="badge-teal">Profil Pembuat</span>
        </div>
        <div class="profil-identity">
          <div class="avatar-lg">ND</div>
          <div>
            <h3>Nanda Dhevy Alfhanny</h3>
            <p class="kelas-text">XI PPLG 2 — Pengembangan Perangkat Lunak dan Gim</p>
          </div>
        </div>
        <div class="info-box">
          <small>EMAIL KONTAK</small>
          <p>nandadhevy07@gmail.com</p>
        </div>
        <a href="https://github.com/nandadhevyalfhanny/PPLG-SMKN4" target="_blank" class="btn-github">
          <small>REPOSITORI GITHUB</small>
          <span>github.com/nandadhevyalfhanny/PPLG-SMKN4 ↗</span>
        </a>
      </div>

      <div class="card db-card">
        <div class="db-header">
          <div>
            <h3>Arsitektur Basis Data Relasional (1:N)</h3>
            <p class="subtitle">Relasi One-to-Many antara tabel Mata Pelajaran dan Guru Produktif.</p>
          </div>
          <span class="badge-outline">Relasi: 1 ke Banyak</span>
        </div>
        <div class="schema-grid">
          <div class="schema-box">
            <div class="schema-title title-teal"><span>tbl_mata_pelajaran (1)</span><small>PK</small></div>
            <ul class="schema-list">
              <li><strong>id_mapel</strong> <span>VARCHAR(10) [PK]</span></li>
              <li><strong>nama_mapel</strong> <span>VARCHAR(100)</span></li>
            </ul>
          </div>
          <div class="schema-box">
            <div class="schema-title title-dark"><span>tbl_guru_produktif (N)</span><small>FK</small></div>
            <ul class="schema-list">
              <li><strong>nip_guru</strong> <span>VARCHAR(20) [PK]</span></li>
              <li><strong>nama_guru</strong> <span>VARCHAR(100)</span></li>
              <li><strong>id_mapel</strong> <span>VARCHAR(10) [FK]</span></li>
              <li><strong>foto_profil</strong> <span>VARCHAR(255)</span></li>
            </ul>
          </div>
        </div>
        <div class="db-note">
          <strong>Keterangan Relasi:</strong>
          <p>Setiap satu data pada <code>tbl_mata_pelajaran</code> dapat berelasi dengan satu atau lebih data pengajar pada <code>tbl_guru_produktif</code> melalui atribut kunci tamu (Foreign Key) <code>id_mapel</code>.</p>
        </div>
      </div>
    </div>
  </main>

  <footer class="footer">
    <div class="container footer-content">
      <span>© 2026 Jurusan PPLG — SMK Negeri 4 Tasikmalaya</span>
      <span>Dikembangkan oleh <strong>Nanda Dhevy Alfhanny (XI PPLG 2)</strong></span>
    </div>
  </footer>

</body>
</html>
<?php /**PATH C:\laragon\www\asas_nanda_xipplg2_kkrpl_laravel\resources\views/profil.blade.php ENDPATH**/ ?>
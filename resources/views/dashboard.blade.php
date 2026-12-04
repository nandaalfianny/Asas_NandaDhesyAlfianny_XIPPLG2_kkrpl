<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jurusan PPLG — SMKN 4 Tasikmalaya</title>
  <link rel="stylesheet" href="style.css">
  <!-- Menggunakan Google Fonts Inter untuk tampilan modern & bersih -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <!-- NAVBAR -->
  <header class="navbar">
    <div class="container nav-content">
      <div class="brand">
        <div class="brand-logo">
          <span>PPLG</span>
        </div>
        <div class="brand-text">
          <small>SISTEM INFORMASI KOMPETENSI KEAHLIAN</small>
          <h1>Jurusan PPLG — SMKN 4 Tasikmalaya</h1>
        </div>
      </div>

      <nav class="nav-links">
        <button class="nav-btn active" onclick="switchPage('beranda', this)">Beranda</button>
        <button class="nav-btn" onclick="switchPage('guru', this)">Direktori Guru</button>
        <button class="nav-btn" onclick="switchPage('profil', this)">Profil & Arsitektur</button>
      </nav>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="container main-content">

    <!-- ==================== HALAMAN 1: BERANDA ==================== -->
    <section id="page-beranda" class="page-section active">
      <!-- Hero Card -->
      <div class="card hero-card">
        <div class="hero-left">
          <span class="badge-teal">Kompetensi Keahlian Unggulan</span>
          <h2>Pengembangan Perangkat Lunak dan Gim (PPLG)</h2>
          <p>
            Program keahlian unggulan di SMKN 4 Tasikmalaya yang membekali peserta didik dengan keterampilan pemrograman web, aplikasi mobile, basis data, serta pengembangan gim interaktif berbasis industri.
          </p>
          <button class="btn-primary" onclick="switchPage('guru', document.querySelectorAll('.nav-btn')[1])">
            Lihat Direktori Guru PPLG →
          </button>
        </div>

        <div class="hero-stats">
          <div class="stat-box">
            <span class="stat-number">7</span>
            <span class="stat-label">Guru Produktif</span>
          </div>
          <div class="stat-box">
            <span class="stat-number">4</span>
            <span class="stat-label">Mata Pelajaran</span>
          </div>
        </div>
      </div>

      <!-- Fasilitas Section -->
      <div class="section-header">
        <h3>Fasilitas & Laboratorium Jurusan PPLG</h3>
      </div>

      <div class="grid-3">
        <div class="card lab-card">
          <h4>Lab Rekayasa Perangkat Lunak (RPL)</h4>
          <p>Fasilitas pengembangan aplikasi berbasis desktop, web, dan mobile dengan standar komputer modern.</p>
          <div class="lab-footer">
            <span class="tag-pill">✓ Mendukung PPLG-01 & PPLG-02</span>
          </div>
        </div>

        <div class="card lab-card">
          <h4>Lab Gim & Multimedia</h4>
          <p>Ruang produksi aset visual, pemodelan 3D, desain UI/UX, dan pengujian mesin gim (Game Engine).</p>
          <div class="lab-footer">
            <span class="tag-pill">✓ Mendukung PPLG-03 (Gim & Multimedia)</span>
          </div>
        </div>

        <div class="card lab-card">
          <h4>Lab Basis Data & Jaringan</h4>
          <p>Laboratorium konfigurasi server, manajemen DBMS, serta simulasi infrastruktur jaringan dan cloud.</p>
          <div class="lab-footer">
            <span class="tag-pill">✓ Mendukung PPLG-04 (Basis Data)</span>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== HALAMAN 2: DIREKTORI GURU ==================== -->
    <section id="page-guru" class="page-section">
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

        <!-- Filter Tabs -->
        <div class="filter-tabs">
          <button class="tab-btn active" onclick="filterMapel('all', this)">Semua Mapel (7)</button>
          <button class="tab-btn" onclick="filterMapel('PPLG-01', this)">PPLG-01 · Pemrograman Web</button>
          <button class="tab-btn" onclick="filterMapel('PPLG-02', this)">PPLG-02 · Basis Data</button>
          <button class="tab-btn" onclick="filterMapel('PPLG-03', this)">PPLG-03 · PBO</button>
          <button class="tab-btn" onclick="filterMapel('PPLG-04', this)">PPLG-04 · Gim & Multimedia</button>
        </div>
      </div>

      <!-- Grid Kartu Guru -->
      <div class="grid-4" id="guruGrid">
        <!-- Guru 1 -->
        <div class="card guru-card" data-mapel="PPLG-01">
          <div class="guru-top">
            <div class="avatar">AR</div>
            <span class="nip-tag">19850412...</span>
          </div>
          <h4>Asep Rakhmat, S.Kom.</h4>
          <p class="nip-text">NIP. 19850412 201001 1 012</p>
          <div class="guru-mapel">
            <small>MATA PELAJARAN DIAMPU</small>
            <span class="mapel-pill">PPLG-01 · Pemrograman Web</span>
          </div>
        </div>

        <!-- Guru 2 -->
        <div class="card guru-card" data-mapel="PPLG-02">
          <div class="guru-top">
            <div class="avatar">AI</div>
            <span class="nip-tag">19880719...</span>
          </div>
          <h4>Adi Irawan, S.T.</h4>
          <p class="nip-text">NIP. 19880719 201402 1 004</p>
          <div class="guru-mapel">
            <small>MATA PELAJARAN DIAMPU</small>
            <span class="mapel-pill">PPLG-02 · Basis Data</span>
          </div>
        </div>

        <!-- Guru 3 -->
        <div class="card guru-card" data-mapel="PPLG-04">
          <div class="guru-top">
            <div class="avatar">DM</div>
            <span class="nip-tag">19900321...</span>
          </div>
          <h4>Deni Maulana, S.Kom.</h4>
          <p class="nip-text">NIP. 19900321 201503 1 008</p>
          <div class="guru-mapel">
            <small>MATA PELAJARAN DIAMPU</small>
            <span class="mapel-pill">PPLG-04 · Gim & Multimedia</span>
          </div>
        </div>

        <!-- Guru 4 -->
        <div class="card guru-card" data-mapel="PPLG-03">
          <div class="guru-top">
            <div class="avatar">AR</div>
            <span class="nip-tag">19891105...</span>
          </div>
          <h4>Andi Riyadi, S.Pd.</h4>
          <p class="nip-text">NIP. 19891105 201903 1 009</p>
          <div class="guru-mapel">
            <small>MATA PELAJARAN DIAMPU</small>
            <span class="mapel-pill">PPLG-03 · PBO</span>
          </div>
        </div>

        <!-- Guru 5 -->
        <div class="card guru-card" data-mapel="PPLG-01">
          <div class="guru-top">
            <div class="avatar">SU</div>
            <span class="nip-tag">19920114...</span>
          </div>
          <h4>Suliswati, S.Kom.</h4>
          <p class="nip-text">NIP. 19920114 202012 2 011</p>
          <div class="guru-mapel">
            <small>MATA PELAJARAN DIAMPU</small>
            <span class="mapel-pill">PPLG-01 · Pemrograman Web</span>
          </div>
        </div>

        <!-- Guru 6 -->
        <div class="card guru-card" data-mapel="PPLG-04">
          <div class="guru-top">
            <div class="avatar">BA</div>
            <span class="nip-tag">19930618...</span>
          </div>
          <h4>Bintang Anugrah, M.Kom.</h4>
          <p class="nip-text">NIP. 19930618 202221 1 005</p>
          <div class="guru-mapel">
            <small>MATA PELAJARAN DIAMPU</small>
            <span class="mapel-pill">PPLG-04 · Gim & Multimedia</span>
          </div>
        </div>

        <!-- Guru 7 -->
        <div class="card guru-card" data-mapel="PPLG-02">
          <div class="guru-top">
            <div class="avatar">IM</div>
            <span class="nip-tag">19940927...</span>
          </div>
          <h4>Imas Suryani, S.Kom.</h4>
          <p class="nip-text">NIP. 19940927 202221 2 007</p>
          <div class="guru-mapel">
            <small>MATA PELAJARAN DIAMPU</small>
            <span class="mapel-pill">PPLG-02 · Basis Data</span>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== HALAMAN 3: PROFIL & ARSITEKTUR ==================== -->
    <section id="page-profil" class="page-section">
      <div class="grid-profil">
        <!-- Kartu Profil Pengembang -->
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

        <!-- Kartu Arsitektur Basis Data -->
        <div class="card db-card">
          <div class="db-header">
            <div>
              <h3>Arsitektur Basis Data Relasional (1:N)</h3>
              <p class="subtitle">Relasi One-to-Many antara tabel Mata Pelajaran dan Guru Produktif.</p>
            </div>
            <span class="badge-outline">Relasi: 1 ke Banyak</span>
          </div>

          <div class="schema-grid">
            <!-- Tabel 1 -->
            <div class="schema-box">
              <div class="schema-title title-teal">
                <span>tbl_mata_pelajaran (1)</span>
                <small>PK</small>
              </div>
              <ul class="schema-list">
                <li><strong>id_mapel</strong> <span>VARCHAR(10) [PK]</span></li>
                <li><strong>nama_mapel</strong> <span>VARCHAR(100)</span></li>
              </ul>
            </div>

            <!-- Tabel 2 -->
            <div class="schema-box">
              <div class="schema-title title-dark">
                <span>tbl_guru_produktif (N)</span>
                <small>FK</small>
              </div>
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
    </section>

  </main>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container footer-content">
      <span>© 2026 Jurusan PPLG — SMK Negeri 4 Tasikmalaya</span>
      <span>Dikembangkan oleh <strong>Nanda Dhevy Alfhanny (XI PPLG 2)</strong></span>
    </div>
  </footer>

  <!-- SCRIPT INTERAKTIF TAB & FILTER -->
  <script>
    function switchPage(pageId, btnElement) {
      document.querySelectorAll('.page-section').forEach(sec => sec.classList.remove('active'));
      document.getElementById('page-' + pageId).classList.add('active');

      document.querySelectorAll('.nav-btn').forEach(btn => btn.classList.remove('active'));
      if (btnElement) btnElement.classList.add('active');
    }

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
        const text = card.innerText.toLowerCase();
        if (text.includes(keyword)) {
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

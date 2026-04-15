<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard Pengajuan & Saran Sekolah</title>
  <style>
    :root {
      --bg: #f2f6fa;
      --sidebar: #1e3a8a; /* biru sekolah */
      --card: #ffffff;
      --accent: #2563eb;
      --success: #16a34a;
      --warning: #f59e0b;
      --text: #1f2937;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      background: var(--bg);
      color: var(--text);
    }

    /* ===== Layout ===== */
    .layout {
      display: grid;
      grid-template-columns: 260px 1fr;
      min-height: 100vh;
    }

    /* ===== Sidebar ===== */
    .sidebar {
      background: var(--sidebar);
      color: #fff;
      padding: 22px;
    }

    .sidebar h2 {
      margin: 0 0 28px;
      font-size: 1.4rem;
      text-align: center;
    }

    .menu a {
      display: block;
      padding: 12px 16px;
      margin-bottom: 10px;
      color: #e0e7ff;
      text-decoration: none;
      border-radius: 12px;
      transition: background 0.2s;
      font-size: 0.95rem;
    }

    .menu a:hover,
    .menu a.active {
      background: rgba(255,255,255,0.2);
    }

    /* ===== Main ===== */
    .main {
      padding: 26px;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 26px;
    }

    .header h1 {
      margin: 0;
      font-size: 1.7rem;
    }

    .profile {
      background: var(--card);
      padding: 10px 18px;
      border-radius: 14px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      font-size: 0.9rem;
    }

    /* ===== Cards ===== */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 22px;
      margin-bottom: 30px;
    }

    .card {
      background: var(--card);
      padding: 22px;
      border-radius: 18px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .card h3 {
      margin: 0 0 10px;
      font-size: 0.95rem;
      color: #6b7280;
    }

    .card .value {
      font-size: 1.9rem;
      font-weight: 700;
    }

    .value.total { color: var(--accent); }
    .value.pending { color: var(--warning); }
    .value.done { color: var(--success); }

    /* ===== Table ===== */
    .table-box {
      background: var(--card);
      border-radius: 18px;
      padding: 22px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .table-box h3 {
      margin-top: 0;
      margin-bottom: 16px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 12px 14px;
      text-align: left;
      border-bottom: 1px solid #eee;
      font-size: 0.9rem;
    }

    th {
      background: #f8fafc;
    }

    .status {
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 600;
    }

    .status.pending { background: #fef3c7; color: #92400e; }
    .status.process { background: #dbeafe; color: #1e40af; }
    .status.done { background: #dcfce7; color: #166534; }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
      .layout { grid-template-columns: 1fr; }
      .sidebar { display: none; }
    }
  </style>
</head>
<body>
  <!-- ===== LOGIN PAGE ===== -->
  <div id="loginPage" style="display:flex;min-height:100vh;align-items:center;justify-content:center;background:linear-gradient(135deg,#1e3a8a,#2563eb)">
    <form id="loginForm" style="background:#fff;padding:32px;border-radius:18px;width:100%;max-width:380px;box-shadow:0 10px 30px rgba(0,0,0,.2)">
      <h2 style="margin-top:0;text-align:center;color:#1e3a8a">Login Sistem Sekolah</h2>
      <p style="text-align:center;color:#6b7280;margin-bottom:24px">Pengajuan & Saran</p>

      <label>Role</label>
      <select id="role" required style="width:100%;padding:12px;margin:8px 0 16px;border-radius:10px;border:1px solid #ddd">
        <option value="">-- Pilih Role --</option>
        <option value="admin">Admin</option>
        <option value="guru">Guru</option>
        <option value="siswa">Siswa</option>
      </select>

      <label>Username</label>
      <input type="text" id="username" required style="width:100%;padding:12px;margin:8px 0 16px;border-radius:10px;border:1px solid #ddd" />

      <label>Password</label>
      <input type="password" id="password" required style="width:100%;padding:12px;margin:8px 0 20px;border-radius:10px;border:1px solid #ddd" />

      <button type="submit" style="width:100%;padding:12px;border:none;border-radius:12px;background:#2563eb;color:#fff;font-size:1rem;cursor:pointer">Login</button>

      <p id="loginError" style="color:red;text-align:center;margin-top:14px;display:none">Username atau password salah</p>
    </form>
  </div>

  <!-- ===== DASHBOARD ===== -->
  <div class="layout" id="dashboard" style="display:none">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2>📚 Sistem Sekolah</h2>
      <nav class="menu">
        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('pengajuan.index') }}" class="{{ request()->is('pengajuan*') ? 'active' : '' }}">Pengajuan</a>
        <a href="#">Saran</a>
        <a href="#">Laporan</a>
        <a href="#">Pengaturan</a>
      </nav>
      @auth
        <div style="margin-top:18px;padding:10px;background:rgba(255,255,255,0.04);border-radius:8px">
            <div style="font-weight:700">{{ auth()->user()->name }}</div>
            <div style="margin-top:8px;font-size:0.85rem">
                <a href="#" style="color:#e0e7ff;text-decoration:none" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            </div>
            <form id="logout-form" method="POST" action="/logout" style="display:none">
                @csrf
            </form>
        </div>
      @endauth
    </aside>

    <!-- Main -->
    <main class="main">
      <div class="header">
        <h1>Dashboard Pengajuan & Saran</h1>
        <div style="display:flex;gap:10px;align-items:center">
          <div class="profile" id="profileName">👤 </div>
          <button id="logoutBtn" style="padding:8px 14px;border:none;border-radius:10px;background:#ef4444;color:#fff;cursor:pointer">Logout</button>
        </div>
      </div>

      <!-- Statistik -->
      <section class="cards">
        <div class="card">
          <h3>Total Pengajuan</h3>
          <div class="value total">128</div>
        </div>
        <div class="card">
          <h3>Menunggu Verifikasi</h3>
          <div class="value pending">34</div>
        </div>
        <div class="card">
          <h3>Sudah Diproses</h3>
          <div class="value done">76</div>
        </div>
        <div class="card">
          <h3>Total Saran</h3>
          <div class="value total">52</div>
        </div>
      </section>

      <!-- Tabel -->
      <section class="table-box">
        <h3>Pengajuan & Saran Terbaru</h3>
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>Jenis</th>
              <th>Tanggal</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Ahmad</td>
              <td>Pengajuan</td>
              <td>12-01-2026</td>
              <td><span class="status pending">Menunggu</span></td>
            </tr>
            <tr>
              <td>2</td>
              <td>Siti</td>
              <td>Saran</td>
              <td>11-01-2026</td>
              <td><span class="status process">Diproses</span></td>
            </tr>
            <tr>
              <td>3</td>
              <td>Budi</td>
              <td>Pengajuan</td>
              <td>10-01-2026</td>
              <td><span class="status done">Selesai</span></td>
            </tr>
          </tbody>
        </table>
      </section>
    </main>
  </div>
  </div>

  <script>
    const loginForm = document.getElementById('loginForm');
    const loginPage = document.getElementById('loginPage');
    const dashboard = document.getElementById('dashboard');
    const loginError = document.getElementById('loginError');
    const profileName = document.getElementById('profileName');

    // akun demo multi role
    const users = [
      { role: 'admin', username: 'admin', password: 'admin123', label: 'Admin Sekolah' },
      { role: 'guru', username: 'guru', password: 'guru123', label: 'Guru' },
      { role: 'siswa', username: 'siswa', password: 'siswa123', label: 'Siswa' }
    ];

    // ===== LOGIN =====
    loginForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const role = document.getElementById('role').value;
      const user = document.getElementById('username').value;
      const pass = document.getElementById('password').value;

      const found = users.find(u => u.role === role && u.username === user && u.password === pass);

      if (found) {
        loginPage.style.display = 'none';
        dashboard.style.display = 'grid';
        profileName.textContent = '👤 ' + found.label;
        loginError.style.display = 'none';
      } else {
        loginError.style.display = 'block';
      }
    });

    // ===== LOGOUT =====
    const logoutBtn = document.getElementById('logoutBtn');
    logoutBtn.addEventListener('click', function () {
      dashboard.style.display = 'none';
      loginPage.style.display = 'flex';
      loginForm.reset();
      profileName.textContent = '👤 ';
    });
  </script>
</body>
</html>

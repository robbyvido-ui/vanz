<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'System Sekolah')</title>
  <style>
    :root {
      --bg: #f2f6fa;
      --sidebar: #1e3a8a;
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

    /* Layout */
    .layout {
      display: grid;
      grid-template-columns: 260px 1fr;
      min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      background: var(--sidebar);
      color: #fff;
      padding: 22px;
      position: relative;
    }

    .sidebar h2 {
      margin: 0 0 28px;
      font-size: 1.4rem;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .menu {
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .menu li {
      margin-bottom: 8px;
    }

    .menu a {
      display: block;
      padding: 12px 16px;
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

    .user-section {
      position: absolute;
      bottom: 22px;
      left: 22px;
      right: 22px;
      border-top: 1px solid rgba(255,255,255,0.2);
      padding-top: 14px;
      font-size: 0.85rem;
    }

    .user-section p {
      margin: 0 0 10px;
      color: #bfdbfe;
    }

    .logout-btn {
      display: block;
      width: 100%;
      padding: 8px 12px;
      background: rgba(255,255,255,0.1);
      color: #fff;
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 8px;
      cursor: pointer;
      font-size: 0.85rem;
      transition: background 0.2s;
    }

    .logout-btn:hover {
      background: rgba(255,255,255,0.2);
    }

    /* Main */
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

    /* Cards */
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
      margin: 0 0 8px;
      font-size: 0.9rem;
      color: #6b7280;
    }

    .card .num {
      font-size: 2.2rem;
      font-weight: 700;
      margin: 0;
    }

    /* Table */
    .table-responsive {
      background: var(--card);
      border-radius: 18px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
      overflow: hidden;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      background: #f8fafc;
      padding: 16px;
      text-align: left;
      font-weight: 600;
      color: #374151;
      font-size: 0.9rem;
    }

    td {
      padding: 16px;
      border-top: 1px solid #f1f5f9;
    }

    tr:hover {
      background: #f9fafb;
    }

    /* Badge */
    .badge {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 999px;
      font-weight: 600;
      font-size: 0.85rem;
    }

    .badge-pending {
      background: #fff7ed;
      color: #92400e;
    }

    .badge-approved {
      background: #ecfdf5;
      color: #166534;
    }

    .badge-rejected {
      background: #fff1f2;
      color: #9f1239;
    }

    /* Form */
    .form-group {
      margin-bottom: 16px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #374151;
      font-size: 0.95rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      font-size: 0.95rem;
      font-family: inherit;
    }

    .form-group textarea {
      resize: vertical;
      min-height: 100px;
    }

    .btn {
      padding: 10px 16px;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      font-weight: 600;
      transition: background 0.2s;
      font-size: 0.95rem;
    }

    .btn-primary {
      background: var(--accent);
      color: #fff;
    }

    .btn-primary:hover {
      background: #1d4ed8;
    }

    .btn-success {
      background: var(--success);
      color: #fff;
    }

    .btn-success:hover {
      background: #15803d;
    }

    .btn-danger {
      background: #dc2626;
      color: #fff;
    }

    .btn-danger:hover {
      background: #b91c1c;
    }

    .alert {
      padding: 12px 16px;
      border-radius: 8px;
      margin-bottom: 16px;
    }

    .alert-warning {
      background: #fff7ed;
      color: #92400e;
      border-left: 4px solid #f59e0b;
    }

    .alert-success {
      background: #ecfdf5;
      color: #166534;
      border-left: 4px solid #10b981;
    }

    .alert-error {
      background: #fff1f2;
      color: #9f1239;
      border-left: 4px solid #ef4444;
    }

    .panel {
      background: var(--card);
      padding: 22px;
      border-radius: 18px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .panel h2 {
      margin-top: 0;
    }

    .grid {
      display: grid;
      grid-template-columns: 1fr 360px;
      gap: 22px;
    }

    @media (max-width: 1024px) {
      .layout {
        grid-template-columns: 1fr;
      }

      .sidebar {
        grid-row: 1;
      }

      .grid {
        grid-template-columns: 1fr;
      }
    }
  </style>

  @yield('extra-styles')
</head>
<body>
  <div class="layout">
    <div class="sidebar">
      <h2>📋 System Sekolah</h2>
      
      <ul class="menu">
        @if(auth()->check() && auth()->user()->is_admin)
          <!-- Menu Admin -->
          <li><a href="{{ route('pengajuan.index') }}" class="@if(request()->routeIs('pengajuan.*')) active @endif">📝 Pengajuan</a></li>
          <li><a href="{{ route('saran.index') }}" class="@if(request()->routeIs('saran.*')) active @endif">💡 Saran</a></li>
          <li><a href="{{ route('laporan.index') }}" class="@if(request()->routeIs('laporan.*')) active @endif">📋 Laporan</a></li>
          <li><a href="{{ route('settings') }}" class="@if(request()->routeIs('settings')) active @endif">⚙️ Pengaturan</a></li>
        @else
          <!-- Menu Siswa/Guru -->
          <li><a href="{{ route('pengajuan.index') }}" class="@if(request()->routeIs('pengajuan.*')) active @endif">📝 Pengajuan</a></li>
          <li><a href="{{ route('saran.index') }}" class="@if(request()->routeIs('saran.*')) active @endif">💡 Saran</a></li>
          <li><a href="{{ route('laporan.index') }}" class="@if(request()->routeIs('laporan.*')) active @endif">📋 Laporan</a></li>
        @endif
      </ul>

      <div class="user-section">
        <p>👤 {{ auth()->check() ? auth()->user()->name : 'Guest' }}</p>
        @auth
          <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
          </form>
        @else
          <a href="{{ route('login') }}" style="display:block;padding:8px 12px;background:rgba(255,255,255,0.1);color:#fff;border:1px solid rgba(255,255,255,0.2);border-radius:8px;text-decoration:none;text-align:center;font-size:0.85rem">Login</a>
        @endauth
      </div>
    </div>

    <div class="main">
      <div class="header">
        <h1>@yield('page-title', 'Dashboard')</h1>
      </div>

      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
      @endif

      @yield('content')
    </div>
  </div>
</body>
</html>

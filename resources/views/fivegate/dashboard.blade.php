<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>FiveGate Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
  <link rel="stylesheet" href="/fivegate-admin/style.css">
  <style>
    .topbar-actions {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    button.nav-item {
      border: 0;
      background: transparent;
      width: 100%;
      font-family: var(--font);
      text-align: left;
    }

    .logout-btn {
      border: 0.5px solid var(--border);
      background: var(--bg-secondary);
      color: var(--text-secondary);
      border-radius: var(--radius-md);
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
      font-family: var(--font);
      font-size: 12px;
      padding: 8px 10px;
      width: 100%;
    }

    .logout-btn:hover {
      background: #FCEBEB;
      color: #A32D2D;
      border-color: #E24B4A;
    }

    .user-chip,
    .quick-link {
      border: 0.5px solid var(--border);
      border-radius: 999px;
      color: var(--text-secondary);
      background: var(--bg-secondary);
      display: inline-flex;
      align-items: center;
      gap: 7px;
      font-size: 12px;
      padding: 6px 10px;
      text-decoration: none;
    }

    .quick-link:hover {
      color: #185FA5;
      border-color: rgba(24, 95, 165, 0.32);
    }

    .content-alert {
      border: 0.5px solid var(--border);
      border-radius: var(--radius-md);
      font-size: 12px;
      margin-bottom: 12px;
      padding: 10px 12px;
    }

    .content-alert.success {
      background: #EAF3DE;
      color: #3B6D11;
      border-color: rgba(59, 109, 17, 0.28);
    }

    .content-alert.danger {
      background: #FCEBEB;
      color: #A32D2D;
      border-color: rgba(226, 75, 74, 0.28);
    }

    .stats-grid {
      grid-template-columns: repeat(5, minmax(0, 1fr));
    }

    .profile-card {
      background: var(--bg-primary);
      border: 0.5px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 14px 16px;
    }

    .profile-head {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 10px;
    }

    .profile-avatar,
    .table-avatar {
      border-radius: 50%;
      background: #E6F1FB;
      color: #185FA5;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      overflow: hidden;
    }

    .profile-avatar {
      width: 42px;
      height: 42px;
      font-size: 13px;
    }

    .table-avatar {
      width: 36px;
      height: 36px;
      font-size: 11px;
    }

    .profile-avatar img,
    .table-avatar img,
    .capture-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .profile-name {
      color: var(--text-primary);
      font-size: 14px;
      font-weight: 600;
    }

    .profile-sub {
      color: var(--text-tertiary);
      font-size: 11px;
      margin-top: 2px;
    }

    .profile-meta {
      display: grid;
      gap: 5px;
    }

    .meta-row {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      color: var(--text-secondary);
      font-size: 12px;
    }

    .meta-row strong {
      color: var(--text-primary);
      font-weight: 600;
    }

    .dashboard-split {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 340px;
      gap: 12px;
      align-items: start;
    }

    .admin-dashboard-grid {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 360px;
      gap: 12px;
      align-items: start;
      margin-bottom: 12px;
    }

    .camera-card {
      display: grid;
      gap: 12px;
    }

    .camera-frame {
      aspect-ratio: 16 / 10;
      background: #141414;
      border-radius: var(--radius-md);
      overflow: hidden;
      position: relative;
      border: 0.5px solid var(--border);
    }

    .camera-frame video {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      background: #141414;
    }

    .camera-state {
      align-items: center;
      background: rgba(0, 0, 0, 0.62);
      bottom: 8px;
      color: #fff;
      display: inline-flex;
      gap: 6px;
      left: 8px;
      max-width: calc(100% - 16px);
      padding: 5px 8px;
      position: absolute;
      border-radius: 999px;
      font-size: 11px;
    }

    .camera-tools {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      align-items: center;
    }

    .pending-list {
      display: grid;
      gap: 8px;
      max-height: 220px;
      overflow: auto;
    }

    .pending-item,
    .recent-item {
      display: grid;
      grid-template-columns: 32px minmax(0, 1fr) auto;
      gap: 10px;
      align-items: center;
      border-bottom: 0.5px solid var(--border);
      padding-bottom: 10px;
    }

    .pending-item:last-child,
    .recent-item:last-child {
      border-bottom: 0;
      padding-bottom: 0;
    }

    .recent-list {
      display: grid;
      gap: 10px;
    }

    .recent-icon,
    .pending-icon {
      width: 32px;
      height: 32px;
      border-radius: var(--radius-md);
      background: #E6F1FB;
      color: #185FA5;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .recent-name,
    .pending-name {
      font-size: 12px;
      font-weight: 600;
      color: var(--text-primary);
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .recent-time,
    .pending-time {
      color: var(--text-tertiary);
      font-size: 11px;
      margin-top: 2px;
    }

    .chart-box {
      position: relative;
      height: 220px;
    }

    .table-toolbar {
      flex-wrap: wrap;
    }

    .search-box {
      min-width: 240px;
      flex: 1;
    }

    .table-wrap.tall {
      max-height: 560px;
      overflow: auto;
    }

    .data-table th,
    .data-table td {
      overflow: hidden;
      text-overflow: ellipsis;
      vertical-align: middle;
    }

    .data-table .wide {
      white-space: normal;
      line-height: 1.35;
    }

    .empty-state {
      color: var(--text-tertiary);
      padding: 30px 10px;
      text-align: center;
    }

    .section-note {
      color: var(--text-tertiary);
      font-size: 12px;
      margin: -4px 0 14px;
    }

    .donut-total-note {
      color: var(--text-tertiary);
      font-size: 11px;
      text-align: center;
      margin-top: 10px;
    }

    .form-card {
      display: grid;
      gap: 12px;
      margin-bottom: 12px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: minmax(0, 1fr) minmax(0, 1.3fr) 160px auto;
      gap: 8px;
      align-items: end;
    }

    .inline-form {
      display: grid;
      grid-template-columns: minmax(120px, 1fr) 120px auto;
      gap: 7px;
      align-items: center;
      min-width: 360px;
    }

    .field {
      display: grid;
      gap: 5px;
    }

    .field label {
      color: var(--text-tertiary);
      font-size: 11px;
    }

    .field input,
    .field select,
    .inline-form input,
    .inline-form select {
      border: 0.5px solid var(--border);
      border-radius: var(--radius-md);
      background: var(--bg-secondary);
      color: var(--text-primary);
      font-family: var(--font);
      font-size: 12px;
      height: 34px;
      padding: 0 10px;
      width: 100%;
    }

    .action-form {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin: 0;
    }

    .btn.danger {
      border-color: #E24B4A;
      color: #A32D2D;
    }

    .btn.danger:hover {
      background: #FCEBEB;
    }

    .capture-thumb {
      width: 54px;
      height: 40px;
      border-radius: var(--radius-md);
      background: var(--bg-secondary);
      border: 0.5px solid var(--border);
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--text-tertiary);
      font-size: 11px;
    }

    .mobile-title {
      display: none;
    }

    @media (max-width: 1180px) {
      .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      .admin-dashboard-grid,
      .dashboard-split {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 1020px) {
      .wrap {
        display: block;
        height: auto;
        overflow: visible;
      }

      .sidebar {
        width: 100%;
        min-width: 0;
        border-right: 0;
        border-bottom: 0.5px solid var(--border);
      }

      .main {
        min-height: 100vh;
      }

      .chart-row,
      .form-grid {
        grid-template-columns: 1fr;
      }

      .mobile-title {
        display: block;
        padding: 12px 16px 0;
        font-weight: 600;
      }
    }

    @media (max-width: 680px) {
      .topbar {
        height: auto;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        flex-direction: column;
      }

      .topbar-right,
      .topbar-actions {
        align-items: flex-start;
        flex-wrap: wrap;
      }

      .content {
        padding: 14px;
      }

      .stats-grid {
        grid-template-columns: 1fr;
      }

      .data-table {
        min-width: 820px;
      }

      .inline-form {
        min-width: 520px;
      }
    }
  </style>
</head>
@php
  $displayName = $currentUser['nama'] ?? 'Pengguna';
  $displayUid = $currentUser['uid'] ?? '-';
  $displayRole = ucfirst($currentUser['role'] ?? 'karyawan');
  $displayCapture = $currentUser['hasil_capture'] ?? null;
  $initials = collect(explode(' ', $displayName))
      ->filter()
      ->map(fn ($part) => mb_substr($part, 0, 1))
      ->take(2)
      ->implode('');
  $recentRows = $isAdmin ? $historyRows : $riwayatRows;
  $pageTitles = $isAdmin
      ? [
          'dashboard' => 'Dashboard',
          'pengguna' => 'Pengguna',
          'unknown' => 'Pengguna Tidak Dikenal',
          'history' => 'History Akses Semua',
          'riwayat' => 'History Akses Saya',
      ]
      : [
          'dashboard' => 'Dashboard',
          'riwayat' => 'History Akses Saya',
      ];
  $captureConfig = $isAdmin
      ? [
          'pendingUrl' => route('fivegate.capture.pending'),
          'completeBaseUrl' => url('/capture'),
      ]
      : null;
  $liveConfig = [
      'url' => route('fivegate.dashboard.live'),
      'penggunaDeleteBaseUrl' => url('/pengguna'),
      'unknownBaseUrl' => url('/pengguna-tidak-dikenal'),
      'historyDeleteBaseUrl' => url('/history-akses'),
  ];
@endphp
<body>
<div class="wrap">
  <div class="sidebar">
    <div class="logo">
      <div class="logo-name">
        <i class="ti ti-fingerprint"></i> FiveGate
      </div>
      <div class="logo-sub">{{ $isAdmin ? 'Mode admin' : 'Mode karyawan' }}</div>
    </div>

    <div class="nav">
      <div class="nav-label">Menu Utama</div>
      <button class="nav-item active" type="button" onclick="showPage('dashboard', this)">
        <i class="ti ti-layout-dashboard"></i> Dashboard
      </button>
      @if ($isAdmin)
        <button class="nav-item" type="button" onclick="showPage('pengguna', this)">
          <i class="ti ti-users"></i> Pengguna
        </button>
        <button class="nav-item" type="button" onclick="showPage('unknown', this)">
          <i class="ti ti-user-question"></i> Pengguna Tidak Dikenal
        </button>
        <button class="nav-item" type="button" onclick="showPage('history', this)">
          <i class="ti ti-list-details"></i> History Semua
        </button>
      @endif
      <button class="nav-item" type="button" onclick="showPage('riwayat', this)">
        <i class="ti ti-history"></i> History Saya
      </button>
    </div>

    <div class="sidebar-footer">
      <form method="POST" action="{{ route('fivegate.logout') }}" style="width:100%">
        @csrf
        <button class="logout-btn" type="submit">
          <i class="ti ti-logout"></i> Logout
        </button>
      </form>
    </div>
  </div>

  <div class="main">
    <div class="topbar">
      <div>
        <div class="topbar-title" id="page-title">Dashboard</div>
        <div class="mobile-title">{{ $displayName }} - {{ $displayRole }}</div>
      </div>
      <div class="topbar-right">
        <span class="topbar-date" id="cur-date"></span>
        <div class="topbar-actions">
          <a class="quick-link" href="{{ route('home') }}"><i class="ti ti-home"></i> Home</a>
          <a class="quick-link" href="{{ url('/api/history-akses') }}"><i class="ti ti-code"></i> API</a>
          <div class="user-chip">
            <i class="ti ti-user-circle"></i>
            <span>{{ $displayName }}</span>
          </div>
          <div class="avatar">{{ strtoupper($initials ?: 'FG') }}</div>
        </div>
      </div>
    </div>

    <div class="content">
      @if (session('status'))
        <div class="content-alert success">{{ session('status') }}</div>
      @endif
      @if ($errors->any())
        <div class="content-alert danger">{{ $errors->first() }}</div>
      @endif

      <div class="page active" id="pg-dashboard">
        <div class="stats-grid">
          @if ($isAdmin)
            <div class="stat-card blue">
              <div class="stat-label"><i class="ti ti-users"></i> Total Pengguna</div>
              <div class="stat-val" data-live-stat="totalPengguna">{{ $stats['totalPengguna'] }}</div>
              <div class="stat-sub" data-live-text="adminUserSub">{{ $stats['totalAdmin'] }} admin, {{ $stats['totalKaryawan'] }} karyawan</div>
            </div>
            <div class="stat-card green">
              <div class="stat-label"><i class="ti ti-door-enter"></i> Total Akses</div>
              <div class="stat-val" data-live-stat="totalAksesSemua">{{ $stats['totalAksesSemua'] }}</div>
              <div class="stat-sub" data-live-text="aksesHariIniSub">{{ $stats['aksesHariIni'] }} akses hari ini</div>
            </div>
            <div class="stat-card amber">
              <div class="stat-label"><i class="ti ti-user-question"></i> UID Tidak Dikenal</div>
              <div class="stat-val" data-live-stat="totalTidakDikenal">{{ $stats['totalTidakDikenal'] }}</div>
              <div class="stat-sub">Data dari collection pengguna_tidak_dikenal</div>
            </div>
            <div class="stat-card coral">
              <div class="stat-label"><i class="ti ti-camera"></i> Pending Capture</div>
              <div class="stat-val" id="pending-count" data-live-stat="pendingCapture">{{ $stats['pendingCapture'] }}</div>
              <div class="stat-sub">Menunggu browser admin aktif</div>
            </div>
          @else
            <div class="stat-card blue">
              <div class="stat-label"><i class="ti ti-history"></i> Riwayat Saya</div>
              <div class="stat-val" data-live-stat="riwayatSaya">{{ $stats['riwayatSaya'] }}</div>
              <div class="stat-sub">Berdasarkan UID session</div>
            </div>
            <div class="stat-card green">
              <div class="stat-label"><i class="ti ti-calendar-check"></i> Hadir Hari Ini</div>
              <div class="stat-val" data-live-stat="hadirSayaHariIni">{{ $stats['hadirSayaHariIni'] }}</div>
              <div class="stat-sub">Sebelum atau tepat 07:00 WIB</div>
            </div>
            <div class="stat-card amber">
              <div class="stat-label"><i class="ti ti-clock-exclamation"></i> Lambat Hari Ini</div>
              <div class="stat-val" data-live-stat="lambatSayaHariIni">{{ $stats['lambatSayaHariIni'] }}</div>
              <div class="stat-sub">Lewat dari 07:00 WIB</div>
            </div>
            <div class="stat-card coral">
              <div class="stat-label"><i class="ti ti-door-enter"></i> Akses Saya</div>
              <div class="stat-val" data-live-stat="totalAkses">{{ $stats['totalAkses'] }}</div>
              <div class="stat-sub" data-live-text="aksesTerakhirSub">Terakhir: {{ $stats['aksesTerakhir'] }}</div>
            </div>
          @endif

          <div class="profile-card">
            <div class="profile-head">
              <div class="profile-avatar">
                @if ($displayCapture)
                  <img src="{{ $displayCapture }}" alt="{{ $displayName }}">
                @else
                  {{ strtoupper($initials ?: 'FG') }}
                @endif
              </div>
              <div>
                <div class="profile-name">{{ $displayName }}</div>
                <div class="profile-sub">UID {{ $displayUid }}</div>
              </div>
            </div>
            <div class="profile-meta">
              <div class="meta-row"><span>Role</span><strong>{{ $displayRole }}</strong></div>
              <div class="meta-row"><span>History saya</span><strong data-live-stat="riwayatSaya">{{ $stats['riwayatSaya'] }}</strong></div>
            </div>
          </div>
        </div>

        @if ($isAdmin)
          <div class="admin-dashboard-grid">
            <div class="card camera-card">
              <div class="card-title">Preview Camera</div>
              <div class="camera-frame">
                <video id="cameraPreview" autoplay muted playsinline></video>
                <div class="camera-state" id="cameraStatus">
                  <i class="ti ti-camera-off"></i> Kamera belum aktif
                </div>
              </div>
              <canvas id="captureCanvas" width="640" height="400" style="display:none"></canvas>
              <div class="camera-tools">
                <button class="btn" type="button" onclick="startCamera()">
                  <i class="ti ti-camera"></i> Aktifkan Kamera
                </button>
                <button class="btn danger" type="button" onclick="stopCamera()">
                  <i class="ti ti-camera-off"></i> Matikan
                </button>
                <span class="section-note" id="captureLog" style="margin:0">Menunggu data RFID.</span>
              </div>
            </div>

            <div class="card">
              <div class="card-title">Antrian Capture</div>
              <div class="pending-list" id="pendingList">
                @forelse ($pendingCaptureRows as $row)
                  <div class="pending-item">
                    <div class="pending-icon"><i class="ti ti-rfid"></i></div>
                    <div>
                      <div class="pending-name">{{ $row['uid'] }} - {{ $row['nama'] }}</div>
                      <div class="pending-time">{{ $row['timestamp_label'] }}</div>
                    </div>
                    <span class="badge {{ $row['registered'] ? 'success' : 'danger' }}">
                      {{ $row['registered'] ? 'Terdaftar' : 'Baru' }}
                    </span>
                  </div>
                @empty
                  <div class="empty-state">Tidak ada antrian capture.</div>
                @endforelse
              </div>
            </div>
          </div>
        @endif

        <div class="dashboard-split">
          <div class="chart-row">
            <div class="card">
              <div class="card-title">Tren Absensi 7 Hari Terakhir</div>
              <div class="legend-row">
                <span class="legend-item"><span class="legend-dot" style="background:#378ADD"></span>Hadir</span>
                <span class="legend-item"><span class="legend-dot" style="background:#EF9F27"></span>Lambat</span>
              </div>
              <div class="chart-box">
                <canvas id="trendChart" role="img" aria-label="Grafik batang tren absensi 7 hari terakhir"></canvas>
              </div>
            </div>

            <div class="card">
              <div class="card-title">Distribusi Absensi</div>
              <div class="donut-wrap">
                <div class="donut-container">
                  <canvas id="donutChart" role="img" aria-label="Donut chart distribusi absensi"></canvas>
                  <div class="donut-center">
                    <div class="donut-num" data-live-stat="absensiTotal">{{ $stats['hadirGlobal'] + $stats['lambatGlobal'] }}</div>
                    <div class="donut-lbl">Total</div>
                  </div>
                </div>
                <div class="donut-stats">
                  <div class="donut-row">
                    <span class="donut-row-left"><span class="legend-dot" style="background:#378ADD"></span> Hadir</span>
                    <span class="donut-row-right" data-live-stat="hadirGlobal">{{ $stats['hadirGlobal'] }}</span>
                  </div>
                  <div class="donut-row">
                    <span class="donut-row-left"><span class="legend-dot" style="background:#EF9F27"></span> Lambat</span>
                    <span class="donut-row-right" data-live-stat="lambatGlobal">{{ $stats['lambatGlobal'] }}</span>
                  </div>
                </div>
                <div class="donut-total-note">{{ $isAdmin ? 'Dihitung dari seluruh history_akses' : 'Dihitung dari history akses Anda' }}</div>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-title">Akses Terbaru</div>
            <div class="recent-list" id="recentList">
              @forelse ($recentRows->take(6) as $row)
                <div class="recent-item">
                  <div class="recent-icon"><i class="ti ti-id-badge-2"></i></div>
                  <div>
                    <div class="recent-name">{{ $row['nama'] }}</div>
                    <div class="recent-time">{{ $row['timestamp_label'] }}</div>
                  </div>
                  <span class="badge {{ $row['absensi_badge'] }}">{{ $row['absensi_status'] }}</span>
                </div>
              @empty
                <div class="empty-state">Belum ada data akses.</div>
              @endforelse
            </div>
          </div>
        </div>
      </div>

      @if ($isAdmin)
        <div class="page" id="pg-pengguna">
          <div class="card form-card">
            <div class="card-title">Tambah Pengguna</div>
            <form method="POST" action="{{ route('fivegate.pengguna.store') }}">
              @csrf
              <div class="form-grid">
                <div class="field">
                  <label>UID</label>
                  <input name="uid" type="text" placeholder="Contoh: 1B9J8C" required>
                </div>
                <div class="field">
                  <label>Nama</label>
                  <input name="nama" type="text" placeholder="Nama pengguna" required>
                </div>
                <div class="field">
                  <label>Role</label>
                  <select name="role" required>
                    <option value="karyawan">Karyawan</option>
                    <option value="admin">Admin</option>
                  </select>
                </div>
                <button class="btn" type="submit"><i class="ti ti-plus"></i> Tambah</button>
              </div>
            </form>
          </div>

          <div class="table-toolbar">
            <div class="search-box">
              <i class="ti ti-search"></i>
              <input id="searchPengguna" type="text" placeholder="Cari UID, nama, atau role..." oninput="filterRows('pengguna')">
            </div>
            <select class="filter-sel" id="filterPengguna" onchange="filterRows('pengguna')">
              <option value="">Semua role</option>
              <option value="admin">Admin</option>
              <option value="karyawan">Karyawan</option>
            </select>
          </div>

          <div class="table-wrap tall">
            <table class="data-table">
              <thead>
                <tr>
                  <th style="width:46px">No</th>
                  <th style="width:70px">Foto</th>
                  <th style="width:120px">UID</th>
                  <th>Nama</th>
                  <th style="width:110px">Role</th>
                  <th style="width:110px">Aksi</th>
                </tr>
              </thead>
              <tbody id="penggunaBody">
                @forelse ($penggunaRows as $row)
                  <tr data-row="pengguna" data-search="{{ $row['search_text'] }}" data-status="{{ $row['role'] }}">
                    <td style="color:var(--text-tertiary)">{{ $loop->iteration }}</td>
                    <td>
                      <div class="table-avatar">
                        @if ($row['hasil_capture'])
                          <img src="{{ $row['hasil_capture'] }}" alt="{{ $row['nama'] }}">
                        @else
                          {{ strtoupper(mb_substr($row['nama'], 0, 2)) }}
                        @endif
                      </div>
                    </td>
                    <td style="font-family:monospace;font-size:11px">{{ $row['uid'] }}</td>
                    <td class="wide">{{ $row['nama'] }}</td>
                    <td><span class="badge {{ $row['role_badge'] }}">{{ $row['role_label'] }}</span></td>
                    <td>
                      <form class="action-form" method="POST" action="{{ route('fivegate.pengguna.destroy', $row['uid']) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn danger" type="submit"><i class="ti ti-trash"></i></button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6"><div class="empty-state">Belum ada pengguna.</div></td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <div class="page" id="pg-unknown">
          <div class="table-toolbar">
            <div class="search-box">
              <i class="ti ti-search"></i>
              <input id="searchUnknown" type="text" placeholder="Cari UID, status, atau waktu..." oninput="filterRows('unknown')">
            </div>
            <select class="filter-sel" id="filterUnknown" onchange="filterRows('unknown')">
              <option value="">Semua status</option>
              <option value="belum_terdaftar">Belum terdaftar</option>
              <option value="terdaftar">Terdaftar</option>
            </select>
          </div>
          <div class="section-note">
            UID di halaman ini berasal dari request RFID yang belum cocok dengan collection pengguna saat diterima.
          </div>

          <div class="table-wrap tall">
            <table class="data-table">
              <thead>
                <tr>
                  <th style="width:46px">No</th>
                  <th style="width:92px">Capture</th>
                  <th style="width:110px">UID</th>
                  <th style="width:220px">Timestamp</th>
                  <th style="width:130px">Status</th>
                  <th style="width:430px">Daftarkan</th>
                  <th style="width:80px">Aksi</th>
                </tr>
              </thead>
              <tbody id="unknownBody">
                @forelse ($unknownRows as $row)
                  <tr data-row="unknown" data-search="{{ $row['search_text'] }}" data-status="{{ $row['status_normalized'] }}">
                    <td style="color:var(--text-tertiary)">{{ $loop->iteration }}</td>
                    <td>
                      <div class="capture-thumb">
                        @if ($row['hasil_capture'])
                          <img src="{{ $row['hasil_capture'] }}" alt="Capture {{ $row['uid'] }}">
                        @else
                          -
                        @endif
                      </div>
                    </td>
                    <td style="font-family:monospace;font-size:11px">{{ $row['uid'] }}</td>
                    <td class="wide">{{ $row['timestamp_label'] }}</td>
                    <td><span class="badge {{ $row['status_badge'] }}">{{ $row['status'] }}</span></td>
                    <td>
                      @if ($row['status_normalized'] === 'terdaftar')
                        <span class="section-note" style="margin:0">{{ $row['nama_terdaftar'] }} - {{ ucfirst($row['role_terdaftar']) }}</span>
                      @else
                        <form class="inline-form" method="POST" action="{{ route('fivegate.unknown.register', $row['id']) }}">
                          @csrf
                          <input name="nama" type="text" placeholder="Nama pengguna" required>
                          <select name="role" required>
                            <option value="karyawan">Karyawan</option>
                            <option value="admin">Admin</option>
                          </select>
                          <button class="btn" type="submit"><i class="ti ti-user-plus"></i> Simpan</button>
                        </form>
                      @endif
                    </td>
                    <td>
                      <form class="action-form" method="POST" action="{{ route('fivegate.unknown.destroy', $row['id']) }}" onsubmit="return confirm('Hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn danger" type="submit"><i class="ti ti-trash"></i></button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7"><div class="empty-state">Belum ada pengguna tidak dikenal.</div></td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <div class="page" id="pg-history">
          <div class="table-toolbar">
            <div class="search-box">
              <i class="ti ti-search"></i>
              <input id="searchHistory" type="text" placeholder="Cari UID, nama, status, atau waktu..." oninput="filterRows('history')">
            </div>
            <select class="filter-sel" id="filterHistory" onchange="filterRows('history')">
              <option value="">Semua status</option>
              <option value="hadir">Hadir</option>
              <option value="lambat">Lambat</option>
            </select>
            <button class="btn pdf" type="button" onclick="exportPDF('history')">
              <i class="ti ti-file-type-pdf"></i> Export PDF
            </button>
            <button class="btn xls" type="button" onclick="exportExcel('history')">
              <i class="ti ti-file-type-xls"></i> Export Excel
            </button>
          </div>
          <div class="section-note">
            Menampilkan seluruh data dari collection history_akses.
          </div>

          <div class="table-wrap tall">
            <table class="data-table">
              <thead>
                <tr>
                  <th style="width:46px">No</th>
                  <th style="width:88px">Capture</th>
                  <th style="width:100px">UID</th>
                  <th style="width:170px">Nama</th>
                  <th style="width:230px">Timestamp</th>
                  <th style="width:110px">Status</th>
                  <th style="width:80px">Aksi</th>
                </tr>
              </thead>
              <tbody id="historyBody">
                @forelse ($historyRows as $row)
                  <tr data-row="history" data-search="{{ $row['search_text'] }}" data-status="{{ strtolower($row['absensi_status']) }}">
                    <td style="color:var(--text-tertiary)">{{ $loop->iteration }}</td>
                    <td>
                      <div class="capture-thumb">
                        @if ($row['hasil_capture'])
                          <img src="{{ $row['hasil_capture'] }}" alt="Capture {{ $row['nama'] }}">
                        @else
                          -
                        @endif
                      </div>
                    </td>
                    <td style="font-family:monospace;font-size:11px">{{ $row['uid'] }}</td>
                    <td class="wide">{{ $row['nama'] }}</td>
                    <td class="wide">{{ $row['timestamp_label'] }}</td>
                    <td><span class="badge {{ $row['absensi_badge'] }}">{{ $row['absensi_status'] }}</span></td>
                    <td>
                      <form class="action-form" method="POST" action="{{ route('fivegate.history.destroy', $row['id']) }}" onsubmit="return confirm('Hapus history akses ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn danger" type="submit"><i class="ti ti-trash"></i></button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7"><div class="empty-state">Belum ada history akses.</div></td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      @endif

      <div class="page" id="pg-riwayat">
        <div class="table-toolbar">
          <div class="search-box">
            <i class="ti ti-search"></i>
            <input id="searchRiwayat" type="text" placeholder="Cari hari, tanggal, waktu, atau status..." oninput="filterRows('riwayat')">
          </div>
          <select class="filter-sel" id="filterRiwayat" onchange="filterRows('riwayat')">
            <option value="">Semua status</option>
            <option value="hadir">Hadir</option>
            <option value="lambat">Lambat</option>
          </select>
          <button class="btn pdf" type="button" onclick="exportPDF('riwayat')">
            <i class="ti ti-file-type-pdf"></i> Export PDF
          </button>
          <button class="btn xls" type="button" onclick="exportExcel('riwayat')">
            <i class="ti ti-file-type-xls"></i> Export Excel
          </button>
        </div>
        <div class="section-note">
          Riwayat ini difilter dari UID login: {{ $displayUid }}. Status Hadir/Lambat dihitung dari batas 07:00 WIB.
        </div>

        <div class="table-wrap tall">
          <table class="data-table">
            <thead>
              <tr>
                <th style="width:46px">No</th>
                <th style="width:88px">Capture</th>
                <th style="width:120px">Hari</th>
                <th style="width:170px">Tanggal</th>
                <th style="width:110px">Waktu</th>
                <th style="width:110px">Status</th>
              </tr>
            </thead>
            <tbody id="riwayatBody">
              @forelse ($riwayatRows as $row)
                <tr data-row="riwayat" data-search="{{ $row['search_text'] }}" data-status="{{ strtolower($row['absensi_status']) }}">
                  <td style="color:var(--text-tertiary)">{{ $loop->iteration }}</td>
                  <td>
                    <div class="capture-thumb">
                      @if ($row['hasil_capture'])
                        <img src="{{ $row['hasil_capture'] }}" alt="Capture {{ $row['nama'] }}">
                      @else
                        -
                      @endif
                    </div>
                  </td>
                  <td>{{ $row['hari_label'] }}</td>
                  <td>{{ $row['tanggal_label'] }}</td>
                  <td style="font-family:monospace;font-size:11px">{{ $row['waktu_label'] }}</td>
                  <td><span class="badge {{ $row['absensi_badge'] }}">{{ $row['absensi_status'] }}</span></td>
                </tr>
              @empty
                <tr>
                  <td colspan="6"><div class="empty-state">Belum ada riwayat akses untuk pengguna ini.</div></td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
  const isAdmin = @json($isAdmin);
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  const trendLabels = @json($dailyTrend->pluck('label')->values());
  const trendHadir = @json($dailyTrend->pluck('hadir')->values());
  const trendLambat = @json($dailyTrend->pluck('lambat')->values());
  const donutAbsensi = [{{ $stats['hadirGlobal'] }}, {{ $stats['lambatGlobal'] }}];
  const pageTitles = @json($pageTitles);
  const captureConfig = @json($captureConfig);
  const liveConfig = @json($liveConfig);
  let dashboardVersion = null;
  let dashboardLiveBusy = false;
  let trendChartInstance = null;
  let donutChartInstance = null;

  document.getElementById('cur-date').textContent =
    new Date().toLocaleDateString('id-ID', {
      weekday: 'short',
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    });

  function showPage(page, target) {
    document.querySelectorAll('.page').forEach(item => item.classList.remove('active'));
    document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
    document.getElementById('pg-' + page).classList.add('active');
    target.classList.add('active');

    document.getElementById('page-title').textContent = pageTitles[page] || 'Dashboard';
  }

  function filterRows(type) {
    const searchInput = document.getElementById('search' + capitalize(type));
    const filterInput = document.getElementById('filter' + capitalize(type));
    const search = searchInput ? searchInput.value.toLowerCase() : '';
    const selected = filterInput ? filterInput.value.toLowerCase() : '';
    const rows = document.querySelectorAll('[data-row="' + type + '"]');

    rows.forEach(row => {
      const matchSearch = !search || row.dataset.search.includes(search);
      const matchStatus = !selected || row.dataset.status === selected;
      row.style.display = matchSearch && matchStatus ? '' : 'none';
    });
  }

  function capitalize(value) {
    return value.charAt(0).toUpperCase() + value.slice(1);
  }

  if (window.Chart) {
    trendChartInstance = new Chart(document.getElementById('trendChart'), {
      type: 'bar',
      data: {
        labels: trendLabels,
        datasets: [
          {
            label: 'Hadir',
            data: trendHadir,
            backgroundColor: '#378ADD',
            stack: 'absensi',
            borderRadius: 2
          },
          {
            label: 'Lambat',
            data: trendLambat,
            backgroundColor: '#EF9F27',
            stack: 'absensi',
            borderRadius: 2
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: { mode: 'index' }
        },
        scales: {
          x: {
            stacked: true,
            ticks: { font: { size: 10 }, maxRotation: 0 }
          },
          y: {
            stacked: true,
            beginAtZero: true,
            ticks: { precision: 0, font: { size: 10 } }
          }
        }
      }
    });

    donutChartInstance = new Chart(document.getElementById('donutChart'), {
      type: 'doughnut',
      data: {
        labels: ['Hadir', 'Lambat'],
        datasets: [{
          data: donutAbsensi,
          backgroundColor: ['#378ADD', '#EF9F27'],
          borderWidth: 0,
          hoverOffset: 4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        cutout: '72%',
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: { label: context => ' ' + context.label + ': ' + context.raw }
          }
        }
      }
    });
  }

  function exportRows(type) {
    const headers = type === 'history'
      ? ['No', 'Capture', 'UID', 'Nama', 'Timestamp', 'Status']
      : ['No', 'Capture', 'Hari', 'Tanggal', 'Waktu', 'Status'];

    const rows = Array.from(document.querySelectorAll('[data-row="' + type + '"]'))
      .filter(row => row.style.display !== 'none')
      .map((row, index) => {
        const cells = Array.from(row.cells).map(cell => cell.innerText.trim().replace(/\s+/g, ' '));
        const trimmed = type === 'history'
          ? cells.slice(0, 6)
          : cells.slice(0, 6);
        trimmed[0] = String(index + 1);
        trimmed[1] = trimmed[1] === '-' ? 'Tidak ada' : 'Ada';
        return trimmed;
      });

    return { headers, rows };
  }

  function exportPDF(type) {
    if (!window.jspdf) {
      alert('Library PDF belum termuat. Coba refresh halaman.');
      return;
    }

    const { headers, rows } = exportRows(type);
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    const title = type === 'history' ? 'Laporan History Akses Semua' : 'Laporan History Akses Saya';
    const fileName = type === 'history' ? 'history_akses_semua.pdf' : 'history_akses_saya.pdf';
    const colWidths = type === 'history' ? [12, 24, 28, 42, 58, 24] : [12, 24, 34, 48, 34, 28];

    doc.setFontSize(14);
    doc.text(title, 14, 16);
    doc.setFontSize(9);
    doc.setTextColor(120);
    doc.text('Dicetak: ' + new Date().toLocaleString('id-ID') + ' | Total: ' + rows.length + ' data', 14, 22);
    doc.setTextColor(0);

    let y = 32;
    const drawHeader = () => {
      let x = 14;
      doc.setFillColor(230, 241, 251);
      doc.rect(14, y - 5, 182, 8, 'F');
      doc.setFontSize(8);
      doc.setFont(undefined, 'bold');
      headers.forEach((header, index) => {
        doc.text(header, x, y);
        x += colWidths[index];
      });
      doc.setFont(undefined, 'normal');
      y += 7;
    };

    drawHeader();
    rows.forEach(row => {
      if (y > 280) {
        doc.addPage();
        y = 18;
        drawHeader();
      }

      let x = 14;
      row.forEach((cell, index) => {
        const text = String(cell).substring(0, index === 4 ? 32 : 22);
        doc.text(text, x, y);
        x += colWidths[index];
      });
      y += 6;
    });

    if (rows.length === 0) {
      doc.text('Tidak ada data untuk diekspor.', 14, y);
    }

    doc.save(fileName);
  }

  function exportExcel(type) {
    if (!window.XLSX) {
      alert('Library Excel belum termuat. Coba refresh halaman.');
      return;
    }

    const { headers, rows } = exportRows(type);
    const title = type === 'history' ? 'History Semua' : 'History Saya';
    const fileName = type === 'history' ? 'history_akses_semua.xlsx' : 'history_akses_saya.xlsx';
    const workbook = XLSX.utils.book_new();
    const sheet = XLSX.utils.aoa_to_sheet([headers, ...rows]);
    const info = XLSX.utils.aoa_to_sheet([
      ['Laporan', title],
      ['Dicetak', new Date().toLocaleString('id-ID')],
      ['Total Data', rows.length],
      ['Pengguna Login', @json($displayName)]
    ]);

    XLSX.utils.book_append_sheet(workbook, sheet, title);
    XLSX.utils.book_append_sheet(workbook, info, 'Info');
    XLSX.writeFile(workbook, fileName);
  }

  async function pollDashboardData(force = false) {
    if (dashboardLiveBusy) return;

    dashboardLiveBusy = true;

    try {
      const url = new URL(liveConfig.url, window.location.origin);
      if (!force && dashboardVersion) {
        url.searchParams.set('version', dashboardVersion);
      }

      const response = await fetch(url.toString(), {
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      if (!response.ok) return;

      const payload = await response.json();
      dashboardVersion = payload.version || dashboardVersion;

      if (!payload.changed) return;

      applyLiveData(payload);
    } catch (error) {
      // Refresh berjalan di belakang layar; kegagalan singkat cukup diabaikan.
    } finally {
      dashboardLiveBusy = false;
    }
  }

  function applyLiveData(payload) {
    updateLiveStats(payload.stats || {});
    updateCharts(payload.dailyTrend || [], payload.stats || {});
    renderRecentList(payload.recentRows || []);
    renderPendingList(payload.pendingCaptureRows || []);

    if (isAdmin) {
      renderPenggunaRows(payload.penggunaRows || []);
      renderUnknownRows(payload.unknownRows || []);
      renderHistoryRows(payload.historyRows || []);
    }

    renderRiwayatRows(payload.riwayatRows || []);
  }

  function updateLiveStats(stats) {
    const values = {
      ...stats,
      absensiTotal: Number(stats.hadirGlobal || 0) + Number(stats.lambatGlobal || 0)
    };

    Object.entries(values).forEach(([key, value]) => {
      document.querySelectorAll('[data-live-stat="' + key + '"]').forEach(element => {
        element.textContent = value ?? 0;
      });
    });

    setLiveText('adminUserSub', `${stats.totalAdmin || 0} admin, ${stats.totalKaryawan || 0} karyawan`);
    setLiveText('aksesHariIniSub', `${stats.aksesHariIni || 0} akses hari ini`);
    setLiveText('aksesTerakhirSub', `Terakhir: ${stats.aksesTerakhir || '-'}`);
  }

  function setLiveText(key, value) {
    document.querySelectorAll('[data-live-text="' + key + '"]').forEach(element => {
      element.textContent = value;
    });
  }

  function updateCharts(rows, stats) {
    if (trendChartInstance) {
      trendChartInstance.data.labels = rows.map(row => row.label);
      trendChartInstance.data.datasets[0].data = rows.map(row => row.hadir);
      trendChartInstance.data.datasets[1].data = rows.map(row => row.lambat);
      trendChartInstance.update('none');
    }

    if (donutChartInstance) {
      donutChartInstance.data.datasets[0].data = [
        Number(stats.hadirGlobal || 0),
        Number(stats.lambatGlobal || 0)
      ];
      donutChartInstance.update('none');
    }
  }

  function renderRecentList(rows) {
    const list = document.getElementById('recentList');
    if (!list) return;

    if (rows.length === 0) {
      list.innerHTML = '<div class="empty-state">Belum ada data akses.</div>';
      return;
    }

    list.innerHTML = rows.map(row => `
      <div class="recent-item">
        <div class="recent-icon"><i class="ti ti-id-badge-2"></i></div>
        <div>
          <div class="recent-name">${escapeHtml(row.nama || '-')}</div>
          <div class="recent-time">${escapeHtml(row.timestamp_label || '-')}</div>
        </div>
        <span class="badge ${escapeHtml(row.absensi_badge || 'warning')}">${escapeHtml(row.absensi_status || '-')}</span>
      </div>
    `).join('');
  }

  function renderPenggunaRows(rows) {
    const body = document.getElementById('penggunaBody');
    if (!body || isEditingInside('pg-pengguna')) return;

    if (rows.length === 0) {
      body.innerHTML = '<tr><td colspan="6"><div class="empty-state">Belum ada pengguna.</div></td></tr>';
      return;
    }

    body.innerHTML = rows.map((row, index) => `
      <tr data-row="pengguna" data-search="${escapeHtml(row.search_text || '')}" data-status="${escapeHtml(row.role || '')}">
        <td style="color:var(--text-tertiary)">${index + 1}</td>
        <td>${avatarHtml(row, 'table-avatar')}</td>
        <td style="font-family:monospace;font-size:11px">${escapeHtml(row.uid || '-')}</td>
        <td class="wide">${escapeHtml(row.nama || '-')}</td>
        <td><span class="badge ${escapeHtml(row.role_badge || 'success')}">${escapeHtml(row.role_label || 'Karyawan')}</span></td>
        <td>
          <form class="action-form" method="POST" action="${liveConfig.penggunaDeleteBaseUrl}/${encodeURIComponent(row.uid)}" onsubmit="return confirm('Hapus pengguna ini?')">
            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
            <input type="hidden" name="_method" value="DELETE">
            <button class="btn danger" type="submit"><i class="ti ti-trash"></i></button>
          </form>
        </td>
      </tr>
    `).join('');

    filterRows('pengguna');
  }

  function renderUnknownRows(rows) {
    const body = document.getElementById('unknownBody');
    if (!body || isEditingInside('pg-unknown')) return;

    if (rows.length === 0) {
      body.innerHTML = '<tr><td colspan="7"><div class="empty-state">Belum ada pengguna tidak dikenal.</div></td></tr>';
      return;
    }

    body.innerHTML = rows.map((row, index) => {
      const registrationCell = row.status_normalized === 'terdaftar'
        ? `<span class="section-note" style="margin:0">${escapeHtml(row.nama_terdaftar || '-')} - ${escapeHtml(capitalize(row.role_terdaftar || '-'))}</span>`
        : `
          <form class="inline-form" method="POST" action="${liveConfig.unknownBaseUrl}/${encodeURIComponent(row.id)}/daftarkan">
            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
            <input name="nama" type="text" placeholder="Nama pengguna" required>
            <select name="role" required>
              <option value="karyawan">Karyawan</option>
              <option value="admin">Admin</option>
            </select>
            <button class="btn" type="submit"><i class="ti ti-user-plus"></i> Simpan</button>
          </form>`;

      return `
        <tr data-row="unknown" data-search="${escapeHtml(row.search_text || '')}" data-status="${escapeHtml(row.status_normalized || '')}">
          <td style="color:var(--text-tertiary)">${index + 1}</td>
          <td>${captureThumbHtml(row, `Capture ${row.uid || '-'}`)}</td>
          <td style="font-family:monospace;font-size:11px">${escapeHtml(row.uid || '-')}</td>
          <td class="wide">${escapeHtml(row.timestamp_label || '-')}</td>
          <td><span class="badge ${escapeHtml(row.status_badge || 'warning')}">${escapeHtml(row.status || '-')}</span></td>
          <td>${registrationCell}</td>
          <td>
            <form class="action-form" method="POST" action="${liveConfig.unknownBaseUrl}/${encodeURIComponent(row.id)}" onsubmit="return confirm('Hapus data ini?')">
              <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
              <input type="hidden" name="_method" value="DELETE">
              <button class="btn danger" type="submit"><i class="ti ti-trash"></i></button>
            </form>
          </td>
        </tr>`;
    }).join('');

    filterRows('unknown');
  }

  function renderHistoryRows(rows) {
    const body = document.getElementById('historyBody');
    if (!body || isEditingInside('pg-history')) return;

    if (rows.length === 0) {
      body.innerHTML = '<tr><td colspan="7"><div class="empty-state">Belum ada history akses.</div></td></tr>';
      return;
    }

    body.innerHTML = rows.map((row, index) => `
      <tr data-row="history" data-search="${escapeHtml(row.search_text || '')}" data-status="${escapeHtml((row.absensi_status || '').toLowerCase())}">
        <td style="color:var(--text-tertiary)">${index + 1}</td>
        <td>${captureThumbHtml(row, `Capture ${row.nama || '-'}`)}</td>
        <td style="font-family:monospace;font-size:11px">${escapeHtml(row.uid || '-')}</td>
        <td class="wide">${escapeHtml(row.nama || '-')}</td>
        <td class="wide">${escapeHtml(row.timestamp_label || '-')}</td>
        <td><span class="badge ${escapeHtml(row.absensi_badge || 'warning')}">${escapeHtml(row.absensi_status || '-')}</span></td>
        <td>
          <form class="action-form" method="POST" action="${liveConfig.historyDeleteBaseUrl}/${encodeURIComponent(row.id)}" onsubmit="return confirm('Hapus history akses ini?')">
            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
            <input type="hidden" name="_method" value="DELETE">
            <button class="btn danger" type="submit"><i class="ti ti-trash"></i></button>
          </form>
        </td>
      </tr>
    `).join('');

    filterRows('history');
  }

  function renderRiwayatRows(rows) {
    const body = document.getElementById('riwayatBody');
    if (!body) return;

    if (rows.length === 0) {
      body.innerHTML = '<tr><td colspan="6"><div class="empty-state">Belum ada riwayat akses untuk pengguna ini.</div></td></tr>';
      return;
    }

    body.innerHTML = rows.map((row, index) => `
      <tr data-row="riwayat" data-search="${escapeHtml(row.search_text || '')}" data-status="${escapeHtml((row.absensi_status || '').toLowerCase())}">
        <td style="color:var(--text-tertiary)">${index + 1}</td>
        <td>${captureThumbHtml(row, `Capture ${row.nama || '-'}`)}</td>
        <td>${escapeHtml(row.hari_label || '-')}</td>
        <td>${escapeHtml(row.tanggal_label || '-')}</td>
        <td style="font-family:monospace;font-size:11px">${escapeHtml(row.waktu_label || '-')}</td>
        <td><span class="badge ${escapeHtml(row.absensi_badge || 'warning')}">${escapeHtml(row.absensi_status || '-')}</span></td>
      </tr>
    `).join('');

    filterRows('riwayat');
  }

  function avatarHtml(row, className) {
    if (row.hasil_capture) {
      return `<div class="${className}"><img src="${escapeHtml(row.hasil_capture)}" alt="${escapeHtml(row.nama || 'Pengguna')}"></div>`;
    }

    return `<div class="${className}">${escapeHtml(initialsFromName(row.nama || 'FG'))}</div>`;
  }

  function captureThumbHtml(row, alt) {
    if (!row.hasil_capture) {
      return '<div class="capture-thumb">-</div>';
    }

    return `<div class="capture-thumb"><img src="${escapeHtml(row.hasil_capture)}" alt="${escapeHtml(alt)}"></div>`;
  }

  function initialsFromName(name) {
    return String(name)
      .split(/\s+/)
      .filter(Boolean)
      .slice(0, 2)
      .map(part => part.charAt(0).toUpperCase())
      .join('') || 'FG';
  }

  function isEditingInside(pageId) {
    const page = document.getElementById(pageId);
    const active = document.activeElement;

    return Boolean(page && active && page.contains(active) && ['INPUT', 'SELECT', 'TEXTAREA'].includes(active.tagName));
  }

  let cameraStream = null;
  let captureBusy = false;
  const processingCaptureIds = new Set();

  async function startCamera() {
    if (!isAdmin || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
      setCameraStatus('Browser tidak mendukung kamera.', false);
      return;
    }

    try {
      cameraStream = await navigator.mediaDevices.getUserMedia({
        video: { width: { ideal: 1280 }, height: { ideal: 720 } },
        audio: false
      });

      const video = document.getElementById('cameraPreview');
      video.srcObject = cameraStream;
      setCameraStatus('Kamera aktif', true);
    } catch (error) {
      setCameraStatus('Izin kamera ditolak atau tidak tersedia.', false);
    }
  }

  function stopCamera() {
    if (cameraStream) {
      cameraStream.getTracks().forEach(track => track.stop());
      cameraStream = null;
    }

    const video = document.getElementById('cameraPreview');
    if (video) video.srcObject = null;
    setCameraStatus('Kamera belum aktif', false);
  }

  function setCameraStatus(text, active) {
    const status = document.getElementById('cameraStatus');
    if (!status) return;

    status.innerHTML = '<i class="ti ' + (active ? 'ti-camera' : 'ti-camera-off') + '"></i> ' + text;
  }

  function setCaptureLog(text) {
    const log = document.getElementById('captureLog');
    if (log) log.textContent = text;
  }

  async function pollCaptureRequests() {
    if (!isAdmin || !captureConfig || captureBusy) return;

    try {
      const response = await fetch(captureConfig.pendingUrl, {
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      if (!response.ok) return;

      const payload = await response.json();
      renderPendingList(payload.data || []);

      if (!cameraStream || !payload.data || payload.data.length === 0) {
        return;
      }

      captureBusy = true;
      for (const request of payload.data) {
        if (processingCaptureIds.has(request.id)) continue;
        processingCaptureIds.add(request.id);
        const image = captureFrame();
        await completeCapture(request.id, image);
      }
    } catch (error) {
      setCaptureLog('Gagal membaca antrian capture.');
    } finally {
      captureBusy = false;
    }
  }

  function renderPendingList(rows) {
    const list = document.getElementById('pendingList');
    const count = document.getElementById('pending-count');
    if (count) count.textContent = rows.length;
    if (!list) return;

    if (rows.length === 0) {
      list.innerHTML = '<div class="empty-state">Tidak ada antrian capture.</div>';
      return;
    }

    list.innerHTML = rows.map(row => {
      const badge = row.registered
        ? '<span class="badge success">Terdaftar</span>'
        : '<span class="badge danger">Baru</span>';

      return `
        <div class="pending-item">
          <div class="pending-icon"><i class="ti ti-rfid"></i></div>
          <div>
            <div class="pending-name">${escapeHtml(row.uid)} - ${escapeHtml(row.nama || 'Belum dikenal')}</div>
            <div class="pending-time">${escapeHtml(row.timestamp_label || '-')}</div>
          </div>
          ${badge}
        </div>`;
    }).join('');
  }

  function captureFrame() {
    const video = document.getElementById('cameraPreview');
    const canvas = document.getElementById('captureCanvas');
    const width = video.videoWidth || 640;
    const height = video.videoHeight || 400;

    canvas.width = width;
    canvas.height = height;
    canvas.getContext('2d').drawImage(video, 0, 0, width, height);

    return canvas.toDataURL('image/jpeg', 0.72);
  }

  async function completeCapture(id, image) {
    const response = await fetch(`${captureConfig.completeBaseUrl}/${id}/complete`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify({ hasil_capture: image })
    });

    if (response.ok) {
      const result = await response.json();
      setCaptureLog(result.message || 'Capture tersimpan.');
      await pollDashboardData(true);
      return;
    }

    processingCaptureIds.delete(id);
    setCaptureLog('Capture gagal diproses.');
  }

  function escapeHtml(value) {
    return String(value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  window.addEventListener('DOMContentLoaded', () => {
    pollDashboardData(true);
    setInterval(pollDashboardData, 3000);

    if (isAdmin) {
      startCamera();
      pollCaptureRequests();
      setInterval(pollCaptureRequests, 2500);
    }
  });
</script>
</body>
</html>

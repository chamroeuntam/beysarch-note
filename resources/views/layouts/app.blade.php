<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard | Beysarch</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --header-h: 64px;
      --sidebar-w: 220px;
      --gradient-bg: linear-gradient(135deg, #a78bfa 0%, #4f8cff 100%);
      --gradient-bg-dark: linear-gradient(135deg, #232526 0%, #302b63 100%);
      --sidebar-gradient: linear-gradient(160deg, #7f9cf5 0%, #a78bfa 100%);
      --sidebar-gradient-dark: linear-gradient(175deg, #232526 0%,  #302b63 100%);
      --card-gradient: linear-gradient(120deg, #fdfbfb 0%, #ebedee 100%);
      --card-gradient-dark: linear-gradient(120deg, #484cb8a2 0%, #31375b 100%);
      --fab-gradient: linear-gradient(135deg, #6366f1 0%, #a78bfa 100%);
      --fab-gradient-hover: linear-gradient(135deg, #a78bfa 0%, #6366f1 100%);
      --maintext: #23243e;
      --maintext-dark: #fafafc;
      --widget-title: #6366f1;
      --widget-title-dark: #ffd86a;
      --glass-bg: rgba(255,255,255,0.68);
      --glass-blur: blur(16px);
      --sidebar-active: rgba(255,255,255,0.15);
      --sidebar-active-dark: rgba(255,216,106,0.17);
      --sidebar-text: #fff;
      --sidebar-text-dark: #e0e7ef;
      --box-shadow: 0 2px 16px 0 rgba(44,62,80,0.13);
      --transition: 0.3s cubic-bezier(.4,0,.2,1);
    }
    html, body {
      min-height: 100vh;
      font-family: 'Kantumruy Pro', Arial, sans-serif;
      background: var(--gradient-bg);
      color: var(--maintext);
      transition: background var(--transition), color var(--transition);
    }
    body.dark {
      background: var(--gradient-bg-dark);
      color: var(--maintext-dark);
    }
    .navbar-main {
      background: var(--gradient-bg);
      color: #fff;
      height: var(--header-h);
      box-shadow: var(--box-shadow);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 1.2rem;
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      z-index: 1202;
      backdrop-filter: var(--glass-blur);
      transition: background var(--transition);
    }
    body.dark .navbar-main {
      background: var(--gradient-bg-dark);
      color: #ffd86a;
    }
    .navbar-main .fw-bold {
      font-size: 1.3rem;
      font-weight: 700;
      letter-spacing: 1px;
      color: inherit;
    }
    .sidebar-toggle {
      background: none;
      border: none;
      color: inherit;
      font-size: 1.6rem;
      border-radius: 8px;
      transition: background 0.19s;
      padding: 0.15rem 0.7rem 0.15rem 0.15rem;
      outline: none;
      display: none;
    }
    .sidebar-toggle:active,
    .sidebar-toggle:focus {
      background: rgba(255,255,255,0.13);
    }
    @media (max-width: 991px) {
      .sidebar-toggle { display: inline-flex !important; }
    }

    /* Sidebar styles */
    .sidebar {
      position: fixed;
      top: var(--header-h);
      left: 0;
      width: var(--sidebar-w);
      height: calc(100vh - var(--header-h));
      background: var(--sidebar-gradient);
      color: var(--sidebar-text);
      z-index: 1201;
      display: flex;
      flex-direction: column;
      padding: 1.2rem 0.7rem 1.7rem 0.7rem;
      border-radius: 0 21px 21px 0;
      transition: background 0.35s, color 0.35s, width 0.22s, box-shadow 0.22s, left 0.3s;
      box-shadow: 0 8px 32px 0 rgba(99,102,241,0.16), 2px 0 24px 0 rgba(44,62,80,0.10);
      min-width: 180px;
      will-change: transform;
      overflow-y: auto;
    }
    body.dark .sidebar {
      background: var(--sidebar-gradient-dark);
      color: var(--sidebar-text-dark);
    }
    .sidebar .user-info {
      display: flex;
      align-items: center;
      gap: 0.88rem;
      margin-bottom: 2rem;
      padding-bottom: 1.15rem;
      border-bottom: 1.5px solid rgba(255,255,255,.13);
    }
    .sidebar .user-info img {
      width: 46px;
      height: 46px;
      object-fit: cover;
      border-radius: 50%;
      border: 2.5px solid #fff5;
    }
    .sidebar .fw-semibold { font-size: 1.08rem; font-weight: 600; }
    .sidebar .small { font-size: 0.97rem; color: #ede9fe; opacity: 0.93; }
    .sidebar nav { margin-top: 0.5rem; display: flex; flex-direction: column; gap: 0.2rem; }
    .sidebar .nav-link {
      color: #f3f3fd;
      font-weight: 500;
      margin-bottom: 0.17rem;
      border-radius: 11px;
      background: transparent;
      transition: background 0.15s, color 0.15s, font-weight 0.15s;
      padding: 0.7rem 1.2rem 0.7rem 1.1rem;
      display: flex;
      align-items: center;
      gap: 0.7rem;
      font-size: 1.01rem;
      text-decoration: none;
      user-select: none;
      letter-spacing: 0.01em;
    }
    .sidebar .nav-link i { font-size: 1.2rem; min-width: 1.2rem; }
    .sidebar .nav-link.active,
    .sidebar .nav-link:active,
    .sidebar .nav-link:hover {
      background: var(--sidebar-active);
      color: #ffe16a;
      font-weight: 700;
      box-shadow: 0 2px 8px 0 rgba(99,102,241,0.04);
      text-shadow: 0 1px 6px #0001;
    }
    
    .sidebar .sidebar-close-btn {
      display: none;
      position: absolute;
      top: 8px;
      right: 12px;
      background: none;
      border: none;
      color: #ffd86a;
      font-size: 1.65rem;
      z-index: 10;
      padding: 0.3rem;
      cursor: pointer;
      outline: none;
    }

    /* Overlay */
    .sidebar-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.4);
      z-index: 1200;
    }
    .sidebar-overlay.show { display: block; }

    /* Responsive Sidebar */
    @media (max-width: 991px) {
      .sidebar {
        top: 60px;
        left: 0;
        height: 100vh;
        width: 80vw;
        max-width: 300px;
        min-width: 200px;
        border-radius: 0 21px 21px 0;
        box-shadow: 0 8px 42px 0 rgba(99,102,241,0.18);
        padding-bottom: 2rem;
        transform: translateX(-100%);
        transition: transform var(--transition);
        position: fixed;
      }
      .sidebar.show { transform: translateX(0); }
      .sidebar .sidebar-close-btn { display: block; }
      .main-content { margin-left: 0 !important; }
    }
    @media (max-width: 576px) {
      .sidebar { width: 90vw; min-width: auto; }
    }
    @media (max-width: 400px) {
      .sidebar { width: 100vw; border-radius: 0; }
    }

    .main-content {
      margin-left: var(--sidebar-w);
      margin-top: var(--header-h);
      padding: 2.5rem 2rem;
      min-height: calc(100vh - var(--header-h));
      background: none;
      transition: margin var(--transition), color var(--transition);
    }
    @media (max-width: 991px) {
      .main-content { margin-left: 0; }
    }

    /* Search Bar */
    .main-search-bar {
      max-width: 480px;
      margin: 0 auto 2.3rem auto;
      display: flex;
      align-items: center;
      gap: 0.7rem;
      background: var(--glass-bg);
      border-radius: 1.2rem;
      box-shadow: 0 2px 16px rgba(99,102,241,0.09), 0 1.5px 9px rgba(44,62,80,0.07);
      padding: 0.4rem 1.1rem;
      border: 1.5px solid #e0eafc;
      backdrop-filter: blur(12px);
      transition: background 0.22s, border 0.22s;
    }
    .main-search-bar input {
      background: transparent;
      border: none;
      outline: none;
      /* border-radius: 1.2rem; */
      flex: 1 1 0;
      color: var(--maintext);
      font-size: 1.09rem;
      padding-left: 0px;
    }
    .main-search-bar input::placeholder { color: #555; opacity: 0.93; }
    .main-search-bar button, .btnInput {
      border-radius: 2rem;
      padding: 0.45rem 1.1rem;
      background: var(--fab-gradient);
      color: #fff;
      border: none;
      font-weight: 600;
      font-size: 1rem;
      display: flex;
      align-items: center;
      text-align: center !important;
      gap: 0.5rem;
    }
    .main-search-bar button:hover { background: var(--fab-gradient-hover); }
    body.dark .main-search-bar { background: rgba(49,55,91,0.78); border: 1.5px solid #31375b; }
    body.dark .main-search-bar input { color: var(--maintext-dark); }
    body.dark .main-search-bar input::placeholder { color: #bbb; }

    /* Widget Card */
    .widget-card {
      background: var(--glass-bg);
      border-radius: 18px;
      box-shadow: 0 4px 32px rgba(44,62,80,0.09);
      padding: 1.7rem 1.35rem;
      margin-bottom: 2.1rem;
      min-height: 120px;
      color: inherit;
      border: none;
    }
    .card-note:hover {
      box-shadow: 0 8px 32px rgba(44,62,80,0.12);
      transform: scale(1.01);
      transition: box-shadow 0.3s, transform 0.3s;
    }
    .widget-input {
      background: var(--glass-bg);
      border: 1.5px solid #e0eafc;
      box-shadow: 0 2px 16px rgba(99,102,241,0.09), 0 1.5px 9px rgba(44,62,80,0.07);
      border-radius: 12px;
      padding: 0.45rem 1rem;
      color: var(--maintext);
      font-size: 1rem;
      outline: none;
      transition: background 0.22s, border 0.22s, color 0.22s;
    }
    .widget-title { color: var(--widget-title); font-weight: 700; font-size: 1.18rem; margin-bottom: 0.5rem; }
    body.dark .widget-card { background: var(--card-gradient-dark); color: var(--maintext-dark); }
    body.dark .widget-title { color: var(--widget-title-dark); }

    /* FAB */
    .fab-create-note {
      position: fixed;
      right: 2.1rem;
      bottom: 2.3rem;
      z-index: 2000;
      width: 56px;
      height: 56px;
      border-radius: 50%;
      background: var(--fab-gradient);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
      text-decoration: none;
    }
    .fab-create-note:hover { background: var(--fab-gradient-hover); }
    @media (max-width: 991px) { .fab-create-note { right: 1rem; bottom: 1.2rem;} }
    @media (max-width: 576px) { .fab-create-note { width: 44px; height: 44px; font-size: 1.5rem;} }
  </style>
</head>
<body>
  <!-- Debug: Current language session value -->
  <div style="position:fixed;bottom:0;left:0;z-index:9999;background:#fff3cd;color:#856404;padding:4px 12px;font-size:13px;border-top-right-radius:8px;box-shadow:0 2px 8px #0002;">
    Language: {{ session('language', config('app.locale')) }}
  </div>
  <!-- Header -->
  <nav class="navbar navbar-main navbar-expand-lg">
    <div class="container-fluid">
      <div class="d-flex align-items-center">
        <button class="sidebar-toggle d-inline-flex d-lg-none me-2" id="sidebarToggle" type="button" aria-label="Open sidebar">
          <i class="fas fa-bars"></i>
        </button>
        <span class="fw-bold ms-2">Beysarch - បីសាច</span>
      </div>
      <div>
        <button id="darkModeToggle" class="btn btn-sm  me-2" type="button"><i id="darkIcon" class="fas fa-moon"></i></button>
        <a href="login.html" class="btn btn-sm" style="background:linear-gradient(90deg,#ffecd2 0%,#fcb69f 100%);color:#be185d;font-weight:600;border-radius:14px;">Logout</a>
      </div>
    </div>
  </nav>

  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar" tabindex="-1">
    <button class="sidebar-close-btn" id="sidebarCloseBtn" type="button" aria-label="Close sidebar"><i class="fas fa-times"></i></button>
    <div class="user-info">
      <img src="{{ asset('profiles/images/logo.jpg') }}" alt="User" />
      <div>
        <div class="fw-semibold">Beysarch - បីសាច</div>
        <div class="small">john@example.com</div>
      </div>
    </div>
    <nav class="nav flex-column">
      <a href="{{ route('notes.index') }}" 
        class="nav-link {{ request()->routeIs('notes.index') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i> Dashboard
      </a>

      <a href="{{ route('notes.create') }}" 
        class="nav-link {{ request()->routeIs('notes.create') ? 'active' : '' }}">
        <i class="fa-solid fa-note-sticky"></i> Create Note
      </a>

      <a href="{{ route('team.index') }}" 
        class="nav-link {{ request()->routeIs('team.*') ? 'active' : '' }}">
        <i class="fa-solid fa-users"></i> Team
      </a>

      <a href="{{ route('settings.index') }}" 
        class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
        <i class="fa-solid fa-gear"></i> Settings
      </a>
  </nav>

  </aside>
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <!-- Main Content -->
  <main class="main-content">
    <!-- Filters -->
    <form action="{{ route('notes.index') }}" method="GET" class="align-self-center">
        <div class="main-search-bar col-12" id="mainSearchForm" role="search">
            <input id="mainSearchInput" type="search" name="search" class="form-control" placeholder="Search notes, tasks, team..." value="{{ request('search') }}">
            <button type="submit" class="btn" value="{{ request('search') }}"><i class="fa fa-search"></i> Search</button>
        </div>
        <div class="col-12 col-md-4 align-self-center">
          <div class="d-flex align-items-center gap-2 mb-2">
            <i class="fa-solid fa-filter"></i>
            <span>Filters:</span>
            <select name="status" class="form-select form-select-sm widget-input">
                <option value="">All Statuses<i class="fa-solid fa-chevron-down"></i></option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <a href="{{ route('notes.index') }}" class="btn btn-outline-danger border border-danger rounded-5">Reset</a>
          </div>
        </div>
      </div>
    </form>
    @yield('content')

    <a href="{{ route('notes.create') }}" class="fab-create-note d-lg-none"><i class="fa-solid fa-plus"></i></a>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Sidebar controls
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');

    function openSidebar() {
      sidebar.classList.add('show');
      sidebarOverlay.classList.add('show');
      document.body.style.overflow = "hidden";
      sidebar.focus();
    }
    function closeSidebar() {
      sidebar.classList.remove('show');
      sidebarOverlay.classList.remove('show');
      document.body.style.overflow = "";
    }
    sidebarToggle.addEventListener('click', () => { if(window.innerWidth < 992) openSidebar(); });
    sidebarOverlay.addEventListener('click', closeSidebar);
    sidebarCloseBtn.addEventListener('click', closeSidebar);
    document.querySelectorAll('.sidebar .nav-link').forEach(link => {
      link.addEventListener('click', () => { if (window.innerWidth < 992) closeSidebar(); });
    });
    window.addEventListener('resize', () => {
      if(window.innerWidth >= 992) { closeSidebar(); }
    });

      function clickNavFocus(linkId) {
        const navLinks = ['dashboardLink', 'createNoteLink', 'teamLink', 'settingsLink'];
        navLinks.forEach(id => {
            document.getElementById(id).classList.remove('active');
        });
        document.getElementById(linkId).classList.add('active');
    }

    // Dark Mode
    const darkToggle = document.getElementById('darkModeToggle');
    const darkIcon = document.getElementById('darkIcon');
    function setTheme(isDark) {
      if (isDark) {
        document.body.classList.add('dark');
        darkIcon.className = "fas fa-sun";
        localStorage.setItem('theme','dark');
      } else {
        document.body.classList.remove('dark');
        darkIcon.className = "fas fa-moon";
        localStorage.setItem('theme','light');
      }
    }
    darkToggle.addEventListener('click', ()=> {
      setTheme(!document.body.classList.contains('dark'));
    });
    setTheme(localStorage.getItem('theme') === 'dark');

    // Search
    document.getElementById('mainSearchForm').addEventListener('submit', e=>{
      e.preventDefault();
      alert("Searching: "+document.getElementById('mainSearchInput').value);
    });
  </script>
</body>
</html>
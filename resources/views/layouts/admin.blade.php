<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Ethos Portfolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a1a1a;
            --accent: #2d3436;
            --background: #fdfdfd;
            --sidebar-bg: #f8f9fa;
            --white: #ffffff;
            --border: #e9ecef;
            --text-main: #1a1a1a;
            --text-muted: #6c757d;
            --success: #2ecc71;
            --danger: #e74c3c;
            --sidebar-width: 280px;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            display: flex;
            background-color: var(--background);
            color: var(--text-main);
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            height: 100vh;
            padding: 2rem 1.5rem;
            position: fixed;
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
            z-index: 100;
        }

        .sidebar-header {
            margin-bottom: 3rem;
        }

        .sidebar-header h2 {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
        }

        .sidebar-header h2::before {
            content: '';
            width: 12px;
            height: 12px;
            background: var(--primary);
            border-radius: 3px;
            margin-right: 10px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
            flex: 1;
        }

        .sidebar ul li {
            margin-bottom: 0.5rem;
        }

        .sidebar ul li a {
            color: var(--text-muted);
            text-decoration: none;
            display: block;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar ul li a:hover {
            color: var(--primary);
            background: rgba(0,0,0,0.03);
        }

        .sidebar ul li a.active {
            color: var(--primary);
            background: var(--white);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .logout-form {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding-top: 1.5rem;
        }

        .btn-logout {
            background: none;
            border: none;
            color: var(--danger);
            cursor: pointer;
            padding: 0.75rem 1rem;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 600;
            width: 100%;
            text-align: left;
            border-radius: 10px;
            transition: background 0.2s;
        }

        .btn-logout:hover {
            background: #fff5f5;
        }

        /* Content Area */
        .content {
            margin-left: var(--sidebar-width);
            padding: 3rem 4rem;
            flex: 1;
            box-sizing: border-box;
        }

        .content-header {
            margin-bottom: 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .content-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -1px;
        }

        /* Cards & Forms */
        .card {
            background: var(--white);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            border: 1px solid var(--border);
        }

        .form-group {
            margin-bottom: 2rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.75rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input, 
        .form-group textarea, 
        .form-group select {
            width: 100%;
            padding: 1rem;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            box-sizing: border-box;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #fcfcfc;
        }

        .form-group input:focus, 
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0,0,0,0.02);
            background: var(--white);
        }

        .btn {
            padding: 0.85rem 1.75rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            border: none;
            font-family: inherit;
        }

        .btn-primary { background: var(--primary); color: var(--white); }
        .btn-success { background: var(--success); color: var(--white); }
        .btn-danger { background: #fff5f5; color: var(--danger); border: 1px solid #ffe3e3; }
        .btn-outline { background: var(--white); color: var(--primary); border: 1px solid var(--border); }

        .btn:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn:active { transform: translateY(0); }

        /* Tables */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 1rem;
        }

        table th {
            text-align: left;
            padding: 1.25rem 1rem;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid var(--border);
        }

        table td {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid var(--border);
            font-size: 0.95rem;
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .alert-success {
            background: #e8f7ef;
            color: #1e854a;
            border: 1px solid #d1eedd;
        }

        /* Image Previews */
        .image-preview {
            width: 120px;
            height: 120px;
            border-radius: 12px;
            object-fit: cover;
            margin-bottom: 1rem;
            border: 1px solid var(--border);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar { width: 80px; padding: 2rem 1rem; }
            .sidebar-header h2 span, .sidebar ul li a span { display: none; }
            .content { margin-left: 80px; padding: 2rem; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2><span>ETHOS</span></h2>
        </div>
        <ul>
            <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span>Dashboard</span></a></li>
            <li><a href="{{ route('admin.hero.edit') }}" class="{{ request()->routeIs('admin.hero.edit') ? 'active' : '' }}"><span>Hero Section</span></a></li>
            <li><a href="{{ route('admin.about.edit') }}" class="{{ request()->routeIs('admin.about.edit') ? 'active' : '' }}"><span>About Section</span></a></li>
            <li><a href="{{ route('admin.experiences.index') }}" class="{{ request()->routeIs('admin.experiences.*') ? 'active' : '' }}"><span>Experiences</span></a></li>
            <li><a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}"><span>Services</span></a></li>
            <li><a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}"><span>Projects</span></a></li>
            <li><a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}"><span>Testimonials</span></a></li>
            <li><a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><span>Settings</span></a></li>
        </ul>
        
        <div class="logout-form">
            <a href="{{ url('/') }}" target="_blank" style="display: block; text-decoration: none; color: var(--text-muted); font-size: 0.85rem; margin-bottom: 1rem; padding: 0 1rem;">View Website ↗</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        @yield('content')
    </div>
</body>
</html>
<?php
session_start();
// Redirect if not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: Login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Madhuvan | Admin Panel</title>
    <link rel="icon" type="image/png" href="../Assets/logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --hotel-red: #ED3237;
            --hotel-dark-red: #D32B31;
            --hotel-bg: #E6E6E6;
            --hotel-dark: #1A1A1A;
            --hotel-gray: #333333;
        }

        /* Strict Typography Enforcement */
        * { font-style: normal !important; }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f8fafc;
            color: var(--hotel-dark);
            overflow: hidden;
        }

        /* --- Stylish Sidebar --- */
        .sidebar {
            background: linear-gradient(180deg, var(--hotel-dark) 0%, var(--hotel-gray) 100%);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100vh;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 25px rgba(0,0,0,0.1);
        }
        
        .sidebar-nav {
            flex-grow: 1;
            overflow-y: auto;
            padding: 1rem 0.75rem;
        }

        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }

        .logo-box {
            padding: 1.5rem;
            background: rgba(0,0,0,0.2);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: #94a3b8;
            font-weight: 600;
            font-size: 0.875rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin-bottom: 4px;
        }

        .sidebar-link:hover {
            background: rgba(237, 50, 55, 0.1); /* Hotel Red low opacity */
            color: white;
            transform: translateX(5px);
        }

        .sidebar-link.active {
            background: var(--hotel-red);
            color: white;
            box-shadow: 0 4px 10px rgba(237, 50, 55, 0.3);
        }
        
        .sidebar-link span.icon-wrapper {
            width: 32px;
            font-size: 1.2rem;
            transition: 0.3s;
        }

        .sidebar-link.active span.icon-wrapper {
            color: #ffffff;
        }

        .nav-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #64748b;
            padding: 24px 16px 8px;
            font-weight: 800;
            letter-spacing: 0.15em;
        }

        /* --- Header & Content --- */
        .glass-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0;
        }

        .top-accent {
            height: 4px;
            background: var(--hotel-red);
            width: 100%;
        }

        #content-frame {
            width: 100%;
            height: 100%;
            border: none;
            background: #f8fafc;
        }

        .user-pill {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 12px;
            border-radius: 12px;
            margin: 12px;
        }

        @media (max-width: 768px) {
            .sidebar { position: fixed; left: -100%; z-index: 100; width: 280px; }
            .sidebar.active { left: 0; }
        }
    </style>
</head>
<body>

    <div id="overlay" class="fixed inset-0 bg-black/60 z-[90] hidden backdrop-blur-sm"></div>

    <div class="flex h-screen">

        <aside id="sidebar" class="sidebar w-72 flex-shrink-0">
            
            <div class="logo-box">
                <div class="flex items-center gap-4">
                    <img src="../Assets/logo.png" alt="Logo" class="w-10 h-10 drop-shadow-lg bg-white p-1 rounded">
                    <div>
                        <h1 class="text-white font-serif font-extrabold text-lg leading-none tracking-wider uppercase">HOTEL</h1>
                        <span class="text-hotel-red text-[11px] font-black uppercase tracking-[0.15em]">Madhuvan</span>
                    </div>
                </div>
            </div>

            <nav class="sidebar-nav">
                
                <div class="nav-label">Main Console</div>
                <a href="dashboard.php" class="sidebar-link active" target="content-frame">
                    <span class="icon-wrapper fa-solid fa-house-chimney-window"></span> Overview
                </a>

                <div class="nav-label">Website Management</div>
                
                <a href="manage_hero.php" class="sidebar-link" target="content-frame">
                    <span class="icon-wrapper fa-solid fa-rectangle-ad"></span> Hero Banners
                </a>

                <a href="manage_services.php" class="sidebar-link" target="content-frame">
                    <span class="icon-wrapper fa-solid fa-rectangle-ad"></span> Services
                </a>
                
                <a href="manage_rooms.php" class="sidebar-link" target="content-frame">
                    <span class="icon-wrapper fa-solid fa-bed"></span> Manage Rooms
                </a>

                

                <a href="manage_services.php" class="sidebar-link" target="content-frame">
                    <span class="icon-wrapper fa-solid fa-bell-concierge"></span> Amenities & Services
                </a>

                <a href="manage_gallery.php" class="sidebar-link" target="content-frame">
                    <span class="icon-wrapper fa-solid fa-images"></span> Hotel Gallery
                </a>

                <div class="nav-label">Business Operations</div>

                <a href="manage_bookings.php" class="sidebar-link" target="content-frame">
                    <span class="icon-wrapper fa-solid fa-calendar-check"></span> Room Bookings
                </a>
                
                <a href="manage_contacts.php" class="sidebar-link" target="content-frame">
                    <span class="icon-wrapper fa-solid fa-envelope-open-text"></span> Guest Enquiries
                </a>

                <div class="nav-label">Administration</div>

                <a href="manage_staff.php" class="sidebar-link" target="content-frame">
                    <span class="icon-wrapper fa-solid fa-id-card-clip"></span> Hotel Staff
                </a>
                
                <a href="change-password.php" class="sidebar-link" target="content-frame">
                    <span class="icon-wrapper fa-solid fa-shield-halved"></span> Access Security
                </a>

            </nav>

            <div class="user-pill">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=ED3237&color=fff" class="w-10 h-10 rounded-lg border-2 border-white/20">
                        <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-hotel-dark rounded-full"></span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-white truncate">Hotel Admin</p>
                        <a href="logout.php" class="text-[10px] text-gray-400 hover:text-white flex items-center gap-1 font-extrabold uppercase tracking-widest transition">
                            <span class="fa-solid fa-power-off"></span> Logout
                        </a>
                    </div>
                </div>
            </div>

        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            
            <div class="top-accent"></div>
            
            <header class="glass-header h-20 flex items-center justify-between px-8">
                
                <div class="flex items-center gap-6">
                    <button id="menu-toggle" class="md:hidden w-12 h-12 flex items-center justify-center rounded-lg bg-gray-100 text-hotel-dark">
                        <span class="fa-solid fa-bars-staggered text-xl"></span>
                    </button>
                    <div class="flex flex-col">
                        <h2 id="page-title" class="text-xl font-extrabold text-hotel-dark tracking-tight">
                            Hotel Management System
                        </h2>
                        <p class="text-[11px] text-gray-500 font-bold uppercase tracking-wider">Central Administration</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <a href="../index.php" target="_blank" class="hidden lg:flex items-center gap-2 text-xs font-black text-hotel-dark hover:bg-hotel-dark hover:text-white transition-all border-2 border-hotel-dark px-5 py-2.5 rounded-lg uppercase tracking-wider">
                        <span class="fa-solid fa-up-right-from-square"></span> Live Site
                    </a>
                    
                    <button onclick="toggleFullScreen()" class="w-12 h-12 rounded-lg bg-gray-100 hover:bg-gray-200 text-hotel-dark flex items-center justify-center transition-all">
                        <span id="fullscreen-icon" class="fa-solid fa-expand"></span>
                    </button>
                </div>

            </header>

            <main class="flex-1 relative overflow-hidden">
                <iframe id="content-frame" name="content-frame" src="dashboard.php" allowfullscreen></iframe>
            </main>

        </div>

    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuToggle = document.getElementById('menu-toggle');
        const links = document.querySelectorAll('.sidebar-link');
        const pageTitle = document.getElementById('page-title');

        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('hidden');
        }

        menuToggle.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        links.forEach(link => {
            link.addEventListener('click', function() {
                links.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                if(pageTitle) pageTitle.textContent = this.textContent.trim();
                if(window.innerWidth < 768) toggleSidebar();
            });
        });

        function toggleFullScreen() {
            const icon = document.getElementById('fullscreen-icon');
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
                icon.classList.replace('fa-expand', 'fa-compress');
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                    icon.classList.replace('fa-compress', 'fa-expand');
                }
            }
        }
    </script>
</body>
</html>
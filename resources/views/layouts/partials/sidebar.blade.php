<style>
    .sidebar {
    width: 17rem;
    min-width: 15rem;
    max-width: 19rem;
    height: 100vh;  
    position: sticky; 
    top: 0;  
    bottom: 0;  
    overflow-y: auto;  
    flex-shrink: 0;  
    background: linear-gradient(to bottom, #166534, #14532d);
    color: white;
    padding: 1.25rem 1rem;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    transition: width 0.3s ease;
    align-self: flex-start;  
    scrollbar-width: thin;
    scrollbar-color: transparent transparent;
    transition: scrollbar-color 0.3s ease;
}
.sidebar::-webkit-scrollbar {
     width: 5px;
}

.sidebar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 3px;
    background: transparent;
    margin: 8px 0;
}

.sidebar::-webkit-scrollbar-thumb {
    /* background: rgba(255, 255, 255, 0.2);
    border-radius: 3px; */
    background: transparent;
    border-radius: 10px;
    transition: background 0.3s ease;
}

.sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.3);
}

.sidebar:hover::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
}
    /* .sidebar::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 40px;
    background: linear-gradient(to bottom, transparent, rgba(20, 83, 45, 0.9));
    pointer-events: none;
    } */

    .sidebar-header {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
        gap: 0.75rem;
    }

    .sidebar:hover {
    scrollbar-color: rgba(255, 255, 255, 0.2) transparent;
}

    .logo {
        background-color: #fbbf24;
        color: #14532d;
        font-weight: bold;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .logo-text h2 {
        font-size: 1.125rem;
        font-weight: bold;
        line-height: 1.2;
    }

    .logo-text span {
        font-size: 0.75rem;
        color: #bbf7d0;
    }

    .menu-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 0.875rem;
        flex: 1;
    }

    .submenu-title {
        color: #fef3c7;
        font-size: 0.7rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        font-weight: 600;
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
        display: block;
    }

    .submenu {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 0.375rem;
    }

    .menu-item {
        display: flex;
        align-items: center;
        padding: 0.5rem 0.75rem;
        border-radius: 0.375rem;
        transition: all 0.2s ease;
        text-decoration: none;
        color: white;
        font-size: 0.875rem;
        white-space: nowrap;
        transform: translateX(0);
    }

    .menu-item:hover {
        background-color: rgba(255, 255, 255, 0.08);
        transform: translateX(3px); 
    }

    .menu-item.active-menu {
        background: linear-gradient(90deg, rgba(251, 191, 36, 0.15) 0%, rgba(251, 191, 36, 0.05) 100%);
        background-color: rgba(255, 255, 255, 0.1);
        border-left: 4px solid #fbbf24;
        font-weight: 600;
         box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .menu-item span:first-child {
        margin-right: 0.75rem;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .profile-section {
        margin-top: 1.25rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 1rem;
        flex-shrink: 0;
    }

    .profile-button {
        width: 100%;
        display: flex;
        align-items: center;
        padding: 0.625rem;
        border-radius: 0.5rem;
        background: rgba(255, 255, 255, 0.05);
        border: none;
        color: white;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }

    .profile-button:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .profile-avatar {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 50%;
        border: 2px solid #fbbf24;
        object-fit: cover;
        flex-shrink: 0;
    }

    .profile-info {
        flex: 1;
        margin-left: 0.75rem;
        text-align: left;
        min-width: 0;
    }

    .profile-name {
        font-size: 0.875rem;
        font-weight: 600;
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .profile-email {
        font-size: 0.7rem;
        color: #bbf7d0;
        margin-top: 0.125rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .profile-chevron {
        width: 1rem;
        height: 1rem;
        transition: transform 0.2s ease;
        flex-shrink: 0;
        margin-left: 0.5rem;
    }

    .profile-chevron.open {
        transform: rotate(180deg);
    }

    /* Dropdown Menu - PENTING! */
    .profile-dropdown {
        position: absolute;
        bottom: 100%;
        left: 0;
        right: 0;
        margin-bottom: 0.5rem;
        background: white;
        border-radius: 0.5rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        padding: 0.25rem;
        display: none; /* Default hidden */
        z-index: 100;
    }

    .profile-dropdown.show {
        display: block;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 0.625rem 0.75rem;
        border: none;
        background: transparent;
        color: #374151;
        font-size: 0.875rem;
        text-decoration: none;
        border-radius: 0.375rem;
        cursor: pointer;
        transition: background-color 0.15s ease;
        text-align: left;
    }

    .dropdown-item:hover {
        background-color: #f3f4f6;
    }

    .dropdown-item.logout {
        color: #dc2626;
    }

    .dropdown-item.logout:hover {
        background-color: #fee2e2;
    }

    .dropdown-item svg {
        width: 1rem;
        height: 1rem;
        margin-right: 0.75rem;
        flex-shrink: 0;
    }

    .dropdown-divider {
        height: 1px;
        background-color: #e5e7eb;
        margin: 0.25rem 0;
    }

    /* Custom scrollbar */
    .menu-list::-webkit-scrollbar {
        width: 5px;
    }

    .menu-list::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.03);
        border-radius: 3px;
    }

    .menu-list::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 3px;
    }

    .menu-list::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.25);
    }

    /* Responsive adjustments */
    @media (max-width: 1440px) {
        .sidebar {
            width: 16rem;
        }
    }

    @media (max-width: 1280px) {
        .sidebar {
            width: 15rem;
        }
        
        .menu-item {
            font-size: 0.8125rem;
        }
    }
</style>

<div class="sidebar">
    <div class="sidebar-header">
        <div class="logo">🕌</div>
        <div class="logo-text">
            <h2>SIMAPUH</h2>
            <span>Admin Panel</span>
        </div>
    </div>

    <ul class="menu-list">
        <li>
            <a href="{{ route('admin.dashboard') }}"
               class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active-menu' : '' }}">
                <span>📊</span> <span>Dashboard</span>
            </a>
        </li>

        <li>
            <span class="submenu-title">Manajemen Santri</span>
            <ul class="submenu">
                <li>
                    <a href="{{ route('admin.kelas') }}"
                       class="menu-item {{ request()->routeIs('admin.kelas') ? 'active-menu' : '' }}">
                        <span>🏫</span> <span>Kelas</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.mapel') }}"
                       class="menu-item {{ request()->routeIs('admin.mapel') ? 'active-menu' : '' }}">
                        <span>📚</span> <span>Mapel Unggulan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.periode') }}"
                       class="menu-item {{ request()->routeIs('admin.periode') ? 'active-menu' : '' }}">
                        <span>📅</span> <span>Periode</span>
                    </a>
                </li>
            </ul>
        </li>

        <li>
            <span class="submenu-title">Manajemen Nilai</span>
            <ul class="submenu">
                <li>
                    <a href="{{ route('admin.kunci-nilai') }}"
                       class="menu-item {{ request()->routeIs('admin.kunci-nilai') ? 'active-menu' : '' }}">
                        <span>🔒</span> <span>Kunci Nilai</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.rekap-nilai') }}"
                       class="menu-item {{ request()->routeIs('admin.rekap-nilai') ? 'active-menu' : '' }}">
                        <span>📑</span> <span>Rekap Nilai</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.hasil-spk') }}"
                       class="menu-item {{ request()->routeIs('admin.hasil-spk') ? 'active-menu' : '' }}">
                        <span>📈</span> <span>Hasil SPK SAW</span>
                    </a>
                </li>
            </ul>
        </li>

        <li>
            <span class="submenu-title">Manajemen Penguji</span>
            <ul class="submenu">
                <li>
                    <a href="{{ route('admin.penguji') }}"
                       class="menu-item {{ request()->routeIs('admin.penguji') ? 'active-menu' : '' }}">
                        <span>🧑</span> <span>Assignment Penguji</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.kelola-penguji') }}"
                       class="menu-item {{ request()->routeIs('admin.kelola-penguji') ? 'active-menu' : '' }}">
                        <span>⚙️</span> <span>Kelola Akun Penguji</span>
                    </a>
                </li>
            </ul>
        </li>
    </ul>

    <div class="profile-section">
        <div style="position: relative;">
            <button type="button" 
                    class="profile-button" 
                    onclick="toggleProfileDropdown()">
                <img src="{{ Auth::user()->profile_photo_url }}" 
                     alt="{{ Auth::user()->name }}" 
                     class="profile-avatar">
                <div class="profile-info">
                    <div class="profile-name">{{ Auth::user()->name }}</div>
                    <div class="profile-email">{{ Auth::user()->email }}</div>
                </div>
                <svg class="profile-chevron" id="chevron-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <div class="profile-dropdown" id="profile-dropdown">
                <a href="{{ route('profile.show') }}" class="dropdown-item">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span>Profile Settings</span>
                </a>

                <div class="dropdown-divider"></div>

                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="dropdown-item logout">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleProfileDropdown() {
        const dropdown = document.getElementById('profile-dropdown');
        const chevron = document.getElementById('chevron-icon');
        
        dropdown.classList.toggle('show');
        chevron.classList.toggle('open');
    }

    document.addEventListener('click', function(event) {
        const profileButton = event.target.closest('.profile-button');
        const dropdown = document.getElementById('profile-dropdown');
        
        if (!profileButton && dropdown) {
            dropdown.classList.remove('show');
            document.getElementById('chevron-icon').classList.remove('open');
        }
    });
</script>
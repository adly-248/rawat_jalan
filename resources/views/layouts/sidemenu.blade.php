<style>
    .sidebar {
        width: 260px;
        background: linear-gradient(180deg, #1f2937 0%, #111827 100%);
        color: white;
        display: flex;
        flex-direction: column;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        z-index: 1000;
    }

    .sidebar-header {
        padding: 24px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-title {
        font-size: 20px;
        font-weight: 700;
        text-align: center;
        margin: 0;
        color: #ffffff;
        letter-spacing: 0.5px;
    }

    .sidebar-menu {
        flex: 1;
        padding: 20px 16px;
        overflow-y: auto;
    }

    .sidebar-menu::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar-menu::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
    }

    .sidebar-menu::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
    }

    .sidebar-menu ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar-menu li {
        margin-bottom: 8px;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border-radius: 8px;
        color: #d1d5db;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
    }

    .sidebar-link:hover {
        background: rgba(59, 130, 246, 0.1);
        color: #ffffff;
        transform: translateX(4px);
    }

    .sidebar-link.active {
        background: #3b82f6;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .sidebar-link i {
        font-size: 18px;
        width: 20px;
        text-align: center;
    }

    .sidebar-footer {
        padding: 16px 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-user {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
    }

    .sidebar-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #3b82f6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 16px;
    }

    .sidebar-user-info h4 {
        font-size: 14px;
        font-weight: 600;
        margin: 0;
        color: #ffffff;
    }

    .sidebar-user-info p {
        font-size: 12px;
        color: #9ca3af;
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            width: 80px;
        }

        .sidebar-title,
        .sidebar-link span,
        .sidebar-user-info {
            display: none;
        }

        .sidebar-link {
            justify-content: center;
            padding: 12px;
        }

        .sidebar-link:hover {
            transform: translateX(0);
        }

        .sidebar-avatar {
            width: 36px;
            height: 36px;
        }
    }

    /* Tambahan agar bisa sembunyi dan tampil di layar kecil */
    @media (max-width: 640px) {
        .hidden-sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            position: fixed;
            z-index: 1000;
        }

        .show-sidebar {
            transform: translateX(0);
        }
    }
</style>

<!-- Sidebar -->
<div class="w-64 bg-gray-800 text-white flex flex-col h-screen">
    <h3 class="text-lg font-semibold mb-6 text-center pt-4">Menu</h3>
    <ul class="flex-1 px-4">
        <li class="mb-2">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-700">
                Dashboard
            </a>
        </li>
        <li class="mb-2">
            <a href="{{ route('pasien.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700">
                Pasien
            </a>
        </li>
        <li class="mb-2">
            <a href="{{ route('dokter.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700">
                Dokter
            </a>
        </li>
        <li class="mb-2">
            <a href="{{ route('kunjungan.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700">
                Kunjungan
            </a>
        </li>
    </ul>
</div>

<!-- Tombol toggle untuk layar kecil -->
<button id="toggleSidebar"
    style="position: fixed; top: 16px; left: 16px; z-index: 1100; background: #1f2937; color: white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer; display: none;">
    ☰
</button>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const toggleButton = document.getElementById('toggleSidebar');
        const sidebar = document.querySelector('.w-64');

        function checkWidth() {
            if (window.innerWidth <= 640) {
                toggleButton.style.display = 'block';
                sidebar.classList.add('hidden-sidebar');
            } else {
                toggleButton.style.display = 'none';
                sidebar.classList.remove('hidden-sidebar');
                sidebar.classList.remove('show-sidebar');
            }
        }

        toggleButton.addEventListener('click', () => {
            sidebar.classList.toggle('show-sidebar');
        });

        window.addEventListener('resize', checkWidth);
        checkWidth();
    });
</script>

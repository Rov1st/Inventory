{{-- resources/views/layouts/navbar.blade.php --}}

<head>
    <style>
        .notification-bell {
            position: relative;
            cursor: pointer;
            font-size: 24px;
            color: white;
            margin-right: 20px;
        }

        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: bold;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        .notification-dropdown {
            position: absolute;
            right: 0;
            top: 45px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            width: 350px;
            max-height: 400px;
            overflow-y: auto;
            display: none;
            z-index: 1000;
        }

        .notification-dropdown.show {
            display: block;
        }

        .notification-header {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            background-color: #f8f9fa;
            border-radius: 8px 8px 0 0;
        }

        .notification-header h6 {
            margin: 0;
            font-weight: 600;
            color: #333;
        }

        .notification-item {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
            transition: background-color 0.2s;
            position: relative;
        }

        .notification-item:hover {
            background-color: #f8f9fa;
        }

        .notification-item-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
            font-size: 14px;
        }

        .notification-item-body {
            font-size: 13px;
            color: #666;
            margin-bottom: 4px;
        }

        .notification-item-time {
            font-size: 11px;
            color: #999;
        }

        .no-notifications {
            padding: 40px 20px;
            text-align: center;
            color: #999;
        }

        .notification-status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 5px;
        }

        .status-hampir-habis {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-habis {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>

<header class="p-4 flex justify-between items-center" style="background-color: #22262f; height: 65px; width: auto;">
    <div class="flex items-center space-x-2">
        <a href="/">
            <img src="/logo.png" alt="Logo" style="width: 140px; height: auto;">
        </a>
    </div>

    <div class="flex items-center">
        {{-- Notification Bell --}}
        <div class="notification-bell" id="notificationBell">
            <i class="bi bi-bell-fill"></i>
            <span class="notification-badge" id="notificationBadge" style="display: none;">0</span>

            {{-- Dropdown Notifikasi --}}
            <div class="notification-dropdown" id="notificationDropdown">
                <div class="notification-header">
                    <h6>Notifikasi Stok</h6>
                </div>
                <div id="notificationList">
                    <div class="no-notifications">
                        <i class="bi bi-bell-slash" style="font-size: 32px; color: #ccc;"></i>
                        <p style="margin-top: 10px;">Tidak ada notifikasi</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- User Dropdown --}}
        <div class="dropdown">
            <button class="btn dropdown-toggle px-4 py-2 rounded-md text-sm"
                style="background-color: #292e39; color: white; margin-bottom: 15px;" type="button"
                id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                @php
                    $id = session('id_karyawan');
                @endphp
                {{ $id }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                <li>
                    <a class="dropdown-item" href="#">Ganti Password</a>
                </li>
                <li>
                    <a href="#" class="dropdown-item text-danger"
                        onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                        Logout
                    </a>

                    <form id="logoutForm" action="/logout" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

{{-- Script untuk Notifikasi Real-time --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const bell = document.getElementById('notificationBell');
        const badge = document.getElementById('notificationBadge');
        const dropdown = document.getElementById('notificationDropdown');
        const notificationList = document.getElementById('notificationList');

        let isDropdownOpen = false;

        // Toggle dropdown saat bell diklik
        bell.addEventListener('click', function (e) {
            e.stopPropagation();
            isDropdownOpen = !isDropdownOpen;
            dropdown.classList.toggle('show', isDropdownOpen);

            if (isDropdownOpen) {
                fetchNotifications();
            }
        });

        // Tutup dropdown saat klik di luar
        document.addEventListener('click', function (e) {
            if (!bell.contains(e.target) && !dropdown.contains(e.target)) {
                isDropdownOpen = false;
                dropdown.classList.remove('show');
            }
        });

        // Fetch notifikasi dari server
        function fetchNotifications() {
            fetch('{{ route("barang.notifications.check") }}')
                .then(response => response.json())
                .then(data => {
                    updateBadge(data.count);
                    renderNotifications(data.notifications);
                })
                .catch(error => console.error('Error fetching notifications:', error));
        }

        // Update badge jumlah notifikasi
        function updateBadge(count) {
            if (count > 0) {
                badge.textContent = count > 9 ? '9+' : count;
                badge.style.display = 'flex';
            } else {
                badge.style.display = 'none';
            }
        }

        // Render daftar notifikasi
        function renderNotifications(notifications) {
            if (!notifications || notifications.length === 0) {
                notificationList.innerHTML = `
                <div class="no-notifications">
                    <i class="bi bi-bell-slash" style="font-size: 32px; color: #ccc;"></i>
                    <p style="margin-top: 10px;">Tidak ada notifikasi</p>
                </div>
            `;
                return;
            }

            let html = '';
            notifications.forEach(notif => {
                const statusClass = notif.status === 'Habis' ? 'status-habis' : 'status-hampir-habis';
                const icon = notif.status === 'Habis' ? '❌' : '⚠️';

                html += `
                <a href="/barang" style="text-decoration: none; color: inherit;">
                <div class="notification-item">
                    <div class="notification-item-title">
                        ${icon} ${notif.nama_barang}
                        <span class="notification-status-badge ${statusClass}">${notif.status}</span>
                    </div>
                    <div class="notification-item-body">
                        Stok tersisa: <strong>${notif.stok}</strong> / Min stok: ${notif.min_stok}
                    </div>
                    <div class="notification-item-time">${notif.updated_at}</div>
                </div>
                </a>
            `;
            });

            notificationList.innerHTML = html;
        }

        // Polling setiap 10 detik untuk cek notifikasi baru
        setInterval(fetchNotifications, 10000);

        // Fetch pertama kali saat halaman load
        fetchNotifications();
    });
</script>

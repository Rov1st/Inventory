{{-- resources/views/layouts/navbar.blade.php --}}

<head>
    <style>
        .status-menunggu {
            background-color: #cfe2ff;
            color: #084298;
        }

        .status-permintaan {
            background-color: #e0f2fe;
            color: #075985;
        }

        .notification-bell {
            position: relative;
            cursor: pointer;
            font-size: 24px;
            color: white;
            margin-right: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            transition: background-color 0.3s;
        }

        .notification-bell:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .notification-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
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
            top: 50px;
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

        /* User Dropdown Styling */
        .user-dropdown {
            position: relative;
        }

        .user-dropdown-btn {
            background-color: #292e39;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background-color 0.3s;
            height: 40px;
        }

        .user-dropdown-btn:hover {
            background-color: #353b48;
        }

        .user-dropdown-btn:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(41, 46, 57, 0.3);
        }

        .dropdown-menu {
            position: absolute;
            right: 0;
            top: 48px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            min-width: 180px;
            z-index: 1000;
            padding: 8px 0;
            border: 1px solid #e0e0e0;
        }

        .dropdown-item {
            padding: 10px 16px;
            color: #333;
            text-decoration: none;
            display: block;
            transition: background-color 0.2s;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .dropdown-item.text-danger {
            color: #dc3545;
        }

        .dropdown-item.text-danger:hover {
            background-color: #fee;
        }

        .dropdown-divider {
            height: 1px;
            background-color: #e0e0e0;
            margin: 4px 0;
        }

        /* Modal Ganti Password */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            max-width: 450px;
            width: 90%;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 28px;
            color: #999;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
        }

        .modal-close:hover {
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.2s;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: #22262f;
        }

        .password-input-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #666;
            font-size: 18px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password:hover {
            color: #333;
        }

        .error-message {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        .modal-footer {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn-modal {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .btn-modal:hover {
            opacity: 0.9;
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
        }

        .btn-submit-modal {
            background: #22262f;
            color: white;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: none;
        }

        .alert-success.show {
            display: block;
        }
    </style>
</head>

<header class="p-4 flex justify-between items-center" style="background-color: #22262f; height: 65px; width: auto;">
    <div class="flex items-center space-x-2">
        <a href="/form">
            <img src="/logo.png" alt="Logo" style="width: 140px; height: auto;">
        </a>
    </div>

    <div class="flex items-center" style="gap: 0;">

        {{-- @if (session('role') === 'admin') --}}
        {{-- Notification Bell --}}
        <div class="notification-bell" id="notificationBell">
            <i class="bi bi-bell-fill"></i>
            <span class="notification-badge" id="notificationBadge" style="display: none;">0</span>

            {{-- Dropdown Notifikasi --}}
            <div class="notification-dropdown" id="notificationDropdown">
                <div class="notification-header">
                    <h6>Notifikasi</h6>
                </div>
                <div id="notificationList">
                    <div class="no-notifications">
                        <i class="bi bi-bell-slash" style="font-size: 32px; color: #ccc;"></i>
                        <p style="margin-top: 10px;">Tidak ada notifikasi</p>
                    </div>
                </div>
            </div>
        </div>
        {{-- @endif --}}

        {{-- User Dropdown --}}
        <div class="user-dropdown">
            <button class="user-dropdown-btn" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                aria-expanded="false">
                @php
                    $id = session('id_karyawan');
                @endphp
                <i class="bi bi-person-circle"></i>
                <span>{{ $id }}</span>
                <i class="bi bi-chevron-down" style="font-size: 12px;"></i>
            </button>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                <li>
                    <a class="dropdown-item" href="/about">
                        <i class="bi bi-lightbulb"></i> About Us
                    </a>
                </li>
                <li>
                    <div class="dropdown-divider"></div>
                </li>
                <li>
                    <a class="dropdown-item" href="#" id="gantiPasswordBtn">
                        <i class="bi bi-key"></i> Ganti Password
                    </a>
                </li>
                <li>
                    <div class="dropdown-divider"></div>
                </li>
                <li>
                    <div class="dropdown-divider"></div>
                </li>
                <li>
                    <a href="#" class="dropdown-item text-danger"
                        onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>

                    <form id="logoutForm" action="/logout" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

{{-- Modal Ganti Password --}}
<div class="modal-overlay" id="passwordModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="bi bi-key-fill" style="margin-right: 8px;"></i>Ganti Password</h3>
            <button class="modal-close" id="closePasswordModal">&times;</button>
        </div>

        <div class="alert-success" id="successAlert">
            <i class="bi bi-check-circle-fill"></i> Password berhasil diubah!
        </div>

        <form id="changePasswordForm" method="POST" action="{{ route('user.change-password') }}">
            @csrf
            <div class="form-group">
                <label for="current_password">Password Lama</label>
                <div class="password-input-wrapper">
                    <input type="password" id="current_password" name="current_password" required>
                    <button type="button" class="toggle-password" data-target="current_password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <span class="error-message" id="error_current_password"></span>
            </div>

            <div class="form-group">
                <label for="new_password">Password Baru</label>
                <div class="password-input-wrapper">
                    <input type="password" id="new_password" name="new_password" required>
                    <button type="button" class="toggle-password" data-target="new_password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <span class="error-message" id="error_new_password">Password minimal 6 karakter</span>
            </div>

            <div class="form-group">
                <label for="new_password_confirmation">Konfirmasi Password Baru</label>
                <div class="password-input-wrapper">
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" required>
                    <button type="button" class="toggle-password" data-target="new_password_confirmation">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <span class="error-message" id="error_confirmation">Password tidak cocok</span>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal btn-cancel" id="cancelPasswordBtn">Batal</button>
                <button type="submit" class="btn-modal btn-submit-modal">Simpan Password</button>
            </div>
        </form>
    </div>
</div>

@if (session('role') === 'admin')
    {{-- Script untuk Notifikasi Real-time ADMIN --}}
    <script>
        // ========== DECLARE AUDIO GLOBALLY ==========
        let notificationSound;
        let audioUnlocked = false;
        let previousCount = parseInt(localStorage.getItem('adminNotifCount') || '0'); // Gunakan localStorage
        let isFirstLoad = true; // Flag untuk deteksi first load

        // Initialize audio
        if (typeof Audio !== 'undefined') {
            notificationSound = new Audio('/sounds/notification.mp3');
            notificationSound.volume = 0.5;
        }

        // ========== UNLOCK AUDIO ==========
        function unlockAudio() {
            if (!audioUnlocked && notificationSound) {
                notificationSound.play().then(() => {
                    notificationSound.pause();
                    notificationSound.currentTime = 0;
                    audioUnlocked = true;
                    console.log('✅ Audio unlocked');
                }).catch(e => console.log('❌ Audio unlock failed:', e));
            }
        }

        document.addEventListener('click', unlockAudio, {
            once: true
        });
        document.addEventListener('touchstart', unlockAudio, {
            once: true
        });

        // ========== PLAY SOUND ==========
        function playNotificationSound() {
            if (!notificationSound) return;
            notificationSound.currentTime = 0;
            notificationSound.play()
                .then(() => console.log('🔊 Sound played'))
                .catch(e => console.log('❌ Sound failed:', e));
        }

        // ========== REQUEST PERMISSION (IMPROVED) ==========
        async function requestNotificationPermission() {
            if (!('Notification' in window)) {
                console.log('❌ Browser tidak support notifications');
                return;
            }

            if (Notification.permission === 'granted') {
                console.log('✅ Notification permission: granted');
                return;
            }

            if (Notification.permission !== 'denied') {
                const permission = await Notification.requestPermission();
                console.log('🔔 Notification permission:', permission);

                if (permission === 'denied') {
                    alert('⚠️ Notifikasi diblokir! Aktifkan di pengaturan browser untuk menerima notifikasi.');
                }
            } else {
                console.log('❌ Notification permission: denied');
            }
        }

        // ========== SHOW BROWSER NOTIFICATION ==========
        function showBrowserNotification(notification) {
            if (!notification) return;

            console.log('📢 Attempting to show notification:', notification.type);

            if (!('Notification' in window)) {
                console.log('❌ Notifications not supported');
                return;
            }

            if (Notification.permission !== 'granted') {
                console.log('❌ Permission not granted:', Notification.permission);
                return;
            }

            let title, body, icon;

            if (notification.type === 'stok') {
                title = '⚠️ Stok ' + notification.status;
                body = `${notification.nama_barang} - Stok tersisa: ${notification.stok}`;
                icon = '/logo.png';
            } else if (notification.type === 'peminjaman') {
                title = '🔔 Peminjaman Baru';
                body = `${notification.nama_peminjam} mengajukan peminjaman`;
                icon = '/logo.png';
            } else if (notification.type === 'permintaan') {
                title = '📦 Permintaan Barang Baru';
                body = `${notification.nama_peminjam} meminta ${notification.nama_barang} (${notification.qty})`;
                icon = '/logo.png';
            }

            try {
                const notif = new Notification(title, {
                    body: body,
                    icon: icon,
                    badge: icon,
                    tag: 'inv-' + notification.type + '-' + notification.id,
                    requireInteraction: false,
                    silent: true
                });

                console.log('✅ Notification created:', title);

                notif.onclick = function () {
                    window.focus();
                    if (notification.type === 'stok') {
                        window.location.href = '/barang';
                    } else {
                        window.location.href = '/status';
                    }
                    notif.close();
                };

                setTimeout(() => notif.close(), 8000);
            } catch (error) {
                console.error('❌ Notification error:', error);
            }
        }

        // ========== MAIN LOGIC ==========
        document.addEventListener('DOMContentLoaded', function () {
            const bell = document.getElementById('notificationBell');
            const badge = document.getElementById('notificationBadge');
            const dropdown = document.getElementById('notificationDropdown');
            const notificationList = document.getElementById('notificationList');

            let isDropdownOpen = false;

            // Request permission on load
            requestNotificationPermission();

            bell.addEventListener('click', function (e) {
                e.stopPropagation();
                isDropdownOpen = !isDropdownOpen;
                dropdown.classList.toggle('show', isDropdownOpen);

                if (isDropdownOpen) {
                    fetchNotifications();
                }
            });

            document.addEventListener('click', function (e) {
                if (!bell.contains(e.target) && !dropdown.contains(e.target)) {
                    isDropdownOpen = false;
                    dropdown.classList.remove('show');
                }
            });

            // ========== FETCH NOTIFICATIONS ==========
            function fetchNotifications() {
                console.log('🔍 Fetching notifications...');

                fetch('{{ route("barang.notifications.check") }}')
                    .then(response => response.json())
                    .then(data => {
                        console.log('📥 Response:', data);

                        const currentCount = data.count;

                        // ✅ Play sound & show notification HANYA jika:
                        // 1. Bukan first load
                        // 2. Count bertambah dari sebelumnya
                        if (!isFirstLoad && currentCount > previousCount) {
                            console.log('🆕 NEW NOTIFICATION!');
                            console.log('   Count:', previousCount, '→', currentCount);

                            // Play sound
                            playNotificationSound();

                            // Show browser notification untuk notifikasi terbaru
                            if (data.notifications && data.notifications.length > 0) {
                                const newestNotif = data.notifications[data.notifications.length - 1];
                                console.log('   Type:', newestNotif.type);
                                showBrowserNotification(newestNotif);
                            }
                        } else if (isFirstLoad) {
                            console.log('🔄 First load - skipping notification');
                            isFirstLoad = false; // Set ke false setelah first load
                        } else {
                            console.log('✅ No change (Prev:', previousCount, 'Curr:', currentCount, ')');
                        }

                        // Update previousCount dan simpan ke localStorage
                        previousCount = currentCount;
                        localStorage.setItem('adminNotifCount', currentCount);

                        updateBadge(currentCount);
                        renderNotifications(data.notifications);
                    })
                    .catch(error => console.error('❌ Error:', error));
            }

            function updateBadge(count) {
                if (count > 0) {
                    badge.textContent = count > 9 ? '9+' : count;
                    badge.style.display = 'flex';
                } else {
                    badge.style.display = 'none';
                }
            }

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
                    if (notif.type === 'stok') {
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
                    } else if (notif.type === 'peminjaman') {
                        html += `
                                    <a href="/status" style="text-decoration: none; color: inherit;">
                                        <div class="notification-item">
                                            <div class="notification-item-title">
                                                🔔 Peminjaman Baru
                                                <span class="notification-status-badge status-menunggu">${notif.status}</span>
                                            </div>
                                            <div class="notification-item-body">
                                                <strong>${notif.nama_peminjam}</strong> mengajukan peminjaman
                                            </div>
                                            <div class="notification-item-time">${notif.updated_at}</div>
                                        </div>
                                    </a>
                                `;
                    } else if (notif.type === 'permintaan') {
                        html += `
                                    <a href="/status" style="text-decoration: none; color: inherit;">
                                        <div class="notification-item">
                                            <div class="notification-item-title">
                                                📦 Permintaan Barang
                                                <span class="notification-status-badge status-permintaan">${notif.status}</span>
                                            </div>
                                            <div class="notification-item-body">
                                                <strong>${notif.nama_peminjam}</strong> meminta <strong>${notif.nama_barang}</strong> (${notif.qty})
                                            </div>
                                            <div class="notification-item-time">${notif.updated_at}</div>
                                        </div>
                                    </a>
                                `;
                    }
                });

                notificationList.innerHTML = html;
            }

            setInterval(fetchNotifications, 10000);
            fetchNotifications();
        });
    </script>
@else
    <script>
        // ========== NOTIFIKASI USER ==========
        let userNotificationSound;
        let userAudioUnlocked = false;
        let userPreviousCount = 0;
        let userDisplayedNotifications = new Set();

        // Initialize audio untuk user
        if (typeof Audio !== 'undefined') {
            userNotificationSound = new Audio();
            if (userNotificationSound.canPlayType('audio/mpeg')) {
                userNotificationSound.src = '/sounds/notification.mp3';
            } else if (userNotificationSound.canPlayType('audio/ogg')) {
                userNotificationSound.src = '/sounds/notification.ogg';
            }
            userNotificationSound.volume = 0.5;
        }

        // ========== UNLOCK AUDIO ==========
        function unlockUserAudio() {
            if (!userAudioUnlocked && userNotificationSound) {
                userNotificationSound.play().then(() => {
                    userNotificationSound.pause();
                    userNotificationSound.currentTime = 0;
                    userAudioUnlocked = true;
                    console.log('User audio unlocked');
                }).catch(e => console.log('User audio unlock failed:', e));
            }
        }

        document.addEventListener('click', unlockUserAudio, { once: true });
        document.addEventListener('touchstart', unlockUserAudio, { once: true });

        // ========== PLAY SOUND ==========
        function playUserNotificationSound() {
            if (!userNotificationSound) {
                console.log('User audio not initialized');
                return;
            }
            userNotificationSound.currentTime = 0;
            userNotificationSound.play()
                .then(() => console.log('User sound played successfully'))
                .catch(error => console.log('User audio playback failed:', error));
        }

        // ========== REQUEST NOTIFICATION PERMISSION ==========
        function requestUserNotificationPermission() {
            if ('Notification' in window && Notification.permission === 'default') {
                Notification.requestPermission().then(permission => {
                    console.log('User notification permission:', permission);
                });
            }
        }

        // ========== SHOW BROWSER NOTIFICATION ==========
        function showUserBrowserNotification(notification) {
            if (!notification) return;

            if ('Notification' in window && Notification.permission === 'granted') {
                let title, body, icon;

                if (notification.kategori === 'Peminjaman Dikonfirmasi') {
                    title = '✅ Peminjaman Dikonfirmasi';
                    body = 'Peminjaman Anda telah disetujui admin';
                    icon = '/logo.png';
                } else if (notification.kategori === 'Permintaan Dikonfirmasi') {
                    title = '📦 Permintaan Disetujui';
                    body = 'Permintaan barang Anda telah disetujui admin';
                    icon = '/logo.png';
                } else if (notification.kategori === 'Barang Dilaporkan Hilang') {
                    title = '⚠️ Barang Dilaporkan Hilang';
                    body = 'Ada barang yang dilaporkan hilang dari peminjaman Anda';
                    icon = '/logo.png';
                }

                const notif = new Notification(title, {
                    body: body,
                    icon: icon,
                    badge: icon,
                    tag: 'user-notification-' + notification.id_pinjam,
                    requireInteraction: false,
                    silent: true
                });

                notif.onclick = function () {
                    window.focus();
                    window.location.href = '/status-user';
                    notif.close();
                };

                setTimeout(() => notif.close(), 8000);
            }
        }

        // ========== MAIN LOGIC ==========
        document.addEventListener('DOMContentLoaded', function () {
            const bell = document.getElementById('notificationBell');
            const badge = document.getElementById('notificationBadge');
            const dropdown = document.getElementById('notificationDropdown');
            const notificationList = document.getElementById('notificationList');

            // Request notification permission on load
            requestUserNotificationPermission();

            function fetchUserNotifications() {
                fetch('{{ route("barang.notifications.user.check") }}')
                    .then(response => response.json())
                    .then(data => {
                        const currentCount = data.count;

                        // Cek notifikasi baru
                        if (data.notifications && data.notifications.length > 0) {
                            data.notifications.forEach(notif => {
                                const notifId = `user-${notif.id_pinjam}`;

                                if (!userDisplayedNotifications.has(notifId)) {
                                    userDisplayedNotifications.add(notifId);

                                    // Jangan tampilkan saat page load pertama kali
                                    if (userPreviousCount > 0) {
                                        console.log('New user notification:', notif.kategori);
                                        playUserNotificationSound();
                                        showUserBrowserNotification(notif);
                                    }
                                }
                            });
                        }

                        userPreviousCount = currentCount;

                        // Update badge
                        if (currentCount > 0) {
                            badge.textContent = currentCount > 9 ? '9+' : currentCount;
                            badge.style.display = 'flex';
                        } else {
                            badge.style.display = 'none';
                        }

                        renderUserNotifications(data.notifications);
                    })
                    .catch(error => console.error('Error:', error));
            }

            function renderUserNotifications(notifications) {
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
                    let icon = '📦';
                    let badgeClass = 'status-permintaan';

                    if (notif.kategori === 'Peminjaman Dikonfirmasi') {
                        icon = '✅';
                        badgeClass = 'status-menunggu';
                    } else if (notif.kategori === 'Permintaan Dikonfirmasi') {
                        icon = '📦';
                        badgeClass = 'status-permintaan';
                    } else if (notif.kategori === 'Barang Dilaporkan Hilang') {
                        icon = '⚠️';
                        badgeClass = 'status-habis';
                    }

                    html += `
                                        <a href="#" onclick="markAsReadAndRedirect(event, ${notif.id_pinjam})" style="text-decoration: none; color: inherit;">
                                            <div class="notification-item">
                                                <div class="notification-item-title">
                                                    ${icon} ${notif.kategori}
                                                    <span class="notification-status-badge ${badgeClass}">${notif.kategori}</span>
                                                </div>
                                                <div class="notification-item-body">
                                                    Klik untuk melihat detail transaksi
                                                </div>
                                                <div class="notification-item-time">${notif.updated_at}</div>
                                            </div>
                                        </a>
                                    `;
                });
                notificationList.innerHTML = html;
            }

            // Toggle dropdown
            bell.addEventListener('click', function (e) {
                e.stopPropagation();
                dropdown.classList.toggle('show');
                if (dropdown.classList.contains('show')) {
                    fetchUserNotifications();
                }
            });

            document.addEventListener('click', function (e) {
                if (!bell.contains(e.target) && !dropdown.contains(e.target)) {
                    dropdown.classList.remove('show');
                }
            });

            // Polling every 10 seconds
            setInterval(fetchUserNotifications, 10000);

            // Initial fetch
            fetchUserNotifications();
        });
    </script>
@endif

<script>
    // ============ GANTI PASSWORD MODAL ============
    const passwordModal = document.getElementById('passwordModal');
    const gantiPasswordBtn = document.getElementById('gantiPasswordBtn');
    const closePasswordModal = document.getElementById('closePasswordModal');
    const cancelPasswordBtn = document.getElementById('cancelPasswordBtn');
    const changePasswordForm = document.getElementById('changePasswordForm');
    const successAlert = document.getElementById('successAlert');

    // Open modal
    gantiPasswordBtn.addEventListener('click', function (e) {
        e.preventDefault();
        passwordModal.classList.add('show');
        changePasswordForm.reset();
        document.querySelectorAll('.error-message').forEach(el => el.classList.remove('show'));
        successAlert.classList.remove('show');
    });

    // Close modal
    function closeModal() {
        passwordModal.classList.remove('show');
    }

    closePasswordModal.addEventListener('click', closeModal);
    cancelPasswordBtn.addEventListener('click', closeModal);

    passwordModal.addEventListener('click', function (e) {
        if (e.target === passwordModal) {
            closeModal();
        }
    });

    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
    });

    // Real-time validation
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('new_password_confirmation');
    const errorNewPassword = document.getElementById('error_new_password');
    const errorConfirmation = document.getElementById('error_confirmation');

    newPassword.addEventListener('input', function () {
        if (this.value.length > 0 && this.value.length < 6) {
            errorNewPassword.classList.add('show');
        } else {
            errorNewPassword.classList.remove('show');
        }

        if (confirmPassword.value && this.value !== confirmPassword.value) {
            errorConfirmation.classList.add('show');
        } else {
            errorConfirmation.classList.remove('show');
        }
    });

    confirmPassword.addEventListener('input', function () {
        if (this.value !== newPassword.value) {
            errorConfirmation.classList.add('show');
        } else {
            errorConfirmation.classList.remove('show');
        }
    });

    // Form submission
    changePasswordForm.addEventListener('submit', function (e) {
        e.preventDefault();

        document.querySelectorAll('.error-message').forEach(el => el.classList.remove('show'));

        let isValid = true;

        if (newPassword.value.length < 6) {
            errorNewPassword.classList.add('show');
            isValid = false;
        }

        if (newPassword.value !== confirmPassword.value) {
            errorConfirmation.classList.add('show');
            isValid = false;
        }

        if (!isValid) return;

        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    successAlert.classList.add('show');
                    changePasswordForm.reset();

                    setTimeout(() => {
                        closeModal();
                        successAlert.classList.remove('show');
                    }, 2000);
                } else {
                    if (data.errors) {
                        if (data.errors.current_password) {
                            document.getElementById('error_current_password').textContent = data.errors.current_password[0];
                            document.getElementById('error_current_password').classList.add('show');
                        }
                        if (data.errors.new_password) {
                            document.getElementById('error_new_password').textContent = data.errors.new_password[0];
                            document.getElementById('error_new_password').classList.add('show');
                        }
                    } else if (data.message) {
                        document.getElementById('error_current_password').textContent = data.message;
                        document.getElementById('error_current_password').classList.add('show');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengubah password');
            });
    });
</script>

<script>
    // ============ MARK NOTIFICATION AS READ (GLOBAL) ============
    function markAsReadAndRedirect(event, idPinjam) {
        event.preventDefault();

        console.log('🔄 Marking notification as read:', idPinjam);

        fetch(`/barang/notifications/user/read/${idPinjam}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
            .then(response => response.json())
            .then(data => {
                console.log('✅ Response:', data);
                if (data.success) {
                    console.log('✅ Marked as read, redirecting...');
                    window.location.href = '/status-user';
                } else {
                    console.log('⚠️ Failed to mark as read, redirecting anyway...');
                    window.location.href = '/status-user';
                }
            })
            .catch(error => {
                console.error('❌ Error:', error);
                console.log('⚠️ Redirecting anyway...');
                window.location.href = '/status-user';
            });
    }
</script>

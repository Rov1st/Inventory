{{-- resources/views/layouts/header.blade.php --}}
<head>
</head>
<header class="p-4 flex justify-between items-center" style="background-color: #22262f; height: 65px; width: auto;">
    <div class="flex items-center space-x-2">
        <a href="/">
        <img src="/logo.png" alt="Logo" style="width: 140px; height: auto;">
        </a>
    </div>

    <div class="dropdown">
        <button class="btn dropdown-toggle px-4 py-2 rounded-md text-sm" 
                style="background-color: #292e39; color: white; margin-bottom: 15px; " 
                type="button" 
                id="dropdownMenuButton" 
                data-bs-toggle="dropdown" 
                aria-expanded="false">
            Nama
        </button>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
            <li>
                <a class="dropdown-item" href="#">
                    Ganti Password
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="#">
                    Logout
                </a>
            </li>
        </ul>
    </div>
</header>
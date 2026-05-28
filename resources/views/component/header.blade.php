<div class="top-navbar">

    <!-- Triple Dash -->
    <div class="menu-btn text-white" onclick="toggleSidebar()">
        ☰
    </div>

    <!-- Profile Dropdown -->
    <div class="dropdown">

        <a class="profile-btn dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">

            <!-- <img src="https://i.pravatar.cc/40" alt="profile"> -->
             <i class="fa-regular fa-user"></i>
            <span>{{session('user') }}</span>

        </a>

        <!-- Dropdown Menu -->
        <ul class="dropdown-menu dropdown-menu-end shadow">

            <li>
                <a class="dropdown-item" href="#">
                    <i class="fa-solid fa-user me-2"></i> My Profile
                </a>
            </li>

            <li>
                <a class="dropdown-item" href="#">
                    <i class="fa-solid fa-pen me-2"></i> Edit Profile
                </a>
            </li>

            <li>
                <a class="dropdown-item" href="#">
                    <i class="fa-solid fa-gear me-2"></i> Settings
                </a>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <li>
                <a class="dropdown-item text-danger" href="/logout">
                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                </a>
            </li>

        </ul>

    </div>

</div>
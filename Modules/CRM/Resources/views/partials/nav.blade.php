@php
$user = auth()->user();
$parts = preg_split('/\s+/u', trim($user->name), -1, PREG_SPLIT_NO_EMPTY);
$first = $parts[0] ?? '?';
$last = count($parts) > 1 ? end($parts) : '';
$initials = mb_strtoupper(mb_substr($first, 0, 1) . mb_substr($last, 0, 1));
@endphp
<header class="navbar">
    <!-- Khu vực bên trái -->
    <a class="logo" href="{{ route('crm.workspace') }}">
        <span class="logo-icon">◆</span>
        <span class="logo-text">CRM</span>
    </a>
    <nav class="main-menu">
        <!-- Menu Kinh doanh -->
        <div class="nav-dropdown">
            <button type="button" class="nav-item" aria-expanded="false"> <i class="fa-solid fa-briefcase" aria-hidden="true"></i>Sales <i class="fa-solid fa-chevron-down nav-arrow" aria-hidden="true"></i> </button>
            <div class="nav-dropdown-menu">
                <button type="button" class="nav-dropdown-item" data-preview> Khách hàng tiềm năng </button>
                <button type="button" class="nav-dropdown-item" data-preview> Cơ hội kinh doanh </button>
                <button type="button" class="nav-dropdown-item" data-preview> Hoạt động chăm sóc </button>
                <button type="button" class="nav-dropdown-item" data-preview> Lịch hẹn </button>
                <button type="button" class="nav-dropdown-item" data-preview> Bàn giao báo giá </button>
            </div>
        </div>
        <!-- Menu Báo cáo -->
        <div class="nav-dropdown">
            <button type="button" class="nav-item" aria-expanded="false"> <i class="fa-solid fa-chart-column" aria-hidden="true"></i>Reporting <i class="fa-solid fa-chevron-down nav-arrow" aria-hidden="true"></i> </button>
            <div class="nav-dropdown-menu">
                <button type="button" class="nav-dropdown-item" data-preview> Báo cáo khách hàng </button>
                <button type="button" class="nav-dropdown-item" data-preview> Báo cáo cơ hội </button>
                <button type="button" class="nav-dropdown-item" data-preview> Báo cáo hoạt động </button>
                <button type="button" class="nav-dropdown-item" data-preview> Phân tích pipeline </button>
            </div>
        </div>
        <!-- Menu Cấu hình -->
        <div class="nav-dropdown">
            <button type="button" class="nav-item" aria-expanded="false"> <i class="fa-solid fa-gear" aria-hidden="true"></i>Configuration <i class="fa-solid fa-chevron-down nav-arrow" aria-hidden="true"></i> </button>
            <div class="nav-dropdown-menu">
                <button type="button" class="nav-dropdown-item" data-preview> Nhóm kinh doanh </button>
                <button type="button" class="nav-dropdown-item" data-preview> Giai đoạn cơ hội </button>
                <button type="button" class="nav-dropdown-item" data-preview> Loại hoạt động </button>
                <button type="button" class="nav-dropdown-item" data-preview> Phân quyền </button>
            </div>
        </div>
    </nav>
    <!-- Khu vực bên phải -->
    <!-- Khu vực tài khoản -->
    <div class="navbar-right">
        <!-- Chuông thông báo -->
        <button type="button" class="notification" aria-label="Thông báo chưa tích hợp" disabled> <i class="fa-regular fa-bell" aria-hidden="true"></i> </button>
        <!-- Tên doanh nghiệp -->
        <span class="company-name">
        ERP.Core
        </span>
        <!-- Tài khoản người dùng -->
        <div class="account-dropdown">
            <button type="button" class="account-btn" aria-expanded="false"> <span class="avatar">{{ $initials }}</span> <span class="user-name"> {{ $user->name }} </span> <i class="fa-solid fa-chevron-down account-arrow" aria-hidden="true"></i> </button>
            <!-- Danh sách tài khoản -->
            <div class="account-menu">
                <div class="account-header">
                    <span class="profile-avatar">{{ $initials }}</span>
                    <div class="profile-info">
                        <strong>{{ $user->name }}</strong>
                        <span>{{ $user->getRoleNames()->join(', ') ?: 'ERP.Core' }}</span>
                    </div>
                </div>
                <hr>
                <button type="button" class="account-item" data-preview> <i class="fa-regular fa-user"></i>Profile</button>
                <button type="button" class="account-item" data-preview> <i class="fa-solid fa-gear"></i>Settings</button>
                <hr>
                <a class="account-item" href="{{ route('modules.crm.examples.index') }}">Examples</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="account-item logout"> <i class="fa-solid fa-right-from-bracket"></i>Logout </button>
                </form>
            </div>
        </div>
    </div>
</header>

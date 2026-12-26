<div class="toolbar">
    <!-- Khu vực bên trái -->
    <div class="toolbar-left">
        <button type="button" class="btn-new" data-preview>New</button>
        <div class="dropdown">
            <button type="button" class="btn-generate" aria-expanded="false"> Generate ▼ </button>
            <div class="dropdown-menu">
                <button type="button" class="dropdown-item" data-preview> New Lead </button>
                <button type="button" class="dropdown-item" data-preview> New Opportunity </button>
                <button type="button" class="dropdown-item" data-preview> New Activity </button>
            </div>
        </div>
    </div>
    <!-- Thanh tìm kiếm -->
    <div class="toolbar-center">
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass search-icon"
            aria-hidden="true"></i>
            <input type="search" aria-label="Tìm kiếm"
            class="search-input"
            placeholder="Search...">
        </div>
    </div>
    <!-- bên phải:Kanban, list, calendar,chart -->
    <div class="toolbar-right">
        <button type="button" class="view-btn active-view">Kanban</button>
        <button type="button" class="view-btn">List</button>
        <button type="button" class="view-btn">Calendar</button>
        <button type="button" class="view-btn">Chart</button>
        <select class="team-filter" aria-label="Lọc theo nhóm">
            <option value="all">All</option>
            <option value="sales">Sales</option>
            <option value="care">Customer Care</option>
        </select>
    </div>
</div>

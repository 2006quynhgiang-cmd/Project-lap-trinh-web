<nav class="crm-navbar">

    <a href="{{ route('crm.workspace') }}"
       class="crm-logo">
        ◆ CRM
    </a>

    <div class="crm-menu">

        <a href="{{ route('crm.workspace') }}">
            Workspace
        </a>

        <a href="{{ route('modules.crm.examples.index') }}">
            Examples
        </a>

    </div>

    <div class="crm-account">

        {{ auth()->user()->name }}

    </div>

</nav>
<style>
    .crm-navbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        background-color: #fff0f5;
        padding: 16px 24px;
        border-radius: 12px;
    }

    .crm-logo {
        font-size: 24px;
        font-weight: bold;
        color: #000000;
        text-decoration: none;
    }

    .crm-menu {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .crm-menu a {
        color: #000000;
        text-decoration: none;
        padding: 8px 15px;
        border-radius: 20px;
    }

    .crm-menu a:hover {
        background-color: #39cbbb;
        font-weight: bold;
    }

    .crm-account {
        font-weight: bold;
        color: #000000;
    }
</style>
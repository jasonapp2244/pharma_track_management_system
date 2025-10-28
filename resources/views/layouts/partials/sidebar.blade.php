<!-- Sidebar wrapper -->
<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            {{-- <img src="{{ asset('assets/images/logo-icon.png') }}" class="logo-icon" alt="logo icon"> --}}
        </div>
        <div>
            <h4 class="logo-text">PTMS</h4>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i></div>
    </div>

    <!-- Navigation -->
    <ul class="metismenu" id="menu">

        {{-- Dashboard --}}
        <li>
            @if (Auth::user()->role_id == 1)
                <a href="#">
                    <div class="parent-icon"><i class='bx bx-cookie'></i></div>
                    <div class="menu-title">Dashboards</div>
                </a>
            @else
                <div class="parent-icon"><i class='bx bx-cookie'></i></div>
                <div class="menu-title">Dashboard</div>
                </a>
            @endif

        </li>

        {{-- Admin specific menu --}}
        @if (Auth::user()->role_id == 1)
            <li>
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><i class='bx bx-user'></i></div>
                    <div class="menu-title">Manage Users</div>
                </a>
                <ul>
                    <li><a href="{{ route('admin.users.list') }}"><i class='bx bx-radio-circle'></i>View Users</a></li>
                </ul>
            </li>
        @endif

        {{-- User specific menu --}}
        @if (Auth::user()->role_id == 2)
            <li>
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><i class='bx bx-task'></i></div>
                    <div class="menu-title">My Tasks</div>
                </a>
                <ul>
                    <li><a href="#"><i class='bx bx-radio-circle'></i>View Assigned Tasks</a></li>
                    <li><a href="#"><i class='bx bx-radio-circle'></i>Completed Tasks</a></li>
                </ul>
            </li>
        @endif

        {{-- Common menu for both roles --}}
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-layer'></i></div>
                <div class="menu-title">Shared</div>
            </a>
            <ul>
                <li><a href="#"><i class='bx bx-radio-circle'></i>Common Reports</a></li>
            </ul>
        </li>
    </ul>
    <!-- End navigation -->
</div>
<!-- End sidebar wrapper -->

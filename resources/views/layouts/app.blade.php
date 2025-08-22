<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HRM System - @yield('title')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-bg: linear-gradient(180deg, #1e3c72, #2a5298);
            --sidebar-color: #ffffff;
            --sidebar-active-bg: rgba(255, 255, 255, 0.15);
            --sidebar-hover-bg: rgba(255, 255, 255, 0.1);
            --header-bg: linear-gradient(90deg, #667eea, #764ba2);
            --content-bg: #f8f9fa;
            --card-bg: #ffffff;
            --primary-color: #3b82f6;
            --text-color: #212529;
            --text-light: #f9fafb;
        }
        
        body {
            overflow-x: hidden;
            background: var(--content-bg) !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-color);
        }
        
        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--sidebar-bg);
            color: var(--sidebar-color);
            transition: transform 0.3s ease;
            will-change: transform;
            z-index: 1000;
          
            transform: translateX(0);
        }

        /* Desktop collapse (JS toggles .collapsed) */
        #sidebar.collapsed {
            transform: translateX(-100%);
        }
        
        #sidebar .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            font-weight: 600;
        }
        
        #sidebar ul.components {
            padding: 20px 0;
        }
        
        #sidebar ul li a {
            padding: 12px 20px;
            color: var(--sidebar-color);
            display: block;
            text-decoration: none;
            transition: all 0.3s;
            border-radius: 8px;
            margin: 5px 10px;
        }
        
        #sidebar ul li a:hover {
            background: var(--sidebar-hover-bg);
            transform: translateX(5px);
        }
        
        #sidebar ul li.active > a {
            background: var(--sidebar-active-bg);
            font-weight: 600;
        }
        
        /* Content */
        #content {
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s ease, width 0.3s ease;
            background: var(--content-bg);
        }
        
        /* Content when sidebar is collapsed */
        #sidebar.collapsed + #content {
            width: 100%;
            margin-left: 0;
        }
        
        /* Navbar */
        .top-navbar {
            background: var(--header-bg);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            padding: 15px 25px;
            position: sticky;
            top: 0;
            z-index: 999;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text-light);
            font-weight: 600;
            letter-spacing: .5px;
        }
        
        /* Cards */
        .card {
            background: var(--card-bg) !important;
            color: var(--text-color);
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
                box-shadow: 0 0px 5px rgba(0, 0, 0, 0.1);
        }

        .card-body {
            background: var(--card-bg) !important;
            border-radius: 15px;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 7px 14px rgba(0, 0, 0, 0.1);
        }

        /* Inputs & Buttons Rounded */
        input.form-control, select.form-select, textarea.form-control {
            border-radius: 50px !important;
            padding: 10px 15px;
            border: 1px solid #ced4da;
        }
        
        input.form-control:focus, select.form-select:focus, textarea.form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 8px rgba(59, 130, 246, 0.5);
        }

        .btn {
            border-radius: 50px !important;
            transition: all 0.3s ease;
            padding: 10px 20px;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
        }

        /* Edge Toggle Button */
        #sidebarEdgeToggle {
            position: fixed;
            top: 32px;
            left: calc(var(--sidebar-width) - 15px); 
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: none;
            background: #ffffff;
            color: #1e3c72;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 6px 14px rgba(0,0,0,0.25);
            z-index: 1101; 
            transition: left 0.3s ease, transform 0.2s ease;
            line-height: 1;
            padding: 0;
        }
        
        #sidebarEdgeToggle:active { 
            transform: scale(0.96); 
        }

        /* When sidebar is collapsed */
        #sidebar.collapsed ~ #sidebarEdgeToggle {
            left: -15px;
        }

        /* Mobile behavior: sidebar hidden by default, content full width */
        @media (max-width: 768px) {
            #sidebar { 
                transform: translateX(-100%); 
            }
            
            #sidebar.active { 
                transform: translateX(0); 
            }
            
            #content { 
                width: 100%; 
                margin-left: 0; 
            }
            
            #sidebarEdgeToggle {
                left: -15px;
            }
            
            #sidebar.active ~ #sidebarEdgeToggle {
                left: calc(var(--sidebar-width) - 15px);
            }
        }
        
       
        .alert {
            border-radius: 50px;
            border: none;
        }
        
        /* DataTables customization */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_processing,
        .dataTables_wrapper .dataTables_paginate {
            color: var(--text-color);
        }
        
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #ced4da;
            border-radius: 50px;
            padding: 5px 15px;
        }
        
        .table {
            color: var(--text-color);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(59, 130, 246, 0.1);
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3>
                    <img src="{{ asset('images/logo.png') }}" alt="HRM Logo" height="30">
                    @if(auth()->check())
                        {{ auth()->user()->is_admin ? 'Admin' : 'Employee' }} ({{ auth()->user()->name }})
                    @else
                        Guest
                    @endif
                </h3>
            </div>
            
            <ul class="list-unstyled components">
                @if(auth()->check())
                    @if(auth()->user()->is_admin)
                        <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="{{ request()->is('admin/employees*') ? 'active' : '' }}">
                            <a href="{{ route('admin.employees') }}">Employees</a>
                        </li>
                        <li class="{{ request()->is('admin/tasks*') ? 'active' : '' }}">
                            <a href="{{ route('admin.tasks') }}">Tasks</a>
                        </li>
                    @else
                        <li class="{{ request()->is('employee/dashboard') ? 'active' : '' }}">
                            <a href="{{ route('employee.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="{{ request()->is('employee/attendance*') ? 'active' : '' }}">
                            <a href="{{ route('employee.attendance') }}">Attendance</a>
                        </li>
                        <li class="{{ request()->is('employee/tasks*') ? 'active' : '' }}">
                            <a href="{{ route('employee.tasks') }}">My Tasks</a>
                        </li>
                    @endif
                    <li class="mt-4">
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                @endif
            </ul>
        </nav>

        <button id="sidebarEdgeToggle" aria-label="Toggle sidebar" title="Toggle sidebar">&#10094;</button>
        
        <!-- Page Content -->
        <div id="content">
            <!-- Top Navbar -->
            <nav class="top-navbar navbar navbar-expand-lg">
                @if(auth()->check())
                    {{ auth()->user()->is_admin ? 'Admin Dashboard' : 'Employee Dashboard' }}
                @else
                    Welcome Guest
                @endif
            </nav>
            
            <!-- Main Content -->
            <div class="container-fluid py-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    </div>
    
    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Custom Script -->
    <script>
        $(document).ready(function () {
            // Keep your active link & DataTables
            var current = location.pathname;
            $('#sidebar ul li a').each(function(){
                if($(this).attr('href') === current){
                    $(this).parent().addClass('active');
                }
            });
            
            // Initialize DataTables if table exists
            if ($('.dataTable').length) {
                $('.dataTable').DataTable({
                    responsive: true,
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Search..."
                    }
                });
            }

            const $sidebar = $('#sidebar');
            const $btn = $('#sidebarEdgeToggle');
            const $content = $('#content');

            const isMobile = () => window.innerWidth <= 768;

            function setButton(open) {
       
                if (open) {
                    $btn.html('&#10094;'); 
                } else {
                    $btn.html('&#10095;'); 
                }
            }

            function initState() {
                if (isMobile()) {
       
                    $sidebar.removeClass('collapsed').removeClass('active');
                    setButton(false);
                } else {
                    // Desktop: sidebar shown by default
                    $sidebar.removeClass('collapsed'); 
                    setButton(true);
                }
            }

            // Toggle sidebar
            $btn.on('click', function () {
                if (isMobile()) {
                    const open = $sidebar.hasClass('active');
                    $sidebar.toggleClass('active');       
                    setButton(!open);
                } else {
                    const collapsed = $sidebar.hasClass('collapsed');
                    $sidebar.toggleClass('collapsed');     
                    setButton(collapsed);                  
                }
            });

            // Close sidebar when clicking outside on mobile
            $(document).on('click', function(e) {
                if (isMobile() && $sidebar.hasClass('active')) {
                    if (!$(e.target).closest('#sidebar').length && 
                        !$(e.target).is('#sidebarEdgeToggle')) {
                        $sidebar.removeClass('active');
                        setButton(false);
                    }
                }
            });

            // Initialize and update on resize
            initState();
            $(window).on('resize', function () {
                initState();
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
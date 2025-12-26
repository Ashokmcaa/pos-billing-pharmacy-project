<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Login') - {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        :root {
            --sidebar-bg: #0033cc;
            --sidebar-icon-color: #fff;
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 70px;
            --header-bg: linear-gradient(135deg, #99c2ff 0%, #66a3ff 100%);
            --footer-bg: #0055ff;
            --footer-text: #fff;
            --login-bg: linear-gradient(135deg, #ff4d4d 0%, #ff6b6b 25%, #ff8c8c 50%, #ff6b6b 75%, #ff4d4d 100%);
            --warning-color: #ffc107;
            --success-color: #198754;
            --info-color: #0dcaf0;
            --danger-color: #dc3545;
        }

        body {
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        #app {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Full Page Login Background */
        .full-page-login {
            background: var(--login-bg);
            background-size: 400% 400%;
            animation: gradientShift 8s ease infinite;
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* Footer Styles - Fixed at bottom */
        .app-footer {
            background-color: var(--footer-bg);
            color: var(--footer-text);
            padding: 20px 0;
            text-align: center;
            margin-top: auto;
            width: 100%;
            position: relative;
            bottom: 0;
            left: 0;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .company-name {
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .copyright {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .footer-links {
            display: flex;
            gap: 20px;
        }

        .footer-links a {
            color: var(--footer-text);
            text-decoration: none;
            font-size: 0.9rem;
            transition: opacity 0.3s ease;
        }

        .footer-links a:hover {
            opacity: 0.8;
        }

        /* Animated Background Elements */
        .floating-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .shape {
            position: absolute;
            opacity: 0.1;
            animation: float 15s infinite linear;
        }

        .shape:nth-child(1) {
            background: rgba(255, 255, 255, 0.3);
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            border-radius: 50%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            background: rgba(255, 255, 255, 0.2);
            width: 120px;
            height: 120px;
            top: 60%;
            left: 80%;
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
            background: rgba(255, 255, 255, 0.25);
            width: 100px;
            height: 100px;
            top: 80%;
            left: 20%;
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
            animation-delay: 4s;
        }

        .shape:nth-child(4) {
            background: rgba(255, 255, 255, 0.15);
            width: 150px;
            height: 150px;
            top: 10%;
            left: 70%;
            border-radius: 50%;
            animation-delay: 6s;
        }

        .shape:nth-child(5) {
            background: rgba(255, 255, 255, 0.2);
            width: 90px;
            height: 90px;
            top: 40%;
            left: 5%;
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            animation-delay: 8s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            33% {
                transform: translateY(-30px) rotate(120deg);
            }

            66% {
                transform: translateY(20px) rotate(240deg);
            }
        }

        /* Sidebar Styles - Fixed with proper scrollbar */
        .sidebar {
            background-color: var(--sidebar-bg);
            width: var(--sidebar-width);
            /* min-height: 100vh; */
            height: 100vh;
            transition: all 0.3s ease;
            position: fixed;
            z-index: 1000;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar-header {
            padding: 20px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
            min-height: 70px;
        }

        .sidebar-header h3 {
            color: white;
            margin: 0;
            font-size: 1.2rem;
            white-space: nowrap;
            overflow: hidden;
            transition: all 0.3s ease;
            opacity: 1;
            width: auto;
        }

        .sidebar.collapsed .sidebar-header h3 {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        .toggle-btn {
            background: transparent;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 5px;
            transition: transform 0.3s ease;
            flex-shrink: 0;
        }

        .toggle-btn:hover {
            transform: scale(1.1);
        }

        /* Enhanced Scrollable Menu Container */
        .sidebar-menu-container {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding-bottom: 20px;
            width: 100%;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.3) rgba(255, 255, 255, 0.1);
        }

        /* Webkit Scrollbar Styles */
        .sidebar-menu-container::-webkit-scrollbar {
            width: 8px;
        }

        .sidebar-menu-container::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            margin: 5px 0;
        }

        .sidebar-menu-container::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 4px;
            border: 2px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-menu-container::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .sidebar-menu-container::-webkit-scrollbar-thumb:active {
            background: rgba(255, 255, 255, 0.7);
        }

        /* Hide scrollbar when sidebar is collapsed */
        .sidebar.collapsed .sidebar-menu-container::-webkit-scrollbar {
            width: 0;
            display: none;
        }

        .sidebar.collapsed .sidebar-menu-container {
            scrollbar-width: none;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 20px 0 0 0;
            width: 100%;
        }

        .sidebar-menu li {
            position: relative;
            width: 100%;
        }

        .sidebar-menu a {
            color: var(--sidebar-icon-color);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 15px;
            transition: all 0.3s ease;
            white-space: nowrap;
            overflow: hidden;
            position: relative;
            border-left: 3px solid transparent;
            width: 100%;
            box-sizing: border-box;
        }

        .sidebar-menu a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            padding-left: 20px;
            border-left-color: #fff;
        }

        .sidebar-menu a.active {
            background-color: rgba(255, 255, 255, 0.15);
            border-left-color: #fff;
        }

        .sidebar-menu i {
            font-size: 1.2rem;
            margin-right: 15px;
            min-width: 20px;
            text-align: center;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .sidebar.collapsed .sidebar-menu span {
            opacity: 0;
            width: 0;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .sidebar.collapsed .sidebar-menu i {
            margin-right: 0;
            margin-left: 0;
        }

        .sidebar.collapsed .sidebar-menu a {
            justify-content: center;
            padding: 12px 5px;
            width: 100%;
        }

        .sidebar.collapsed .sidebar-menu a:hover {
            padding-left: 5px;
        }

        /* Enhanced Menu Group Styles */
        .menu-group {
            margin-bottom: 10px;
            width: 100%;
        }

        .menu-group-title {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 15px 15px 8px 15px;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            transition: all 0.3s ease;
            width: 100%;
            box-sizing: border-box;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar.collapsed .menu-group-title {
            opacity: 0;
            height: 0;
            padding-top: 0;
            padding-bottom: 0;
            margin: 0;
            border-bottom: none;
            overflow: hidden;
        }

        /* Enhanced Tooltip for collapsed sidebar */
        .sidebar.collapsed .sidebar-menu a {
            position: relative;
        }

        .sidebar.collapsed .sidebar-menu a::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
            pointer-events: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            font-weight: 500;
        }

        .sidebar.collapsed .sidebar-menu a:hover::after {
            opacity: 1;
            visibility: visible;
            left: calc(100% + 15px);
        }

        /* Main Content Area - Fixed for proper sidebar width */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            position: relative;
        }

        .main-content.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* Page Content Wrapper - Ensures footer stays at bottom */
        .page-content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 60px);
        }

        /* Navbar Styles - Horizontal Scrollable - FIXED */
        .navbar {
            background: var(--header-bg) !important;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            min-height: 60px;
            padding: 0;
            flex-shrink: 0;
        }

        .navbar-container {
            display: flex;
            align-items: center;
            width: 100%;
            position: relative;
            overflow: visible;
        }

        .navbar-brand {
            font-weight: 700;
            color: #003366 !important;
            font-size: 1.5rem;
            white-space: nowrap;
            flex-shrink: 0;
            padding: 0.5rem 1rem;
        }

        /* Main Navbar Content - Scrollable - FIXED */
        .navbar-main-content {
            display: flex;
            align-items: center;
            flex: 1;
            min-width: 0;
            overflow-x: auto;
            overflow-y: hidden;
            scrollbar-width: thin;
            scrollbar-color: rgba(0, 0, 0, 0.3) transparent;
            padding: 0.5rem 0;
            position: relative;
            height: 60px;
            margin: 0 15px;
        }

        /* Webkit Scrollbar for Navbar - FIXED */
        .navbar-main-content::-webkit-scrollbar {
            height: 6px;
            display: block !important;
            visibility: visible !important;
        }

        .navbar-main-content::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.1);
            border-radius: 3px;
            margin: 0 10px;
        }

        .navbar-main-content::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.3);
            border-radius: 3px;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .navbar-main-content::-webkit-scrollbar-thumb:hover {
            background-color: rgba(0, 0, 0, 0.5);
        }

        .navbar-main-content::-webkit-scrollbar-thumb:active {
            background-color: rgba(0, 0, 0, 0.7);
        }

        /* Navbar Navigation - Horizontal Scroll - FIXED */
        .navbar-nav-scroll {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            -ms-overflow-style: none;
            padding: 0 1rem;
            margin: 0;
            align-items: center;
            height: 100%;
        }

        .navbar-nav-scroll::-webkit-scrollbar {
            display: none;
        }

        .nav-item-scroll {
            flex-shrink: 0;
            margin-right: 0.5rem;
            display: flex;
            align-items: center;
        }

        .nav-link-scroll {
            color: #003366 !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 20px;
            transition: all 0.3s ease;
            white-space: nowrap;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            text-decoration: none;
            display: flex;
            align-items: center;
            height: fit-content;
        }

        .nav-link-scroll:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .nav-link-scroll.active {
            background: rgba(255, 255, 255, 0.4);
            font-weight: 600;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.2);
        }

        /* Navbar Right Section - Fixed */
        .navbar-right-section {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.3);
            padding: 0.5rem 1rem;
            margin-left: auto;
            position: relative;
            overflow: visible;
            height: 100%;
        }

        /* DROPDOWN FIXES */
        .dropdown {
            position: relative;
            display: inline-block;
        }

        /* Quick Actions Dropdown */
        .quick-actions-dropdown {
            position: relative;
            margin-right: 1rem;
        }

        .quick-actions-btn {
            background: rgba(255, 255, 255, 0.3);
            border: none;
            color: #003366;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            white-space: nowrap;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .quick-actions-btn:hover {
            background: rgba(255, 255, 255, 0.5);
            transform: translateY(-1px);
        }

        /* Dropdown Toggle Styles */
        .dropdown-toggle {
            background: none;
            border: none;
            color: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            padding: 0.5rem 1rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .dropdown-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Dropdown Menu Styles */
        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            z-index: 1100;
            display: none;
            min-width: 280px;
            padding: 0.5rem 0;
            margin: 0.125rem 0 0;
            font-size: 0.875rem;
            color: #212529;
            text-align: left;
            list-style: none;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid rgba(0, 0, 0, 0.15);
            border-radius: 0.375rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            max-height: 400px;
            overflow-y: auto;
        }

        .user-dropdown .dropdown-menu {
            right: 0;
            left: auto;
        }

        .notifications-dropdown .dropdown-menu {
            right: 0;
            left: auto;
            min-width: 350px;
        }

        .quick-actions-dropdown .dropdown-menu {
            right: 0;
            left: auto;
        }

        .dropdown-menu.show {
            display: block;
            animation: fadeIn 0.2s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            display: block;
            width: 100%;
            padding: 0.5rem 1rem;
            clear: both;
            font-weight: 400;
            color: #212529;
            text-align: inherit;
            text-decoration: none;
            white-space: nowrap;
            background-color: transparent;
            border: 0;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #16181b;
        }

        .dropdown-divider {
            height: 0;
            margin: 0.5rem 0;
            overflow: hidden;
            border-top: 1px solid #e9ecef;
        }

        /* Notification Styles */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger-color);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-item {
            display: flex;
            padding: 12px 15px;
            border-bottom: 1px solid #f1f1f1;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-item:hover {
            background-color: #f8f9fa;
        }

        .notification-item.unread {
            background-color: #f0f7ff;
        }

        .notification-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            flex-shrink: 0;
            font-size: 1rem;
        }

        .icon-warning {
            background: rgba(255, 193, 7, 0.2);
            color: #b58900;
        }

        .icon-success {
            background: rgba(25, 135, 84, 0.2);
            color: var(--success-color);
        }

        .icon-info {
            background: rgba(13, 202, 240, 0.2);
            color: var(--info-color);
        }

        .notification-content {
            flex: 1;
        }

        .notification-title {
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
        }

        .notification-message {
            color: #666;
            font-size: 0.8rem;
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .notification-time {
            color: #999;
            font-size: 0.75rem;
        }

        .notification-badge-small {
            background: var(--danger-color);
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-left: 6px;
        }

        .delete-btn {
            background: none;
            border: none;
            color: #999;
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
            transition: all 0.2s ease;
            align-self: flex-start;
        }

        .delete-btn:hover {
            background: #f8f9fa;
            color: var(--danger-color);
        }

        .empty-state {
            text-align: center;
            padding: 30px 20px;
            color: #666;
        }

        .empty-state i {
            font-size: 2.5rem;
            margin-bottom: 10px;
            opacity: 0.5;
        }

        .view-all {
            text-align: center;
            padding: 12px;
            border-top: 1px solid #f0f0f0;
        }

        .view-all a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .view-all a:hover {
            text-decoration: underline;
        }

        /* Toast Notifications */
        .notification-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 300px;
            z-index: 10000;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            border-left: 4px solid var(--primary-color);
        }

        .notification-toast.warning {
            border-left-color: var(--warning-color);
        }

        .notification-toast.success {
            border-left-color: var(--success-color);
        }

        .notification-toast.info {
            border-left-color: var(--info-color);
        }

        .notification-toast.show {
            transform: translateX(0);
        }

        .toast-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .toast-content {
            flex: 1;
        }

        .toast-title {
            font-weight: 600;
            margin-bottom: 4px;
        }

        .toast-message {
            color: #666;
            font-size: 0.85rem;
        }

        .toast-close {
            background: none;
            border: none;
            font-size: 1.1rem;
            cursor: pointer;
            color: #999;
            padding: 4px;
            border-radius: 4px;
        }

        .toast-close:hover {
            background: #f8f9fa;
            color: #666;
        }

        /* Notification Controls */
        .notification-controls {
            display: flex;
            gap: 8px;
            padding: 10px 15px;
            border-bottom: 1px solid #e9ecef;
            background: #f8f9fa;
        }

        .notification-controls .btn {
            padding: 4px 8px;
            font-size: 0.75rem;
            border-radius: 4px;
        }

        /* Enhanced Scroll Indicators - FIXED */
        .scroll-indicator {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            cursor: pointer;
            transition: all 0.3s ease;
            opacity: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            color: #003366;
            font-weight: bold;
        }

        .scroll-indicator.left {
            left: 5px;
        }

        .scroll-indicator.right {
            right: 5px;
        }

        .navbar-main-content:hover .scroll-indicator {
            opacity: 1;
        }

        .scroll-indicator:hover {
            background: rgba(255, 255, 255, 1);
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .scroll-indicator:active {
            transform: translateY(-50%) scale(0.95);
        }

        /* Auth Card Styles */
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.3);
            width: 100%;
            max-width: 400px;
            position: relative;
            z-index: 2;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .auth-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.35);
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #ff4d4d 0%, #ff8c8c 100%);
            border-radius: 20px 20px 0 0;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .app-logo {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #ff4d4d 0%, #ff8c8c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        .welcome-text {
            color: #2d3748;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #718096;
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            color: #2d3748;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .input-group {
            position: relative;
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }

        .form-control:focus {
            border-color: #ff4d4d;
            box-shadow: 0 0 0 3px rgba(255, 77, 77, 0.1);
            background: white;
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #718096;
            cursor: pointer;
            z-index: 3;
        }

        .btn-login {
            background: linear-gradient(135deg, #ff4d4d 0%, #ff8c8c 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            color: white;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 77, 77, 0.4);
        }

        .links {
            text-align: center;
            margin-top: 20px;
        }

        .links a {
            color: #ff4d4d;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .links a:hover {
            color: #e60000;
            text-decoration: underline;
        }

        .alert {
            border-radius: 10px;
            border: none;
            margin-bottom: 20px;
        }

        /* Content wrapper for pages with footer */
        .content-wrapper {
            flex: 1;
            padding: 20px;
            min-height: calc(100vh - 140px);
        }

        /* Main content area for authenticated pages */
        .main-content-area {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Enhanced responsive adjustments */
        @media (max-width: 768px) {
            .sidebar {
                width: 280px;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .sidebar-header h3 {
                display: block;
                opacity: 1;
                width: auto;
            }

            .sidebar-menu span {
                display: inline-block;
                opacity: 1;
                width: auto;
            }

            .sidebar-menu i {
                margin-right: 15px;
            }

            .sidebar-menu a {
                justify-content: flex-start;
                padding: 12px 15px;
            }

            .menu-group-title {
                opacity: 1;
                height: auto;
                padding: 15px 15px 8px 15px;
            }

            .main-content {
                margin-left: 0;
            }

            .main-content.mobile-sidebar-open {
                margin-left: 0;
            }

            .auth-card {
                padding: 30px 25px;
                margin: 20px;
            }

            .shape {
                display: none;
            }

            .footer-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .footer-links {
                justify-content: center;
                flex-wrap: wrap;
            }

            /* Mobile navbar adjustments */
            .navbar-main-content {
                margin: 0 10px;
                padding: 0.3rem 0;
                height: 55px;
            }

            .navbar-main-content::-webkit-scrollbar {
                height: 4px;
            }

            .nav-link-scroll {
                padding: 0.4rem 0.8rem !important;
                font-size: 0.9rem;
            }

            .scroll-indicator {
                width: 28px;
                height: 28px;
                font-size: 0.8rem;
            }

            .scroll-indicator.left {
                left: 2px;
            }

            .scroll-indicator.right {
                right: 2px;
            }

            .quick-actions-dropdown {
                display: none;
            }

            .navbar-right-section {
                padding: 0.25rem 0.5rem;
            }

            /* Mobile dropdown fixes */
            .dropdown-menu {
                position: fixed;
                top: auto !important;
                left: 50% !important;
                transform: translateX(-50%);
                width: 90%;
                max-width: 300px;
                z-index: 1100;
            }

            .quick-actions-dropdown .dropdown-menu,
            .notifications-dropdown .dropdown-menu,
            .user-dropdown .dropdown-menu {
                right: auto;
                left: 50% !important;
                transform: translateX(-50%);
            }

            .notification-toast {
                min-width: 280px;
                right: 10px;
                left: 10px;
            }

            .notifications-dropdown .dropdown-menu {
                min-width: 280px;
            }

            .content-wrapper {
                padding: 15px;
                min-height: calc(100vh - 120px);
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .navbar-brand {
                font-size: 1.3rem;
            }

            .nav-link-scroll {
                padding: 0.4rem 0.8rem !important;
            }
        }

        /* Mobile menu backdrop */
        .mobile-menu-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1001;
            display: none;
        }

        .mobile-menu-backdrop.show {
            display: block;
        }

        /* Mobile menu toggle button */
        .mobile-menu-toggle {
            background: none;
            border: none;
            color: #003366;
            font-size: 1.5rem;
            padding: 0.5rem;
            cursor: pointer;
            display: block;
        }

        /* Ensure proper z-index for mobile */
        @media (max-width: 768px) {
            .sidebar {
                z-index: 1001;
            }

            .mobile-menu-backdrop {
                z-index: 1000;
            }

            .navbar {
                z-index: 998;
            }
        }

        /* Smooth scrolling for better user experience */
        .sidebar-menu-container {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar for Firefox */
        @supports (scrollbar-width: thin) {
            .sidebar-menu-container {
                scrollbar-width: thin;
                scrollbar-color: rgba(255, 255, 255, 0.3) rgba(255, 255, 255, 0.1);
            }
        }

        /* Animation for menu items */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .sidebar-menu li {
            animation: slideIn 0.3s ease forwards;
        }

        .sidebar-menu li:nth-child(1) {
            animation-delay: 0.05s;
        }

        .sidebar-menu li:nth-child(2) {
            animation-delay: 0.1s;
        }

        .sidebar-menu li:nth-child(3) {
            animation-delay: 0.15s;
        }

        .sidebar-menu li:nth-child(4) {
            animation-delay: 0.2s;
        }

        .sidebar-menu li:nth-child(5) {
            animation-delay: 0.25s;
        }

        .sidebar-menu li:nth-child(6) {
            animation-delay: 0.3s;
        }

        /* Ensure scrollbar is always visible when content overflows */
        .navbar-main-content:has(.navbar-nav-scroll:not(:empty)) {
            overflow-x: auto;
        }

        /* Force scrollbar visibility */
        .navbar-main-content.always-show-scrollbar {
            overflow-x: scroll !important;
        }

        .navbar-main-content.always-show-scrollbar::-webkit-scrollbar {
            display: block !important;
            visibility: visible !important;
        }

        /* JavaScript helper class for scroll detection */
        .navbar-main-content.scrollable {
            overflow-x: auto;
        }
    </style>
</head>

<body>
    <div id="app">
        <!-- Sidebar - Only show when authenticated -->
        @auth
            <div class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <h3>Navigation Menu</h3>
                    <button class="toggle-btn" id="sidebarToggle">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                </div>

                <div class="sidebar-menu-container">
                    <ul class="sidebar-menu">
                        <!-- Dashboard Group -->
                        <li class="menu-group">
                            <div class="menu-group-title">MAIN</div>
                            <ul>
                                <li>
                                    <a href="{{ route('dashboard') }}" data-tooltip="Dashboard">
                                        <i class="bi bi-house-door"></i>
                                        <span>Dashboard</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- Inventory Group -->
                        <li class="menu-group">
                            <div class="menu-group-title">INVENTORY</div>
                            <ul>
                                <li>
                                    <a href="{{ route('products.index') }}" data-tooltip="Products">
                                        <i class="bi bi-box"></i>
                                        <span>Products</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('brands.index') }}" data-tooltip="Brands">
                                        <i class="bi bi-tags"></i>
                                        <span>Brands</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('categories.index') }}" data-tooltip="Categories">
                                        <i class="bi bi-diagram-3"></i>
                                        <span>Categories</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('batches.index') }}" data-tooltip="Batches">
                                        <i class="bi bi-collection"></i>
                                        <span>Batches</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- Purchasing Group -->
                        <li class="menu-group">
                            <div class="menu-group-title">PURCHASING</div>
                            <ul>
                                <li>
                                    <a href="{{ route('purchase.index') }}" data-tooltip="Purchases">
                                        <i class="bi bi-cart-check"></i>
                                        <span>Purchases</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('suppliers.index') }}" data-tooltip="Suppliers">
                                        <i class="bi bi-truck"></i>
                                        <span>Suppliers</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('bills.index') }}" data-tooltip="Bills">
                                        <i class="bi bi-receipt"></i>
                                        <span>Bills</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- Sales Group -->
                        <li class="menu-group">
                            <div class="menu-group-title">SALES</div>
                            <ul>
                                <li>
                                    <a href="{{ route('sales.pos') }}" data-tooltip="Point of Sale">
                                        <i class="bi bi-cash-coin"></i>
                                        <span>Point of Sale</span>
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('sales.pos') }}" data-tooltip="Bills">
                                        <i class="bi bi-receipt"></i>
                                        <span>Bill POS</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('customers.create') }}" data-tooltip="Customers">
                                        <i class="bi bi-people"></i>
                                        <span>Customers</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- Reports Group -->
                        <li class="menu-group">
                            <div class="menu-group-title">REPORTS</div>
                            <ul>
                                <li>
                                    <a href="{{ route('reports.index') }}" data-tooltip="Reports">
                                        <i class="bi bi-bar-chart"></i>
                                        <span>Reports</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- System Group -->
                        <li class="menu-group">
                            <div class="menu-group-title">SYSTEM</div>
                            <ul>
                                <li>
                                    <a href="#" data-tooltip="Settings">
                                        <i class="bi bi-gear"></i>
                                        <span>Settings</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        @endauth

        <!-- Mobile Menu Backdrop -->
        <div class="mobile-menu-backdrop" id="mobileMenuBackdrop"></div>

        <!-- Main Content -->
        <div class="main-content" id="mainContent">
            <!-- Hide navbar for login page and show only when authenticated -->
            @if (!request()->is('login') && !request()->is('register') && auth()->check())
                <nav class="navbar navbar-expand-md navbar-light shadow-sm">
                    <div class="container-fluid">
                        <div class="navbar-container">
                            <!-- Mobile Menu Toggle -->
                            <button class="mobile-menu-toggle me-2 d-md-none" type="button" id="mobileMenuToggle">
                                <i class="bi bi-list"></i>
                            </button>

                            <!-- Brand -->
                            <a class="navbar-brand" href="{{ url('/') }}">
                                <h4>Govinix</h4>
                            </a>

                            <!-- Desktop sidebar toggle -->
                            <button class="btn btn-outline-secondary btn-sm me-2 d-none d-md-block"
                                id="desktopSidebarToggle">
                                <i class="bi bi-list"></i>
                            </button>

                            <!-- Main Scrollable Content -->
                            <div class="navbar-main-content always-show-scrollbar">
                                <!-- Scroll Indicators -->
                                <button class="scroll-indicator left" id="scrollLeft">
                                    <i class="bi bi-chevron-left"></i>
                                </button>

                                <button class="scroll-indicator right" id="scrollRight">
                                    <i class="bi bi-chevron-right"></i>
                                </button>

                                <!-- Navigation Items -->
                                <ul class="navbar-nav-scroll">
                                    <li class="nav-item-scroll">
                                        <a class="nav-link-scroll" href="{{ route('dashboard') }}">
                                            <i class="bi bi-house-door me-1"></i>Dashboard
                                        </a>
                                    </li>
                                    <li class="nav-item-scroll">
                                        <a class="nav-link-scroll" href="{{ route('products.index') }}">
                                            <i class="bi bi-box me-1"></i>Products
                                        </a>
                                    </li>
                                    <li class="nav-item-scroll">
                                        <a class="nav-link-scroll" href="{{ route('brands.index') }}">
                                            <i class="bi bi-tags me-1"></i>Brands
                                        </a>
                                    </li>
                                    <li class="nav-item-scroll">
                                        <a class="nav-link-scroll" href="{{ route('categories.index') }}">
                                            <i class="bi bi-diagram-3 me-1"></i>Categories
                                        </a>
                                    </li>
                                    <li class="nav-item-scroll">
                                        <a class="nav-link-scroll" href="{{ route('batches.index') }}">
                                            <i class="bi bi-collection me-1"></i>Batches
                                        </a>
                                    </li>
                                    <li class="nav-item-scroll">
                                        <a class="nav-link-scroll" href="{{ route('purchase.index') }}">
                                            <i class="bi bi-cart-check me-1"></i>Purchases
                                        </a>
                                    </li>
                                    <li class="nav-item-scroll">
                                        <a class="nav-link-scroll" href="{{ route('suppliers.index') }}">
                                            <i class="bi bi-truck me-1"></i>Suppliers
                                        </a>
                                    </li>
                                    <li class="nav-item-scroll">
                                        <a class="nav-link-scroll" href="{{ route('bills.index') }}">
                                            <i class="bi bi-receipt me-1"></i>Bills
                                        </a>
                                    </li>
                                    <li class="nav-item-scroll">
                                        <a class="nav-link-scroll" href="{{ route('sales.pos') }}">
                                            <i class="bi bi-cash-coin me-1"></i>POS
                                        </a>
                                    </li>
                                    <li class="nav-item-scroll">
                                        <a class="nav-link-scroll" href="{{ route('customers.create') }}">
                                            <i class="bi bi-people me-1"></i>Customers
                                        </a>
                                    </li>
                                    <li class="nav-item-scroll">
                                        <a class="nav-link-scroll" href="{{ route('reports.index') }}">
                                            <i class="bi bi-bar-chart me-1"></i>Reports
                                        </a>
                                    </li>
                                    <li class="nav-item-scroll">
                                        <a class="nav-link-scroll" href="#">
                                            <i class="bi bi-gear me-1"></i>Settings
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <!-- Right Section -->
                            <div class="navbar-right-section">
                                <!-- Quick Actions -->
                                <div class="dropdown quick-actions-dropdown">
                                    <button class="quick-actions-btn dropdown-toggle" id="quickActionsBtn">
                                        <i class="bi bi-lightning-fill me-1"></i> Quick Actions
                                    </button>
                                    <div class="dropdown-menu" id="quickActionsDropdown">
                                        <a class="dropdown-item" href="{{ route('sales.pos') }}">
                                            <i class="bi bi-cash-coin me-2"></i>New Sale
                                        </a>
                                        <a class="dropdown-item" href="{{ route('products.create') }}">
                                            <i class="bi bi-plus-circle me-2"></i>Add Product
                                        </a>
                                        <a class="dropdown-item" href="{{ route('customers.create') }}">
                                            <i class="bi bi-person-plus me-2"></i>Add Customer
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="{{ route('reports.index') }}">
                                            <i class="bi bi-bar-chart me-2"></i>View Reports
                                        </a>
                                    </div>
                                </div>

                                <!-- Notifications -->
                                <div class="dropdown nav-item notifications-dropdown">
                                    <button class="nav-link position-relative dropdown-toggle" id="notificationsBtn">
                                        <i class="bi bi-bell fs-5"></i>
                                        <span class="notification-badge" id="notificationBadge">0</span>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end" id="notificationsDropdown">
                                        <div class="notification-controls">
                                            <button class="btn btn-sm btn-outline-primary" id="markAllReadBtn">
                                                <i class="bi bi-check-all"></i> Mark All Read
                                            </button>
                                            <button class="btn btn-sm btn-outline-success"
                                                id="addTestNotificationBtn">
                                                <i class="bi bi-plus-circle"></i> Add Test
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" id="clearAllBtn">
                                                <i class="bi bi-trash"></i> Clear All
                                            </button>
                                        </div>
                                        <div id="notificationsList">
                                            <!-- Notifications will be dynamically inserted here -->
                                        </div>
                                        <div class="view-all">
                                            <a href="#" id="viewAllNotifications">
                                                <i class="bi bi-list-ul me-1"></i>View All Notifications
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- User Menu -->
                                <div class="dropdown nav-item user-dropdown">
                                    <button class="nav-link dropdown-toggle" id="userMenuBtn">
                                        <i class="bi bi-person-circle me-1"></i>
                                        {{ Auth::user()->name }}
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end" id="userMenuDropdown">
                                        <a class="dropdown-item" href="#">
                                            <i class="bi bi-person me-2"></i>Profile
                                        </a>
                                        <a class="dropdown-item" href="#">
                                            <i class="bi bi-shield-lock me-2"></i>Security
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                            <i class="bi bi-box-arrow-right me-2"></i>{{ __('Logout') }}
                                        </a>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            class="d-none">
                                            @csrf
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            @endif

            <main class="py-4">
                @if (request()->is('login') || request()->is('register'))
                    <!-- Login Page - No Footer -->
                    <div class="full-page-login">
                        <!-- Animated Background Shapes -->
                        <div class="floating-shapes">
                            <div class="shape"></div>
                            <div class="shape"></div>
                            <div class="shape"></div>
                            <div class="shape"></div>
                            <div class="shape"></div>
                        </div>

                        <div class="auth-card">
                            <div class="logo-section">
                                {{-- <div class="app-logo">{{ config('app.name', 'Laravel') }}</div> --}}
                                <h1 class="welcome-text">Welcome Back</h1>
                                <p class="subtitle">Sign in to your account</p>
                            </div>

                            <!-- Display Success/Status Messages -->
                            @if (session('status'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('status') }}
                                </div>
                            @endif

                            <!-- Display Validation Errors -->
                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="form-group">
                                    <label for="email" class="form-label">Email Address</label>
                                    <div class="input-group">
                                        <input type="email"
                                            class="form-control @error('email') is-invalid @enderror" id="email"
                                            name="email" value="{{ old('email') }}" required autocomplete="email"
                                            autofocus placeholder="Enter your email">
                                        <i class="bi bi-envelope input-icon"></i>
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-group">
                                        <input type="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            id="password" name="password" required autocomplete="current-password"
                                            placeholder="Enter your password">
                                        <i class="bi bi-eye input-icon" id="passwordToggle"></i>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">Remember me</label>
                                </div>

                                <button type="submit" class="btn btn-login">Sign In</button>

                                <div class="links">
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}">Forgot your password?</a>
                                    @endif

                                    @if (Route::has('register'))
                                        <div class="mt-2">
                                            Don't have an account? <a href="{{ route('register') }}">Sign up</a>
                                        </div>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Other Pages with Footer - Properly structured -->
                    <div class="main-content-area">
                        <div class="content-wrapper">
                            @yield('content')
                        </div>

                        <!-- Footer - Only show on navbar pages (authenticated pages) -->
                        @auth
                            <footer class="app-footer">
                                <div class="footer-content">
                                    <div class="company-name">Govinix Software Solutions</div>
                                    <div class="copyright">&copy; {{ date('Y') }} All rights reserved.</div>
                                    <div class="footer-links">
                                        <a href="#">Privacy Policy</a>
                                        <a href="#">Terms of Service</a>
                                        <a href="#">Contact</a>
                                    </div>
                                </div>
                            </footer>
                        @endauth
                    </div>
                @endif
            </main>
        </div>
    </div>

    <script>
        // Enhanced Notification System with Proper Dynamic Data
        class NotificationSystem {
            constructor() {
                this.notifications = this.loadFromStorage();
                this.init();
            }

            init() {
                console.log('Initializing Notification System with', this.notifications.length, 'notifications');
                this.renderNotifications();
                this.setupEventListeners();
                this.updateBadge();

                // Start real-time simulation
                this.startRealTimeSimulation();

                // Add some initial notifications if empty
                if (this.notifications.length === 0) {
                    this.addInitialNotifications();
                }
            }

            // Load notifications from localStorage
            loadFromStorage() {
                try {
                    const stored = localStorage.getItem('app_notifications');
                    return stored ? JSON.parse(stored) : [];
                } catch (e) {
                    console.error('Error loading notifications from storage:', e);
                    return [];
                }
            }

            // Save notifications to localStorage
            saveToStorage() {
                try {
                    localStorage.setItem('app_notifications', JSON.stringify(this.notifications));
                } catch (e) {
                    console.error('Error saving notifications to storage:', e);
                }
            }

            // Add initial notifications
            addInitialNotifications() {
                const initialNotifications = [{
                        id: Date.now() + 1,
                        title: "Low stock alert",
                        message: "Product 'iPhone 14' is running low. Current stock: 3 units",
                        type: "warning",
                        timestamp: new Date(Date.now() - 10 * 60000),
                        read: false
                    },
                    {
                        id: Date.now() + 2,
                        title: "New customer registered",
                        message: "Sarah Johnson just created an account",
                        type: "success",
                        timestamp: new Date(Date.now() - 25 * 60000),
                        read: false
                    },
                    {
                        id: Date.now() + 3,
                        title: "Daily sales report ready",
                        message: "Your daily sales report is ready to view",
                        type: "info",
                        timestamp: new Date(Date.now() - 45 * 60000),
                        read: true
                    }
                ];

                this.notifications = initialNotifications;
                this.saveToStorage();
                this.renderNotifications();
                this.updateBadge();
            }

            // Add a new notification
            addNotification(title, message, type = 'info') {
                const notification = {
                    id: Date.now() + Math.random(),
                    title,
                    message,
                    type,
                    timestamp: new Date(),
                    read: false
                };

                console.log('Adding new notification:', notification);

                this.notifications.unshift(notification);
                this.saveToStorage();
                this.renderNotifications();
                this.updateBadge();
                this.showNotificationToast(title, message, type);

                return notification;
            }

            // Generate dynamic notification data
            generateDynamicNotification(type) {
                const data = {
                    warning: {
                        products: ['iPhone 14', 'MacBook Pro', 'AirPods', 'iPad', 'Apple Watch', 'Samsung Galaxy',
                            'Sony Headphones'
                        ],
                        titles: ['Low stock alert', 'Inventory warning', 'Restock needed'],
                        messages: [
                            'is running low. Current stock: {stock} units',
                            'needs immediate restocking. Only {stock} items left',
                            'inventory is critically low. {stock} units remaining'
                        ]
                    },
                    success: {
                        names: ['Alex Johnson', 'Maria Garcia', 'James Wilson', 'Sarah Chen', 'David Kim',
                            'Emma Thompson', 'Michael Brown'
                        ],
                        titles: ['New customer registered', 'Welcome new customer', 'Account created'],
                        messages: [
                            'just created an account',
                            'has joined your store',
                            'registered as a new customer'
                        ]
                    },
                    info: {
                        amounts: ['$2,843.19', '$1,726.54', '$3,458.27', '$2,195.63', '$4,372.81', '$1,983.45',
                            '$3,127.89'
                        ],
                        titles: ['Daily sales report ready', 'Sales report generated', 'Revenue report available'],
                        messages: [
                            'Daily sales report is ready. Revenue: {amount}',
                            'Sales report has been generated. Total: {amount}',
                            'Revenue report available. Amount: {amount}'
                        ]
                    }
                };

                const category = data[type];
                if (!category) return null;

                const title = category.titles[Math.floor(Math.random() * category.titles.length)];
                let message = category.messages[Math.floor(Math.random() * category.messages.length)];

                if (type === 'warning') {
                    const product = category.products[Math.floor(Math.random() * category.products.length)];
                    const stock = Math.floor(Math.random() * 5) + 1;
                    message = `Product "${product}" ${message.replace('{stock}', stock)}`;
                } else if (type === 'success') {
                    const name = category.names[Math.floor(Math.random() * category.names.length)];
                    message = `${name} ${message}`;
                } else if (type === 'info') {
                    const amount = category.amounts[Math.floor(Math.random() * category.amounts.length)];
                    message = message.replace('{amount}', amount);
                }

                return {
                    title,
                    message,
                    type
                };
            }

            // Mark notification as read
            markAsRead(id) {
                const notification = this.notifications.find(n => n.id === id);
                if (notification && !notification.read) {
                    notification.read = true;
                    this.saveToStorage();
                    this.renderNotifications();
                    this.updateBadge();
                    console.log('Marked notification as read:', id);
                }
            }

            // Mark all notifications as read
            markAllAsRead() {
                let updated = false;
                this.notifications.forEach(notification => {
                    if (!notification.read) {
                        notification.read = true;
                        updated = true;
                    }
                });

                if (updated) {
                    this.saveToStorage();
                    this.renderNotifications();
                    this.updateBadge();
                    this.showToast('All notifications marked as read', 'success');
                    console.log('All notifications marked as read');
                }
            }

            // Clear all notifications
            clearAll() {
                if (this.notifications.length > 0 && confirm('Are you sure you want to clear all notifications?')) {
                    this.notifications = [];
                    this.saveToStorage();
                    this.renderNotifications();
                    this.updateBadge();
                    this.showToast('All notifications cleared', 'info');
                    console.log('All notifications cleared');
                }
            }

            // Delete a specific notification
            deleteNotification(id) {
                this.notifications = this.notifications.filter(n => n.id !== id);
                this.saveToStorage();
                this.renderNotifications();
                this.updateBadge();
                console.log('Deleted notification:', id);
            }

            // Render all notifications
            renderNotifications() {
                const container = document.getElementById('notificationsList');
                if (!container) {
                    console.error('Notifications container not found');
                    return;
                }

                if (this.notifications.length === 0) {
                    container.innerHTML = `
                        <div class="empty-state">
                            <i class="bi bi-bell-slash"></i>
                            <p>No notifications yet</p>
                            <p class="notification-message">Notifications will appear here</p>
                        </div>
                    `;
                    return;
                }

                const notificationsHTML = this.notifications.map(notification => `
                    <div class="notification-item ${notification.read ? '' : 'unread'}"
                         data-id="${notification.id}">
                        <div class="notification-icon icon-${notification.type}">
                            <i class="bi ${this.getIconForType(notification.type)}"></i>
                        </div>
                        <div class="notification-content">
                            <div class="notification-title">
                                ${notification.title}
                                ${!notification.read ? '<span class="notification-badge-small"></span>' : ''}
                            </div>
                            <div class="notification-message">${notification.message}</div>
                            <div class="notification-time">${this.formatTime(notification.timestamp)}</div>
                        </div>
                        <button class="delete-btn" data-id="${notification.id}" title="Delete notification">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                `).join('');

                container.innerHTML = notificationsHTML;

                // Add event listeners to notification items
                container.querySelectorAll('.notification-item').forEach(item => {
                    item.addEventListener('click', (e) => {
                        if (!e.target.classList.contains('delete-btn') && !e.target.closest(
                                '.delete-btn')) {
                            const id = parseFloat(item.getAttribute('data-id'));
                            this.markAsRead(id);
                            this.showNotificationDetail(id);
                        }
                    });
                });

                // Add event listeners to delete buttons
                container.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const id = parseFloat(btn.getAttribute('data-id'));
                        this.deleteNotification(id);
                    });
                });

                console.log('Rendered', this.notifications.length, 'notifications');
            }

            // Update notification badge
            updateBadge() {
                const unreadCount = this.notifications.filter(n => !n.read).length;
                const badge = document.getElementById('notificationBadge');

                if (badge) {
                    if (unreadCount > 0) {
                        badge.textContent = unreadCount > 99 ? '99+' : unreadCount;
                        badge.style.display = 'flex';
                    } else {
                        badge.style.display = 'none';
                    }
                    console.log('Updated badge count:', unreadCount);
                }
            }

            // Get appropriate icon for notification type
            getIconForType(type) {
                const icons = {
                    warning: 'bi-exclamation-triangle',
                    success: 'bi-person-plus',
                    info: 'bi-graph-up',
                    danger: 'bi-exclamation-circle'
                };
                return icons[type] || 'bi-info-circle';
            }

            // Format timestamp
            formatTime(timestamp) {
                const now = new Date();
                const time = new Date(timestamp);
                const diffMs = now - time;
                const diffMins = Math.floor(diffMs / 60000);
                const diffHours = Math.floor(diffMs / 3600000);
                const diffDays = Math.floor(diffMs / 86400000);

                if (diffMins < 1) return 'Just now';
                if (diffMins < 60) return `${diffMins} min ago`;
                if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
                if (diffDays < 7) return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;
                return time.toLocaleDateString();
            }

            // Show notification toast
            showNotificationToast(title, message, type) {
                const toast = document.createElement('div');
                toast.className = `notification-toast ${type}`;
                toast.innerHTML = `
                    <div class="toast-icon">
                        <i class="bi ${this.getIconForType(type)}"></i>
                    </div>
                    <div class="toast-content">
                        <div class="toast-title">${title}</div>
                        <div class="toast-message">${message}</div>
                    </div>
                    <button class="toast-close">
                        <i class="bi bi-x"></i>
                    </button>
                `;

                document.body.appendChild(toast);

                // Show toast
                setTimeout(() => toast.classList.add('show'), 100);

                // Auto remove toast
                setTimeout(() => {
                    toast.classList.remove('show');
                    setTimeout(() => {
                        if (document.body.contains(toast)) {
                            document.body.removeChild(toast);
                        }
                    }, 300);
                }, 5000);

                // Close button
                toast.querySelector('.toast-close').addEventListener('click', () => {
                    toast.classList.remove('show');
                    setTimeout(() => {
                        if (document.body.contains(toast)) {
                            document.body.removeChild(toast);
                        }
                    }, 300);
                });

                console.log('Showing toast notification:', title);
            }

            // Show simple toast
            showToast(message, type = 'info') {
                this.showNotificationToast('System', message, type);
            }

            // Show notification detail
            showNotificationDetail(id) {
                const notification = this.notifications.find(n => n.id === id);
                if (notification) {
                    console.log('Notification detail:', notification);
                    // In a real app, this would show a detailed view or navigate to relevant page
                }
            }

            // Start real-time simulation
            startRealTimeSimulation() {
                // Simulate notifications every 30-60 seconds
                setInterval(() => {
                    this.simulateRealTimeNotification();
                }, 30000 + Math.random() * 30000);

                console.log('Real-time notification simulation started');
            }

            // Simulate real-time notification
            simulateRealTimeNotification() {
                const types = ['warning', 'success', 'info'];
                const randomType = types[Math.floor(Math.random() * types.length)];
                const notificationData = this.generateDynamicNotification(randomType);

                if (notificationData && Math.random() < 0.7) { // 70% chance to add notification
                    this.addNotification(notificationData.title, notificationData.message, notificationData.type);
                }
            }

            // Add test notification
            addTestNotification() {
                const types = ['warning', 'success', 'info'];
                const randomType = types[Math.floor(Math.random() * types.length)];
                const notificationData = this.generateDynamicNotification(randomType);

                if (notificationData) {
                    this.addNotification(notificationData.title, notificationData.message, notificationData.type);
                }
            }

            // Setup event listeners
            setupEventListeners() {
                // Mark all as read button
                const markAllReadBtn = document.getElementById('markAllReadBtn');
                if (markAllReadBtn) {
                    markAllReadBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        this.markAllAsRead();
                    });
                }

                // Add test notification button
                const addTestNotificationBtn = document.getElementById('addTestNotificationBtn');
                if (addTestNotificationBtn) {
                    addTestNotificationBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        this.addTestNotification();
                    });
                }

                // Clear all button
                const clearAllBtn = document.getElementById('clearAllBtn');
                if (clearAllBtn) {
                    clearAllBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        this.clearAll();
                    });
                }

                // View all notifications
                const viewAllBtn = document.getElementById('viewAllNotifications');
                if (viewAllBtn) {
                    viewAllBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        alert('Opening notifications page with all notifications...');
                        console.log('Viewing all notifications');
                    });
                }

                // Keyboard shortcuts for testing
                document.addEventListener('keydown', (e) => {
                    if (e.ctrlKey && e.key === '1') {
                        e.preventDefault();
                        const notificationData = this.generateDynamicNotification('warning');
                        if (notificationData) {
                            this.addNotification(notificationData.title, notificationData.message, 'warning');
                        }
                    } else if (e.ctrlKey && e.key === '2') {
                        e.preventDefault();
                        const notificationData = this.generateDynamicNotification('success');
                        if (notificationData) {
                            this.addNotification(notificationData.title, notificationData.message, 'success');
                        }
                    } else if (e.ctrlKey && e.key === '3') {
                        e.preventDefault();
                        const notificationData = this.generateDynamicNotification('info');
                        if (notificationData) {
                            this.addNotification(notificationData.title, notificationData.message, 'info');
                        }
                    }
                });

                console.log('Event listeners setup completed');
            }
        }

        // Enhanced Navbar Scroll Functionality
        function initializeNavbarScroll() {
            const navbarScroll = document.querySelector('.navbar-nav-scroll');
            const navbarMainContent = document.querySelector('.navbar-main-content');
            const scrollLeft = document.getElementById('scrollLeft');
            const scrollRight = document.getElementById('scrollRight');

            if (!navbarScroll || !navbarMainContent) {
                console.log('Navbar scroll elements not found');
                return;
            }

            const scrollAmount = 200;

            // Scroll left functionality
            if (scrollLeft) {
                scrollLeft.addEventListener('click', function() {
                    navbarMainContent.scrollBy({
                        left: -scrollAmount,
                        behavior: 'smooth'
                    });
                });
            }

            // Scroll right functionality
            if (scrollRight) {
                scrollRight.addEventListener('click', function() {
                    navbarMainContent.scrollBy({
                        left: scrollAmount,
                        behavior: 'smooth'
                    });
                });
            }

            // Update scroll buttons visibility
            function updateScrollButtons() {
                if (!scrollLeft || !scrollRight) return;

                const scrollLeftPos = navbarMainContent.scrollLeft;
                const scrollWidth = navbarMainContent.scrollWidth;
                const clientWidth = navbarMainContent.clientWidth;

                // Show/hide scroll buttons based on scroll position
                scrollLeft.style.opacity = scrollLeftPos > 10 ? '1' : '0';
                scrollRight.style.opacity = scrollLeftPos < (scrollWidth - clientWidth - 10) ? '1' : '0';

                // Enable/disable pointer events
                scrollLeft.style.pointerEvents = scrollLeftPos > 10 ? 'auto' : 'none';
                scrollRight.style.pointerEvents = scrollLeftPos < (scrollWidth - clientWidth - 10) ? 'auto' : 'none';
            }

            // Force scrollbar to be visible when content overflows
            function checkScrollbarNeeded() {
                const needsScrollbar = navbarScroll.scrollWidth > navbarMainContent.clientWidth;

                if (needsScrollbar) {
                    navbarMainContent.classList.add('scrollable', 'always-show-scrollbar');
                    // Force scrollbar visibility
                    navbarMainContent.style.overflowX = 'auto';
                } else {
                    navbarMainContent.classList.remove('scrollable', 'always-show-scrollbar');
                }

                updateScrollButtons();
            }

            // Event listeners
            navbarMainContent.addEventListener('scroll', updateScrollButtons);
            window.addEventListener('resize', checkScrollbarNeeded);

            // Initial checks
            checkScrollbarNeeded();
            updateScrollButtons();

            // Periodic check for dynamic content
            setInterval(checkScrollbarNeeded, 1000);

            console.log('Navbar scroll functionality initialized');
        }

        // Initialize the application
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded - initializing application');

            // Initialize Notification System if user is authenticated
            @auth
            if (!window.location.pathname.includes('/login') && !window.location.pathname.includes('/register')) {
                window.notificationSystem = new NotificationSystem();
                console.log('Notification system initialized for authenticated user');
            }
        @endauth

        // Initialize navbar scroll functionality
        initializeNavbarScroll();

        // Dropdown functionality
        function initializeDropdowns() {
            // Quick Actions Dropdown
            const quickActionsBtn = document.getElementById('quickActionsBtn');
            const quickActionsDropdown = document.getElementById('quickActionsDropdown');

            // Notifications Dropdown
            const notificationsBtn = document.getElementById('notificationsBtn');
            const notificationsDropdown = document.getElementById('notificationsDropdown');

            // User Menu Dropdown
            const userMenuBtn = document.getElementById('userMenuBtn');
            const userMenuDropdown = document.getElementById('userMenuDropdown');

            // Quick Actions Dropdown
            if (quickActionsBtn && quickActionsDropdown) {
                quickActionsBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    closeAllDropdownsExcept(quickActionsDropdown);
                    quickActionsDropdown.classList.toggle('show');
                });
            }

            // Notifications Dropdown
            if (notificationsBtn && notificationsDropdown) {
                notificationsBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    closeAllDropdownsExcept(notificationsDropdown);
                    notificationsDropdown.classList.toggle('show');
                });
            }

            // User Menu Dropdown
            if (userMenuBtn && userMenuDropdown) {
                userMenuBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    closeAllDropdownsExcept(userMenuDropdown);
                    userMenuDropdown.classList.toggle('show');
                });
            }

            // Close all dropdowns except the specified one
            function closeAllDropdownsExcept(exceptDropdown) {
                const allDropdowns = document.querySelectorAll('.dropdown-menu');
                allDropdowns.forEach(dropdown => {
                    if (dropdown !== exceptDropdown && dropdown.classList.contains('show')) {
                        dropdown.classList.remove('show');
                    }
                });
            }

            // Close dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown') && !e.target.closest('.dropdown-menu')) {
                    closeAllDropdowns();
                }
            });

            // Close all dropdowns
            function closeAllDropdowns() {
                document.querySelectorAll('.dropdown-menu.show').forEach(dropdown => {
                    dropdown.classList.remove('show');
                });
            }

            // Close dropdowns when pressing Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeAllDropdowns();
                }
            });
        }

        // Initialize dropdowns
        initializeDropdowns();

        // Sidebar and other functionality
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const desktopSidebarToggle = document.getElementById('desktopSidebarToggle');
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const mobileMenuBackdrop = document.getElementById('mobileMenuBackdrop');
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('password');

        // Sidebar toggle functionality
        function toggleSidebar() {
            if (window.innerWidth > 768) {
                // Desktop behavior
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');

                // Change toggle button icon
                const icon = sidebarToggle.querySelector('i');
                if (sidebar.classList.contains('collapsed')) {
                    icon.classList.remove('bi-chevron-left');
                    icon.classList.add('bi-chevron-right');
                } else {
                    icon.classList.remove('bi-chevron-right');
                    icon.classList.add('bi-chevron-left');
                }
            } else {
                // Mobile behavior
                const isOpening = !sidebar.classList.contains('mobile-open');
                sidebar.classList.toggle('mobile-open');
                mainContent.classList.toggle('mobile-sidebar-open');
                mobileMenuBackdrop.classList.toggle('show');

                // Close all dropdowns when sidebar opens/closes
                document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                    menu.classList.remove('show');
                });

                // Prevent body scroll when mobile sidebar is open
                if (isOpening) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                }
            }
        }

        // Desktop sidebar toggle
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleSidebar();
            });
        }

        // Desktop sidebar toggle from navbar
        if (desktopSidebarToggle) {
            desktopSidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleSidebar();
            });
        }

        // Mobile menu toggle
        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleSidebar();
            });
        }

        // Close mobile sidebar when clicking on backdrop
        if (mobileMenuBackdrop) {
            mobileMenuBackdrop.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                if (window.innerWidth <= 768 && sidebar.classList.contains('mobile-open')) {
                    toggleSidebar();
                }
            });
        }

        // Password toggle functionality
        if (passwordToggle && passwordInput) {
            passwordToggle.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                // Toggle eye icon
                this.classList.toggle('bi-eye');
                this.classList.toggle('bi-eye-slash');
            });
        }

        console.log('Application initialized successfully');
        });

        // Re-initialize when window loads
        window.addEventListener('load', function() {
            initializeNavbarScroll();
        });
    </script>

    @yield('scripts')
</body>

</html>

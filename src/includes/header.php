<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Tracking System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Optional: custom Tailwind configuration */
        @layer utilities {
            .main-link { @apply text-emerald-600 hover:text-emerald-800 transition; }
            .main-link-active { @apply bg-emerald-100 text-emerald-700 font-semibold; }
        }
    </style>
</head>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$uri = $_SERVER['REQUEST_URI'] ?? '';
function activeClass($path) {
    global $uri;
    return strpos($uri, $path) !== false ? 'main-link-active' : 'text-emerald-600 hover:text-emerald-800';
}
$isLoggedIn = !empty($_SESSION['user_id']);
?>
<body class="bg-slate-100 text-slate-800 min-h-screen">
<header class="bg-white shadow-sm sticky top-0 z-50">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
        <a href="/index.php" class="text-xl font-bold tracking-tight text-emerald-700">Attendance System</a>
        <button id="mobile-menu-button" type="button" class="md:hidden rounded-md border border-slate-200 p-2 text-slate-700 hover:bg-slate-100" aria-expanded="false" aria-label="Open menu">
            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
        </button>
        <ul class="hidden gap-3 text-sm font-medium md:flex">
            <li><a href="/public/admin/index.php" class="main-link rounded-md px-3 py-2 <?= activeClass('/public/admin/index.php') ?>">Dashboard</a></li>
            <li><a href="/public/admin/attendance.php" class="main-link rounded-md px-3 py-2 <?= activeClass('/public/admin/attendance.php') ?>">Attendance</a></li>
            <li><a href="/public/admin/history.php" class="main-link rounded-md px-3 py-2 <?= activeClass('/public/admin/history.php') ?>">History</a></li>
            <?php if ($isLoggedIn): ?>
                <li><a href="/public/admin/logout.php" class="main-link rounded-md px-3 py-2 bg-red-50 text-red-600 hover:bg-red-100">Logout</a></li>
            <?php else: ?>
                <li><a href="/public/admin/login.php" class="main-link rounded-md px-3 py-2">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white md:hidden">
        <div class="mx-auto flex max-w-6xl flex-col px-4 py-3 sm:px-6">
            <a href="/public/admin/index.php" class="main-link block px-2 py-2 <?= activeClass('/public/admin/index.php') ?>">Dashboard</a>
            <a href="/public/admin/attendance.php" class="main-link block px-2 py-2 <?= activeClass('/public/admin/attendance.php') ?>">Attendance</a>
            <a href="/public/admin/history.php" class="main-link block px-2 py-2 <?= activeClass('/public/admin/history.php') ?>">History</a>
            <?php if ($isLoggedIn): ?>
                <a href="/public/admin/logout.php" class="main-link block rounded-md px-2 py-2 bg-red-50 text-red-600 hover:bg-red-100">Logout</a>
            <?php else: ?>
                <a href="/public/admin/login.php" class="main-link block px-2 py-2">Login</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const button = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        button.addEventListener('click', function () {
            const isOpen = mobileMenu.classList.toggle('hidden') === false;
            button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });
</script>

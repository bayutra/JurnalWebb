<!-- header.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trading Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Utility-like component classes without @apply so it works via CDN */
        .sidebar-link { display:flex; align-items:center; padding:0.5rem 1rem; border-radius:0.5rem; color:#d1d5db; transition:background-color .2s,color .2s; }
        .sidebar-link:hover { color:#ffffff; background:rgba(255,255,255,0.08); }
        .card { background:#1f2937; border:1px solid #374151; border-radius:0.75rem; padding:1.25rem; }
        .btn-primary { background:#2563eb; color:#fff; font-weight:500; padding:0.5rem 1rem; border-radius:0.5rem; display:inline-flex; align-items:center; }
        .btn-primary:hover { background:#3b82f6; }
        .btn-secondary { background:#374151; color:#fff; font-weight:500; padding:0.5rem 0.75rem; border-radius:0.5rem; display:inline-flex; align-items:center; }
        .btn-secondary:hover { background:#4b5563; }
        .input { width:100%; background:#1f2937; border:1px solid #374151; border-radius:0.375rem; padding:0.5rem 0.75rem; color:#e5e7eb; }
        .input::placeholder { color:#9ca3af; }
        .input:focus { outline:none; box-shadow:0 0 0 2px #2563eb66; border-color:#2563eb; }
        .label { display:block; font-size:0.875rem; color:#d1d5db; margin-bottom:0.25rem; }
        .badge { display:inline-block; font-size:0.75rem; padding:0.125rem 0.5rem; border-radius:9999px; }

        /* Responsive tweaks */
        @media (max-width: 768px) {
            .card { padding:1rem; }
            .btn-primary { padding:0.5rem 0.75rem; }
        }
    </style>
</head>
<body class="bg-gray-900 text-gray-100">
<div class="min-h-screen flex">
    <aside class="w-64 bg-gray-900 border-r border-gray-800 hidden md:block">
        <div class="px-4 py-5 border-b border-gray-800">
            <div class="text-xl font-semibold">Trading Journal</div>
            <div class="text-xs text-gray-400">Pro Trader</div>
        </div>
        <nav class="p-3 space-y-1">
            <a href="/jurnalWeb/views/dashboard.php" class="sidebar-link">Dashboard</a>
            <a href="/jurnalWeb/views/trade-form.php" class="sidebar-link">Input Trade</a>
            <a href="/jurnalWeb/views/report.php" class="sidebar-link">Reporting</a>
            <a href="/jurnalWeb/views/analytics.php" class="sidebar-link">Analytics</a>
            <a href="/jurnalWeb/views/export-form.php" class="sidebar-link">Export CSV</a>
            <a href="/jurnalWeb/views/export-excel.php" class="sidebar-link">Export Excel</a>
        </nav>
    </aside>
    <main class="flex-1 p-4 md:p-6">
        <!-- Mobile top nav when sidebar is hidden -->
        <div class="md:hidden mb-4 -mx-2 px-2">
            <div class="flex gap-2 overflow-x-auto no-scrollbar">
                <a href="/jurnalWeb/views/dashboard.php" class="sidebar-link whitespace-nowrap">Dashboard</a>
                <a href="/jurnalWeb/views/trade-form.php" class="sidebar-link whitespace-nowrap">Input Trade</a>
                <a href="/jurnalWeb/views/report.php" class="sidebar-link whitespace-nowrap">Reporting</a>
                <a href="/jurnalWeb/views/analytics.php" class="sidebar-link whitespace-nowrap">Analytics</a>
                <a href="/jurnalWeb/views/export-form.php" class="sidebar-link whitespace-nowrap">Export CSV</a>
                <a href="/jurnalWeb/views/export-excel.php" class="sidebar-link whitespace-nowrap">Export Excel</a>
            </div>
        </div>


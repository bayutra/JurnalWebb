<?php include('../includes/header.php'); ?>

<div class="container mx-auto p-6 max-w-3xl">
    <h2 class="text-3xl font-bold mb-2">Export Your Trading Data</h2>
    <p class="text-gray-400 mb-6">Select a date range and format to download your report.</p>

    <form action="export.php" method="GET" class="space-y-6">
        <div class="card">
            <h3 class="text-lg font-semibold mb-4">Select Date Range</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label" for="start_date">Start Date</label>
                    <input class="input" type="date" id="start_date" name="start_date" required>
                </div>
                <div>
                    <label class="label" for="end_date">End Date</label>
                    <input class="input" type="date" id="end_date" name="end_date" required>
                </div>
            </div>
        </div>

        <div class="card">
            <h3 class="text-lg font-semibold mb-4">Choose Your Format</h3>
            <div class="space-y-3">
                <label class="flex items-start gap-3 p-3 rounded-lg border border-gray-700 bg-gray-800 cursor-pointer">
                    <input type="radio" name="format" value="xlsx" disabled class="mt-1">
                    <div>
                        <div class="font-medium">Excel (.xlsx)</div>
                        <div class="text-gray-400 text-sm">Optimized for analysis with sheets and charts. (Coming soon)</div>
                    </div>
                </label>
                <label class="flex items-start gap-3 p-3 rounded-lg border border-gray-700 bg-gray-800 cursor-pointer">
                    <input type="radio" name="format" value="csv" checked class="mt-1">
                    <div>
                        <div class="font-medium">CSV (.csv)</div>
                        <div class="text-gray-400 text-sm">A simple, universal format for raw data.</div>
                    </div>
                </label>
                <label class="flex items-start gap-3 p-3 rounded-lg border border-gray-700 bg-gray-800 cursor-pointer">
                    <input type="radio" name="format" value="xls" class="mt-1">
                    <div>
                        <div class="font-medium">Excel (.xls)</div>
                        <div class="text-gray-400 text-sm">Compatible export via HTML table.</div>
                    </div>
                </label>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="btn-primary">Generate & Download Report</button>
        </div>
    </form>
</div>

<?php include('../includes/footer.php'); ?>



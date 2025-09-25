@include('templates.site.dashboard_layout.header')

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Visitor Analytics</h2>
        <a href="{{ route('visitors.csv') }}" class="btn btn-primary">
            <i class="fas fa-download me-2"></i>Export to CSV
        </a>
    </div>
    <div class="row">
        <div class="col-md-4">
            <h5>Daily (Sunday-Saturday) Visitors (Bar)</h5>
            <canvas id="dailyBarChart"></canvas>
        </div>
        <div class="col-md-4">
            <h5>Week 1-5 in Month (Bar)</h5>
            <canvas id="weeklyBarChart"></canvas>
        </div>
        <div class="col-md-4">
            <h5>Monthly Visitors (Bar)</h5>
            <canvas id="monthlyBarChart"></canvas>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-md-4">
            <h5>Daily (Sunday-Saturday) Visitors (Pie)</h5>
            <canvas id="dailyPieChart"></canvas>
        </div>
        <div class="col-md-4">
            <h5>Week 1-5 in Month (Pie)</h5>
            <canvas id="weeklyPieChart"></canvas>
        </div>
        <div class="col-md-4">
            <h5>Monthly Visitors (Pie)</h5>
            <canvas id="monthlyPieChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data from controller
    // Daily (Sunday-Saturday) grouping
    var weekDays = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    var dailyCounts = Array(7).fill(0);
    var backendDailyLabels = {!! json_encode($dailyLabels) !!};
    var backendDailyCounts = {!! json_encode($dailyCounts) !!};
    backendDailyLabels.forEach(function(label, idx) {
        var dayIdx = weekDays.indexOf(label);
        if (dayIdx !== -1) dailyCounts[dayIdx] = backendDailyCounts[idx];
    });
    var dailyLabels = weekDays;

    // Week 1-5 in month
    var weeklyLabels = ['1st week', '2nd week', '3rd week', '4th week', '5th week'];
    var weeklyCounts = [0, 0, 0, 0, 0];
    var backendWeeklyLabels = {!! json_encode($weeklyLabels) !!};
    var backendWeeklyCounts = {!! json_encode($weeklyCounts) !!};
    backendWeeklyLabels.forEach(function(label, idx) {
        var match = label.match(/^(\d)(?:st|nd|rd|th) week/);
        if (match) {
            var weekIdx = parseInt(match[1], 10) - 1;
            if (weekIdx >= 0 && weekIdx < 5) weeklyCounts[weekIdx] = backendWeeklyCounts[idx];
        }
    });
    var monthlyRaw = {!! json_encode($monthlyCounts) !!};
    var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    var monthlyLabels = months;
    var monthlyCounts = Array(12).fill(0);
    var monthlyKeys = {!! json_encode($monthlyLabels) !!};
    monthlyKeys.forEach(function(key, idx) {
        var m = parseInt(key.split('-')[1], 10) - 1;
        if (m >= 0 && m < 12) monthlyCounts[m] = monthlyRaw[idx];
    });

    function randomColors(count) {
        return Array.from({length: count}, () => `hsl(${Math.random()*360},70%,70%)`);
    }

    function createBarChart(ctx, labels, data) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Visitors',
                    data: data,
                    backgroundColor: randomColors(data.length)
                }]
            },
            options: {responsive: true}
        });
    }
    function createPieChart(ctx, labels, data) {
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: randomColors(data.length)
                }]
            },
            options: {responsive: true}
        });
    }
    // Daily (Sunday-Saturday) analysis
    createBarChart(document.getElementById('dailyBarChart'), dailyLabels, dailyCounts);
    createPieChart(document.getElementById('dailyPieChart'), dailyLabels, dailyCounts);
    // Week 1-5 in month analysis
    createBarChart(document.getElementById('weeklyBarChart'), weeklyLabels, weeklyCounts);
    createPieChart(document.getElementById('weeklyPieChart'), weeklyLabels, weeklyCounts);
    // Monthly: always Jan to Dec
    createBarChart(document.getElementById('monthlyBarChart'), monthlyLabels, monthlyCounts);
    createPieChart(document.getElementById('monthlyPieChart'), monthlyLabels, monthlyCounts);
</script>

@include('templates.site.dashboard_layout.footer')
@include('templates.site.dashboard_layout.header')

<div class="container mt-5">
    <h2>Visitor Analytics</h2>
    <div class="row">
        <div class="col-md-4">
            <h5>Daily Visitors (Bar)</h5>
            <canvas id="dailyBarChart"></canvas>
        </div>
        <div class="col-md-4">
            <h5>Weekly Visitors (Bar)</h5>
            <canvas id="weeklyBarChart"></canvas>
        </div>
        <div class="col-md-4">
            <h5>Monthly Visitors (Bar)</h5>
            <canvas id="monthlyBarChart"></canvas>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-md-4">
            <h5>Daily Visitors (Pie)</h5>
            <canvas id="dailyPieChart"></canvas>
        </div>
        <div class="col-md-4">
            <h5>Weekly Visitors (Pie)</h5>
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
    var dailyLabels = @json($dailyLabels);
    var dailyCounts = @json($dailyCounts);
    var weeklyLabels = @json($weeklyLabels);
    var weeklyCounts = @json($weeklyCounts);
    var monthlyLabels = @json($monthlyLabels);
    var monthlyCounts = @json($monthlyCounts);

    function randomColors(count) {
        return Array.from({length: count}, () => `hsl(${Math.random()*360},70%,70%)`);
    }

    new Chart(document.getElementById('dailyBarChart'), {
        type: 'bar',
        data: {
            labels: dailyLabels,
            datasets: [{
                label: 'Visitors',
                data: dailyCounts,
                backgroundColor: randomColors(dailyCounts.length)
            }]
        },
        options: {responsive: true}
    });
    new Chart(document.getElementById('weeklyBarChart'), {
        type: 'bar',
        data: {
            labels: weeklyLabels,
            datasets: [{
                label: 'Visitors',
                data: weeklyCounts,
                backgroundColor: randomColors(weeklyCounts.length)
            }]
        },
        options: {responsive: true}
    });
    new Chart(document.getElementById('monthlyBarChart'), {
        type: 'bar',
        data: {
            labels: monthlyLabels,
            datasets: [{
                label: 'Visitors',
                data: monthlyCounts,
                backgroundColor: randomColors(monthlyCounts.length)
            }]
        },
        options: {responsive: true}
    });

    new Chart(document.getElementById('dailyPieChart'), {
        type: 'pie',
        data: {
            labels: dailyLabels,
            datasets: [{
                data: dailyCounts,
                backgroundColor: randomColors(dailyCounts.length)
            }]
        },
        options: {responsive: true}
    });
    new Chart(document.getElementById('weeklyPieChart'), {
        type: 'pie',
        data: {
            labels: weeklyLabels,
            datasets: [{
                data: weeklyCounts,
                backgroundColor: randomColors(weeklyCounts.length)
            }]
        },
        options: {responsive: true}
    });
    new Chart(document.getElementById('monthlyPieChart'), {
        type: 'pie',
        data: {
            labels: monthlyLabels,
            datasets: [{
                data: monthlyCounts,
                backgroundColor: randomColors(monthlyCounts.length)
            }]
        },
        options: {responsive: true}
    });
</script>

@include('templates.site.dashboard_layout.footer')

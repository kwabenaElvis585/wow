@include('templates.site.dashboard_layout.header')

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<div class="container mt-5">
    <h2>Monthly Visitor Information</h2>
    @foreach($visitorsByMonth as $month => $visitors)
        <h4 class="mt-4">{{ $month }}</h4>
        <table class="table table-bordered table-striped visitorsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>IP Address</th>
                    <th>Visited Page</th>
                    <th>User Agent</th>
                    <th>Timestamp</th>
                </tr>
            </thead>
            <tbody>
                @foreach($visitors as $index => $visitor)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $visitor->visitor_ip }}</td>
                    <td>{{ $visitor->page_visited }}</td>
                    <td>{{ $visitor->user_agent }}</td>
                    <td>{{ $visitor->timestamp }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
</div>

<!-- jQuery and DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('.visitorsTable').DataTable();
    });
</script>

@include('templates.site.dashboard_layout.footer')

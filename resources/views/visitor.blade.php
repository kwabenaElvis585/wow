@extends('templates.site.layout.header')

@section('content')
<div class="container mt-5">
    <h2>Visitor Information</h2>
    <table class="table table-bordered table-striped mt-3">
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
</div>
@endsection
@include('templates.site.layout.footer')

@include('templates.site.dashboard_layout.header')

<div class="container mt-5">
    <h2>Version History</h2>
    <div class="accordion" id="versionAccordion">
        @foreach($versions as $versionKey => $versionData)
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading{{ $versionKey }}">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $versionKey }}" aria-expanded="false" aria-controls="collapse{{ $versionKey }}">
                        Version {{ $versionKey }} (Section: {{ $versionData['client_section']->section ?? 'N/A' }})
                    </button>
                </h2>
                <div id="collapse{{ $versionKey }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $versionKey }}" data-bs-parent="#versionAccordion">
                    <div class="accordion-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Old Changes Log</h5>
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Background</th>
                                            <th>Color</th>
                                            <th>Caption</th>
                                            <th>Paragraph</th>
                                            <th>Image</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($versionData['old_logs'] as $log)
                                            <tr>
                                                <td>{{ $log->background_color }}</td>
                                                <td>{{ $log->color }}</td>
                                                <td>{{ $log->caption }}</td>
                                                <td>{{ $log->paragraph_text }}</td>
                                                <td>{{ $log->file_image_name }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5">No old changes</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5>Recent Changes Log</h5>
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Background</th>
                                            <th>Color</th>
                                            <th>Caption</th>
                                            <th>Paragraph</th>
                                            <th>Image</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($versionData['recent_logs'] as $log)
                                            <tr>
                                                <td>{{ $log->background_color }}</td>
                                                <td>{{ $log->color }}</td>
                                                <td>{{ $log->caption }}</td>
                                                <td>{{ $log->paragraph_text }}</td>
                                                <td>{{ $log->file_image_name }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5">No recent changes</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@include('templates.site.dashboard_layout.footer')

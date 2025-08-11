<div class="col-md-2 col-sm-4 col-6">
    <div class="folder text-center"
        onclick="openFolder(this)"
        onmouseover="openFolderHover(this)"
        onmouseout="closeFolderHover(this)"
        data-id="{{ $document->id }}"
        data-title="{{ $document->title }}"
        data-submission_type="{{ $document->submission_type }}"
        data-service_type="{{ $document->service_type }}"
        data-date="{{ $document->date ?? 'N/A' }}"
        data-role="{{ $document->role ?? 'N/A' }}"
        data-points="{{ $document->points ?? 'N/A' }}"
        data-status="{{ $document->status ?? 'N/A' }}"
        data-proposal='@json($document->proposal)'
        data-order='@json($document->order)'
        data-special_order='@json($document->special_order)'
        data-invitation_letter='@json($document->invitation_letter)'
        data-attendance-monitoring='@json($document->attendance_monitoring)'
        data-certificate_attendance='@json($document->certificate_attendance)'
        data-training_evaluation='@json($document->training_evaluation)'
        data-client_satisfaction='@json($document->client_satisfaction)'
        data-impact_assessment='@json($document->impact_assessment)'
        data-needs_assessment='@json($document->needs_assessment)'
        data-comments="{{ $document->comments ?? 'No comments provided.' }}"
    >
        <div class="icon-wrapper position-relative d-inline-block">
            <i class="fas fa-folder fa-6x text-warning folder-icon"></i>
            @if(in_array($document->status, ['pending', 'resubmitted']))
                <span class="status-dot" style="background-color: #28a745;"></span> {{-- green --}}
            @elseif($document->status === 'rejected')
                <span class="status-dot" style="background-color: #dc3545;"></span> {{-- red --}}
            @endif
        </div>

        <p class="mt-1 text-truncate" title="{{ $document->title }}">{{ $document->title }}</p>

        <div class="folder-meta flex-shrink-0 ms-3 text-nowrap" style="gap: 20px;">
            <small class="text-muted">
                @if ($document->status === 'pending')
                    <em class="text-secondary">Pending</em>
                @elseif ($document->status === 'rejected')
                    <em class="text-danger">Rejected</em>
                @elseif ($document->status === 'resubmitted')
                    <em>Resubmitted</em>
                @else
                    Points: <span style="color: green; font-weight: bold;">{{ $document->points ?? 'N/A' }}</span>
                @endif
            </small><br>
            <small class="text-muted">
                Date: {{ \Carbon\Carbon::parse($document->updated_at)->format('M d, Y') }}
            </small>
        </div>
    </div>
</div>

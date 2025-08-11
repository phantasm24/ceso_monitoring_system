<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <title>CESO Monitoring System</title>
    <link rel="stylesheet" href="{{ asset('css/coords.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('coords.dashboard') }}">
            <img src="{{ asset('images/ceso_logo1.png') }}" alt="CESO Logo" height="50">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item position-relative">
                    <a class="nav-link {{ request()->routeIs('coords.dashboard') ? 'active-link' : '' }}" href="{{ route('coords.dashboard') }}">
                        HOME
                        @if(isset($pendingCount) && $pendingCount > 0)
                            <span class="pending-badge">{{ $pendingCount }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('coords.reports') ? 'active-link' : '' }}" href="{{ route('coords.reports') }}">SERVICES</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-danger text-white px-3" href="{{ route('logout') }}">LOGOUT</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="container-fluid">
        <div class="row vh-85 align-items-center">
            <div class="col-md-4 d-flex justify-content-center" style="padding: 0;">
                <div class="empty-box w-100 p-3 d-flex flex-column position-relative">
                    <div id="list-container">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 class="text-left m-0 role">{{ $role }} Submitted Services</h4>
                            <p class="text-right m-0 total-count">Total: {{ isset($pendingForms) ? $pendingForms->count() : 0 }}</p>
                        </div>
                        <ul id="form-list" class="list-unstyled" style="max-height: 500px; overflow-y: auto;">
                            @foreach ($pendingForms as $document)
                                    @php
                                        $isGroup = $document->submission_type === 'group';
                                        $submitterName = $document->submitter 
                                            ? $document->submitter->first_name . ' ' . $document->submitter->last_name 
                                            : 'Unknown Submitter';
                                        $department = $document->submitter && $document->submitter->department
                                            ? $document->submitter->department
                                            : 'Unknown Department';
                                    @endphp
                                <li class="pending-item"
                                    data-id="{{ $document->id }}"
                                    data-title="{{ $document->title }}"
                                    data-service_type="{{ $document->service_type }}"
                                    data-date="{{ $document->date }}"
                                    data-firstname="{{ $document->submitter ? $document->submitter->first_name : '' }}"
                                    data-lastname="{{ $document->submitter ? $document->submitter->last_name : '' }}"
                                    data-role="{{ $document->role }}"
                                    data-points="{{ $document->points }}"
                                    data-status="{{ $document->status }}"
                                    data-order='@json($document->order)'
                                    data-special_order='@json($document->special_order)'
                                    data-invitation_letter='@json($document->invitation_letter)'
                                    data-attendance_monitoring='@json($document->attendance_monitoring)'
                                    data-certificate_attendance='@json($document->certificate_attendance)'
                                    data-training_evaluation='@json($document->training_evaluation)'
                                    data-client_satisfaction='@json($document->client_satisfaction)'
                                    data-impact_assessment='@json($document->impact_assessment)'
                                    data-needs_assessment='@json($document->needs_assessment)'
                                    onclick="showForm(this)">
                                    
                                    <div class="fw-bold">{{ $document->title }}</div>
                                    <div class="text-muted" style="font-size: 0.875rem;">
                                        @if ($document->status === 'resubmitted')
                                            Resubmitted - {{ $isGroup ? $department . ' Unit' : $submitterName }}
                                        @else
                                            {{ $isGroup ? $department . ' Unit' : $submitterName }}
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="form-box w-100 pt-1 pb-1 px-3 d-none" id="form-container">
                        <h3 class="text-left d-flex align-items-center" style="font-weight: bold;">
                            <button type="button" onclick="backToList()" class="btn btn-link p-0 me-2" style="text-decoration: none; font-size: 1.5rem; color:black">
                                <i class="fas fa-arrow-left"></i>
                            </button>
                            Service Details
                        </h3>

                        <form id="document-form" action="{{ route('documents.action') }}" method="POST">
                            @csrf
                            <input type="hidden" name="document_id" id="document_id">
                            <div class="mb-2">
                                <label for="title">Title</label>
                                <input type="text" name="title" id="title" class="form-control" readonly>
                            </div>
                            <div class="mb-2">
                                <label for="service_type">Service Type</label>
                                <input type="text" name="service_type" id="service_type" class="form-control" readonly>
                            </div>
                            <div class="mb-2" id="sdgsContainer" style="display: none;">
                                <label for="sdgs">Sustainable Development Goals</label>
                                <div id="sdgsInputs"></div>
                            </div>
                            <div class="mb-2">
                                <label for="date">Date</label>
                                <input type="date" name="date" id="date" class="form-control" readonly>
                            </div>

                            <div id="individual-fields">
                                <div class="mb-2">
                                    <label for="faculty_name">Faculty Name</label>
                                    <input type="text" name="faculty_name" id="faculty_name" class="form-control" readonly>
                                </div>
                                <div class="mb-2">
                                    <label for="role">Role</label>
                                    <input type="text" name="role" id="role" class="form-control" readonly>
                                </div>
                                <div class="mb-2">
                                    <label for="points">Points</label>
                                    <input type="number" name="points" id="points" class="form-control" readonly>
                                </div>
                            </div>

                            <div id="group-table" class="mb-2" style="display: none;">
                                <label>Faculty Members</label>
                                <div style="overflow-x: auto; width: 100%;">
                                    <table class="table table-bordered fixed-width-table">
                                        <thead>
                                            <tr>
                                                <th>Faculty Name</th>
                                                <th>Role</th>
                                                <th>Points</th>
                                            </tr>
                                        </thead>
                                        <tbody id="group-members-tbody"></tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="progress mt-3" style="margin-bottom: 12px;">
                                <div id="uploadProgressBar" class="progress-bar" style="width: 0%; background-color: green;" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div id="folder-files"></div>

                            <div class="mb-2 comment-box d-none" id="commentBox">
                                <label for="comments">Comments</label>
                                <textarea id="comments" class="form-control" rows="4" readonly></textarea>
                            </div>

                            <input type="hidden" name="action_type" id="action_type" value="approve">

                            <div class="d-flex justify-content-center mt-3">
                                <button type="submit" class="approveBtn" onclick="document.getElementById('action_type').value='approve'">Approve</button>
                                <button type="button" class="rejectBtn" data-bs-toggle="modal" data-bs-target="#rejectModal">Reject</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form method="POST" action="{{ route('documents.action') }}">
                        @csrf
                        <input type="hidden" name="document_id" id="modal_document_id">
                        <input type="hidden" name="action_type" value="reject">
                        
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Rejection Comments</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="rejection_comment" class="form-label">Comment</label>
                                    <textarea name="comments" id="rejection_comment" class="form-control" required></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-danger">Submit Rejection</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-1 d-flex align-items-center justify-content-center">
                <div class="divider"></div>
            </div>

            <div class="col-md-7 d-flex justify-content-center">
                <div class="folder-box p-4 w-100">
                    <div class="status-list">
                        <h3 class="text-center mb-4 files">List of Approved and Rejected</h3>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <form method="GET" action="{{ route('coords.dashboard') }}" class="d-flex align-items-center gap-2">
                                <label for="term" class="mb-0 fw-bold">Academic Year:</label>
                                <select name="term" id="term" class="form-select" onchange="this.form.submit()" style="width: 180px;">
                                    @foreach ($academicYears as $year)
                                        <option value="{{ $year }}" {{ $selectedAcademicYear == $year ? 'selected' : '' }}>
                                            {{ str_replace('-', ' - ', $year) }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                            <div class="fw-bold">
                                Approved: <span class="text-success">{{ $approvedCount }}</span> |
                                Rejected: <span class="text-danger">{{ $rejectedCount }}</span>
                            </div>
                        </div>
                        <div class="table-container" style="max-height: 450px; overflow-y: auto; overflow-x: hidden;">
                            <table class="table table-bordered table-hover mb-0 w-100" id="statusTable">
                                <thead class="table-light position-sticky top-0 z-1" style="background-color: #f8f9fa;">
                                    <tr>
                                        <th style="width: 20%;">Document Title</th>
                                        <th style="width: 20%;">Submitter</th>
                                        <th class="position-relative" style="width: 15%; overflow: visible;">
                                            <div class="d-flex align-items-center position-relative" style="overflow: visible;">
                                                Action
                                                <div class="dropdown ms-1">
                                                    <a class="text-dark dropdown-toggle p-0" href="#" role="button" id="actionDropdown" aria-expanded="false">
                                                        <i class="bi bi-filter"></i>
                                                    </a>
                                                    <ul class="dropdown-menu" aria-labelledby="actionDropdown">
                                                        <li><a class="dropdown-item" href="#" onclick="filterTable('all')">All</a></li>
                                                        <li><a class="dropdown-item" href="#" onclick="filterTable('approved')">Approved</a></li>
                                                        <li><a class="dropdown-item" href="#" onclick="filterTable('rejected')">Rejected</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </th>
                                        <th style="width: 25%;">Comments</th>
                                        <th style="width: 20%;">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($statusDocuments as $doc)
                                        @php
                                            $isGroup = $doc->submission_type === 'group';
                                            $submitter = $doc->submitter 
                                                ? ($isGroup 
                                                    ? ($doc->submitter->department ?? 'Group/Department') . ' Unit'
                                                    : $doc->submitter->first_name . ' ' . $doc->submitter->last_name)
                                                : 'Unknown Submitter';
                                        @endphp
                                        <tr data-status="{{ $doc->status }}">
                                            <td>{{ $doc->title }}</td>
                                            <td>{{ $submitter }}</td>
                                            <td class="text-capitalize text-{{ $doc->status === 'approved' ? 'success' : 'danger' }}">
                                                {{ $doc->status }}
                                            </td>
                                            <td>
                                                @if($doc->status === 'approved')
                                                    {{-- Show nothing --}}
                                                @else
                                                    {{ $doc->comments ?? 'No comment' }}
                                                @endif
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($doc->updated_at)->format('m/d/Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="text-center mb-4 files-title" style="display: none;">
                        <h3 class="text-center mb-4 files">Files</h3>
                        <div class="folder-files"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="filePreviewModal" class="preview-modal d-none" onclick="closePreview(event)">
        <button class="close-btn" onclick="closePreview(event)">×</button>
        <div class="preview-content" onclick="event.stopPropagation()">
            <img id="previewImage" class="preview-img d-none" />
            <iframe id="previewDoc" class="preview-doc d-none" frameborder="0"></iframe>
        </div>
    </div>

    <div id="loading-overlay" class="loading-overlay d-none">
        <div class="spinner-border text-light" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let currentSelectedItem = null;
let currentFolders = [];
let documents = [];

function filterTable(status) {
    const rows = document.querySelectorAll('#statusTable tbody tr');
    rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        if (status === 'all' || rowStatus === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const dropdownButton = document.querySelector('#actionDropdown');
    const dropdownMenu = document.querySelector('.dropdown-menu');
    const dropdownItems = dropdownMenu.querySelectorAll('.dropdown-item');

    let isDropdownOpen = false;

    function openDropdown() {
        const buttonRect = dropdownButton.getBoundingClientRect();

        if (dropdownMenu.parentNode !== document.body) {
            document.body.appendChild(dropdownMenu);
        }

        dropdownMenu.style.position = 'absolute';
        dropdownMenu.style.top = `${buttonRect.bottom + window.scrollY}px`;
        dropdownMenu.style.left = `${buttonRect.left + window.scrollX}px`;
        dropdownMenu.style.zIndex = '1050';

        dropdownMenu.style.display = 'block';
    }

    function closeDropdown() {
        dropdownMenu.style.display = 'none';
    }

    dropdownButton.addEventListener('click', function (event) {
        event.preventDefault();

        if (isDropdownOpen) {
            closeDropdown();
        } else {
            openDropdown();
        }

        isDropdownOpen = !isDropdownOpen;
    });

    document.addEventListener('click', function (event) {
        if (!dropdownButton.contains(event.target) && !dropdownMenu.contains(event.target)) {
            if (dropdownMenu.style.display === 'block') {
                closeDropdown();
                isDropdownOpen = false;
            }
        }
    });

    dropdownItems.forEach(function(item) {
        item.addEventListener('click', function() {
            closeDropdown();
            isDropdownOpen = false;
        });
    });
});

function showForm(element) {
    console.log('showForm triggered for:', element);
    currentSelectedItem = element;

    document.getElementById('list-container').classList.add('d-none');
    document.getElementById('form-container').classList.remove('d-none');
    document.querySelector('.status-list').style.display = 'none';
    document.querySelector('.files-title').style.display = 'block';

    const documentId = element.getAttribute('data-id');
    if (!documentId) {
        console.error('Missing document ID!');
        return;
    }

    const sdgsInputs = document.getElementById('sdgsInputs');
    sdgsInputs.innerHTML = '';

    const sdgs = element.dataset.sdgs ? JSON.parse(element.dataset.sdgs) : [];
    sdgs.forEach(sdg => {
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'sdgs[]';
        input.className = 'form-control mb-2';
        input.value = sdg;
        input.readOnly = true;
        sdgsInputs.appendChild(input);
    });

    document.getElementById('document_id').value = documentId;
    document.getElementById('title').value = element.getAttribute('data-title') || '';
    document.getElementById('service_type').value = element.getAttribute('data-service_type') || '';
    document.getElementById('date').value = element.getAttribute('data-date') || '';
    document.getElementById('faculty_name').value = `${element.getAttribute('data-firstname') || ''} ${element.getAttribute('data-lastname') || ''}`;
    document.getElementById('role').value = element.getAttribute('data-role') || '';

    const points = element.getAttribute('data-points');
    document.getElementById('points').value = points ? parseInt(points) : '';

    let serviceType = element.getAttribute('data-service_type') || '';
    if (serviceType.toLowerCase() === 'outreach') {
        document.getElementById('service_type').value = 'Outreach';
    } else if (serviceType.toLowerCase() === 'project') {
        document.getElementById('service_type').value = 'Long-term Project';
    }

    fetch(`/coordinator/forms/${documentId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Document not found (status ' + response.status + ')');
            }
            return response.json();
        })
        .then(data => {
            console.log('Fetched data:', data);

            const serviceTypeInput = document.getElementById('service_type');
            const serviceTypeField = serviceTypeInput ? serviceTypeInput.closest('.mb-2') : null;
            const individualFields = document.getElementById('individual-fields');
            const groupTable = document.getElementById('group-table');
            const sdgsContainer = document.getElementById('sdgs-container');
            const folderFiles = document.getElementById('folder-files');

            if (data.submission_type === 'individual') {
                if (serviceTypeField) serviceTypeField.style.display = 'none';
                if (individualFields) individualFields.style.display = 'block';
                if (groupTable) groupTable.style.display = 'none';
                if (sdgsContainer) sdgsContainer.style.display = 'none';
            } else {
                if (serviceTypeField) serviceTypeField.style.display = 'block';
                if (individualFields) individualFields.style.display = 'none';
                if (groupTable) groupTable.style.display = 'block';
                if (sdgsContainer) sdgsContainer.style.display = 'block';

                const tbody = document.getElementById('group-members-tbody');
                tbody.innerHTML = '';

                const roleOrder = [
                    'Project Leader',
                    'Project Co-Implementer',
                    'Organizer/Consultant/Coordinator',
                    'Resource Speaker/Lecturer',
                    'Facilitator'
                ];

                const sortedMembers = (data.members || []).sort((a, b) => {
                    return roleOrder.indexOf(a.role) - roleOrder.indexOf(b.role);
                });

                sortedMembers.forEach(member => {
                    const row = `
                        <tr>
                            <td>${member.name}</td>
                            <td>${member.role}</td>
                            <td>${parseInt(member.points)}</td>
                        </tr>
                    `;
                    tbody.insertAdjacentHTML('beforeend', row);
                });
            }

            const currentFolders = Object.entries(data.files).filter(([_, files]) => files.length > 0);
            const folderContainer = document.querySelector('.folder-files');
            folderContainer.innerHTML = '';

            if (currentFolders.length === 0) {
                folderContainer.classList.add('no-files');
                folderContainer.innerHTML = `<p style="font-size: 18px;">No files available.</p>`;
            } else {
                folderContainer.classList.remove('no-files');
                currentFolders.forEach(([fileType, _]) => {
                    const formattedName = formatFolderName(fileType, data.service_type);
                    const displayedName = truncateName(formattedName, 18);
                    const folderHtml = `
                        <div class="text-center m-3" style="width: 140px;">
                            <div class="folder-icon-container" 
                                onmouseover="openFolderHover(this)" 
                                onmouseout="closeFolderHover(this)" 
                                onclick="openFolder('${fileType}')">
                                <i class="fas fa-folder fa-6x text-warning folder-icon"></i>
                                <p class="mt-2 folder-name" title="${formattedName}" 
                                    style="font-size: 16px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin: 0 auto; width: 100%;">
                                    ${displayedName}
                                </p>
                            </div>
                        </div>
                    `;
                    folderContainer.insertAdjacentHTML('beforeend', folderHtml);
                });
            }

            folderFiles.innerHTML = '';
            const fileSections = [
                { key: 'proposal', label: 'Proposal' },
                { key: 'order', label: 'Travel Order/Office Order' },
                { key: 'special_order', label: 'Special Order' },
                { key: 'invitation_letter', label: 'Invitation Letter' },
                { key: 'attendance_monitoring', label: 'Attendance Monitoring' },
                { key: 'certificate_attendance', label: 'Certificate of Attendance' },
                { key: 'training_evaluation', label: 'Training Evaluation' },
                { key: 'client_satisfaction', label: 'Client Satisfaction' },
                { key: 'impact_assessment', label: 'Impact Assessment' },
                { key: 'needs_assessment', label: 'Needs Assessment' }
            ];

            let filledCount = 0;
            fileSections.forEach(section => {
                const files = data.files[section.key];
                const hasFiles = Array.isArray(files) && files.length > 0;
                if (hasFiles) filledCount++;

                const circleClass = hasFiles ? 'filled' : 'hollow';
                const sectionHTML = `
                <div class="file-status d-flex gap-1" style="margin: 10px; padding: 0; line-height: 1; justify-content: flex-start; align-items: center; text-align: left; width: 100%;">
                    <span class="circle ${circleClass}"></span>
                    <span>${section.label}</span>
                </div>
                `;
                folderFiles.insertAdjacentHTML('beforeend', sectionHTML);
            });

            const totalSections = fileSections.length;
            const progressPercent = Math.round((filledCount / totalSections) * 100);

            const progressBar = document.getElementById('uploadProgressBar');
            progressBar.style.width = progressPercent + '%';
            progressBar.setAttribute('aria-valuenow', progressPercent);
            progressBar.style.backgroundColor = 'green';

            const commentBox = document.getElementById('commentBox');
            const commentsInput = document.getElementById('comments');

            if (data.status === 'resubmitted') {
                commentBox.classList.remove('d-none');
                commentsInput.value = data.comments || 'No comments provided.';
            } else {
                commentBox.classList.add('d-none');
                commentsInput.value = '';
            }
        })
        .catch(error => {
            console.error('Error fetching document files:', error);
            console.log('Tried fetching /coordinator/forms/' + documentId);
        });
}

function backToList() {
    document.getElementById('form-container').classList.add('d-none');
    document.getElementById('list-container').classList.remove('d-none');
    document.querySelector('.status-list').style.display = 'block';
    document.querySelector('.files-title').style.display = 'none';

    currentFolders = [];
    currentSelectedItem = null;
    currentOpenedFolder = null;
}

function formatFolderName(fileType, serviceType) {
    if (fileType === 'proposal') {
        if (serviceType === 'outreach') {
            return 'Activity Proposal';
        } else if (serviceType === 'project') {
            return 'Project Proposal';
        }
    }
    
    const fileNames = {
        'order': 'Travel Order/Office Order',
        'special_order': 'Special Order',
        'invitation_letter': 'Invitation Letter',
        'attendance_monitoring': 'Attendance Monitoring',
        'certificate_attendance': 'Certificate Attendance',
        'training_evaluation': 'Training Evaluation',
        'client_satisfaction': 'Client Satisfaction',
        'impact_assessment': 'Impact Assessment',
        'needs_assessment': 'Needs Assessment'
    };

    return fileNames[fileType] || fileType.split('_').map(word => capitalizeFirstLetter(word)).join(' ');
}

function capitalizeFirstLetter(string) {
    return string.charAt(0).toUpperCase() + string.slice(1);
}

function truncateName(name, maxLength) {
    if (name.length > maxLength) {
        return name.substring(0, maxLength) + '...';
    }
    return name;
}

function openFolderHover(element) {
    let icon = element.querySelector(".folder-icon");
    icon.classList.remove("fa-folder");
    icon.classList.add("fa-folder-open"); 
}

function closeFolderHover(element) {
    let icon = element.querySelector(".folder-icon");
    icon.classList.remove("fa-folder-open"); 
    icon.classList.add("fa-folder");
}

let currentOpenedFolder = null;

function openFolder(fileType) {
    currentOpenedFolder = fileType;
    const folderBox = document.querySelector('.folder-box');
    const folderName = formatFolderName(fileType);

    folderBox.innerHTML = `
        <div class="d-flex align-items-center mb-4">
            <button class="btn btn-link p-0" onclick="goBack()">
                <i class="fas fa-arrow-left"></i>
            </button>
            <h3 class="text-center mb-0 files ms-3">${folderName}</h3>
        </div>
        <div class="folder-files-loading text-center">
            <p>Loading files...</p>
        </div>
    `;
    
    const documentId = document.getElementById('document_id').value;

    fetch(`/coordinator/forms/${documentId}`)
        .then(response => {
            if (response.ok) {
                return response.json();
            } else {
                throw new Error('Document not found');
            }
        })
        .then(data => {
            const files = data.files[fileType];

            if (files && files.length > 0) {
                const gridContainer = document.createElement('div');
                gridContainer.className = 'row g-3';

                files.forEach((file) => {
                    const col = document.createElement('div');
                    col.className = 'col-6 col-md-4 col-lg-2';

                    const fileUrl = file.path.replace('/storage/storage/', '/storage/');
                    const fileName = file.name || file.filename || 'Untitled File';
                    const isImage = /\.(jpg|jpeg|png|gif|bmp|webp)$/i.test(file.path);
                    const isPdf = /\.pdf$/i.test(file.path);
                    const isWord = /\.(docx?|doc)$/i.test(file.path);
                    const isExcel = /\.(xls|xlsx)$/i.test(file.path);

                    col.innerHTML = `
                        <div class="file-card text-center p-2 rounded shadow-sm h-100 position-relative" data-file-path="${file.path}">
                            ${isImage ? ` 
                                <div class="file-thumb-wrapper mb-2">
                                    <img src="${fileUrl}" alt="${fileName}" class="file-thumb" onclick="previewFile('${fileUrl}')" />
                                </div>
                            ` : isPdf ? `
                                <div class="file-icon-wrapper mb-2" onclick="previewFile('${fileUrl}')">
                                    <i class="fas fa-file-pdf fa-2x text-danger"></i>
                                </div>
                            ` : isWord ? `
                                <div class="file-icon-wrapper mb-2" onclick="previewFile('${fileUrl}', '${fileName}')">
                                    <i class="fas fa-file-word fa-2x text-primary"></i>
                                </div>
                            ` : isExcel ? `
                                <div class="file-icon-wrapper mb-2" onclick="previewFile('${fileUrl}', '${fileName}')">
                                    <i class="fas fa-file-excel fa-2x text-success"></i>
                                </div>
                            ` : `
                                <div class="file-icon-wrapper mb-2" onclick="previewFile('${fileUrl}', '${fileName}')">
                                    <i class="${getFileIcon(file.path)} fa-2x text-secondary"></i>
                                </div>
                            `}
                            <div class="d-flex justify-content-between align-items-center px-1">
                                <div class="file-name small text-truncate me-1" title="${fileName}" style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    ${truncateName(fileName)}
                                </div>
                            </div>
                        </div>
                    `;

                    gridContainer.appendChild(col);
                });

                folderBox.querySelector('.folder-files-loading').remove();
                folderBox.appendChild(gridContainer);
            } else {
                folderBox.innerHTML = `
                    <h3 class="text-center mb-4 files">${folderName}</h3>
                    <div class="text-center">
                        <p>No files available in this folder.</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error fetching document files:', error);
            folderBox.innerHTML = `
                <h3 class="text-center mb-4 files">${folderName}</h3>
                <div class="text-center">
                    <p>Error loading files. Please try again later.</p>
                </div>
            `;
        });
}

function goBack() {
    currentOpenedFolder = null;

    const folderBox = document.querySelector('.folder-box');

    folderBox.innerHTML = `
        <h3 class="text-center mb-4 files">Files</h3>
        <div class="row g-3">
            ${generateFolderCards()}
        </div>
    `;
}

function generateFolderCards() {
    return documents.map(doc => {
        let folderName = '';

        if (doc.type === 'proposal') {
            if (doc.service_type === 'outreach') {
                folderName = 'Activity Proposal';
            } else if (doc.service_type === 'project') {
                folderName = 'Project Proposal';
            } else {
                folderName = 'Proposal';
            }
        } else {
            const folderNames = {
                travel_order: 'Travel Orders',
                accomplishment_report: 'Accomplishment Reports',
                liquidation_report: 'Liquidation Reports',
                order: 'Travel Order/Office Order',
                special_order: 'Special Order',
                invitation_letter: 'Invitation Letter',
                attendance_monitoring: 'Attendance Monitoring',
                certificate_attendance: 'Certificate Attendance',
                training_evaluation: 'Training Evaluation',
                client_satisfaction: 'Client Satisfaction',
                impact_assessment: 'Impact Assessment',
                needs_assessment: 'Needs Assessment',
            };
            folderName = folderNames[doc.type] || formatFolderName(doc.type);
        }

        const displayedName = truncateName(folderName, 18);

        return `
            <div class="text-center m-3" style="width: 140px;">
                <div class="folder-icon-container" 
                    onmouseover="openFolderHover(this)" 
                    onmouseout="closeFolderHover(this)" 
                    onclick="openFolder('${doc.type}')">
                    <i class="fas fa-folder fa-6x text-warning folder-icon"></i>
                    <p class="mt-2 folder-name" title="${folderName}" 
                        style="font-size: 16px;
                               white-space: nowrap; 
                               overflow: hidden; 
                               text-overflow: ellipsis;
                               margin: 0 auto;
                               width: 100%;">
                        ${displayedName}
                    </p>
                </div>
            </div>
        `;
    }).join('');
}

document.querySelector('.rejectBtn').addEventListener('click', function () {
    const docId = document.getElementById('document_id').value;
    document.getElementById('modal_document_id').value = docId;
});

function previewFile(fileUrl) {
    const modal = document.getElementById('filePreviewModal');
    const img = document.getElementById('previewImage');
    const doc = document.getElementById('previewDoc');

    const fileExt = fileUrl.split('.').pop().toLowerCase();
    const isImage = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(fileExt);
    const isPDF = fileExt === 'pdf';
    const isOffice = ['doc', 'docx', 'xls', 'xlsx'].includes(fileExt);

    img.classList.add('d-none');
    doc.classList.add('d-none');
    img.src = '';
    doc.src = '';

    if (isImage) {
        img.src = fileUrl;
        img.classList.remove('d-none');
    } else if (isPDF) {
        doc.src = fileUrl;
        doc.classList.remove('d-none');
    } else if (isOffice) {
        const googleViewURL = `https://docs.google.com/gview?url=${encodeURIComponent(fileUrl)}&embedded=true`;

        if (fileExt === 'docx' || fileExt === 'doc') {
            doc.src = googleViewURL;
            doc.classList.remove('d-none');
        } else if (fileExt === 'xlsx' || fileExt === 'xls') {
            doc.src = googleViewURL;
            doc.classList.remove('d-none');
        } else {
            alert("Unsupported Office file type.");
            return;
        }
    } else {
        alert("Unsupported file type.");
        return;
    }

    modal.classList.remove('d-none');
}

function closePreview(event) {
    if (event) event.stopPropagation(); 
    const modal = document.getElementById('filePreviewModal');
    const img = document.getElementById('previewImage');
    const doc = document.getElementById('previewDoc');

    img.src = '';
    doc.src = '';
    modal.classList.add('d-none');
}
</script>
</body>
</html>
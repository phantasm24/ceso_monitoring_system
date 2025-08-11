@extends('coords_layout')

@section('title', 'Services | CESO Monitoring System')

@section('content-reports')
<div class="container-fluid">
    <div class="row vh-85 g-0">
        <div class="col-md-2 d-flex justify-content-center align-items-start mt-5 px-0">
            <div class="sidebar w-100">
                <div class="list-box">
                    <div class="yearTerm mt-2">
                        <form method="GET" action="{{ route('coords.reports') }}" class="d-flex align-items-center gap-1 mb-3">
                            <label for="term" class="form-label mb-0" style="white-space: nowrap; font-size: 12px;">Academic Year:</label>
                            <select name="term" id="term" class="form-select" onchange="this.form.submit()" style="width: 150px; font-size: 12px;">
                                @foreach ($termGroups as $group)
                                    @php
                                        $value = json_encode(['start_year' => $group->start_year, 'end_year' => $group->end_year]);
                                        $isSelected = $selectedTermYears['start_year'] == $group->start_year && $selectedTermYears['end_year'] == $group->end_year;
                                    @endphp
                                    <option value="{{ $value }}" {{ $isSelected ? 'selected' : '' }}>
                                        {{ $group->start_year }} - {{ $group->end_year }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    <hr style="border-top: 2px solid #ccc; margin: 5px 0; width: 100%;"/>

                    <p class="dashName">Faculty Total Points</p>

                    <div class="pointsList" style="max-height: 300px; overflow-y: auto;">
                        @if($selectedTermYears && $faculties->isEmpty())
                            <p class="text-muted" style="text-align: center;">No record available for this academic year.</p>
                        @else
                            @foreach ($faculties as $index => $faculty)
                                <div class="d-flex justify-content-between border-bottom py-1" 
                                    @if($index < 3) style="font-weight: bold;" @endif>
                                    <span>{{ $index + 1 }}. {{ $faculty->first_name }} {{ $faculty->last_name }}</span>
                                    <span>
                                        <!-- Calculate total points for each faculty -->
                                        {{ $faculty->documents->sum('points') }} pts
                                    </span>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
                <div id="folder-details" class="d-none">
                    <div class="info-box">
                        <p><strong>Title:</strong> <span id="folder-title"></span></p>
                        <p><strong>Submission Type:</strong> <span id="folder-submission_type"></span></p>
                        <p id="serviceTypeRow"><strong>Service Type:</strong> <span id="folder-service_type"></span></p>
                        <p><strong>Number of Clients:</strong> <span id="folder-clients"></span></p>
                        <p><strong>Date:</strong> <span id="folder-date"></span></p>
                        <p><strong>Role:</strong> <span id="folder-role"></span></p>
                        <p id="sdgRow"><strong>SDG:</strong> <span id="folder-sdgs"></span></p>
                        <p><strong>Points:</strong> <span id="folder-points"></span></p>
                        <p><strong>Status:</strong> <span id="folder-status"></span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-1 d-flex align-items-center justify-content-center">
            <div class="divider"></div>
        </div>

        <div class="col-md-9 d-flex justify-content-center align-items-center">
            <div class="lists w-100 p-3 d-flex flex-column position-relative">
                <div class="header d-flex justify-content-between align-items-center flex-wrap">
                    <div class="title d-flex align-items-center" id="titleSection" style="margin-left: 10px;">
                        <button onclick="goBackToList()" id="backButton" class="btn btn-link me-2 p-0"
                            style="font-size: 1.5rem; display: none;">
                            <i class="fas fa-arrow-left"></i>
                        </button>
                        <button id="fileBackButton" class="btn btn-link me-2 p-0" style="font-size: 1.5rem; style="display: none;">
                            <i class="fas fa-arrow-left"></i>
                        </button>
                        <h2 id="pageTitle" class="mb-0" style="font-weight: bold;">List of Services</h2>
                    </div>
                    <div class="d-flex align-items-center" id="searchFolder" style="margin-right: 10px;">
                        <input type="text" id="searchExtension" class="form-control me-2 custom-search" placeholder="Search">
                        <button class="btn btn-primary" id="searchButton">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="container mt-4">
                    <div class="folder-row d-flex flex-wrap justify-content-start" id="folder-list">
                        @foreach($faculties as $faculty)
                            <div class="faculty-folder text-center mb-4 tile" 
                                data-faculty-id="{{ $faculty->id }}"
                                data-faculty-name="{{ $faculty->last_name }}, {{ $faculty->first_name }}"
                                onmouseover="openFolderHover(this)" 
                                onmouseout="closeFolderHover(this)">
                                <i class="fas fa-folder fa-6x text-warning folder-icon"></i>
                                <div class="mt-2">
                                    {{ $faculty->last_name }}, {{ $faculty->first_name }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $("#backButton").hide();
    $("#fileBackButton").hide();
});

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

let currentFacultyId = null;
let currentFacultyName = null;

$(document).on("click", ".faculty-folder", function () {
    currentView = "facultyDocuments";
    
    const facultyId = $(this).data("faculty-id");
    currentFacultyId = facultyId;
    
    const facultyName = $(this).data("faculty-name") || $(this).text().trim();
    currentFacultyName = facultyName;

    $("#pageTitle").text(facultyName);
    $("#backButton").show();
    $("#fileBackButton").hide();

    $.ajax({
        url: "{{ route('coordinator.services.faculty.documents') }}",
        type: "POST",
        data: {
            faculty_id: facultyId,
            _token: "{{ csrf_token() }}"
        },
        success: function (response) {
            let html = "";

            if (response.length > 0) {
                response.forEach(function (doc) {
                    const subtitle = doc.submission_type === 'group' && doc.department 
                        ? `${doc.department} Unit` 
                        : '';

                    html += ` 
                        <div class="tile text-center mb-4 document-folder" 
                            data-doc='${JSON.stringify(doc)}'
                            onmouseover="openFolderHover(this)" 
                            onmouseout="closeFolderHover(this)">
                            <i class="fas fa-folder fa-6x text-warning"></i>
                            <div class="mt-2 text-truncate d-inline-block w-75" title="${doc.title}">
                                ${doc.title}
                            </div>
                            ${subtitle ? `<div class="text-muted" style="font-size: 0.875rem;">${subtitle}</div>` : ''}
                        </div>`;
                });
            } else {
                html = `
                    <div class="no-record-message w-100 text-center">
                        <p>No data available.</p>
                    </div>
                `;
            }

            $("#folder-list").html(html);
        },
        error: function (xhr) {
            alert("Error loading documents.");
            console.error(xhr.responseText);
        }
    });
});

function goBackToList() {
    $("#pageTitle").text("List of Services");
    $("#backButton").hide();

    $.ajax({
        url: "{{ route('coordinator.faculty.list') }}",
        type: "GET",
        data: {
            college: "ALL",
            _token: "{{ csrf_token() }}"
        },
        success: function (response) {
            let html = "";

            if (response.length > 0) {
                response.sort((a, b) => a.last_name.localeCompare(b.last_name));
                response.forEach(function (faculty) {
                    html += `
                        <div class="faculty-folder text-center mb-4 tile" 
                            data-faculty-id="${faculty.id}"
                            onmouseover="openFolderHover(this)" 
                            onmouseout="closeFolderHover(this)">
                            <i class="fas fa-folder fa-6x text-warning folder-icon"></i>
                            <div class="mt-2">
                                ${faculty.last_name}, ${faculty.first_name}
                            </div>
                        </div>`;
                });
            } else {
                html = `
                    <div class="no-record-message w-100 text-center">
                        <p>No data available.</p>
                    </div>
                `;
            }

            $("#folder-list").html(html);
        },
        error: function (xhr) {
            alert("Error fetching data.");
            console.error(xhr.responseText);
        }
    });
}

$(document).on("click", ".document-folder", function () {
    const doc = $(this).data("doc");
    currentDocumentId = doc.id;
    currentDocument = doc;

    $("#fileBackButton").hide();
    $(".list-box").addClass("d-none");
    $("#folder-details").removeClass("d-none");

    const folderFields = {
        proposal: "Proposal",
        order: "Travel Order/Office Order",
        special_order: "Special Order",
        invitation_letter: "Invitation Letter",
        attendance_monitoring: "Attendance Monitoring",
        certificate_attendance: "Certificate of Attendance",
        training_evaluation: "Training Evaluation",
        client_satisfaction: "Client Satisfaction",
        impact_assessment: "Impact Assessment",
        needs_assessment: "Needs Assessment"
    };

    let html = "";

    for (let key in folderFields) {
        if (doc[key]) {
            html += `
                <div class="tile text-center mb-4 file-section-folder"
                    data-section="${key}"
                    onmouseover="openFolderHover(this)" 
                    onmouseout="closeFolderHover(this)">
                    <i class="fas fa-folder fa-6x text-warning"></i>
                    <div class="mt-2 text-truncate d-inline-block w-75" title="${folderFields[key]}">
                        ${folderFields[key]}
                    </div>
                </div>`;
        }
    }

    if (!html) {
        html = `
            <div class="no-record-message w-100 text-center">
                <p>No files available.</p>
            </div>`;
    }

    let submissionTypeDisplay = "N/A";
    if (doc.submission_type === "individual") {
        submissionTypeDisplay = "Individual Extension Services";
        $("#serviceTypeRow").hide();
        $("#sdgRow").hide();
    } else if (doc.submission_type === "group") {
        submissionTypeDisplay = "Unit/Department Extension Services";
        $("#serviceTypeRow").show();
        $("#sdgRow").show();
    }

    let serviceTypeDisplay = "N/A";
    if (doc.service_type === "outreach") {
        serviceTypeDisplay = "Outreach";
    } else if (doc.service_type === "project") {
        serviceTypeDisplay = "Long-term Project";
    }

    let formattedDate = "N/A";
    if (doc.date) {
        const dateObj = new Date(doc.date);
        if (!isNaN(dateObj)) {
            const mm = String(dateObj.getMonth() + 1).padStart(2, '0');
            const dd = String(dateObj.getDate()).padStart(2, '0');
            const yyyy = dateObj.getFullYear();
            formattedDate = `${mm}/${dd}/${yyyy}`;
        }
    }

    $("#folder-title").text(doc.title || 'N/A');
    $("#folder-submission_type").text(submissionTypeDisplay);
    $("#folder-service_type").text(serviceTypeDisplay);
    $("#folder-clients").text(doc.clients || 'N/A');
    $("#folder-date").text(formattedDate);
    $("#folder-role").text(doc.role || 'N/A');
    $("#folder-sdgs").text(doc.sdgs || 'N/A');
    $("#folder-points").text(doc.points || 'N/A');
    $("#folder-status").text(doc.status || 'N/A');

    $("#folder-list").html(html);
    const truncatedTitle = doc.title.length > 30 ? doc.title.slice(0, 30) + "..." : doc.title;
    $("#pageTitle").text(truncatedTitle).attr("title", doc.title);

    $("#backButton").show();
    currentView = "documentContents";
});

let currentView = "facultyDocuments";

$("#backButton").click(function () {
    if (currentView === "documentContents" && currentFacultyId) {
        currentView = "facultyDocuments";
        $("#pageTitle").text(currentFacultyName).removeAttr("title");

        $(".list-box").removeClass("d-none");
        $("#folder-details").addClass("d-none");

        $.ajax({
            url: "{{ route('coordinator.services.faculty.documents') }}",
            type: "POST",
            data: {
                faculty_id: currentFacultyId,
                _token: "{{ csrf_token() }}"
            },
            success: function (response) {
                let html = "";

                if (response.length > 0) {
                    response.forEach(function (doc) {
                        const subtitle = doc.submission_type === 'group' && doc.department 
                            ? `${doc.department} Unit` 
                            : '';

                        html += `
                            <div class="tile text-center mb-4 document-folder" 
                                data-doc='${JSON.stringify(doc)}'
                                onmouseover="openFolderHover(this)" 
                                onmouseout="closeFolderHover(this)">
                                <i class="fas fa-folder fa-6x text-warning folder-icon"></i>
                                <div class="mt-2 text-truncate d-inline-block w-75" title="${doc.title}">
                                    ${doc.title}
                                </div>
                                ${subtitle ? `<div class="text-muted" style="font-size: 0.875rem;">${subtitle}</div>` : ''}
                            </div>`;
                    });
                } else {
                    html = `<div class="no-record-message w-100 text-center">
                                <p>No data available.</p>
                            </div>`;
                }

                $("#folder-list").html(html);
            },
            error: function (xhr) {
                alert("Error loading documents.");
                console.error(xhr.responseText);
            }
        });

    } else {
        currentView = "facultyList";
        goBackToList(); 
    }

    if (currentView === "facultyList") {
        $("#backButton").hide();
    } else {
        $("#backButton").show();
    }
});

let currentDocumentId = null;

$(document).on("click", ".file-section-folder", function () {
    const documentId = currentDocumentId;
    const sectionKey = $(this).data("section");

    const sectionLabel = $(this).text().trim();
    $("#pageTitle").text(sectionLabel);
    $("#fileBackButton").show(); 
    $("#backButton").hide();  
    currentView = "sectionFiles";

    $.ajax({
        url: "{{ route('coordinator.services.section.files') }}",
        type: "POST",
        data: {
            document_id: documentId,
            section: sectionKey,
            _token: "{{ csrf_token() }}"
        },
        success: function (files) {
            let html = "";

            if (files.length > 0) {
                html += `<div class="d-flex flex-wrap gap-3" id="file-wrapper">`;

                files.forEach(file => {
                    const fileUrl = file.path;
                    const fileName = file.name || 'Untitled File';
                    const isImage = /\.(jpg|jpeg|png|gif|bmp|webp)$/i.test(file.path);

                    html += `
                            <div class="file-card text-center p-2 rounded shadow-sm h-100 position-relative" data-file-path="${file.path}">
                                ${isImage ? `
                                    <div class="file-thumb-wrapper mb-2">
                                        <img src="${fileUrl}" alt="${fileName}" class="file-thumb" style="width: 100%; height: 100px; object-fit: cover; cursor: pointer;" onclick="previewFile('${fileUrl}')" />
                                    </div>
                                ` : `
                                    <div class="file-icon-wrapper mb-2" onclick="previewFile('${fileUrl}', '${fileName}')">
                                        <i class="${getFileIcon(file.path)} fa-2x text-secondary"></i>
                                    </div>
                                `}
                                <div class="d-flex justify-content-between align-items-center px-1">
                                    <div class="file-name small text-truncate me-1" title="${fileName}">
                                        ${truncateName(fileName)}
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border-0" type="button" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="${fileUrl}" download>Download</a></li>
                                            <li><button class="dropdown-item text-danger" onclick="deleteFile('${file.path}')">Delete</button></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                    `;
                });

                html += `</div>`;
            } else {
                html = `<div class="no-record-message w-100 text-center"><p>No files available.</p></div>`;
            }

            $("#folder-list").html(html);
        },
        error: function (xhr) {
            alert("Failed to load files.");
            console.error(xhr.responseText);
        }
    });
});

function truncateName(name, maxLength = 15) {
    return name.length > maxLength ? name.slice(0, maxLength) + '...' : name;
}

function getFileIcon(filePath) {
    const ext = filePath.split('.').pop().toLowerCase();
    switch (ext) {
        case 'pdf': return 'fas fa-file-pdf text-danger';
        case 'doc':
        case 'docx': return 'fas fa-file-word text-primary';
        case 'xls':
        case 'xlsx': return 'fas fa-file-excel text-success';
        case 'jpg':
        case 'jpeg':
        case 'png':
        case 'gif':
        case 'bmp':
        case 'webp': return 'fas fa-file-image text-warning';
        default: return 'fas fa-file-alt text-secondary';
    }
}

function previewFile(url, name = '') {
    window.open(url, '_blank');
}

function deleteFile(path) {
    alert(`Delete logic for: ${path}`);
}

let currentDocument = null;

$("#fileBackButton").click(function () {
    if (currentView === "sectionFiles" && currentDocumentId) {
        currentView = "documentContents";
        $("#fileBackButton").hide();
        $("#backButton").show();

        const doc = currentDocument;

        const folderFields = {
            proposal: "Proposal",
            order: "Travel Order/Office Order",
            special_order: "Special Order",
            invitation_letter: "Invitation Letter",
            attendance_monitoring: "Attendance Monitoring",
            certificate_attendance: "Certificate of Attendance",
            training_evaluation: "Training Evaluation",
            client_satisfaction: "Client Satisfaction",
            impact_assessment: "Impact Assessment",
            needs_assessment: "Needs Assessment"
        };

        let html = "";

        for (let key in folderFields) {
            if (doc[key]) {
                html += `
                    <div class="tile text-center mb-4 file-section-folder"
                        data-section="${key}"
                        onmouseover="openFolderHover(this)" 
                        onmouseout="closeFolderHover(this)">
                        <i class="fas fa-folder fa-6x text-warning"></i>
                        <div class="mt-2 text-truncate d-inline-block w-75" title="${folderFields[key]}">
                            ${folderFields[key]}
                        </div>
                    </div>`;
            }
        }

        if (!html) {
            html = `
                <div class="no-record-message w-100 text-center">
                    <p>No files available.</p>
                </div>`;
        }

        $("#folder-list").html(html);
        const truncatedTitle = doc.title.length > 30 ? doc.title.slice(0, 30) + "..." : doc.title;
        $("#pageTitle").text(truncatedTitle).attr("title", doc.title);
    }
});

</script>
@endsection
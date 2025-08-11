<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CESO Monitoring System</title>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="{{ asset('css/faculty.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('faculty.dashboard') }}">
            <img src="{{ asset('images/ceso_logo1.png') }}" alt="CESO Logo" height="50">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('faculty.dashboard') ? 'active-link' : '' }}" href="{{ route('faculty.dashboard') }}">HOME</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-danger text-white px-3" href="{{ route('logout') }}">LOGOUT</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div id="notification-bar" class="notification-bar d-none"></div>

<div class="container-fluid mt-3">
    <div class="container-fluid">
        <div class="row vh-85 g-0">
            <div class="col d-flex justify-content-center align-items-start" style="flex: 0 0 20.8333%; max-width: 20.8333%;">
                <div class="sidebar">
                    <div class="profile" id="profile-box">
                        <div class="info-box">
                            <h6><strong id="profile-name">{{ session('user') }}</strong></h6>
                            <p><strong>ID:</strong> <span id="profile-id">{{ session('faculty_id') }}</span></p>
                            <p><strong>Phone Number:</strong> <span id="profile-phone">{{ session('phone_number') }}</span></p>
                            <p><strong>Email:</strong> <span id="profile-email">{{ session('email') }}</span></p>
                            <p><strong>College:</strong> <span id="profile-college">{{ session('college') }}</span></p>
                            <p><strong>Department:</strong> <span id="profile-department">{{ session('department') }}</span></p>
                            <p><strong>Age:</strong> <span id="profile-age">{{ session('age') }}</span></p>
                            <p><strong>Sex:</strong> <span id="profile-sex">{{ session('sex') }}</span></p>
                            <p><strong>Years of Service:</strong> <span id="profile-service">{{ session('service_years') }}</span></p>
                            <p><strong>Academic Ranking:</strong> <span id="profile-rank">{{ session('academic_rank') }}</span></p>
                            <button class="edit-btn" data-bs-toggle="modal" data-bs-target="#editProfileModal">Edit</button>
                        </div>
                    </div>
                    <div class="button-container">
                        <button class="btn btn-light add-filter-btn" data-bs-target="#extensionModal">
                            <i class="fas fa-plus"></i> Add Extension Service
                        </button>
                        <button class="btn btn-light add-filter-btn" data-bs-toggle="modal" data-bs-target="#AddFileModal" style="display: none;">
                            <i class="fas fa-plus"></i>
                        </button>
                        <!--<button class="btn btn-light filter-btn" data-college="CAS">CAS</button>
                        <button class="btn btn-light filter-btn" data-college="CME">CME</button>
                        <button class="btn btn-light filter-btn" data-college="COE">COE</button>-->
                    
                        <div id="folder-details" class="d-none">
                            <div class="info-box">
                                <p><strong>Title:</strong> <span id="folder-title"></span></p>
                                <p><strong>Service Type:</strong> <span id="folder-service_type"></span></p>
                                <p><strong>Date:</strong> <span id="folder-date"></span></p>
                                <p><strong>Role:</strong> <span id="folder-role"></span></p>
                                <p><strong>Points:</strong> <span id="folder-points"></span></p>
                                <p><strong>Status:</strong> <span id="folder-status"></span></p>
                                <button class="editFolderBtn" data-bs-toggle="modal" data-bs-target="#">Edit</button> 
                                <div class="progress mt-3" style="margin-bottom: 12px;">
                                    <div id="uploadProgressBar" class="progress-bar" style="width: 0%; background-color: green;" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div id="folder-files"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-1 d-flex align-items-center justify-content-center">
                <div class="divider"></div>
            </div>

            <div class="col d-flex justify-content-center align-items-center" style="flex: 0 0 70.8333%; max-width: 70.8333%;">
                <div class="lists w-100 p-3 d-flex flex-column position-relative">
                    <div class="container">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                            <h2 class="mb-0 d-flex align-items-center" id="page-title">
                                List of Extension Services
                            </h2>

                            <div class="d-flex align-items-center gap-2 mb-3">
                                <button class="btn btn-outline-primary" id="toggleViewBtn" onclick="toggleView()">Folder View</button>
                                <div class="d-flex" id="searchFolder">
                                    <input type="text" id="searchExtension" class="form-control me-2 custom-search" placeholder="Search">
                                    <button class="btn btn-primary" id="searchButton">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        @php
                            $activeTab = request('tab', 'individual'); // default to 'individual'
                        @endphp

                        <div id="folder-grid" class="folder-list-view">
                            <div id="document-folders" class="d-none">
                                {{-- Folder content will be injected by JS here --}}
                            </div>
                            <div class="folder_container">

                                {{-- Tabs + Pagination Side-by-Side --}}
                                <div id="tabs-and-pagination" class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                                    {{-- Nav Tabs --}}
                                    <ul class="nav nav-tabs" id="extensionTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link {{ $activeTab === 'individual' ? 'active' : '' }}" id="individual-tab"
                                                href="{{ request()->fullUrlWithQuery(['tab' => 'individual']) }}" data-tab-link>Individual</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link {{ $activeTab === 'department' ? 'active' : '' }}" id="department-tab"
                                                href="{{ request()->fullUrlWithQuery(['tab' => 'department']) }}" data-tab-link>Unit/Department</a>
                                        </li>
                                    </ul>

                                    {{-- Pagination Controls --}}
                                    <div class="pagination-controls d-flex align-items-center gap-2">
                                        @if($activeTab === 'department')
                                            {{-- Department Pagination --}}
                                            <nav>
                                                <ul class="pagination mb-0">
                                                    <li class="page-item {{ $groupDocs->onFirstPage() ? 'disabled' : '' }}">
                                                        <a class="page-link" href="{{ $groupDocs->url(1) }}&tab=department">«</a>
                                                    </li>
                                                    <li class="page-item {{ $groupDocs->onFirstPage() ? 'disabled' : '' }}">
                                                        <a class="page-link" href="{{ $groupDocs->previousPageUrl() }}&tab=department">‹</a>
                                                    </li>
                                                    <li class="page-item active"><span class="page-link">{{ $groupDocs->currentPage() }}</span></li>
                                                    <li class="page-item {{ !$groupDocs->hasMorePages() ? 'disabled' : '' }}">
                                                        <a class="page-link" href="{{ $groupDocs->nextPageUrl() }}&tab=department">›</a>
                                                    </li>
                                                    <li class="page-item {{ !$groupDocs->hasMorePages() ? 'disabled' : '' }}">
                                                        <a class="page-link" href="{{ $groupDocs->url($groupDocs->lastPage()) }}&tab=department">»</a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        @else
                                            {{-- Individual Pagination --}}
                                            <nav>
                                                <ul class="pagination mb-0">
                                                    <li class="page-item {{ $individualDocs->onFirstPage() ? 'disabled' : '' }}">
                                                        <a class="page-link" href="{{ $individualDocs->url(1) }}&tab=individual">«</a>
                                                    </li>
                                                    <li class="page-item {{ $individualDocs->onFirstPage() ? 'disabled' : '' }}">
                                                        <a class="page-link" href="{{ $individualDocs->previousPageUrl() }}&tab=individual">‹</a>
                                                    </li>
                                                    <li class="page-item active"><span class="page-link">{{ $individualDocs->currentPage() }}</span></li>
                                                    <li class="page-item {{ !$individualDocs->hasMorePages() ? 'disabled' : '' }}">
                                                        <a class="page-link" href="{{ $individualDocs->nextPageUrl() }}&tab=individual">›</a>
                                                    </li>
                                                    <li class="page-item {{ !$individualDocs->hasMorePages() ? 'disabled' : '' }}">
                                                        <a class="page-link" href="{{ $individualDocs->url($individualDocs->lastPage()) }}&tab=individual">»</a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        @endif
                                    </div>
                                </div>

                                {{-- Tab Content --}}
                                <div class="tab-content mt-3" id="extensionTabContent">
                                    {{-- Individual Tab --}}
                                    <div class="tab-pane fade {{ $activeTab === 'individual' ? 'show active' : '' }}" id="individual" role="tabpanel">
                                        @if($individualDocs->count())
                                            <h5 class="mb-3">Individual Extension Services</h5>
                                            <div class="service-folders row mb-4" id="individual-folders">
                                                @foreach ($individualDocs as $document)
                                                    @include('folder', ['document' => $document])
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Department Tab --}}
                                    <div class="tab-pane fade {{ $activeTab === 'department' ? 'show active' : '' }}" id="department" role="tabpanel">
                                        @if($groupDocs->count())
                                            <h5 class="mb-3">Unit/Department Extension Services</h5>
                                            <div class="service-folders row mb-4" id="group-folders">
                                                @foreach ($groupDocs as $document)
                                                    @include('folder', ['document' => $document])
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if (auth()->check() && auth()->user()->first_login)
<!-- First Login Modal -->
<div class="modal fade" id="firstLoginModal" tabindex="-1" aria-labelledby="firstLoginModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('faculty.first-login.change-password') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Change Your Password</h5>
        </div>
        <div class="modal-body">
          <p>This is your first login. Please set a new password to continue.</p>

          <div class="mb-3">
            <label for="new_password" class="form-label">New Password</label>
            <div class="position-relative">
              <input type="password" name="new_password" class="form-control pe-5" id="new_password" required>
              <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-3" style="cursor: pointer;" onclick="togglePassword('new_password', this)"></i>
            </div>
          </div>

          <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirm Password</label>
            <div class="position-relative">
              <input type="password" name="confirm_password" class="form-control pe-5" id="confirm_password" required>
              <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-3" style="cursor: pointer;" onclick="togglePassword('confirm_password', this)"></i>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save New Password</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const modal = new bootstrap.Modal(document.getElementById('firstLoginModal'));
    modal.show();
  });

  function togglePassword(fieldId, icon) {
    const input = document.getElementById(fieldId);
    if (input.type === "password") {
      input.type = "text";
      icon.classList.remove('bi-eye-slash');
      icon.classList.add('bi-eye');
    } else {
      input.type = "password";
      icon.classList.remove('bi-eye');
      icon.classList.add('bi-eye-slash');
    }
  }
</script>
@endif

<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="max-width: 600px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <button type="button" class="btn btn-secondary w-100" data-bs-toggle="modal" data-bs-target="#editAccountModal">
                        Edit Account
                    </button>
                </div>
                <form id="editProfileForm" action="{{ route('faculty.update') }}" method="POST">
                    @csrf
                    <h6 class="text-center mb-3"><strong>Edit Information</strong></h6>
                    <div class="mb-2">
                        <label for="lastName" class="form-label">Last Name:</label>
                        <input type="text" class="form-control" id="lastName" name="last_name" required>
                    </div>
                    <div class="mb-2">
                        <label for="firstName" class="form-label">First Name:</label>
                        <input type="text" class="form-control" id="firstName" name="first_name" required>
                    </div>
                    <div class="mb-2">
                        <label for="middleName" class="form-label">Middle Name:</label>
                        <input type="text" class="form-control" id="middleName" name="middle_name">
                    </div>
                    <div class="mb-2">
                        <label for="facultyID" class="form-label">Faculty ID:</label>
                        <input type="text" class="form-control" id="facultyID" name="faculty_id" readonly required>
                    </div>
                    <div class="mb-2">
                        <label for="facultyNumber" class="form-label">Phone Number:</label>
                        <input type="text" class="form-control" id="facultyNumber" name="phone_number" required>
                    </div>
                    <div class="mb-2">
                        <label for="facultyCollege" class="form-label">College:</label>
                        <input type="text" class="form-control" id="facultyCollege" name="college" required>
                    </div>
                    <div class="mb-2">
                        <label for="facultyDepartment" class="form-label">Department:</label>
                        <input type="text" class="form-control" id="facultyDepartment" name="department" required>
                    </div>
                    <div class="mb-2">
                        <label for="facultyAge" class="form-label">Age:</label>
                        <input type="text" class="form-control" id="facultyAge" name="age" required>
                    </div>
                    <div class="mb-2">
                        <label for="facultySex" class="form-label">Sex:</label>
                        <input type="text" class="form-control" id="facultySex" name="sex" required>
                    </div>
                    <div class="mb-2">
                        <label for="facultyService" class="form-label">Years of Service:</label>
                        <input type="text" class="form-control" id="facultyService" name="service_years" required>
                    </div>
                    <div class="mb-2">
                        <label for="facultyRank" class="form-label">Academic Ranking:</label>
                        <input type="text" class="form-control" id="facultyRank" name="academic_rank" required>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editAccountModal" tabindex="-1" aria-labelledby="editAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editAccountModalLabel">Edit Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label for="username" class="form-label">Username:</label>
                    <input type="text" class="form-control" id="username" name="username" required readonly form="editProfileForm">
                </div>
                <div class="mb-2">
                    <label for="currentPassword" class="form-label">Current Password:</label>
                    <div class="position-relative">
                        <input type="password" class="form-control" id="currentPassword" name="current_password" form="editProfileForm">
                        <i class="fa fa-eye-slash toggle-password" data-target="currentPassword" style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer;"></i>
                    </div>
                </div>
                <div class="mb-2">
                    <label for="newPassword" class="form-label">New Password:</label>
                    <div class="position-relative">
                        <input type="password" class="form-control" id="newPassword" name="new_password" form="editProfileForm">
                        <i class="fa fa-eye-slash toggle-password" data-target="newPassword" style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer;"></i>
                    </div>
                </div>
                <div class="mb-2">
                    <label for="confirmPassword" class="form-label">Confirm Password:</label>
                    <div class="position-relative">
                        <input type="password" class="form-control" id="confirmPassword" name="new_password_confirmation" form="editProfileForm">
                        <i class="fa fa-eye-slash toggle-password" data-target="confirmPassword" style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer;"></i>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="submitEditAccount">Submit</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="extensionModal" tabindex="-1" aria-labelledby="extensionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="extensionModalLabel">Add Extension Services</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="extensionForm" method="POST" action="{{ route('faculty.documents.store') }}">
                    @csrf

                    <div class="mb-2">
                        <label for="submission_type" class="form-label">Community Extension Involvement Type:</label>
                        <select class="form-control" name="submission_type" id="submission_type" required>
                            <option selected disabled>Choose Community Extension Involvement Type</option>
                            <option value="individual">Individual Community Extension Involvement</option>
                            <option value="group">Unit/Department Community Extension Involvement</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label for="service_type" class="form-label">Type of Extension Service:</label>
                        <select class="form-control" name="service_type" id="service_type" disabled required>
                            <option selected disabled>Choose type of extension service</option>
                            <option value="outreach">Outreach</option>
                            <option value="project">Long-term Project</option>
                        </select>
                    </div>

                    <div class="mb-2 faculty-members" style="display: none;">
                        <label for="faculty_members" class="form-label">Faculty Members:</label>

                        <div class="faculty-member mb-2 d-flex align-items-center gap-2">
                            <input type="text" class="form-control" id="facultyName0" name="faculty_members[0][name]" readonly>
                            <select class="form-control faculty-role-select" id="facultyRole0" name="faculty_members[0][role]" required>
                                <option value="" disabled>Choose Role</option>
                                <option value="project_leader">Project Leader</option>
                                <option value="co-implementer">Project Co-Implementer</option>
                                <option value="organizer">Organizer/Consultant/Coordinator</option>
                                <option value="unit_resource_speaker">Resource Speaker/Lecturer</option>
                                <option value="unit_facilitator">Facilitator</option>
                            </select>
                            <input type="text" class="form-control faculty-points" name="faculty_members[0][points]" readonly style="width: 80px;" placeholder="Points">
                            <input type="hidden" id="facultyId0" name="faculty_members[0][id]">
                        </div>

                        <div id="faculty-members-container"></div>

                        <div class="d-flex gap-2 mt-2">
                            <button type="button" class="btn btn-secondary" id="add-faculty-member">Add Faculty</button>
                            <button type="button" class="btn btn-info" id="populate-department">Auto-fill Department</button>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="title" class="form-label">Title:</label>
                        <input type="text" class="form-control" name="title" id="title" placeholder="Enter Title" disabled required>
                    </div>

                    <div class="mb-2">
                        <label for="clients" class="form-label">Number of Client:</label>
                        <input type="number" class="form-control" name="clients" id="clients" placeholder="Enter Number of Client" min="0" disabled required>
                    </div>

                    <div class="mb-2">
                        <label for="date" class="form-label">Date:</label>
                        <input type="date" class="form-control" name="date" id="date" disabled required>
                    </div>

                    <div class="mb-2">
                        <label for="college_submitted" class="form-label">College to submit to:</label>
                        <select class="form-control" id="college_submitted" name="college_submitted" disabled required>
                            <option selected disabled>Choose College to submit to</option>
                            <option value="cas">CAS</option>
                            <option value="cme">CME</option>
                            <option value="coe">COE</option>
                            <option value="Graduate School">Graduate School</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label for="student" class="form-label">Number of Student Extensionist Involved:</label>
                        <input type="number" class="form-control" name="student" id="student" placeholder="Enter Number of Sudent" min="0" disabled required>
                    </div>

                    <div class="mb-2" id="nature-container">
                        <label for="nature" class="form-label">Nature of Involvement in Various Community Extension Services:</label>
                        <select class="form-control" name="nature" id="nature" disabled required>
                            <option selected disabled>Choose the Nature of Involvement</option>
                            <option value="chairmanship">Chairmanship of Working Committees</option>
                            <option value="membership">Membership of Working Committee</option>
                            <option value="advisorship">Advisorship of Student Organizations/Special Assignment as Trainer/Coach</option>
                            <option value="oic">OIC Function</option>
                            <option value="judge">Judging Academic Extra-Curricular Activities</option>
                            <option value="resource_generation">Resource Generation</option>
                            <option value="chair_member">Chair/Membership in Committees</option>
                            <option value="facilitation_linkages">Facilitation of Linkages</option>
                            <option value="training_director">Training Director/Coordinator</option>
                            <option value="resource_speaker">Resource Speaker/Trainer</option>
                            <option value="facilitator">Facilitator/Moderator</option>
                            <option value="reactor">Reactor/Panel Member</option>
                            <option value="technical">Technical Assistance</option>
                            <option value="guest_speaker">Commencement/Guest Speaker</option>
                        </select>
                    </div>

                    <div class="mb-2" id="secondaryContainer" style="display: none;">
                        <label for="secondarySelect" class="form-label" id="secondaryLabel">Level of Involvement:</label>
                        <select class="form-control" name="secondary" id="secondarySelect" required></select>
                    </div>

                    <div class="mb-2" id="daysContainer" style="display: none;">
                        <label for="oicDays" class="form-label">Number of Days:</label>
                        <input type="number" class="form-control" name="oic_days" id="oicDays" min="1">
                        <div class="invalid-feedback" id="oicDaysError" style="display: none;">
                            Please enter a valid number greater than 0.
                        </div>
                    </div>

                    <div class="mb-2" id="pointsContainer">
                        <label for="pointsOutput" class="form-label">Points:</label>
                        <input type="text" class="form-control" name="points" id="pointsOutput" readonly disabled>
                    </div>

                    <div class="d-flex justify-content-center mt-3">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@php
    $sdgs = [
        1 => 'No Poverty',
        2 => 'Zero Hunger',
        3 => 'Good Health',
        4 => 'Quality Education',
        5 => 'Gender Equality',
        6 => 'Clean Water',
        7 => 'Affordable Energy',
        8 => 'Decent Work',
        9 => 'Industry Innovation',
        10 => 'Reduced Inequalities',
        11 => 'Sustainable Cities',
        12 => 'Responsible Consumption',
        13 => 'Climate Action',
        14 => 'Life Below Water',
        15 => 'Life on Land',
        16 => 'Peace and Justice',
        17 => 'Partnerships',
    ];
@endphp

<div class="modal fade" id="sdgModal" tabindex="-1" aria-labelledby="sdgModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Sustainable Development Goals</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p> Select one or more Sustainable Development Goals (SDGs) that your extension service contributes to:</p>
                <div class="d-flex flex-wrap sdg-grid">
                    @foreach ($sdgs as $i => $sdgName)
                        <div class="sdg-item mb-3">
                            <div class="sdg-tile" data-sdg="{{ $i }}">
                                <img src="{{ asset('images/sdgs/sdg' . $i . '.png') }}" alt="SDG {{ $i }}">
                                <div class="sdg-label">{{ $sdgName }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-end mt-3">
                    <button type="button" class="btn btn-success" id="confirmSDGSelection">Confirm Selection</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="fileUploadModal" tabindex="-1" aria-labelledby="fileUploadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="fileUploadModalLabel">Upload Files</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="uploadForm" enctype="multipart/form-data">
                    <input type="hidden" id="documentIdInput" name="documentId">
                    <input type="hidden" id="sectionNameInput" name="sectionName">
                    <input type="file" class="form-control" id="fileInput" name="files[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" style="display:none;">
                    
                    <div id="dragArea" class="border-dashed p-4 text-center">
                        <p>Click or Drag & Drop Files Here</p>
                    </div>
                    
                    <div id="filePreview" class="mt-3"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" form="uploadForm" class="btn btn-primary">Upload</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="AddFileModal" tabindex="-1" aria-labelledby="AddFileModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="AddFileModalLabel">Upload Files</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="uploadForm" enctype="multipart/form-data">
                    <input type="hidden" id="documentIdInput" name="documentId">
                    <input type="hidden" id="sectionNameInput" name="sectionName">
                    <input type="file" class="form-control" id="fileInput" name="files[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" style="display:none;">
                    
                    <div id="dragArea" class="border-dashed p-4 text-center">
                        <p>Click or Drag & Drop Files Here</p>
                    </div>
                    
                    <div id="filePreview" class="mt-3"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" form="uploadForm" class="btn btn-primary">Upload</button>
            </div>
        </div>
    </div>
</div>

<div id="filePreviewModal" class="preview-modal d-none" onclick="closePreview()">
    <span class="close-btn" onclick="closePreview(event)">×</span>
    <img id="previewImage" src="" alt="Preview" class="d-none" />
    <iframe id="previewDoc" src="" frameborder="0" class="d-none" style="width: 100%; height: 90vh;"></iframe>
</div>

<div class="modal fade" id="rejectionCommentModal" tabindex="-1" aria-labelledby="rejectionCommentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rejection Reason</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="rejectionCommentText" class="text-danger"></p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" id="resubmitBtn">Resubmit</button>
            </div>
        </div>
    </div>
</div>

<div id="loading-overlay" class="loading-overlay d-none">
    <div class="spinner-border text-light" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const toggles = document.querySelectorAll(".toggle-password");

    toggles.forEach(function (toggle) {
        const inputId = toggle.getAttribute("data-target");
        const input = document.getElementById(inputId);

        toggle.addEventListener("click", function () {
            if (input.type === "password") {
                input.type = "text";
                toggle.classList.remove("fa-eye-slash");
                toggle.classList.add("fa-eye");
            } else {
                input.type = "password";
                toggle.classList.remove("fa-eye");
                toggle.classList.add("fa-eye-slash");
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab') || 'individual';
    const tabTrigger = document.querySelector(`#${activeTab}-tab`);
    if (tabTrigger) {
        new bootstrap.Tab(tabTrigger).show();
    }

    document.querySelectorAll('[data-tab-link]').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const tab = this.id.replace('-tab', '');
            const url = new URL(window.location);
            url.searchParams.set('tab', tab);
            url.searchParams.delete('individual_page');
            url.searchParams.delete('group_page');
            window.location.href = url;
        });
    });
});

let isListView = true;

function toggleView() {
    const folderGrid = document.getElementById('folder-grid');
    const toggleBtn = document.getElementById('toggleViewBtn');

    isListView = !isListView;

    if (isListView) {
        folderGrid.classList.add('folder-list-view');
        toggleBtn.textContent = "Folder View";
    } else {
        folderGrid.classList.remove('folder-list-view');
        toggleBtn.textContent = "List View";
    }
}

function showNotification(message, type) {
    let notificationBar = $("#notification-bar");
    notificationBar.text(message);
    notificationBar.removeClass("d-none").css("top", "10px");

    setTimeout(function() {
        notificationBar.css("top", "-50px");
    }, 3000);
}

document.addEventListener("DOMContentLoaded", function () {
    const dateInput = document.getElementById("date");

    dateInput.addEventListener("focus", function () {
        this.showPicker();
    });
});

$(document).ready(function() {
    $(".profile").hover(
        function() { 
            if (!$(".profile").hasClass("no-hover")) {
                $(".edit-btn", this).fadeIn(200); 
            }
        },
        function() { 
            if (!$(".profile").hasClass("no-hover")) {
                $(".edit-btn", this).fadeOut(200); 
            }
        }
    );
});

$(document).ready(function () {
    $(".edit-btn").click(function () {
        console.log("Edit button clicked, fetching profile data...");

        $.ajax({
            url: "/faculty/profile",
            type: "GET",
            dataType: "json",
            success: function (response) {
                console.log("Profile Data:", response);
                
                if (response.error) {
                    console.error("Error:", response.error);
                    return;
                }

                $("#lastName").val(response.last_name);
                $("#firstName").val(response.first_name);
                $("#middleName").val(response.middle_name);
                $("#facultyID").val(response.faculty_id);
                $("#facultyNumber").val(response.phone_number);
                $("#facultyCollege").val(response.college);
                $("#facultyDepartment").val(response.department);
                $("#facultyAge").val(response.age);
                $("#facultySex").val(response.sex);
                $("#facultyService").val(response.service_years);
                $("#facultyRank").val(response.academic_rank);
                $("#username").val(response.username);

                $("#editProfileModal").modal("show");
            },
            error: function (xhr) {
                console.error("Error fetching profile data:", xhr.responseText);
            }
        });
    });
});

$(document).ready(function () {
    $("#editProfileForm").submit(function (event) {
        event.preventDefault();

        let formData = $(this).serialize();

        $.ajax({
            url: "{{ route('faculty.update') }}",
            type: "POST",
            data: formData,
            success: function (response) {
                if (response.success) {
                    showNotification("Profile updated successfully!");
                    $("#editProfileModal").modal("hide");

                    const updated = response.updated;

                    $("#profile-name").text(updated.full_name);
                    $("#profile-id").text(updated.faculty_id);
                    $("#profile-phone").text(updated.phone_number);
                    $("#profile-email").text(updated.email ?? '');
                    $("#profile-college").text(updated.college);
                    $("#profile-department").text(updated.department);
                    $("#profile-age").text(updated.age);
                    $("#profile-sex").text(updated.sex);
                    $("#profile-service").text(updated.service_years);
                    $("#profile-rank").text(updated.academic_rank);
                } else {
                    showNotification(response.error || "An error occurred.");
                }
            },
            error: function (xhr) {
                console.error("Error updating profile:", xhr.responseText);
                showNotification("An error occurred while updating your profile.");
            }
        });
    });
});

$('#submitEditAccount').on('click', function () {
    const currentPassword = $('#currentPassword').val();
    const newPassword = $('#newPassword').val();
    const confirmPassword = $('#confirmPassword').val();
    const email = "{{ auth()->user()->email }}";

    if (newPassword !== confirmPassword) {
        showNotification('New passwords do not match.');
        return;
    }

    $.ajax({
        url: '{{ route("faculty.update.account") }}',
        method: 'POST',
        data: {
            email: "{{ auth()->user()->email }}",
            old_password: $('#currentPassword').val(),
            new_password: $('#newPassword').val(),
            new_password_confirmation: $('#confirmPassword').val(),
            _token: '{{ csrf_token() }}'
        },
        success: function (response) {
            showNotification(response.message);
            $('#editAccountModal').modal('hide');
            $('#currentPassword').val('');
            $('#newPassword').val('');
            $('#confirmPassword').val('');
        },
        error: function (xhr) {
            const res = xhr.responseJSON;
            showNotification(res.message || 'An error occurred.');
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchExtension');
    const searchButton = document.getElementById('searchButton');

    function searchFolders() {
        const query = searchInput.value.toLowerCase();
        const folders = document.querySelectorAll('.folder');

        folders.forEach(folder => {
            const title = folder.dataset.title.toLowerCase();
            if (title.includes(query)) {
                folder.parentElement.style.display = 'block';
            } else {
                folder.parentElement.style.display = 'none';
            }
        });
    }

    searchButton.addEventListener('click', function (e) {
        e.preventDefault();
        searchFolders();
    });

    searchInput.addEventListener('input', function () {
        searchFolders();
    });

    searchInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchFolders();
        }
    });
});

document.getElementById('submission_type').addEventListener('change', function () {
    const formElements = document.querySelectorAll('#extensionForm input, #extensionForm select, #extensionForm button');

    formElements.forEach(function (el) {
        if (el.id !== 'submission_type') {
            el.disabled = false;
        }
    });
});

let savedFormData = null;
let isGroupSubmission = false;

$(document).ready(function () {
    $(".add-filter-btn").on("click", function (e) {
        e.preventDefault();

        $.ajax({
            url: "/check-active-term",
            method: "GET",
            success: function (response) {
                if (response.exists) {
                    $("#extensionModal").modal("show");
                } else {
                    showNotification("The administrator has not set an active term yet.");
                }
            },
            error: function () {
                showNotification("An error occurred while checking the active term.");
            }
        });
    });

    $('#extensionModal').on('show.bs.modal', function () {
        $.ajax({
            url: "/faculty/profile",
            type: "GET",
            dataType: "json",
            success: function (response) {
                if (response.error) return;

                $("#facultyName0").val(response.first_name + " " + response.last_name);
                $("#facultyId0").val(response.faculty_id);
                $("#facultyRole0").val("project_leader");
            },
            error: function (xhr) {
                console.error("Error fetching profile for extension modal:", xhr.responseText);
            }
        });
    });

    $("#extensionForm").submit(function (event) {
        event.preventDefault();

        const isGroup = $("#submission_type").val() === "group";
        isGroupSubmission = isGroup;

        const groupRoleMap = {
            "project_leader": "Project Leader",
            "co-implementer": "Project Co-Implementer",
            "organizer": "Organizer/Consultant/Coordinator",
            "unit_resource_speaker": "Resource Speaker/Lecturer",
            "unit_facilitator": "Facilitator"
        };

        let formData = {
            submission_type: $("#submission_type").val(),
            title: $("#title").val(),
            date: $("#date").val(),
            clients: $("#clients").val(),
            college_submitted: $("#college_submitted").val(),
            student: parseInt($("#student").val()) || 0
        };

        if (isGroup) {
            formData.service_type = $("#service_type").val();
            formData.faculty_members = [];

            let leaderRoleKey = $("#facultyRole0").val();
            let leader = {
                id: $("#facultyId0").val(),
                role: groupRoleMap[leaderRoleKey] || "Leader",
                points: parseFloat($("#facultyRole0").closest('.faculty-member').find(".faculty-points").val() || 0)
            };
            if (leader.id) {
                formData.faculty_members.push(leader);
            }

            $("#faculty-members-container .faculty-member").each(function () {
                let facultyId = $(this).find(".faculty-id-input").val();
                let facultyRoleKey = $(this).find(".faculty-role-select").val();
                let facultyPoints = $(this).find(".faculty-points").val();

                if (facultyId) {
                    formData.faculty_members.push({
                        id: facultyId,
                        role: groupRoleMap[facultyRoleKey] || "Member",
                        points: parseFloat(facultyPoints || 0)
                    });
                }
            });

            formData.points = 0;
            savedFormData = formData;
            $("#sdgModal").modal("show");

        } else {
            const nature = $("#nature").val();
            const level = $("#secondarySelect").val();
            let roleDescription = "";

            if (nature === "chairmanship" || nature === "membership") {
                if (level === "University-Wide" || level === "College/Unit") {
                    roleDescription = `${level} ${nature} of Working Committees`;
                }
            } else if (nature === "advisorship") {
                roleDescription = "Advisorship of Student Organizations/Special Assignment as Trainer/Coach";
            } else if (nature === "oic") {
                const oicDays = $("#oicDays").val();
                roleDescription = `${oicDays} day(s) OIC Function`;
            } else if (nature === "judge") {
                roleDescription = "Judging Academic Extra-Curricular Activities";
            } else if (nature === "resource_generation") {
                roleDescription = "Resource Generation";
            } else if (nature === "chair_member" && level) {
                roleDescription = `${level} Chair/Membership in Committees`;
            } else if (nature === "facilitation_linkages" && level) {
                roleDescription = `${level} Facilitation of Linkages`;
            } else if (nature === "training_director" && level) {
                roleDescription = `${level} Training Director/Coordinator`;
            } else if (nature === "resource_speaker" && level) {
                roleDescription = `${level} Resource Speaker/Trainer`;
            } else if (nature === "facilitator" && level) {
                roleDescription = `${level} Facilitator/Moderator`;
            } else if (nature === "reactor" && level) {
                roleDescription = `${level} Reactor/Panel Member`;
            } else if (nature === "technical" && level) {
                roleDescription = `${level} Technical Assistance`;
            } else if (nature === "guest_speaker" && level) {
                roleDescription = `${level} Commencement/Guest Speaker`;
            } else {
                roleDescription = nature;
            }

            formData.role = roleDescription;
            formData.points = $("#pointsOutput").val();

            $.ajax({
                url: "/faculty/documents/store",
                type: "POST",
                data: JSON.stringify(formData),
                contentType: "application/json",
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                },
                success: function (response) {
                    showNotification(response.message);
                    $("#extensionModal").modal("hide");

                    const folderRow = document.querySelector("#individual-folders");
                    if (folderRow) {
                        const folder = createFolderCard(response.document);
                        folderRow.appendChild(folder);
                    }

                    $("#extensionForm")[0].reset();
                },
                error: function (xhr) {
                    console.error("Error submitting form:", xhr.responseText);
                }
            });
        }

        console.log("Submitting extension form:", formData);
    });
});

let selectedSDGs = [];

$(document).on("click", ".sdg-tile", function () {
    const sdg = parseInt($(this).data("sdg"));

    $(this).toggleClass("selected");

    if ($(this).hasClass("selected")) {
        selectedSDGs.push(sdg);
    } else {
        selectedSDGs = selectedSDGs.filter(id => id !== sdg);
    }
});

$("#confirmSDGSelection").on("click", function () {
    if (savedFormData) {
        savedFormData.sdgs = selectedSDGs;

        $.ajax({
            url: "/faculty/documents/store",
            type: "POST",
            data: JSON.stringify(savedFormData),
            contentType: "application/json",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
            },
            success: function (response) {
                showNotification(response.message);
                $("#extensionModal").modal("hide");
                $("#sdgModal").modal("hide");

                const sectionId = response.document.submission_type === "group"
                    ? "#group-folders" : "#individual-folders";

                const folderRow = document.querySelector(sectionId);
                if (folderRow) {
                    const folder = createFolderCard(response.document);
                    folderRow.appendChild(folder);
                }

                $("#extensionForm")[0].reset();
                $(".sdg-tile").removeClass("selected");
                selectedSDGs = [];
            },
            error: function (xhr) {
                console.error("Error submitting form:", xhr.responseText);
            }
        });
    }
});

document.getElementById('submission_type').addEventListener('change', function () {
    const isGroup = this.value === 'group';

    const facultyMembersDiv = document.querySelector('.faculty-members');

    setDefaultFacultyRoleAndPoints();

    const serviceTypeDiv = document.getElementById('service_type').closest('.mb-2');
    const natureContainer = document.getElementById('nature-container');
    const natureSelect = document.getElementById('nature');

    const secondaryContainer = document.getElementById('secondaryContainer');
    const secondarySelect = document.getElementById('secondarySelect');

    const daysContainer = document.getElementById('daysContainer');
    const pointsContainer = document.getElementById('pointsContainer');
    const pointsOutput = document.getElementById('pointsOutput');

    const clientInput = document.getElementById('client');

    pointsOutput.value = '';
    secondarySelect.innerHTML = '';
    document.getElementById('oicDays').value = '';
    secondaryContainer.style.display = 'none';
    daysContainer.style.display = 'none';

    if (isGroup) {
        facultyMembersDiv.style.display = 'block';

        serviceTypeDiv.style.display = 'block';

        natureContainer.style.display = 'none';
        natureSelect.setAttribute('disabled', 'disabled');
        natureSelect.removeAttribute('required');

        secondaryContainer.style.display = 'none';
        secondarySelect.setAttribute('disabled', 'disabled');
        secondarySelect.removeAttribute('required');
        
        pointsContainer.style.display = 'none';

        clientInput.removeAttribute('disabled');
        clientInput.setAttribute('required', 'required');

    } else {
        facultyMembersDiv.style.display = 'none';

        serviceTypeDiv.style.display = 'none';

        natureContainer.style.display = 'block';
        natureSelect.removeAttribute('disabled');
        natureSelect.setAttribute('required', 'required');

        secondaryContainer.style.display = 'block';
        secondarySelect.removeAttribute('disabled');
        secondarySelect.setAttribute('required', 'required');

        pointsContainer.style.display = 'block';
    }
});

const natureSelect = document.getElementById('nature');
const secondaryContainer = document.getElementById('secondaryContainer');
const secondarySelect = document.getElementById('secondarySelect');
const daysContainer = document.getElementById('daysContainer');
const oicDaysInput = document.getElementById('oicDays');
const pointsOutput = document.getElementById('pointsOutput');

const pointsMap = {
    chairmanship: {
        "University-Wide": 15,
        "College/Unit": 10
    },
    membership: {
        "University-Wide": 10,
        "College/Unit": 5
    },
    advisorship: 10,
    oic: "days",
    judge: 10,
    resource_generation: 3,
    chair_member: {
        "Local":10,
        "Regional": 15,
        "National": 20,
        "International": 30
    },
    facilitation_linkages: {
        "Local":10,
        "Regional": 15,
        "National": 20,
        "International": 30
    },
    training_director: {
        "Local":10,
        "Regional": 20,
        "National": 30,
        "International": 40
    },
    resource_speaker: {
        "Local":5,
        "Regional": 10,
        "National": 15,
        "International": 20
    },
    facilitator: {
        "Local":5,
        "Regional": 10,
        "National": 15,
        "International": 20
    },
    reactor: {
        "Local":5,
        "Regional": 10,
        "National": 15,
        "International": 20
    },
    technical: {
        "Local": 5,
        "Regional": 10,
        "National": 15,
        "International": 20
    },
    guest_speaker: {
        "Within Philippines - Elementary Level": 20,
        "Within Philippines - High School Level": 30,
        "Within Philippines - College Level": 40,
        "Outside Philippines": 50,
    }
};

natureSelect.addEventListener('change', function () {
    const selected = this.value;
    secondarySelect.innerHTML = '';
    pointsOutput.value = '';
    oicDaysInput.value = '';
    secondaryContainer.style.display = 'none';
    daysContainer.style.display = 'none';

    secondarySelect.required = false;
    oicDaysInput.required = false;

    if (pointsMap[selected] === "days") {
        daysContainer.style.display = 'block';
        oicDaysInput.required = true;
    } else if (typeof pointsMap[selected] === 'object') {
        secondaryContainer.style.display = 'block';
        secondarySelect.required = true;

        const defaultOption = document.createElement('option');
        defaultOption.textContent = "Select Level of Involvement";
        defaultOption.disabled = true;
        defaultOption.selected = true;
        secondarySelect.appendChild(defaultOption);

        Object.keys(pointsMap[selected]).forEach(option => {
            const opt = document.createElement('option');
            opt.value = option;
            opt.textContent = option;
            secondarySelect.appendChild(opt);
        });
    } else if (typeof pointsMap[selected] === 'number') {
        pointsOutput.value = pointsMap[selected];
    }
});

secondarySelect.addEventListener('change', function () {
    const nature = natureSelect.value;
    const sub = this.value;
    if (pointsMap[nature] && pointsMap[nature][sub]) {
        pointsOutput.value = pointsMap[nature][sub];
    } else {
        pointsOutput.value = '';
    }
});

oicDaysInput.addEventListener('input', function () {
    const days = parseInt(this.value);
    const error = document.getElementById('oicDaysError');
    if (isNaN(days) || days < 1) {
        error.style.display = 'block';
        pointsOutput.value = '';
    } else {
        error.style.display = 'none';
        pointsOutput.value = Math.floor((days / 2)) * 3;
    }
});

setDefaultFacultyRoleAndPoints();

function setDefaultFacultyRoleAndPoints() {
    const roleSelect = document.getElementById('facultyRole0');
    const pointsInput = document.querySelector('input[name="faculty_members[0][points]"]');

    const unitNaturePointsMap = {
        project_leader: 200,
        "co-implementer": 100,
        organizer: 60,
        unit_resource_speaker: 30,
        unit_facilitator: 15
    };

    roleSelect.value = "project_leader";
    pointsInput.value = unitNaturePointsMap["project_leader"];
    roleSelect.dispatchEvent(new Event('change'));
}

const unitNaturePointsMap = {
    project_leader: 200,
    "co-implementer": 100,
    organizer: 60,
    unit_resource_speaker: 30,
    unit_facilitator: 15
};

const roleSelect0 = document.getElementById('facultyRole0');
const pointsOutput0 = document.querySelector('input[name="faculty_members[0][points]"]');

roleSelect0.addEventListener('change', function () {
    pointsOutput0.value = unitNaturePointsMap[this.value] || '';
});

let selectedFacultyNames = [];

document.getElementById('add-faculty-member').addEventListener('click', function () {
    const container = document.getElementById('faculty-members-container');
    const index = container.children.length;

    const newFacultyMember = document.createElement('div');
    newFacultyMember.classList.add('faculty-member', 'mb-2', 'd-flex', 'align-items-center', 'gap-2');

    newFacultyMember.innerHTML = `
        <input type="text" class="form-control faculty-name-input" name="faculty_members[${index + 1}][name]" placeholder="Faculty Name" required>
        <select class="form-control faculty-role-select" name="faculty_members[${index + 1}][role]" required>
            <option value="" disabled selected>Choose Role</option>
            <option value="project_leader">Project Leader</option>
            <option value="co-implementer">Project Co-Implementer</option>
            <option value="organizer">Organizer/Consultant/Coordinator</option>
            <option value="unit_resource_speaker">Resource Speaker/Lecturer</option>
            <option value="unit_facilitator">Facilitator</option>
        </select>
        <input type="text" class="form-control faculty-points" name="faculty_members[${index + 1}][points]" readonly style="width: 80px;" placeholder="Points">
        <input type="hidden" class="faculty-id-input" name="faculty_members[${index + 1}][id]" value="">
        <button type="button" class="btn btn-danger btn-sm remove-faculty-member">&times;</button>
    `;

    container.appendChild(newFacultyMember);

    const roleSelect = newFacultyMember.querySelector(`select[name="faculty_members[${index + 1}][role]"]`);
    const pointsInput = newFacultyMember.querySelector(`input[name="faculty_members[${index + 1}][points]"]`);
    const newInput = newFacultyMember.querySelector(`input[name="faculty_members[${index + 1}][name]"]`);
    const newIdInput = newFacultyMember.querySelector(`input[name="faculty_members[${index + 1}][id]"]`);

    roleSelect.value = "co-implementer";
    pointsInput.value = unitNaturePointsMap["co-implementer"];

    roleSelect.addEventListener('change', function () {
        const role = this.value;
        pointsInput.value = unitNaturePointsMap[role] || '';
    });

    attachAutocomplete(newInput, (facultyId) => {
        newIdInput.value = facultyId;
    });

    newFacultyMember.querySelector('.remove-faculty-member').addEventListener('click', function () {
        container.removeChild(newFacultyMember);
    });
});

function attachAutocomplete(input, setFacultyIdCallback) {
    $(input).autocomplete({
        source: function (request, response) {
            $.ajax({
                url: 'http://127.0.0.1:8000/faculty/search',
                dataType: 'json',
                data: { term: request.term },
                success: function (data) {
                    response(data.map(function (item) {
                        return {
                            label: item.name, 
                            value: item.name,
                            id: item.id
                        };
                    }));
                },
                error: function () {
                    console.error("Error fetching data from backend.");
                }
            });
        },
        select: function (event, ui) {
            const parent = $(input).closest('.faculty-member');
            input.value = ui.item.value;
            parent.find('input[type="hidden"]').val(ui.item.id);

            if (setFacultyIdCallback) {
                setFacultyIdCallback(ui.item.id);
            }

            input.setAttribute('readonly', true);
            $(input).css('background-color', '#e9ecef');
            return false;
        },
        focus: function (event, ui) {
            event.preventDefault();
            $(input).val(ui.item.label);
        },
        minLength: 1,
        appendTo: "body",
        open: function () {
            const autocomplete = $(this).autocomplete("widget");
            autocomplete.css('width', $(this).outerWidth());
        }
    });
}

document.getElementById('populate-department').addEventListener('click', function () {
    const button = this;
    button.disabled = true;

    const container = document.getElementById('faculty-members-container');
    const unitNaturePointsMap = {
        project_leader: 200,
        "co-implementer": 100,
        organizer: 60,
        unit_resource_speaker: 30,
        unit_facilitator: 15
    };

    fetch('http://127.0.0.1:8000/faculty/department-members')
        .then(response => response.json())
        .then(data => {
            data.forEach((faculty, i) => {
                const index = container.children.length;

                const newFacultyMember = document.createElement('div');
                newFacultyMember.classList.add('faculty-member', 'mb-2', 'd-flex', 'align-items-center', 'gap-2');

                newFacultyMember.innerHTML = `
                    <input type="text" class="form-control" name="faculty_members[${index}][name]" value="${faculty.name}" readonly>
                    <select class="form-control faculty-role-select" name="faculty_members[${index}][role]" required>
                        <option value="" disabled>Choose Role</option>
                        <option value="project_leader">Project Leader</option>
                        <option value="co-implementer" selected>Project Co-Implementer</option>
                        <option value="organizer">Organizer/Consultant/Coordinator</option>
                        <option value="unit_resource_speaker">Resource Speaker/Lecturer</option>
                        <option value="unit_facilitator">Facilitator</option>
                    </select>
                    <input type="text" class="form-control faculty-points" name="faculty_members[${index}][points]" value="${unitNaturePointsMap["co-implementer"]}" readonly style="width: 80px;" placeholder="Points">
                    <input type="hidden" class="faculty-id-input" name="faculty_members[${index}][id]" value="${faculty.id}">
                    <button type="button" class="btn btn-danger btn-sm remove-faculty-member">&times;</button>
                `;

                container.appendChild(newFacultyMember);

                newFacultyMember.querySelector('.remove-faculty-member').addEventListener('click', function () {
                    container.removeChild(newFacultyMember);
                });

                const roleSelect = newFacultyMember.querySelector(`select[name="faculty_members[${index}][role]"]`);
                const pointsField = newFacultyMember.querySelector(`input[name="faculty_members[${index}][points]"]`);

                roleSelect.addEventListener('change', function () {
                    pointsField.value = unitNaturePointsMap[this.value] || '';
                });
            });
        })
        .catch(error => {
            console.error("Failed to load department members:", error);
        });
});

$('#extensionModal').on('hidden.bs.modal', function () {
    $('#extensionForm')[0].reset();
    $('#faculty-members-container').empty();

    $('#facultyName0').val('').prop('readonly', false).css('background-color', '');
    $('#facultyRole0').val('project_leader');
    $('#facultyId0').val('');

    $('#role-field').show();
    $('.faculty-members').hide();

    $('#extensionForm input, #extensionForm select, #extensionForm button').prop('disabled', true);
    $('#submission_type').prop('disabled', false);
});

function createFolderCard(doc) {
    const {
        id, title, submission_type, service_type, date, role, points, status,
        proposal = [], order = [], special_order = [], invitation_letter = [],
        attendance_monitoring = [], certificate_attendance = [],
        training_evaluation = [], client_satisfaction = [], 
        impact_assessment = [], needs_assessment = []
    } = doc;

    const folder = document.createElement('div');
    folder.className = 'col-md-2 col-sm-4 col-6';

    const truncatedTitle = title.length > 20 ? title.substring(0, 17) + '...' : title;

    folder.innerHTML = `
        <div class="folder text-center"
            onclick="openFolder(this)"
            onmouseover="openFolderHover(this)"
            onmouseout="closeFolderHover(this)"
            data-id="${id}"
            data-title="${title}"
            data-submission_type="${submission_type}"
            data-service_type="${service_type || ''}"
            data-date="${date || 'N/A'}"
            data-role="${role || 'N/A'}"
            data-points="${points || 'N/A'}"
            data-status="${status || 'N/A'}"
            data-proposal='${JSON.stringify(proposal)}'
            data-order='${JSON.stringify(order)}'
            data-special-order='${JSON.stringify(special_order)}'
            data-invitation_letter='${JSON.stringify(invitation_letter)}'
            data-attendance-monitoring='${JSON.stringify(attendance_monitoring)}'
            data-certificate-attendance='${JSON.stringify(certificate_attendance)}'
            data-training-evaluation='${JSON.stringify(training_evaluation)}'
            data-client-satisfaction='${JSON.stringify(client_satisfaction)}'
            data-impact-assessment='${JSON.stringify(impact_assessment)}'
            data-needs-assessment='${JSON.stringify(needs_assessment)}'
        >
            <i class="fas fa-folder fa-6x text-warning folder-icon"></i>
            <p class="mt-1" title="${title}" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${truncatedTitle}</p>
        </div>
    `;

    return folder;
}

let currentFolderHTML = '';
let uploadedSections = 0;
let currentFolderElement = null;

function openFolder(folderElement) {
    currentFolderElement = folderElement; 
    const title = folderElement.getAttribute('data-title');
    const date = folderElement.getAttribute('data-date');
    const role = folderElement.getAttribute('data-role');
    const points = folderElement.getAttribute('data-points');
    const status = folderElement.getAttribute('data-status');
    const rawServiceType = folderElement.getAttribute('data-service_type');
    const submissionType = folderElement.getAttribute('data-submission_type');

    console.log('📂 Folder opened');
    console.log('Title:', title);
    console.log('Date:', date);
    console.log('Role:', role); 
    console.log('Submission Type:', submissionType);
    console.log('Points:', points);
    console.log('Status:', status);
    console.log('Service Type:', rawServiceType);

    if (submissionType === 'individual') {
        console.log('🔍 This is an INDIVIDUAL submission.');
    } else if (submissionType === 'group') {
        console.log('👥 This is a GROUP submission.');
    } else {
        console.log('❓ Unknown submission type:', submissionType);
    }

    let displayServiceType = rawServiceType;
    if (rawServiceType === 'project') {
        displayServiceType = 'Long-term Project';
        document.getElementById('folder-service_type').style.fontSize = '15px';
    } else if (rawServiceType === 'outreach') {
        displayServiceType = 'Outreach';
    }

    const documentId = folderElement.getAttribute('data-id');

    const proposal = JSON.parse(folderElement.getAttribute('data-proposal') || '[]');
    const order = JSON.parse(folderElement.getAttribute('data-order') || '[]');
    const specialOrder = JSON.parse(folderElement.getAttribute('data-special-order') || '[]');
    const invitationLetter = JSON.parse(folderElement.getAttribute('data-invitation-letter') || '[]');
    const attendanceMonitoring = JSON.parse(folderElement.getAttribute('data-attendance-monitoring') || '[]');
    const certificateAttendance = JSON.parse(folderElement.getAttribute('data-certificate-attendance') || '[]');
    const trainingEvaluation = JSON.parse(folderElement.getAttribute('data-training-evaluation') || '[]');
    const clientSatisfaction = JSON.parse(folderElement.getAttribute('data-client-satisfaction') || '[]');
    const impactAssessment = rawServiceType === 'project' ? JSON.parse(folderElement.getAttribute('data-impact-assessment') || '[]') : [];
    const needsAssessment = rawServiceType === 'project' ? JSON.parse(folderElement.getAttribute('data-needs-assessment') || '[]') : [];
    const comment = folderElement.dataset.comments || "No comments provided.";

    if (status === 'rejected') {
        showRejectionComment(comment);
    }

    document.getElementById('page-title').innerHTML = `
        <button onclick="goBackToList()" class="btn btn-link me-2 p-0" style="font-size: 1.5rem;">
            <i class="fas fa-arrow-left"></i>
        </button>
        <span class="page-title-text" title="${title}">${title}</span>
    `;

    document.querySelectorAll('.file-status').forEach(el => {
        el.addEventListener('mouseenter', openFolderHover);
        el.addEventListener('mouseleave', closeFolderHover);
    });

    const profileBox = document.getElementById('profile-box');
        profileBox.classList.toggle('d-none');

    document.getElementById('searchFolder').classList.add('d-none');
    document.getElementById('tabs-and-pagination').classList.add('d-none');
    document.getElementById('extensionTabs').classList.add('d-none');
    document.getElementById('extensionTabContent').classList.add('d-none');
    document.querySelectorAll('.service-folders').forEach(el => el.classList.add('d-none'));
    document.getElementById('document-folders').classList.remove('d-none');
    document.getElementById('folder-details').classList.remove('d-none');

    document.getElementById('documentIdInput').value = documentId;  
    document.getElementById('folder-title').textContent = title;
    document.getElementById('folder-date').textContent = date;
    document.getElementById('folder-role').textContent = role;
    document.getElementById('folder-points').textContent = points;

    const statusSpan = document.getElementById('folder-status');
    const comments = folderElement.getAttribute('data-comments') || '';

    if (status === 'rejected') {
        const escapedComment = escapeHtml(comments);
        statusSpan.innerHTML = `<span class="rejected-status" onclick="showRejectionComment('${escapedComment}')">Rejected</span>`;
    } else {
        statusSpan.textContent = status.charAt(0).toUpperCase() + status.slice(1);
    }

    const serviceTypeWrapper = document.querySelector('p:has(#folder-service_type)');
    if (submissionType === 'individual') {
        if (serviceTypeWrapper) serviceTypeWrapper.style.display = 'none';
    } else {
        if (serviceTypeWrapper) serviceTypeWrapper.style.display = '';
        document.getElementById('folder-service_type').textContent = displayServiceType;
    }

    document.querySelector('.add-filter-btn').style.display = 'none';
    $(".profile").addClass("no-hover");
    $(".edit-btn").fadeOut(200);

    document.querySelectorAll('.service-folders').forEach(folder => {
        folder.classList.add('d-none');
    });

    document.querySelectorAll('.folder_container h5').forEach(header => {
        header.classList.add('d-none');
    });

    const filesContainer = document.getElementById('folder-files');
    filesContainer.innerHTML = '';

    const displaySection = (label, files, sectionStatus = '') => {
        const hasFiles = Array.isArray(files) && files.length > 0;
        const circleClass = sectionStatus === 'filled' || hasFiles ? 'filled' : 'hollow';
        const clickAction = hasFiles ? 'return false;' : `openUploadModal('${label}')`;

        return `
            <div class="file-status d-flex align-items-center mb-1" style="cursor: ${hasFiles ? 'default' : 'pointer'}; ${hasFiles ? 'pointer-events: none;' : ''}" onclick="${clickAction}">
                <span class="circle ${circleClass} me-2"></span>
                <strong>${label}</strong>
            </div>
        `;
    };

    const folderContainer = document.getElementById('document-folders');
    let folderHTML = '';

    const proposalLabel = rawServiceType === 'project' ? 'Project Proposal' : 'Activity Proposal';

    if (submissionType === 'individual') {
        folderHTML += createFolder('Travel Order/Office Order', order);
        folderHTML += createFolder('Special Order', specialOrder);
        folderHTML += createFolder('Invitation Letter', invitationLetter);
        folderHTML += createFolder('Attendance Monitoring', attendanceMonitoring);
        folderHTML += createFolder('Certificate of Attendance', certificateAttendance);
        folderHTML += createFolder('Training Evaluation', trainingEvaluation);

        filesContainer.innerHTML += displaySection('Travel Order/Office Order', order);
        filesContainer.innerHTML += displaySection('Special Order', specialOrder);
        filesContainer.innerHTML += displaySection('Invitation Letter', invitationLetter);
        filesContainer.innerHTML += displaySection('Attendance Monitoring', attendanceMonitoring);
        filesContainer.innerHTML += displaySection('Certificate of Attendance', certificateAttendance);
        filesContainer.innerHTML += displaySection('Training Evaluation', trainingEvaluation);
    } else {
        folderHTML += createFolder(proposalLabel, proposal);
        folderHTML += createFolder('Travel Order/Office Order', order);
        folderHTML += createFolder('Special Order', specialOrder);
        folderHTML += createFolder('Invitation Letter', invitationLetter);
        folderHTML += createFolder('Attendance Monitoring', attendanceMonitoring);
        folderHTML += createFolder('Certificate of Attendance', certificateAttendance);
        folderHTML += createFolder('Training Evaluation', trainingEvaluation);
        folderHTML += createFolder('Client Satisfaction', clientSatisfaction);

        if (rawServiceType === 'project') {
            folderHTML += createFolder('Impact Assessment', impactAssessment);
            folderHTML += createFolder('Needs Assessment', needsAssessment);
        }

        filesContainer.innerHTML += displaySection(proposalLabel, proposal);
        filesContainer.innerHTML += displaySection('Travel Order/Office Order', order);
        filesContainer.innerHTML += displaySection('Special Order', specialOrder);
        filesContainer.innerHTML += displaySection('Invitation Letter', invitationLetter);
        filesContainer.innerHTML += displaySection('Attendance Monitoring', attendanceMonitoring);
        filesContainer.innerHTML += displaySection('Certificate of Attendance', certificateAttendance);
        filesContainer.innerHTML += displaySection('Training Evaluation', trainingEvaluation);
        filesContainer.innerHTML += displaySection('Client Satisfaction', clientSatisfaction);

        if (rawServiceType === 'project') {
            filesContainer.innerHTML += displaySection('Impact Assessment', impactAssessment);
            filesContainer.innerHTML += displaySection('Needs Assessment', needsAssessment);
        }
    }

    currentFolderHTML = folderHTML;
    folderContainer.innerHTML = folderHTML;

    const allCategories = submissionType === 'individual'
        ? [order, specialOrder, invitationLetter, attendanceMonitoring, certificateAttendance, trainingEvaluation]
        : rawServiceType === 'project'
            ? [proposal, order, specialOrder, invitationLetter, attendanceMonitoring, certificateAttendance, trainingEvaluation, clientSatisfaction, impactAssessment, needsAssessment]
            : [proposal, order, specialOrder, invitationLetter, attendanceMonitoring, certificateAttendance, trainingEvaluation, clientSatisfaction];

    const uploadedCount = allCategories.filter(f => Array.isArray(f) && f.length > 0).length;
    const progressPercentage = (uploadedCount / allCategories.length) * 100;

    const progressBar = document.getElementById('uploadProgressBar');
    progressBar.style.width = `${progressPercentage}%`;
    progressBar.style.backgroundColor = 'green';
}

document.getElementById('uploadForm').addEventListener('submit', function (event) {
    event.preventDefault();

    const progressBar = document.getElementById('uploadProgressBar');

    if (uploadedSections === 0) {
        progressBar.style.width = '0%';
        progressBar.style.backgroundColor = '';
    }

    const formData = new FormData(this);
    const sectionName = document.getElementById('sectionNameInput').value;
    formData.append('sectionName', sectionName);

    fetch('/upload-files', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log("Upload Response:", data);
        if (data.success) {
            const modal = bootstrap.Modal.getInstance(document.getElementById('fileUploadModal'));
            modal.hide();
            showNotification("Files uploaded successfully!", "success");
            updateCircleStatus(sectionName);

            uploadedSections++;
            updateProgressBar();

            const folderContainer = document.getElementById('document-folders');
            const newFolderLabel = sectionName;
            const newFiles = data.uploaded;

            if (!newFolderLabel || !newFiles || newFiles.length === 0) {
                console.error("Invalid folder data:", newFolderLabel, newFiles);
                return;
            }

            const newFolderHTML = createFolder(newFolderLabel, newFiles);
            if (newFolderHTML) {
                folderContainer.innerHTML += newFolderHTML;
                folderContainer.classList.remove('d-none');
            }

            document.getElementById('uploadForm').reset();
            document.getElementById('filePreview').innerHTML = '';
        } else {
            console.error('Server error', data);
        }
    })
    .catch(error => {
        console.error('Upload failed', error);
    });
});

function createFolder(folderName, files) {
    if (!folderName || !files || files.length === 0) {
        console.log("Folder name or files are missing.");
        return '';
    }

    const encodedFiles = encodeURIComponent(JSON.stringify(files));

    const folderHTML = `
        <div class="col-md-2 col-sm-4 col-6">
            <div class="folder text-center" onclick="openFolderDetails('${folderName}', '${encodedFiles}')">
                <i class="fas fa-folder fa-6x text-warning folder-icon"></i>
                <p class="mt-1">${folderName}</p>
            </div>
        </div>
    `;
    return folderHTML;
}

function updateCircleStatus(sectionName) {
    const sectionElements = document.querySelectorAll('.file-status');
    sectionElements.forEach(section => {
        const sectionLabel = section.querySelector('strong').textContent;
        if (sectionLabel === sectionName) {
            const circle = section.querySelector('.circle');
            circle.classList.remove('hollow');
            circle.classList.add('filled');
        }
    });
}

function updateProgressBar() {
    const allCategories = document.querySelectorAll('.file-status');
    const filledSections = Array.from(allCategories).filter(section => section.querySelector('.circle').classList.contains('filled')).length;
    const totalSections = allCategories.length;
    const progressPercentage = (filledSections / totalSections) * 100;

    const progressBar = document.getElementById('uploadProgressBar');
    progressBar.style.width = `${progressPercentage}%`;
    progressBar.style.backgroundColor = filledSections === totalSections ? 'green' : 'orange';
}

function openFolderDetails(folderName, encodedFiles) {
    const files = JSON.parse(decodeURIComponent(encodedFiles));
    const folderView = document.getElementById('document-folders');
    const folderDetails = document.getElementById('folder-details');
    document.getElementById('toggleViewBtn').style.display = 'none';

    folderDetails.classList.add('d-none');
    folderView.innerHTML = '';
    folderView.classList.remove('d-none');

    const extBtn = document.querySelector('[data-bs-target="#extensionModal"]');
    if (extBtn) {
        extBtn.style.display = 'none';
    }

    const addFileBtn = document.querySelector('[data-bs-target="#AddFileModal"]');
    if (addFileBtn) {
        addFileBtn.style.display = 'inline-block';
        addFileBtn.innerHTML = `<i class="fas fa-plus"></i> Add ${folderName}`;
    }

    const modalTitle = document.getElementById('AddFileModalLabel');
    if (modalTitle) {
        modalTitle.textContent = `Add ${folderName}`;
    }

    const sectionInput = document.getElementById('sectionNameInput');
    if (sectionInput) {
        sectionInput.value = folderName;
    }

    document.getElementById('page-title').innerHTML = `
        <button onclick="goBackToDocument()" class="btn btn-link me-2 p-0" style="font-size: 1.5rem;">
            <i class="fas fa-arrow-left"></i>
        </button>
        ${folderName}
    `;

    const gridContainer = document.createElement('div');
    gridContainer.className = 'row g-3';

    if (Array.isArray(files) && files.length > 0) {
        files.forEach((file) => {
            const col = document.createElement('div');
            col.className = 'col-6 col-md-4 col-lg-2';

            const fileUrl = `http://127.0.0.1:8000/${file.path}`;
            const fileName = file.name || file.filename || 'Untitled File';
            const isImage = /\.(jpg|jpeg|png|gif|bmp|webp)$/i.test(file.path);

            col.innerHTML = `
                <div class="file-card text-center p-2 rounded shadow-sm h-100 position-relative" data-file-path="${file.path}">
                    ${isImage ? `
                        <div class="file-thumb-wrapper mb-2">
                            <img src="${fileUrl}" alt="${fileName}" class="file-thumb" onclick="previewFile('${fileUrl}')" />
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

            gridContainer.appendChild(col);
        });

        folderView.appendChild(gridContainer);
    } else {
        folderView.innerHTML = '<p>No files available.</p>';
    }
}

function getFileIcon(filePath) {
    const ext = filePath.split('.').pop().toLowerCase();
    if (['pdf'].includes(ext)) return 'fas fa-file-pdf text-danger';
    if (['doc', 'docx'].includes(ext)) return 'fas fa-file-word text-primary';
    if (['xls', 'xlsx'].includes(ext)) return 'fas fa-file-excel text-success';
    return 'fas fa-file-alt';
}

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

function truncateName(name, maxLength = 18) {
    return name.length > maxLength ? name.slice(0, maxLength) + '...' : name;
}

function deleteFile(path) {
    if (confirm('Are you sure you want to delete this file?')) {
        console.log('Deleting:', path);

        $.ajax({
            url: '/file/delete',
            type: 'DELETE',
            data: JSON.stringify({ path: path }),
            contentType: 'application/json',
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                alert(response.message || 'File deleted successfully');
                const fileCard = document.querySelector(`.file-card[data-file-path="${path}"]`);
                if (fileCard) {
                    fileCard.remove();
                }
            },
            error: function(xhr) {
                console.error('Error deleting file:', xhr.responseText);
                alert('Error deleting file.');
            }
        });
    }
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

function goBackToList() {
    document.getElementById('page-title').innerHTML = 'List of Extension Services';

    document.getElementById('extensionTabs').classList.remove('d-none');
    document.getElementById('extensionTabContent').classList.remove('d-none');
    document.getElementById('tabs-and-pagination').classList.remove('d-none');

    document.querySelector('.add-filter-btn').style.display = 'block';
    document.getElementById('searchFolder').classList.remove('d-none');
    document.getElementById('toggleViewBtn').style.display = 'inline-block';
    document.getElementById('profile-box').classList.remove('d-none');

    document.querySelectorAll('.service-folders').forEach(folder => {
        folder.classList.remove('d-none');
    });

    document.querySelectorAll('.folder_container h5').forEach(header => {
        header.classList.remove('d-none');
    });

    document.getElementById('folder-details').classList.add('d-none');
    document.getElementById('document-folders').classList.add('d-none');

    $(".edit-btn").fadeIn(200);
    $(".profile").removeClass("no-hover");
    $(".edit-btn").css({
        "margin": "5 auto",
        "display": "none"
    });
}

function goBackToDocument() {
    if (currentFolderElement) {
        openFolder(currentFolderElement);
        document.getElementById('toggleViewBtn').style.display = 'inline-block';
    }

    const addFileBtn = document.querySelector('[data-bs-target="#AddFileModal"]');
    if (addFileBtn) {
        addFileBtn.style.display = 'none';
    }

    const profileBox = document.getElementById('profile-box');
        profileBox.classList.toggle('d-none');
}

function openUploadModal(sectionName) {
    document.getElementById('sectionNameInput').value = sectionName;
    document.getElementById('fileUploadModalLabel').textContent = `Upload ${sectionName}`;
    
    const myModal = new bootstrap.Modal(document.getElementById('fileUploadModal'));
    myModal.show();

    clearFilePreview();

    const dragArea = document.getElementById('dragArea');
    dragArea.style.border = '2px dashed #ccc';
    dragArea.style.borderRadius = '5px';
}

document.getElementById('dragArea').addEventListener('click', function() {
    document.getElementById('fileInput').click();
});

document.getElementById('dragArea').addEventListener('dragover', function(event) {
    event.preventDefault();
    event.stopPropagation();
    this.style.border = '2px dashed #007bff';
});

document.getElementById('dragArea').addEventListener('dragleave', function(event) {
    event.preventDefault();
    event.stopPropagation();
    this.style.border = '2px dashed #ccc';
});

document.getElementById('dragArea').addEventListener('drop', function(event) {
    event.preventDefault();
    event.stopPropagation();

    const files = event.dataTransfer.files;
    handleFileSelection(files);
});

document.getElementById('fileInput').addEventListener('change', function(event) {
    const files = event.target.files;
    handleFileSelection(files);
});

function clearFilePreview() {
    const fileInput = document.getElementById('fileInput');
    const filePreview = document.getElementById('filePreview');

    fileInput.value = '';
    filePreview.innerHTML = ''; 
}

document.addEventListener('DOMContentLoaded', function () {
    const fileUploadModal = document.getElementById('fileUploadModal');

    if (fileUploadModal) {
        fileUploadModal.addEventListener('hidden.bs.modal', function () {
            clearFilePreview();
            fileUploadModal.setAttribute('inert', 'true');
        });

        fileUploadModal.addEventListener('show.bs.modal', function () {
            fileUploadModal.removeAttribute('inert');
        });
    }
});

function handleFileSelection(files) {
    const fileInput = document.getElementById('fileInput');
    const filePreview = document.getElementById('filePreview');

    const dataTransfer = new DataTransfer();
    for (let i = 0; i < files.length; i++) {
        dataTransfer.items.add(files[i]);
    }
    fileInput.files = dataTransfer.files;

    updateFilePreview(files);
}

function updateFilePreview(files) {
    const filePreview = document.getElementById('filePreview');
    
    Array.from(files).forEach(file => {
        const fileItem = document.createElement('div');
        fileItem.classList.add('file-preview-item');
        fileItem.textContent = '';

        const fileName = document.createElement('span');
        fileName.textContent = file.name;

        const removeBtn = document.createElement('button');
        removeBtn.textContent = 'X';
        removeBtn.classList.add('btn', 'btn-sm', 'btn-danger', 'ms-2');
        
        removeBtn.addEventListener('click', function () {
            removeFile(file, fileItem);
        });

        fileItem.appendChild(fileName);
        fileItem.appendChild(removeBtn);

        filePreview.appendChild(fileItem);
    });
}

function removeFile(fileToRemove, fileItem) {
    const fileInput = document.getElementById('fileInput');
    const filePreview = document.getElementById('filePreview');

    const dataTransfer = new DataTransfer();
    Array.from(fileInput.files).forEach(file => {
        if (file !== fileToRemove) {
            dataTransfer.items.add(file);
        }
    });
    fileInput.files = dataTransfer.files;
    filePreview.removeChild(fileItem);
}

function escapeHtml(text) {
    return text.replace(/&/g, "&amp;")
               .replace(/</g, "&lt;")
               .replace(/>/g, "&gt;")
               .replace(/"/g, "&quot;")
               .replace(/'/g, "&#039;");
}

function showRejectionComment(comment) {
    document.getElementById('rejectionCommentText').innerHTML = comment || "No comments provided.";
    const modal = new bootstrap.Modal(document.getElementById('rejectionCommentModal'));
    modal.show();
}

document.getElementById('resubmitBtn').onclick = function () {
    const statusSpan = document.getElementById('folder-status');
    statusSpan.textContent = 'Pending';
    statusSpan.classList.remove('rejected-status');

    const modal = bootstrap.Modal.getInstance(document.getElementById('rejectionCommentModal'));
    if (modal) modal.hide();

    const docId = document.getElementById('documentIdInput').value;

    fetch(`/documents/${docId}/resubmit`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ status: 'pending' })
    })
    .then(res => res.json())
    .then(data => {
        console.log("Resubmitted successfully:", data);
    })
    .catch(err => {
        console.error("Error during resubmission:", err);
        alert("Failed to resubmit. Please try again.");
    });
};

</script>
</body>
</html>
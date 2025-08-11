@extends('admin_layout')

@section('title', 'Faculty | CESO Monitoring System')

@section('content-faculty')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div id="notification-bar" class="notification-bar d-none"></div>

<div class="container-fluid">
    <div class="row vh-85 g-0">
        <div class="col-md-2 d-flex justify-content-center align-items-start mt-5 px-0">
            <div class="sidebar w-100">
                <div class="button-container">
                    <button class="btn btn-light add-filter-btn" data-bs-toggle="modal" data-bs-target="#addFacultyModal">
                        <i class="fas fa-plus"></i> Add Faculty
                    </button>
                    <button class="btn btn-light filter-btn active" data-college="ALL">ALL</button>
                    <button class="btn btn-light filter-btn" data-college="CAS">CAS</button>
                    <button class="btn btn-light filter-btn" data-college="CME">CME</button>
                    <button class="btn btn-light filter-btn" data-college="COE">COE</button>
                </div>
            </div>
        </div>

        <div class="col-md-1 d-flex align-items-center justify-content-center">
            <div class="divider"></div>
        </div>

        <div class="col-md-9 d-flex justify-content-center align-items-center">
            <div class="lists w-100 p-3 d-flex flex-column position-relative">
                <div class="container">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="mb-0" style="font-weight: bold;">List of Faculty</h2>
                        <div class="d-flex">
                            <input type="text" id="searchFaculty" class="form-control me-2 custom-search" placeholder="Search">
                            <button class="btn btn-primary" id="searchButton">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive" style="max-height: 485px; overflow-y: auto; position: relative;">
                        <table class="table table-bordered table-striped" id="facultyTable">
                            <thead class="table-dark" style="position: sticky; top: 0; z-index: 10;">
                                <tr>
                                    <th>Last Name</th>
                                    <th>First Name</th>
                                    <th>Middle Name</th>
                                    <th>Faculty ID</th>
                                    <th>Phone Number</th>
                                    <th>Email</th>
                                    <th>College</th>
                                    <th>Department</th>
                                    <th>Age</th>
                                    <th>Sex</th>
                                    <th>Years of Service</th>
                                    <th>Academic Rank</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($faculties as $faculty)
                                    <tr id="faculty-row-{{ $faculty->id }}">
                                        <td>{{ $faculty->last_name }}</td>
                                        <td>{{ $faculty->first_name }}</td>
                                        <td>{{ $faculty->middle_name ?? 'N/A' }}</td>
                                        <td>{{ $faculty->faculty_id }}</td>
                                        <td>{{ $faculty->phone_number }}</td>
                                        <td>{{ $faculty->user->email ?? 'No Email' }}</td>
                                        <td>{{ $faculty->college }}</td>
                                        <td>{{ $faculty->department }}</td>
                                        <td>{{ $faculty->age }}</td>
                                        <td>{{ $faculty->sex }}</td>
                                        <td>{{ $faculty->service_years }}</td>
                                        <td>{{ $faculty->academic_rank }}</td>
                                        <td class="text-center">
                                            <button class="btn btn-primary btn-sm edit-faculty" data-id="{{ $faculty->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm delete-faculty" 
                                                    data-id="{{ $faculty->id }}" 
                                                    data-first="{{ $faculty->first_name }}" 
                                                    data-last="{{ $faculty->last_name }}">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addFacultyModal" tabindex="-1" aria-labelledby="addFacultyModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addFacultyModalLabel">Add Faculty</h5>
                <button type="button" class="btn-close close-modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addFacultyForm">
                    @csrf

                    <div class="mb-3">
                        <label for="lastName" class="form-label">Last Name:</label>
                        <input type="text" class="form-control" id="lastName" name="last_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="firstName" class="form-label">First Name:</label>
                        <input type="text" class="form-control" id="firstName" name="first_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="middleName" class="form-label">Middle Name:</label>
                        <input type="text" class="form-control" id="middleName" name="middle_name">
                    </div>
                    <div class="mb-3">
                        <label for="facultyID" class="form-label">ID:</label>
                        <input type="text" class="form-control" id="facultyID" name="faculty_id" required>
                    </div>
                    <div class="mb-3">
                        <label for="facultyNumber" class="form-label">Phone Number:</label>
                        <input type="text" class="form-control" id="facultyNumber" name="phone_number" required>
                    </div>
                    <div class="mb-3">
                        <label for="facultyEmail" class="form-label">Email:</label>
                        <input type="email" class="form-control" id="facultyEmail" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="facultyCollege" class="form-label">College:</label>
                        <select class="form-control" id="facultyCollege" name="college" required>
                            <option selected disabled>Select College</option>
                            <option value="CAS">CAS</option>
                            <option value="CME">CME</option>
                            <option value="COE">COE</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="facultyDepartment" class="form-label">Department:</label>
                        <input type="text" class="form-control" id="facultyDepartment" name="department" required>
                    </div>
                    <div class="mb-3">
                        <label for="facultyAge" class="form-label">Age:</label>
                        <input type="number" class="form-control" id="facultyAge" name="age" min="18" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="facultySex" class="form-label">Sex:</label>
                        <select class="form-control" id="facultySex" name="sex" required>
                            <option disabled selected>Select Sex</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="serviceYears" class="form-label">Years of Service:</label>
                        <input type="number" class="form-control" id="serviceYears" name="service_years" min="0" max="60" required>
                    </div>
                    <div class="mb-3">
                        <label for="academicRank" class="form-label">Academic Ranking:</label>
                        <select class="form-control" id="academicRank" name="academic_rank" required>
                            <option disabled selected>Select Academic Ranking</option>
                            <option value="Instructor I">Instructor I</option>
                            <option value="Instructor II">Instructor II</option>
                            <option value="Instructor III">Instructor III</option>
                            <option value="Assistant Professor I">Assistant Professor I</option>
                            <option value="Assistant Professor II">Assistant Professor II</option>
                            <option value="Assistant Professor III">Assistant Professor III</option>
                            <option value="Assistant Professor IV">Assistant Professor IV</option>
                            <option value="Associate Professor I">Associate Professor I</option>
                            <option value="Associate Professor II">Associate Professor II</option>
                            <option value="Associate Professor III">Associate Professor III</option>
                            <option value="Associate Professor IV">Associate Professor IV</option>
                            <option value="Associate Professor V">Associate Professor V</option>
                            <option value="Professor I">Professor I</option>
                            <option value="Professor II">Professor II</option>
                            <option value="Professor III">Professor III</option>
                            <option value="Professor IV">Professor IV</option>
                            <option value="Professor V">Professor V</option>
                            <option value="Professor VI">Professor VI</option>
                            <option value="University Professor">University Professor</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editFacultyModal" tabindex="-1" role="dialog" aria-labelledby="editFacultyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="editFacultyForm">
            @csrf
            <input type="hidden" id="edit_faculty_id" name="id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Faculty Information</h5>
                    <button type="button" class="btn-close close-modal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            
                <div class="modal-body row mt-3 pb-3">
                    <div class="form-group col-md-4">
                        <label>First Name</label>
                        <input type="text" class="form-control" id="edit_first_name" name="first_name">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Middle Name</label>
                        <input type="text" class="form-control" id="edit_middle_name" name="middle_name">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Last Name</label>
                        <input type="text" class="form-control" id="edit_last_name" name="last_name">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Faculty ID</label>
                        <input type="text" class="form-control" id="edit_faculty_id_text" name="faculty_id">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Phone Number</label>
                        <input type="text" class="form-control" id="edit_phone_number" name="phone_number">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Email</label>
                        <input type="email" class="form-control" id="edit_email" name="email">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="edit_college">College</label>
                        <select class="form-control" id="edit_college" name="college" required>
                            <option disabled selected value="">Select College</option>
                            <option value="CAS">CAS</option>
                            <option value="CME">CME</option>
                            <option value="COE">COE</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Department</label>
                        <input type="text" class="form-control" id="edit_department" name="department">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Age</label>
                        <input type="number" class="form-control" id="edit_age" name="age">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Sex</label>
                        <select class="form-control" id="edit_sex" name="sex">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Years of Service</label>
                        <input type="number" class="form-control" id="edit_service_years" name="service_years">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="edit_academic_rank">Academic Rank</label>
                        <select class="form-control" id="edit_academic_rank" name="academic_rank" required>
                            <option disabled selected value="">Select Academic Ranking</option>
                            <option value="Instructor I">Instructor I</option>
                            <option value="Instructor II">Instructor II</option>
                            <option value="Instructor III">Instructor III</option>
                            <option value="Assistant Professor I">Assistant Professor I</option>
                            <option value="Assistant Professor II">Assistant Professor II</option>
                            <option value="Assistant Professor III">Assistant Professor III</option>
                            <option value="Assistant Professor IV">Assistant Professor IV</option>
                            <option value="Associate Professor I">Associate Professor I</option>
                            <option value="Associate Professor II">Associate Professor II</option>
                            <option value="Associate Professor III">Associate Professor III</option>
                            <option value="Associate Professor IV">Associate Professor IV</option>
                            <option value="Associate Professor V">Associate Professor V</option>
                            <option value="Professor I">Professor I</option>
                            <option value="Professor II">Professor II</option>
                            <option value="Professor III">Professor III</option>
                            <option value="Professor IV">Professor IV</option>
                            <option value="Professor V">Professor V</option>
                            <option value="Professor VI">Professor VI</option>
                            <option value="University Professor">University Professor</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4 d-flex justify-content-center align-items-center">
                        <button type="button" 
                            class="btn btn-danger mt-4 mb-2 reset-password-btn" 
                            data-id="" 
                            data-first="" 
                            data-last="">
                            RESET PASSWORD
                        </button>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Faculty</button>
                </div>
            </div>
        </form>
    </div>
</div>

    <div class="modal fade" id="confirmResetModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Confirm Password Reset</h5>
        </div>
        <div class="modal-body">
            <p id="confirmResetText">Are you sure you want to reset this faculty's password?</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
            <button type="button" class="btn btn-danger" id="proceedToAdminCheck">Yes</button>
        </div>
        </div>
    </div>
    </div>

    <div class="modal fade" id="adminPasswordModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <form id="adminPasswordForm">
            <div class="modal-header">
            <h5 class="modal-title">Enter Admin Password</h5>
            </div>
            <div class="modal-body">
            <input type="password" class="form-control" id="adminPasswordInput" placeholder="Admin password">
            <small id="adminPasswordError" class="text-danger d-none mt-2">Incorrect password. Try again.</small>
            </div>
            <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
        </div>
    </div>
    </div>

    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Confirm Delete</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <p id="confirmDeleteText"></p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button id="proceedToDeleteCheck" class="btn btn-danger">Yes, Delete</button>
        </div>
        </div>
    </div>
    </div>

    <div class="modal fade" id="deleteAdminPasswordModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <form id="deleteAdminPasswordForm">
            <div class="modal-header">
            <h5 class="modal-title">Enter Admin Password (Delete)</h5>
            </div>
            <div class="modal-body">
            <input type="password" class="form-control" id="deleteAdminPasswordInput" placeholder="Admin password">
            <small id="deleteAdminPasswordError" class="text-danger d-none mt-2">Incorrect password. Try again.</small>
            </div>
            <div class="modal-footer">
            <button type="submit" class="btn btn-danger">Confirm Delete</button>
            </div>
        </form>
        </div>
    </div>
    </div>

<div id="loading-overlay" class="loading-overlay d-none">
    <div class="spinner-border text-light" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"></script>
<script>
function showNotification(message, type) {
    let notificationBar = $("#notification-bar");
    notificationBar.text(message);
    notificationBar.removeClass("d-none").css("top", "10px");

    setTimeout(function() {
        notificationBar.css("top", "-50px");
    }, 3000);
}

$(document).ready(function() {
    function searchFaculty() {
        let value = $("#searchFaculty").val().toLowerCase();
        $("#facultyTable tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    }

    $("#searchFaculty").on("keyup", searchFaculty);

    $("#searchButton").click(searchFaculty);

    $(".edit-faculty").click(function() {
        let facultyId = $(this).data("id");
        console.log("Edit Faculty ID:", facultyId);
    });

    $(".delete-faculty").click(function() {
        let facultyId = $(this).data("id");
    });
});

$(document).ready(function() {
    $("#addFacultyForm").submit(function(event) {
        event.preventDefault();

        $("#loading-overlay").removeClass("d-none");

        let lastName = formatName($("#lastName").val());
        let firstName = formatName($("#firstName").val());
        let middleName = formatName($("#middleName").val());
        let facultyID = $("#facultyID").val().toUpperCase();
        let phone_number = $("#facultyNumber").val();
        let email = $("#facultyEmail").val();
        let college = $("#facultyCollege").val().toUpperCase();
        let department = $("#facultyDepartment").val().toUpperCase();

        let formData = {
            last_name: lastName,
            first_name: firstName,
            middle_name: middleName,
            faculty_id: facultyID,
            phone_number: phone_number,
            email: email,
            college: college,
            department: department,
            age: $("#facultyAge").val(),
            sex: $("#facultySex").val(),
            service_years: $("#serviceYears").val(),
            academic_rank: $("#academicRank").val()
        };

        $.ajax({
            url: "{{ route('admin.faculty.store') }}",
            type: "POST",
            data: formData,
            headers: {  
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $("#loading-overlay").addClass("d-none");

                $("#addFacultyModal").modal("hide");
                $("body").removeClass("modal-open");
                $(".modal-backdrop").remove();

                $("#addFacultyForm")[0].reset();

                showNotification("Faculty account created successfully!", "success");

                let newFaculty = response.faculty;
                let newRow = `
                    <tr>
                        <td>${newFaculty.last_name}</td>
                        <td>${newFaculty.first_name}</td>
                        <td>${newFaculty.middle_name || 'N/A'}</td>
                        <td>${newFaculty.phone_number}</td>
                        <td>${formData.email || 'No Email'}</td>
                        <td>${newFaculty.faculty_id}</td>
                        <td>${newFaculty.college}</td>
                        <td>${newFaculty.department}</td>
                        <td>${newFaculty.age}</td>
                        <td>${newFaculty.sex}</td>
                        <td>${newFaculty.service_years}</td>
                        <td>${newFaculty.academic_rank}</td>
                        <td class="text-center">
                            <button class="btn btn-primary btn-sm edit-faculty" data-id="${newFaculty.id}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm delete-faculty" data-id="${newFaculty.id}">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                `;
                $("#facultyTable tbody").append(newRow);
            },
            error: function(xhr) {
                console.log(xhr.responseJSON);
                $("#loading-overlay").addClass("d-none");
            }
        });
    });

    $(".close-modal").click(function() {
        $("#addFacultyModal").modal("hide");
        $("body").removeClass("modal-open");
        $(".modal-backdrop").remove();
    });

    function formatName(name) {
        if (!name) return "";
        return name.toLowerCase().replace(/\b\w/g, char => char.toUpperCase());
    }
});

$(document).ready(function() {
    function filterFaculty(college) {
        $("#loading-overlay").removeClass("d-none");

        $.ajax({
            url: "{{ route('admin.faculty.filter') }}",
            type: "GET",
            data: { college: college },
            success: function(response) {
                $("#loading-overlay").addClass("d-none");

                let facultyTableBody = $("#facultyTable tbody");
                facultyTableBody.empty();

                if (response.faculties.length === 0) {
                    facultyTableBody.append("<tr><td colspan='8' class='text-center'>No Records</td></tr>");
                } else {
                    response.faculties.forEach(function(faculty) {
                        let email = faculty.user ? faculty.user.email : 'No Email';

                        let row = `
                            <tr>
                                <td>${faculty.last_name}</td>
                                <td>${faculty.first_name}</td>
                                <td>${faculty.middle_name || 'N/A'}</td>
                                <td>${faculty.faculty_id}</td>
                                <td>${faculty.phone_number}</td>
                                <td>${email}</td> 
                                <td>${faculty.college}</td>
                                <td>${faculty.department}</td>
                                <td>${faculty.age}</td>
                                <td>${faculty.sex}</td>
                                <td>${faculty.service_years}</td>
                                <td>${faculty.academic_rank}</td>
                                <td class="text-center">
                                    <button class="btn btn-primary btn-sm edit-faculty" data-id="${faculty.id}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm delete-faculty" data-id="${faculty.id}">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>`;
                        facultyTableBody.append(row);
                    });
                }
            },
            error: function(xhr) {
                $("#loading-overlay").addClass("d-none");
                console.log(xhr.responseText);
            }
        });
    }

    $(".filter-btn").click(function() {
        $(".filter-btn").removeClass("active");
        $(this).addClass("active");

        let selectedCollege = $(this).data("college");
        filterFaculty(selectedCollege);
    });
});

document.addEventListener('DOMContentLoaded', function () {
    attachEditFacultyListeners();

    const editForm = document.getElementById('editFacultyForm');
    editForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(editForm);

        fetch('/admin/faculty/update', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            showNotification(data.message);

            const faculty = data.faculty;

            const updatedRow = `
                <tr id="faculty-row-${faculty.id}">
                    <td>${faculty.last_name}</td>
                    <td>${faculty.first_name}</td>
                    <td>${faculty.middle_name ?? ''}</td>
                    <td>${faculty.faculty_id}</td>
                    <td>${faculty.phone_number}</td>
                    <td>${faculty.email ?? ''}</td>
                    <td>${faculty.college}</td>
                    <td>${faculty.department}</td>
                    <td>${faculty.age}</td>
                    <td>${faculty.sex}</td>
                    <td>${faculty.service_years}</td>
                    <td>${faculty.academic_rank}</td>
                    <td class="text-center">
                        <button class="btn btn-primary btn-sm edit-faculty" data-id="${faculty.id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-danger btn-sm delete-faculty" data-id="${faculty.id}">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            `;

            const oldRow = document.getElementById(`faculty-row-${faculty.id}`);
            if(oldRow) {
                oldRow.outerHTML = updatedRow;
            }

            attachEditFacultyListeners();

            const modal = bootstrap.Modal.getInstance(document.getElementById('editFacultyModal'));
            modal.hide();
        })
        .catch(err => {
            console.error(err);
            showNotification('An error occurred while updating.');
        });
    });
});

function attachEditFacultyListeners() {
    document.querySelectorAll('.edit-faculty').forEach(button => {
        button.removeEventListener('click', handleEditClick);
        button.addEventListener('click', handleEditClick);
    });
}

function handleEditClick() {
    const facultyId = this.dataset.id;

    fetch(`/admin/faculty/${facultyId}/fetch`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_faculty_id').value = data.id;
            document.getElementById('edit_first_name').value = data.first_name;
            document.getElementById('edit_middle_name').value = data.middle_name ?? '';
            document.getElementById('edit_last_name').value = data.last_name;
            document.getElementById('edit_faculty_id_text').value = data.faculty_id;
            document.getElementById('edit_phone_number').value = data.phone_number;
            document.getElementById('edit_email').value = data.user?.email ?? '';
            document.getElementById('edit_college').value = data.college;
            document.getElementById('edit_department').value = data.department;
            document.getElementById('edit_age').value = data.age;
            document.getElementById('edit_sex').value = data.sex;
            document.getElementById('edit_service_years').value = data.service_years;
            document.getElementById('edit_academic_rank').value = data.academic_rank;
            document.querySelector('.reset-password-btn').dataset.id = data.id;
            document.querySelector('.reset-password-btn').dataset.first = data.first_name;
            document.querySelector('.reset-password-btn').dataset.last = data.last_name;


            const modal = new bootstrap.Modal(document.getElementById('editFacultyModal'));
            modal.show();
        })
        .catch(err => {
            console.error('Error fetching faculty:', err);
            showNotification('Could not fetch faculty data.');
        });
}

let selectedFacultyId = null;
let selectedFacultyName = '';
let deleteMode = false;
let failedAttempts = 0;
let resetCooldownUntil = null;

document.addEventListener('DOMContentLoaded', () => {
    const resetButtons = document.querySelectorAll('.reset-password-btn');
    const deleteButtons = document.querySelectorAll('.delete-faculty');
    
    const confirmResetModal = new bootstrap.Modal(document.getElementById('confirmResetModal'));
    const confirmDeleteModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
    const adminPasswordModal = new bootstrap.Modal(document.getElementById('adminPasswordModal'));

    // ===================== RESET PASSWORD =====================
    resetButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            selectedFacultyId = btn.dataset.id;
            const fullName = `${btn.dataset.first} ${btn.dataset.last}`;
            selectedFacultyName = fullName;
            deleteMode = false;

            const editModalEl = document.getElementById('editFacultyModal');
            const editModal = bootstrap.Modal.getInstance(editModalEl);
            if (editModal) editModal.hide();

            document.getElementById('confirmResetText').innerText =
                `Are you sure you want to reset ${fullName}'s password?`;

            confirmResetModal.show();
        });
    });

    document.getElementById('proceedToAdminCheck').addEventListener('click', () => {
        confirmResetModal.hide();

        if (resetCooldownUntil && new Date() < resetCooldownUntil) {
            showNotification(`Too many failed attempts. Try again after ${resetCooldownUntil.toLocaleTimeString()}.`);
        } else {
            adminPasswordModal.show();
        }
    });

    // ===================== DELETE FACULTY =====================
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            selectedFacultyId = btn.dataset.id;
            const fullName = `${btn.dataset.first} ${btn.dataset.last}`;
            selectedFacultyName = fullName;
            deleteMode = true;

            document.getElementById('confirmDeleteText').innerText =
                `Are you sure you want to delete ${fullName}'s account?`;

            confirmDeleteModal.show();
        });
    });

    document.getElementById('proceedToDeleteCheck').addEventListener('click', () => {
        confirmDeleteModal.hide();

        if (resetCooldownUntil && new Date() < resetCooldownUntil) {
            showNotification(`Too many failed attempts. Try again after ${resetCooldownUntil.toLocaleTimeString()}.`);
        } else {
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteAdminPasswordModal'));
            deleteModal.show();
        }
    });

    document.getElementById('deleteAdminPasswordForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const password = document.getElementById('deleteAdminPasswordInput').value;
        const errorDisplay = document.getElementById('deleteAdminPasswordError');

        fetch('/admin/faculty/delete', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            },
            body: JSON.stringify({
                faculty_id: selectedFacultyId,
                admin_password: password
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message);
                const deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteAdminPasswordModal'));
                deleteModal.hide();
                failedAttempts = 0;
                document.getElementById('deleteAdminPasswordInput').value = '';
                errorDisplay.classList.add('d-none');

                document.getElementById(`faculty-row-${selectedFacultyId}`)?.remove();
            } else {
                failedAttempts++;
                errorDisplay.classList.remove('d-none');
                document.getElementById('deleteAdminPasswordInput').classList.add('is-invalid');

                if (failedAttempts >= 5) {
                    resetCooldownUntil = new Date(Date.now() + 30 * 60000);
                    showNotification('Too many failed attempts. Please wait 30 minutes before trying again.');
                    const deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteAdminPasswordModal'));
                    deleteModal.hide();
                    document.getElementById('deleteAdminPasswordInput').value = '';
                    failedAttempts = 0;
                }
            }
        })
        .catch(err => {
            console.error(err);
            showNotification('Error verifying admin password.');
        });
    });

    // ===================== FORM SUBMIT FOR BOTH ACTIONS =====================
    document.getElementById('adminPasswordForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const password = document.getElementById('adminPasswordInput').value;
        const errorDisplay = document.getElementById('adminPasswordError');

        const url = deleteMode
            ? '/admin/faculty/delete'
            : '/admin/faculty/reset-password';

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            },
            body: JSON.stringify({
                faculty_id: selectedFacultyId,
                admin_password: password
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message);
                adminPasswordModal.hide();
                failedAttempts = 0;
                document.getElementById('adminPasswordInput').value = '';
                errorDisplay.classList.add('d-none');

                if (deleteMode) {
                    document.getElementById(`faculty-row-${selectedFacultyId}`)?.remove();
                }
            } else {
                failedAttempts++;
                errorDisplay.classList.remove('d-none');
                document.getElementById('adminPasswordInput').classList.add('is-invalid');

                if (failedAttempts >= 5) {
                    resetCooldownUntil = new Date(Date.now() + 30 * 60000);
                    showNotification('Too many failed attempts. Please wait 30 minutes before trying again.');
                    adminPasswordModal.hide();
                    document.getElementById('adminPasswordInput').value = '';
                    failedAttempts = 0;
                }
            }
        })
        .catch(err => {
            console.error(err);
            showNotification('Error verifying admin password.');
        })
        .finally(() => {
            deleteMode = false;
        });
    });
});
</script>
@endsection
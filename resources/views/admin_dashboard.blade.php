<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <title>CESO Monitoring System</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/ceso_logo1.png') }}" alt="CESO Logo" height="50">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active-link' : '' }}" href="{{ route('admin.dashboard') }}">HOME</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.faculty') ? 'active-link' : '' }}" href="{{ route('admin.faculty') }}">FACULTY</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.reports') ? 'active-link' : '' }}" href="{{ route('admin.reports') }}">SERVICES</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-danger text-white px-3" href="{{ route('logout') }}">LOGOUT</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid mt-3">
  <div class="row">
    <div class="col-md-9 p-0 m-0">
      <div class="row text-center mb-2">
        <div class="col-md-4">
          <div class="info-box">
            <p class="dashName">Faculty over Students Extensionist Ratio</p>
            <div class="d-flex align-items-center justify-content-center" style="min-height: 150px;">
              <div style="width: 150px; height: 150px;">
                <canvas id="facultyStudentChart" width="150" height="150"></canvas>
              </div>
              <div id="facultyStudentLegend" class="ms-3" style="font-size:13px;"></div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="info-box">
            <p class="dashName">Number of Clients Served per College</p>
            <div class="d-flex align-items-center justify-content-center" style="min-height: 150px;">
              <div style="width: 150px; height: 150px;">
                <canvas id="collegeClientsChart" width="150" height="150"></canvas>
              </div>
              <div id="collegeLegend" class="ms-3" style="font-size:13px;"></div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="info-box">
            <p class="dashName">Number of Individual Extension per College</p>
            <div class="d-flex align-items-center justify-content-center" style="min-height: 150px;">
              <div style="width: 150px; height: 150px;">
                <canvas id="individualsChart" width="150" height="150"></canvas>
              </div>
              <div id="individualsLegend" class="ms-3" style="font-size:13px;"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <div class="bottom-box">
            <p class="dashName">Number of Extension Projects per College</p>
            <div class="d-flex align-items-center justify-content-center" style="min-height: 150px; margin-top: 45px;">
              <div style="width: 250px; height: 200px;">
                <canvas id="projectChart" width="200" height="200"></canvas>
              </div>
              <div id="projectLegend" class="ms-2" style="font-size:13px;"></div>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="bottom-box">
            <p class="dashName">Number of Community Outreach per College</p>
            <div class="d-flex align-items-center justify-content-center" style="min-height: 150px; margin-top: 45px;">
              <div style="width: 250px; height: 200px;">
                <canvas id="outreachChart" width="200" height="200"></canvas>
              </div>
              <div id="outreachLegend" class="ms-2" style="font-size:13px;"></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 d-flex">
      <div class="info-box flex-fill d-flex flex-column">
        <button class="btn btn-light add-filter-btn" data-bs-toggle="modal" data-bs-target="#SetTerm">
          Set Term
        </button>
        <div class="yearTerm mt-2">
          <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 mb-3">
            <label for="term" class="form-label mb-0" style="white-space: nowrap;">Academic Year:</label>
            <select name="term" id="term" class="form-select" onchange="this.form.submit()" style="width: 175px;">
              @foreach ($termGroups as $group)
                @php
                    $value = json_encode(['start_year' => $group->start_year, 'end_year' => $group->end_year]);
                    $isSelected = $selectedTermYears['start_year'] == $group->start_year && $selectedTermYears['end_year'] == $group->end_year;
                @endphp
                <option value='{{ $value }}' {{ $isSelected ? 'selected' : '' }}>
                  {{ $group->start_year }} - {{ $group->end_year }}
                </option>
              @endforeach
            </select>
          </form>
        </div>
        <hr style="border-top: 2px solid #ccc; margin:5px 0; width: 100%;"/>
        <p class="dashName">Faculty Total Points</p>
        <div class="pointsList" style="max-height: 300px; overflow-y: auto;">
            @if($selectedTermYears && $facultyPoints->isEmpty())
                <p class="text-muted" style="text-align: center;">No record available for this academic year.</p>
            @else
                @foreach ($facultyPoints as $index => $faculty)
                    <div class="d-flex justify-content-between border-bottom py-1"
                        @if($index < 3) style="font-weight: bold;" @endif>
                        <span>
                            {{ $index + 1 }}. {{ $faculty['name'] }}
                        </span>
                        <span>
                            {{ $faculty['points'] }} pts
                        </span>
                    </div>
                @endforeach
            @endif
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="SetTerm" tabindex="-1" aria-labelledby="SetTermLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="SetTermLabel">Set Academic Term</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="termForm">
          <!-- Academic Year -->
          <div class="row mb-3">
            <label class="col-form-label col-12 fw-bold">Academic Year</label>
            <div class="col-md-6">
              <select id="academicYearStart" name="academic_year_start" class="form-select" required></select>
            </div>
            <div class="col-md-6">
              <select id="academicYearEnd" name="academic_year_end" class="form-select" readonly></select>
            </div>
          </div>

          <!-- Terms Section -->
          <div id="termsContainer">
            <div class="term-group border rounded p-3 mb-3">
              <div class="row align-items-center g-2">
                <div class="col-md-5">
                  <input type="text" name="term_name[]" class="form-control" placeholder="Term Name (e.g. 1st Quarter)" required>
                </div>
                <div class="col-md-3">
                  <select name="term_start_month[]" class="form-select month-select" required></select>
                </div>
                <div class="col-md-3">
                  <select name="term_end_month[]" class="form-select month-select" required></select>
                </div>
                <div class="col-md-1 d-flex justify-content-end">
                  <button type="button" class="btn btn-danger btn-sm remove-term-btn">X</button>
                </div>
              </div>
            </div>
          </div>

          <!-- Add Term Button -->
          <div class="mb-3">
            <button type="button" class="btn btn-outline-primary" id="addTermBtn">+ Add Another Term</button>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="submit" form="termForm" class="btn btn-success">Save Terms</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const currentYear = new Date().getFullYear();
const yearStartSelect = document.getElementById('academicYearStart');
const yearEndSelect = document.getElementById('academicYearEnd');

for (let i = 0; i <= 10; i++) {
  const year = currentYear + i;
  yearStartSelect.innerHTML += `<option value="${year}">${year}</option>`;
}

function updateYearEnd() {
  const selected = parseInt(yearStartSelect.value);
  yearEndSelect.innerHTML = `<option value="${selected + 1}">${selected + 1}</option>`;
}
yearStartSelect.addEventListener('change', updateYearEnd);
updateYearEnd();

const months = [
  "January", "February", "March", "April", "May", "June",
  "July", "August", "September", "October", "November", "December"
];

function populateMonthSelects(context = document) {
  const selects = context.querySelectorAll('.month-select');
  selects.forEach(select => {
    select.innerHTML = '';
    months.forEach(month => {
      select.innerHTML += `<option value="${month}">${month}</option>`;
    });
  });
}
populateMonthSelects();

document.getElementById('addTermBtn').addEventListener('click', function () {
  const container = document.getElementById('termsContainer');

  const termGroup = document.createElement('div');
  termGroup.classList.add('term-group', 'border', 'rounded', 'p-3', 'mb-3');

  termGroup.innerHTML = `
    <div class="row align-items-center g-2">
      <div class="col-md-5">
        <input type="text" name="term_name[]" class="form-control" placeholder="Term Name (e.g. 1st Quarter)" required>
      </div>
      <div class="col-md-3">
        <select name="term_start_month[]" class="form-select month-select" required></select>
      </div>
      <div class="col-md-3">
        <select name="term_end_month[]" class="form-select month-select" required></select>
      </div>
      <div class="col-md-1 d-flex justify-content-end">
        <button type="button" class="btn btn-danger btn-sm remove-term-btn">X</button>
      </div>
    </div>
  `;

  container.appendChild(termGroup);
  populateMonthSelects(termGroup);
});

document.getElementById('termsContainer').addEventListener('click', function (e) {
  if (e.target.classList.contains('remove-term-btn')) {
    e.target.closest('.term-group').remove();
  }
});

document.getElementById('termForm').addEventListener('submit', function (e) {
  e.preventDefault();

  const form = this;
  const termInputs = form.querySelectorAll('input[name="term_name[]"]');

  let valid = true;
  termInputs.forEach(input => {
    if (!input.value.trim()) {
      valid = false;
    }
  });

  if (!valid) {
    alert("Please set term.");
    return;
  }

  const formData = new FormData(form);

  fetch("{{ route('terms.store') }}", {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
    },
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    alert(data.message);
    form.reset();
    document.getElementById('termsContainer').innerHTML = '';
    document.getElementById('addTermBtn').click(); // re-add first term
    bootstrap.Modal.getInstance(document.getElementById('SetTerm')).hide();
  })
  .catch(async error => {
    const text = await error.text?.();
    console.error('Error response:', text);
    alert("Something went wrong. See console.");
  });
});

document.addEventListener('DOMContentLoaded', function () {
    // ========== Faculty vs Student ==========
    const facultyCount = {{ $facultyCount }};
    const studentCount = {{ $studentCount }};
    const totalRatio = facultyCount + studentCount;
    const ctxFS = document.getElementById('facultyStudentChart').getContext('2d');

    if (totalRatio > 0) {
        new Chart(ctxFS, {
            type: 'pie',
            data: {
                labels: ['Faculty', 'Students'],
                datasets: [{
                    data: [facultyCount, studentCount],
                    backgroundColor: ['#1cc88a', '#36b9cc'],
                    borderColor: '#fff',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: false,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    } else {
        ctxFS.beginPath();
        ctxFS.arc(75, 75, 60, 0, 2 * Math.PI);
        ctxFS.strokeStyle = '#ced4da';
        ctxFS.lineWidth = 2;
        ctxFS.stroke();
    }

    const legendFS = document.getElementById('facultyStudentLegend');
    legendFS.innerHTML = `
        <div class="d-flex align-items-center mb-1">
            <span style="width: 12px; height: 12px; background-color: #1cc88a; display: inline-block; margin-right: 8px;"></span>
            <span><strong>Faculty:</strong> ${facultyCount}</span>
        </div>
        <div class="d-flex align-items-center mb-1">
            <span style="width: 12px; height: 12px; background-color: #36b9cc; display: inline-block; margin-right: 8px;"></span>
            <span><strong>Students:</strong> ${studentCount}</span>
        </div>
        <div class="fw-bold mt-2">Total: ${totalRatio}</div>
    `;


    // ========== Clients per College ==========
    const collegeData = @json($clientsPerCollege);
    const total = {{ $clientsTotal }};
    const ctxCollege = document.getElementById('collegeClientsChart').getContext('2d');

    const colors = ['#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'];
    const labels = Object.keys(collegeData);
    const values = Object.values(collegeData);

    if (total > 0) {
        new Chart(ctxCollege, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderColor: '#fff',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: false,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    } else {
        ctxCollege.beginPath();
        ctxCollege.arc(75, 75, 60, 0, 2 * Math.PI);
        ctxCollege.strokeStyle = '#ced4da';
        ctxCollege.lineWidth = 2;
        ctxCollege.stroke();
    }

    const collegeLegend = document.getElementById('collegeLegend');
    collegeLegend.innerHTML = labels.map((label, index) => `
        <div class="d-flex align-items-center mb-1">
            <span style="width: 12px; height: 12px; background-color: ${colors[index]}; display: inline-block; margin-right: 8px;"></span>
            <span><strong>${label}:</strong> ${collegeData[label]}</span>
        </div>
    `).join('') + `<div class="fw-bold mt-2">Total: ${total}</div>`;


    // ========== Individual Submissions per College ==========
    const individualsData = @json($individualsPerCollege);
    const totalIndividuals = {{ $individualsTotal }};
    const ctxIndividuals = document.getElementById('individualsChart').getContext('2d');

    const indivColors = ['#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'];
    const indivLabels = Object.keys(individualsData);
    const indivValues = Object.values(individualsData);

    if (totalIndividuals > 0) {
        new Chart(ctxIndividuals, {
            type: 'pie',
            data: {
                labels: indivLabels,
                datasets: [{
                    data: indivValues,
                    backgroundColor: indivColors,
                    borderColor: '#fff',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: false,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    } else {
        ctxIndividuals.beginPath();
        ctxIndividuals.arc(75, 75, 60, 0, 2 * Math.PI);
        ctxIndividuals.strokeStyle = '#ced4da';
        ctxIndividuals.lineWidth = 2;
        ctxIndividuals.stroke();
    }

    const indivLegend = document.getElementById('individualsLegend');
    indivLegend.innerHTML = indivLabels.map((label, index) => `
        <div class="d-flex align-items-center mb-1">
            <span style="width: 12px; height: 12px; background-color: ${indivColors[index]}; display: inline-block; margin-right: 8px;"></span>
            <span><strong>${label}:</strong> ${individualsData[label]}</span>
        </div>
    `).join('') + `<div class="fw-bold mt-2">Total: ${totalIndividuals}</div>`;
});

document.addEventListener('DOMContentLoaded', function () {
    const projectsData = @json($projectsPerCollege);
    const totalProjects = {{ $projectsTotal }};
    const ctxProjects = document.getElementById('projectChart').getContext('2d');

    const projectColors = ['#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'];
    const projectLabels = Object.keys(projectsData);
    const projectCounts = Object.values(projectsData);

    const projectLegend = document.getElementById('projectLegend');

    if (totalProjects > 0) {
        // Render actual pie chart
        new Chart(ctxProjects, {
            type: 'pie',
            data: {
                labels: projectLabels,
                datasets: [{
                    data: projectCounts,
                    backgroundColor: projectColors,
                    borderColor: '#fff',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    } else {
        // Draw gray border circle when no data
        ctxProjects.beginPath();
        ctxProjects.arc(100, 100, 90, 0, 2 * Math.PI);
        ctxProjects.strokeStyle = '#ced4da';
        ctxProjects.lineWidth = 2;
        ctxProjects.stroke();
    }

    // Always show legend regardless of data
    projectLegend.innerHTML = projectLabels.map((label, index) => `
        <div class="d-flex align-items-center mb-1">
            <span style="width: 12px; height: 12px; background-color: ${projectColors[index]}; display: inline-block; margin-right: 8px;"></span>
            <span><strong>${label}:</strong> ${projectsData[label]}</span>
        </div>
    `).join('') + `<div class="fw-bold mt-2">Total: ${totalProjects}</div>`;
});

document.addEventListener('DOMContentLoaded', function () {
    const outreachData = @json($outreachPerCollege);
    const totalOutreach = {{ $outreachTotal }};
    const ctxOutreach = document.getElementById('outreachChart').getContext('2d');

    const outreachColors = ['#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'];
    const outreachLabels = Object.keys(outreachData);
    const outreachCounts = Object.values(outreachData);
    const outreachLegend = document.getElementById('outreachLegend');

    if (totalOutreach > 0) {
        new Chart(ctxOutreach, {
            type: 'pie',
            data: {
                labels: outreachLabels,
                datasets: [{
                    data: outreachCounts,
                    backgroundColor: outreachColors,
                    borderColor: '#fff',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    } else {
        // Hollow circle if no outreach data
        ctxOutreach.beginPath();
        ctxOutreach.arc(100, 100, 90, 0, 2 * Math.PI);
        ctxOutreach.strokeStyle = '#ced4da';
        ctxOutreach.lineWidth = 2;
        ctxOutreach.stroke();
    }

    // Legend (always shown)
    outreachLegend.innerHTML = outreachLabels.map((label, index) => `
        <div class="d-flex align-items-center mb-1">
            <span style="width: 12px; height: 12px; background-color: ${outreachColors[index]}; display: inline-block; margin-right: 8px;"></span>
            <span><strong>${label}:</strong> ${outreachData[label]}</span>
        </div>
    `).join('') + `<div class="fw-bold mt-2">Total: ${totalOutreach}</div>`;
});
</script>
</body>
</html>
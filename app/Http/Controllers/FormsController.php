<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Document;
use App\Models\Faculty;
use App\Models\Term;
use Carbon\Carbon;

class FormsController extends Controller
{
    public function forms()
    {
        return view('faculty_forms');
    }

    public function index()
    {
        $documents = Document::all();
        return view('your-view-name', compact('documents'));
    }

    public function dashboard(Request $request)
    {
        $uniqueTerms = Term::select('start_year', 'end_year')
        ->distinct()
        ->orderByDesc('start_year')
        ->get();

        $currentYear = now()->year;
        $currentAcademic = $uniqueTerms->first(function ($term) use ($currentYear) {
            return $term->start_year <= $currentYear && $term->end_year >= $currentYear;
        });

        $selectedTermYears = null;

        if ($request->has('term')) {
            $decoded = json_decode($request->term, true);

            if (is_array($decoded) && isset($decoded['start_year']) && isset($decoded['end_year'])) {
                $selectedTermYears = $decoded;
            } else {
                $term = Term::find($request->term);
                if ($term) {
                    $selectedTermYears = [
                        'start_year' => $term->start_year,
                        'end_year' => $term->end_year,
                    ];
                }
            }
        } elseif ($currentAcademic) {
            $selectedTermYears = [
                'start_year' => $currentAcademic->start_year,
                'end_year' => $currentAcademic->end_year,
            ];
        } else {
            $firstTerm = $uniqueTerms->first();
            $selectedTermYears = [
                'start_year' => $firstTerm->start_year,
                'end_year' => $firstTerm->end_year,
            ];
        }

        // Get all terms for selected academic year
        $terms = Term::where('start_year', $selectedTermYears['start_year'])
                    ->where('end_year', $selectedTermYears['end_year'])
                    ->get();

        $startDate = Carbon::parse($terms->first()->start_month . ' ' . $terms->first()->start_year)->startOfMonth();
        $endDate = Carbon::parse($terms->last()->end_month . ' ' . $terms->last()->end_year)->endOfMonth();

        // Faculty Points
        $faculties = Faculty::with(['documents' => function ($q) use ($startDate, $endDate) {
            $q->where('status', 'approved')->whereBetween('date', [$startDate, $endDate]);
        }, 'groupDocuments' => function ($q) use ($startDate, $endDate) {
            $q->where('status', 'approved')->whereBetween('date', [$startDate, $endDate]);
        }])->get();

        $facultyPoints = $faculties->map(function ($faculty) {
            $individualPoints = $faculty->documents->sum('points');
            $groupPoints = $faculty->groupDocuments->sum(fn ($doc) => (int) $doc->pivot->points);
            $totalPoints = $individualPoints + $groupPoints;

            return [
                'name' => $faculty->first_name . ' ' . $faculty->last_name,
                'points' => $totalPoints,
            ];
        })
        ->filter(fn ($faculty) => $faculty['points'] > 0)
        ->sortByDesc('points')
        ->values();

        // Faculty over Students Extensionist Ratio
        $facultyCount = DB::table('documents')
            ->whereBetween('date', [$startDate, $endDate])
            ->where('status', 'approved')
            ->distinct('faculty_id')
            ->count('faculty_id');

        $studentCount = DB::table('documents')
            ->whereBetween('date', [$startDate, $endDate])
            ->where('status', 'approved')
            ->sum('student');

        $colleges = ['CAS', 'CME', 'COE', 'Graduate School'];
        $clientsPerCollege = [];

        foreach ($colleges as $college) {
            $clientsPerCollege[$college] = DB::table('documents')
                ->where('status', 'approved')
                ->where('college_submitted', $college)
                ->whereBetween('date', [$startDate, $endDate])
                ->sum('clients');
        }

        $clientsTotal = array_sum($clientsPerCollege);

        $individualsPerCollege = [];

        foreach ($colleges as $college) {
            $individualsPerCollege[$college] = DB::table('documents')
                ->where('status', 'approved')
                ->where('submission_type', 'individual')
                ->where('college_submitted', $college)
                ->whereBetween('date', [$startDate, $endDate])
                ->count();
        }

        $individualsTotal = array_sum($individualsPerCollege);

        $projectsPerCollege = [];

        foreach ($colleges as $college) {
            $projectsPerCollege[$college] = DB::table('documents')
                ->where('status', 'approved')
                ->where('service_type', 'project')
                ->where('college_submitted', $college)
                ->whereBetween('date', [$startDate, $endDate])
                ->count();
        }

        $projectsTotal = array_sum($projectsPerCollege);

        $outreachPerCollege = [];

        foreach ($colleges as $college) {
            $outreachPerCollege[$college] = DB::table('documents')
                ->where('status', 'approved')
                ->where('service_type', 'outreach')
                ->where('college_submitted', $college)
                ->whereBetween('date', [$startDate, $endDate])
                ->count();
        }

        $outreachTotal = array_sum($outreachPerCollege);

        return view('admin_dashboard', [
            'termGroups' => $uniqueTerms,
            'selectedTermYears' => $selectedTermYears,
            'facultyPoints' => $facultyPoints,
            'facultyCount' => $facultyCount,
            'studentCount' => $studentCount,
            'clientsPerCollege' => $clientsPerCollege,
            'clientsTotal' => $clientsTotal,
            'individualsPerCollege' => $individualsPerCollege,
            'individualsTotal' => $individualsTotal,
            'projectsPerCollege' => $projectsPerCollege,
            'projectsTotal' => $projectsTotal,
            'outreachPerCollege' => $outreachPerCollege,
            'outreachTotal' => $outreachTotal
        ]);
    }

    public function exdashboard()
    {
        $currentYear = Carbon::now()->year;
        
        $clientMonthly = Document::select(
            DB::raw('EXTRACT(MONTH FROM date) AS month'),
            DB::raw('faculties.college AS college'),
            DB::raw('SUM(CAST(clients AS UNSIGNED)) AS total_clients')
        )
        ->join('faculties', 'documents.faculty_id', '=', 'faculties.id')
        ->whereYear('date', $currentYear)
        ->where('documents.status', 'approved')
        ->groupBy('college', 'month')
        ->orderBy('month')
        ->get();
        
        $chartData = [];
        foreach (['CAS','CME','COE'] as $college) {
            $months = array_fill(1, 12, 0);
            foreach ($clientMonthly->where('college', $college) as $row) {
                $months[$row->month] = $row->total_clients;
            }
            $chartData[$college] = array_values($months);
        }

        $brackets = [
            '0–5 years'  => [0, 5],
            '6–10 years' => [6, 10],
            '11–15 years'=> [11, 15],
            '16+ years'  => [16, PHP_INT_MAX],
        ];
        
        $faculties = Faculty::select('service_years')
            ->whereHas('documents', function($q) use ($currentYear) {
                $q->whereYear('date', $currentYear)
                ->where('status', 'approved');
            })
            ->get();
        
        $serviceData = array_fill_keys(array_keys($brackets), 0);
        
        foreach ($faculties as $f) {
            $years = intval($f->service_years);
            foreach ($brackets as $label => [$min, $max]) {
                if ($years >= $min && $years <= $max) {
                    $serviceData[$label]++;
                    break;
                }
            }
        }

        $rankCounts = Faculty::select('academic_rank', DB::raw('COUNT(DISTINCT faculties.id) as total'))
            ->whereHas('documents', fn($q) =>
                $q->where('status', 'approved')
                ->whereYear('date', $currentYear)
            )
            ->groupBy('academic_rank')
            ->pluck('total', 'academic_rank')
            ->toArray();
        
        arsort($rankCounts);
        $rankLabels = array_keys($rankCounts);
        $rankData = array_values($rankCounts);    

        $projectMonthly = Document::select(
            DB::raw('MONTH(date) AS month'),
            DB::raw('faculties.college AS college'),
            DB::raw('COUNT(*) AS total_projects')
        )
        ->join('faculties', 'documents.faculty_id', '=', 'faculties.id')
        ->whereYear('date', $currentYear)
        ->where('documents.status', 'approved')
        ->groupBy('college', 'month')
        ->orderBy('month')
        ->get();
        
        $projectChart = [];
        foreach (['CAS','CME','COE'] as $college) {
            $months = array_fill(1, 12, 0);
            foreach ($projectMonthly->where('college', $college) as $row) {
                $months[$row->month] = $row->total_projects;
            }
            $projectChart[$college] = array_values($months);
        }

        $outreachMonthly = Document::select(
            DB::raw('MONTH(date) AS month'),
            DB::raw('faculties.college AS college'),
            DB::raw('COUNT(*) AS total_outreach')
        )
        ->join('faculties', 'documents.faculty_id', '=', 'faculties.id')
        ->whereYear('date', $currentYear)
        ->where('documents.status', 'approved')
        ->where('service_type', 'outreach')
        ->groupBy('college', 'month')
        ->orderBy('month')
        ->get();
        
        $outreachChart = [];
        foreach (['CAS','CME','COE'] as $college) {
            $months = array_fill(1, 12, 0);
            foreach ($outreachMonthly->where('college', $college) as $row) {
                $months[$row->month] = $row->total_outreach;
            }
            $outreachChart[$college] = array_values($months);
        }
        
        return view('admin_dashboard', compact(
            'chartData',
            'serviceData',
            'rankLabels',
            'rankData',
            'projectChart',
            'outreachChart'
        ));      
    }

    public function createTerm(Request $request)
    {
        $validated = $request->validate([
            'academic_year_start' => 'required|integer',
            'academic_year_end' => 'required|integer|gt:academic_year_start',
            'term_name' => 'required|array',
            'term_name.*' => 'required|string|max:255',
            'term_start_month' => 'required|array',
            'term_start_month.*' => 'required|string|in:January,February,March,April,May,June,July,August,September,October,November,December',
            'term_end_month' => 'required|array',
            'term_end_month.*' => 'required|string|in:January,February,March,April,May,June,July,August,September,October,November,December',
        ]);

        $exists = Term::where('start_year', $request->academic_year_start)
                    ->where('end_year', $request->academic_year_end)
                    ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'This academic year already exists.'
            ], 422);
        }

        foreach ($request->term_name as $index => $name) {
            Term::create([
                'term_name'   => $name,
                'start_month' => $request->term_start_month[$index],
                'end_month'   => $request->term_end_month[$index],
                'start_year'  => $request->academic_year_start,
                'end_year'    => $request->academic_year_end,
            ]);
        }

        return response()->json(['message' => 'Terms successfully saved.']);
    }

    public function checkActiveTerm()
    {
        $today = Carbon::today();

        $term = \App\Models\Term::get()->filter(function ($term) use ($today) {
            $startMonthNum = Carbon::parse("1 " . $term->start_month)->month;
            $endMonthNum = Carbon::parse("1 " . $term->end_month)->month;

            $startDate = Carbon::createFromDate($term->start_year, $startMonthNum, 1);
            $endDate = Carbon::createFromDate($term->end_year, $endMonthNum, 1)->endOfMonth();

            return $today->between($startDate, $endDate);
        })->first();

        if ($term) {
            return response()->json(['exists' => true, 'term' => $term]);
        }

        return response()->json(['exists' => false]);
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'service_type' => 'nullable|string',
            'submission_type' => 'required|in:individual,group',
            'title' => 'required|string|max:255',
            'clients' => 'nullable|string',
            'college_submitted' => 'nullable|string',
            'student' => 'nullable|integer|min:0',
            'date' => 'required|date',
            'role' => 'nullable|string',
            'points' => 'required|numeric|min:0',
            'faculty_members' => 'array|nullable',
            'faculty_members.*.id' => 'required|string',
            'faculty_members.*.role' => 'required|string',
            'faculty_members.*.points' => 'required|numeric|min:0',
            'sdgs' => 'nullable|array',
            'sdgs.*' => 'integer|min:1',
        ]);

        $sdgMap = [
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

        $sdgIds = $request->input('sdgs', []);
        $sdgNames = array_map(fn($id) => $sdgMap[$id] ?? 'Unknown', $sdgIds);

        $submissionDate = Carbon::parse($request->date);
        $submissionMonth = $submissionDate->format('F');
        $submissionYear = $submissionDate->year;

        $term = Term::where('start_year', '<=', $submissionYear)
            ->where('end_year', '>=', $submissionYear)
            ->where(function ($query) use ($submissionMonth) {
                $query->where('start_month', '<=', $submissionMonth)
                    ->where('end_month', '>=', $submissionMonth);
            })
            ->first();

        $termId = $term ? $term->id : null;

        \DB::beginTransaction();

        try {
            if ($request->submission_type === 'group') {
                $facultyMembers = $request->faculty_members;

                if (empty($facultyMembers) || count($facultyMembers) < 2) {
                    return response()->json(['error' => 'At least two faculty members are required for a group submission.'], 422);
                }

                $submitterData = $facultyMembers[0];
                $submitterFaculty = Faculty::where('faculty_id', $submitterData['id'])->first();

                if (!$submitterFaculty) {
                    return response()->json(['error' => 'Submitter faculty not found'], 404);
                }

                $facultyUser = Auth::user();

                if (!$facultyUser || !$facultyUser->faculty) {
                    return response()->json(['error' => 'Unauthorized or faculty data not found'], 403);
                }

                $document = Document::create([
                    'faculty_id' => $facultyUser->faculty->id,
                    'term_id' => $termId,
                    'service_type' => $request->service_type,
                    'submission_type' => $request->submission_type,
                    'title' => $request->title,
                    'clients' => $request->clients,
                    'college_submitted' => $request->college_submitted,
                    'student' => $request->student,
                    'date' => $request->date,
                    'role' => $request->role,
                    'points' => $request->points,
                    'sdgs' => $sdgNames,
                    'status' => 'pending',
                ]);

                $attachData = [];

                foreach ($facultyMembers as $facultyData) {
                    $faculty = Faculty::where('faculty_id', $facultyData['id'])->first();

                    if ($faculty && $faculty->id !== $submitterFaculty->id) {
                        $attachData[$faculty->id] = [
                            'role' => $facultyData['role'] ?? 'co_implementer',
                            'points' => $facultyData['points'] ?? 0,
                        ];
                    }
                }

                if (!empty($attachData)) {
                    $document->faculties()->attach($attachData);
                }

            } else {
                $facultyUser = Auth::user();

                if (!$facultyUser || !$facultyUser->faculty) {
                    return response()->json(['error' => 'Unauthorized or faculty data not found'], 403);
                }

                $document = Document::create([
                    'faculty_id' => $facultyUser->faculty->id,
                    'term_id' => $termId,
                    'service_type' => $request->service_type,
                    'submission_type' => $request->submission_type,
                    'title' => $request->title,
                    'clients' => $request->clients,
                    'college_submitted' => $request->college_submitted,
                    'student' => $request->student,
                    'date' => $request->date,
                    'role' => $request->role,
                    'points' => $request->points,
                    'sdgs' => $sdgNames,
                    'status' => 'pending',
                ]);
            }

            \DB::commit();

            return response()->json([
                'message' => 'Extension service stored successfully!',
                'document' => $document,
                'sdg_names' => $sdgNames
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();

            return response()->json([
                'error' => 'Failed to store document',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function uploadFiles(Request $request)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480',
            'sectionName' => 'required|string',
            'documentId' => 'required|integer'
        ]);
    
        $userId = auth()->id();
        $section = $request->input('sectionName');
        $documentId = $request->input('documentId');
    
        $columnMap = [
            'Project Proposal' => 'proposal',
            'Activity Proposal' => 'proposal',
            'Travel Order/Office Order' => 'order',
            'Special Orders' => 'special_order',
            'Invitation Letter' => 'invitation_letter',
            'Attendance Monitoring' => 'attendance_monitoring',
            'Certificate of Attendance' => 'certificate_attendance',
            'Training Evaluation' => 'training_evaluation',
            'Client Satisfaction' => 'client_satisfaction',
            'Impact Assessment' => 'impact_assessment',
            'Needs Assessment' => 'needs_assessment',
        ];
    
        $column = $columnMap[$section] ?? null;
    
        if (!$column) {
            \Log::warning("Upload attempt with invalid section name: {$section} by user ID: {$userId}");
            return response()->json(['error' => 'Invalid section'], 400);
        }
    
        if (!$request->hasFile('files')) {
            \Log::warning("No files uploaded by user ID: {$userId}");
            return response()->json(['error' => 'No files uploaded'], 400);
        }
    
        $document = Document::where('id', $documentId)
                            ->where('faculty_id', $userId)
                            ->first();
    
        if (!$document) {
            \Log::error("Document not found: ID {$documentId} for user ID {$userId}");
            return response()->json(['error' => 'Document not found'], 404);
        }
    
        $uploaded = [];
    
        foreach ($request->file('files') as $file) {
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $path = $file->storeAs('uploads', $filename, 'public');
    
            $uploaded[] = [
                'name' => $file->getClientOriginalName(),
                'path' => 'storage/' . $path,
                'uploaded_at' => now()->toDateTimeString()
            ];
        }
    
        $existing = $document->$column;
    
        if (!is_array($existing)) {
            $existing = json_decode($existing, true) ?? [];
        }
    
        $merged = array_merge($existing, $uploaded);
        $document->$column = $merged;
    
        $document->save();
    
        \Log::info("User ID {$userId} uploaded files to '{$column}' in document ID {$documentId}");
    
        return response()->json([
            'success' => true,
            'uploaded' => $uploaded
        ]);
    }    

    public function deleteFile(Request $request)
    {
        $filePath = $request->input('path');
        
        if (Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
            return response()->json(['message' => 'File deleted successfully']);
        }
    
        return response()->json(['error' => 'File not found'], 404);
    }

    public function action(Request $request)
    {
        $request->validate([
            'document_id' => 'required|exists:documents,id',
            'action_type' => 'required|in:approve,reject',
        ]);

        $document = Document::findOrFail($request->document_id);

        if ($request->action_type === 'approve') {
            $document->status = 'approved';
            $document->comments = null;
        } elseif ($request->action_type === 'reject') {
            $request->validate([
                'comments' => 'required|string',
            ]);
            $document->status = 'rejected';
            $document->comments = $request->comments;
        }

        $document->save();

        return redirect()->back()->with('success', 'Document has been ' . $document->status . ' successfully!');
    }

    public function updateDocument(Request $request, $id)
    {
        $documentId = $request->input('document_id');
        $document = Document::findOrFail($documentId);

        $document->status = "done";

        if ($request->input('extension') === 'outreach') {
            $document->title = $request->input('activity_title');
        } elseif ($request->input('extension') === 'project') {
            $document->title = $request->input('project_title');
        }
        
        $document->activity_program = json_encode($request->input('activity_program', []) ?? []);
        $document->project_program = json_encode($request->input('project_program', []) ?? []);
        $document->faculty_name = json_encode($request->input('faculty_name', []) ?? []);
        $document->faculty_involve = json_encode($request->input('faculty_involve', []) ?? []);

        $document->type = $request->input('extension');
        $document->activity_document = $request->input('activity_document');
        $document->activity_date = $request->input('activity_date');
        $document->activity_role = $request->input('activity_role');
        $document->project_document = $request->input('project_document');
        $document->project_date = $request->input('project_date');
        $document->project_role = $request->input('project_role');

        $document->save();

        return redirect()->back()->with('success', 'Document updated successfully.');
    }

    public function coordsDashboard(Request $request)
    {
        if (!session()->has('user')) {
            return redirect('/')->with('error', 'You must log in first.');
        }

        $role = session('role');

        if (!$role || !in_array($role, ['CAS', 'CME', 'COE', 'Graduate School'])) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }

        $terms = Term::orderByDesc('start_year')
            ->orderByDesc('end_year')
            ->get()
            ->groupBy(function ($term) {
                return $term->start_year . '-' . $term->end_year;
            });

        $academicYears = $terms->keys();

        $currentYear = date('Y');
        $currentMonth = date('n');

        if ($currentMonth >= 6) {
            $currentAcademicYear = $currentYear . '-' . ($currentYear + 1);
        } else {
            $currentAcademicYear = ($currentYear - 1) . '-' . $currentYear;
        }

        $selectedAcademicYear = $request->input('term', $currentAcademicYear);

        if (strpos($selectedAcademicYear, '-') === false) {
            return redirect()->back()->with('error', 'Invalid academic year format.');
        }

        [$startYear, $endYear] = explode('-', $selectedAcademicYear);

        if (!in_array($selectedAcademicYear, $academicYears->toArray())) {
            return redirect()->back()->with('error', 'Invalid academic year.');
        }

        $termIds = Term::where('start_year', $startYear)
            ->where('end_year', $endYear)
            ->pluck('id');

        $statusDocuments = Document::whereIn('term_id', $termIds)
            ->where('college_submitted', $role)
            ->whereIn('status', ['approved', 'rejected'])
            ->with('submitter')
            ->orderByDesc('updated_at')
            ->get();

        $approvedCount = $statusDocuments->where('status', 'approved')->count();
        $rejectedCount = $statusDocuments->where('status', 'rejected')->count();

        $pendingCount = Document::whereIn('status', ['pending', 'resubmitted'])
            ->where('college_submitted', $role)
            ->count();

        $pendingForms = Document::whereIn('status', ['pending', 'resubmitted'])
            ->where('college_submitted', $role)
            ->with('submitter')
            ->get();

        $document = $request->has('id') 
            ? Document::with('submitter')->find($request->id) 
            : null;

        return view('coords_dashboard', compact(
            'role',
            'academicYears',
            'selectedAcademicYear',
            'statusDocuments',
            'approvedCount',
            'rejectedCount',
            'pendingCount',
            'pendingForms',
            'document'
        ));
    }

    public function getDocumentFiles($documentId)
    {
        $document = Document::with('faculties', 'submitter')->find($documentId);

        if (!$document) {
            return response()->json(['error' => 'Document not found'], 404);
        }

        $files = [
            'proposal' => (array) $document->proposal,
            'order' => (array) $document->order,
            'special_order' => (array) $document->special_order,
            'invitation_letter' => (array) $document->invitation_letter,
            'attendance_monitoring' => (array) $document->attendance_monitoring,
            'certificate_attendance' => (array) $document->certificate_attendance,
            'training_evaluation' => (array) $document->training_evaluation,
            'client_satisfaction' => (array) $document->client_satisfaction,
            'impact_assessment' => (array) $document->impact_assessment,
            'needs_assessment' => (array) $document->needs_assessment,
        ];

        $files = array_map(function ($fileArray) {
            return array_map(function ($file) {
                return [
                    'name' => $file['name'] ?? 'Unnamed File',
                    'path' => isset($file['path']) ? asset('storage/' . $file['path']) : '#'
                ];
            }, $fileArray);
        }, $files);

        $serviceType = $document->service_type;
        $submissionType = $document->submission_type;
        $sdgs = $document->sdgs ?? [];

        $members = [];

        if ($submissionType === 'group') {
            $roleOrder = [
                'Project Leader',
                'Project Co-Implementer',
                'Organizer/Consultant/Coordinator',
                'Resource Speaker/Lecturer',
                'Facilitator'
            ];

            if ($document->submitter) {
                $members[] = [
                    'name' => $document->submitter->first_name . ' ' . $document->submitter->last_name,
                    'role' => $document->role,
                    'points' => (int) $document->points
                ];
            }

            $otherMembers = $document->faculties->filter(function ($faculty) use ($document) {
                return $faculty->id !== $document->faculty_id;
            })->map(function ($faculty) {
                return [
                    'name' => $faculty->first_name . ' ' . $faculty->last_name,
                    'role' => $faculty->pivot->role,
                    'points' => (int) $faculty->pivot->points
                ];
            });

            $members = collect($members)
                ->merge($otherMembers)
                ->sortBy(function ($member) use ($roleOrder) {
                    return array_search($member['role'], $roleOrder);
                })->values()->toArray();
        }

        return response()->json([
            'files' => $files,
            'sdgs' => $sdgs,
            'service_type' => $serviceType,
            'submission_type' => $submissionType,
            'members' => $members,
            'status' => $document->status,
            'comments' => $document->comments
        ]);
    }
           
    public function adminReports()
    {
        $faculties = Faculty::select('id', 'first_name', 'last_name', 'college')
                            ->orderBy('last_name')
                            ->get();
    
        return view('admin_reports', compact('faculties'));
    }

    public function filterReports(Request $request)
    {
        $college = $request->input('college');
    
        $faculties = Faculty::select('id', 'first_name', 'last_name', 'college')
            ->when($college !== 'ALL', function ($query) use ($college) {
                $query->where('college', $college);
            })
            ->get();
    
        return response()->json($faculties);
    }

    public function getFacultyDocuments(Request $request)
    {
        $facultyId = $request->input('faculty_id');

        $individualDocs = Document::with(['submitter', 'faculties'])
            ->where('faculty_id', $facultyId)
            ->where('status', 'approved');

        $groupDocs = Document::with(['submitter', 'faculties'])
            ->whereHas('faculties', function ($query) use ($facultyId) {
                $query->where('document_faculty.faculty_id', $facultyId);
            })
            ->where('status', 'approved');

        $documents = $individualDocs->union($groupDocs)->orderBy('title')->get();

        return response()->json($documents->map(function ($doc) {
            return [
                'id' => $doc->id,
                'title' => $doc->title,
                'submission_type' => $doc->submission_type,
                'service_type' => $doc->service_type,
                'clients' => $doc->clients,
                'date' => $doc->date,
                'role' => $doc->role,
                'points' => $doc->points,
                'sdgs' => $doc->sdgs,
                'status' => $doc->status,
                'department' => $doc->submitter?->department,
                'proposal' => $doc->proposal,
                'order' => $doc->order,
                'special_order' => $doc->special_order,
                'invitation_letter' => $doc->invitation_letter,
                'attendance_monitoring' => $doc->attendance_monitoring,
                'certificate_attendance' => $doc->certificate_attendance,
                'training_evaluation' => $doc->training_evaluation,
                'client_satisfaction' => $doc->client_satisfaction,
                'impact_assessment' => $doc->impact_assessment,
                'needs_assessment' => $doc->needs_assessment,
                'faculty_members' => $doc->submission_type === 'group'
                    ? $doc->faculties->map(function ($faculty) {
                        return [
                            'id' => $faculty->id,
                            'name' => $faculty->first_name . ' ' . $faculty->last_name,
                            'department' => $faculty->department,
                            'college' => $faculty->college,
                            'role' => $faculty->pivot->role,
                            'points' => $faculty->pivot->points,
                        ];
                    })
                    : null,
            ];
        }));
    }

    public function getSectionFiles(Request $request)
    {
        $documentId = $request->input('document_id');
        $section = $request->input('section');
        $validSections = [
            'proposal', 'order', 'special_order', 'invitation_letter',
            'attendance_monitoring', 'certificate_attendance',
            'training_evaluation', 'client_satisfaction',
            'impact_assessment', 'needs_assessment'
        ];

        if (!in_array($section, $validSections)) {
            return response()->json(['error' => 'Invalid section'], 400);
        }

        $document = Document::select($section)->find($documentId);
        if (!$document) {
            return response()->json(['error' => 'Document not found'], 404);
        }

        $rawFiles = $document->$section;

        $files = is_string($rawFiles) ? json_decode($rawFiles, true) : (is_array($rawFiles) ? $rawFiles : []);

        $files = array_map(function ($file) {
            $rawPath = $file['path'] ?? '';
            $relativePath = str_replace('storage/', '', $rawPath);

            return [
                'name' => $file['name'] ?? basename($relativePath),
                'path' => asset($rawPath),
            ];
        }, $files);

        return response()->json(array_values($files));
    }

    public function resubmit(Request $request, $id)
    {
        $document = Document::findOrFail($id);
        $document->status = 'resubmitted';
        $document->save();

        return response()->json(['message' => 'Document resubmitted successfully.']);
    }

    public function coordsReports(Request $request)
    {
        $role = Session::get('role');

        $uniqueTerms = Term::select('start_year', 'end_year')
            ->distinct()
            ->orderByDesc('start_year')
            ->get();

        $currentYear = now()->year;
        $currentAcademic = $uniqueTerms->first(function ($term) use ($currentYear) {
            return $term->start_year <= $currentYear && $term->end_year >= $currentYear;
        });

        $selectedTermYears = null;

        if ($request->has('term')) {
            $decoded = json_decode($request->term, true);

            if (is_array($decoded) && isset($decoded['start_year']) && isset($decoded['end_year'])) {
                $selectedTermYears = $decoded;
            } else {
                $term = Term::find($request->term);
                if ($term) {
                    $selectedTermYears = [
                        'start_year' => $term->start_year,
                        'end_year' => $term->end_year,
                    ];
                }
            }
        } elseif ($currentAcademic) {
            $selectedTermYears = [
                'start_year' => $currentAcademic->start_year,
                'end_year' => $currentAcademic->end_year,
            ];
        } else {
            $firstTerm = $uniqueTerms->first();
            $selectedTermYears = [
                'start_year' => $firstTerm->start_year,
                'end_year' => $firstTerm->end_year,
            ];
        }

        $terms = Term::where('start_year', $selectedTermYears['start_year'])
                    ->where('end_year', $selectedTermYears['end_year'])
                    ->get();

        $startDate = Carbon::parse($terms->first()->start_month . ' ' . $terms->first()->start_year)->startOfMonth();
        $endDate = Carbon::parse($terms->last()->end_month . ' ' . $terms->last()->end_year)->endOfMonth();

        $faculties = Faculty::select('faculties.id', 'faculties.first_name', 'faculties.last_name', 'faculties.college')
            ->join('documents', 'faculties.id', '=', 'documents.faculty_id')
            ->where('documents.college_submitted', $role)
            ->whereBetween('documents.date', [$startDate, $endDate])
            ->distinct()
            ->orderBy('faculties.last_name')
            ->get();

        return view('coords_reports', [
            'termGroups' => $uniqueTerms,
            'selectedTermYears' => $selectedTermYears,
            'faculties' => $faculties,
        ]);
    }

    public function getFacultyList(Request $request)
    {
        $role = Session::get('role');

        $faculties = Faculty::select('faculties.id', 'faculties.first_name', 'faculties.last_name', 'faculties.college')
            ->join('documents', 'faculties.id', '=', 'documents.faculty_id')
            ->where('documents.college_submitted', $role)
            ->distinct()
            ->orderBy('faculties.last_name')
            ->get();

        return response()->json($faculties);
    }

    public function coordsGetFacultyDocuments(Request $request)
    {
        $role = Session::get('role');
        $facultyId = $request->input('faculty_id');

        $individualDocs = Document::with(['submitter', 'faculties'])
            ->where('faculty_id', $facultyId)
            ->where('status', 'approved')
            ->where('college_submitted', $role);

        $groupDocs = Document::with(['submitter', 'faculties'])
            ->whereHas('faculties', function ($query) use ($facultyId) {
                $query->where('document_faculty.faculty_id', $facultyId);
            })
            ->where('status', 'approved')
            ->where('college_submitted', $role);

        $documents = $individualDocs->union($groupDocs)->orderBy('title')->get();

        return response()->json($documents->map(function ($doc) {
            return [
                'id' => $doc->id,
                'title' => $doc->title,
                'submission_type' => $doc->submission_type,
                'service_type' => $doc->service_type,
                'clients' => $doc->clients,
                'date' => $doc->date,
                'role' => $doc->role,
                'points' => $doc->points,
                'sdgs' => $doc->sdgs,
                'status' => $doc->status,
                'department' => $doc->submitter?->department,
                'proposal' => $doc->proposal,
                'order' => $doc->order,
                'special_order' => $doc->special_order,
                'invitation_letter' => $doc->invitation_letter,
                'attendance_monitoring' => $doc->attendance_monitoring,
                'certificate_attendance' => $doc->certificate_attendance,
                'training_evaluation' => $doc->training_evaluation,
                'client_satisfaction' => $doc->client_satisfaction,
                'impact_assessment' => $doc->impact_assessment,
                'needs_assessment' => $doc->needs_assessment,
                'faculty_members' => $doc->submission_type === 'group'
                    ? $doc->faculties->map(function ($faculty) {
                        return [
                            'id' => $faculty->id,
                            'name' => $faculty->first_name . ' ' . $faculty->last_name,
                            'department' => $faculty->department,
                            'college' => $faculty->college,
                            'role' => $faculty->pivot->role,
                            'points' => $faculty->pivot->points,
                        ];
                    })
                    : null,
            ];
        }));
    }

    public function coordsGetSectionFiles(Request $request)
    {
        $documentId = $request->input('document_id');
        $section = $request->input('section');
        $validSections = [
            'proposal', 'order', 'special_order', 'invitation_letter',
            'attendance_monitoring', 'certificate_attendance',
            'training_evaluation', 'client_satisfaction',
            'impact_assessment', 'needs_assessment'
        ];

        if (!in_array($section, $validSections)) {
            return response()->json(['error' => 'Invalid section'], 400);
        }

        $document = Document::select($section)->find($documentId);
        if (!$document) {
            return response()->json(['error' => 'Document not found'], 404);
        }

        $rawFiles = $document->$section;

        $files = is_string($rawFiles) ? json_decode($rawFiles, true) : (is_array($rawFiles) ? $rawFiles : []);

        $files = array_map(function ($file) {
            $rawPath = $file['path'] ?? '';
            $relativePath = str_replace('storage/', '', $rawPath);

            return [
                'name' => $file['name'] ?? basename($relativePath),
                'path' => asset($rawPath),
            ];
        }, $files);

        return response()->json(array_values($files));
    }
}

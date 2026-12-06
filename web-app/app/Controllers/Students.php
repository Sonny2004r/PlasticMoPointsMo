<?php

namespace App\Controllers;

use App\Models\StudentFineModel;
use App\Models\StudentModel;
use App\Models\TransactionModel;
use App\Models\RedemptionModel;

class Students extends BaseController
{
    public function index()
    {
        $studentModel = new StudentModel();

        $keyword    = $this->request->getGet('search');
        $show       = $this->request->getGet('show');
        $yearFilter = $this->request->getGet('year_level');

        // ✅ CRITICAL FIX: Apply filters based on the `show` parameter
        //    Graduated students have status = 'inactive', so we MUST
        //    NOT filter by status='active' when showing them.
        if ($show === 'graduated') {
            $studentModel->where('enrollment_status', 'graduated');
        } elseif ($show === 'inactive') {
            $studentModel->where('enrollment_status', 'inactive');
        } elseif ($show === 'all') {
            // no filter — show everything
        } else {
            // DEFAULT (Active tab)
            $studentModel->where('status', 'active');
            $studentModel->where('enrollment_status', 'active');
        }

        if ($keyword) {
            $studentModel->groupStart()
                ->like('student_id', $keyword)
                ->orLike('first_name', $keyword)
                ->orLike('last_name', $keyword)
            ->groupEnd();
        }

        if (!empty($yearFilter)) {
            $studentModel->where('year_level', $yearFilter);
        }

        $studentModel
            ->orderBy('CAST(year_level AS UNSIGNED)', 'ASC', false)
            ->orderBy('last_name', 'ASC')
            ->orderBy('first_name', 'ASC');

        $data['students']    = $studentModel->findAll();
        $data['search']      = $keyword;
        $data['show']        = $show;
        $data['currentYear'] = $yearFilter;

        // Complete student list for Report modal generation
        $data['allStudentsForReport'] = (new StudentModel())
            ->orderBy('CAST(year_level AS UNSIGNED)', 'ASC', false)
            ->orderBy('last_name', 'ASC')
            ->orderBy('first_name', 'ASC')
            ->findAll();

        // ✅ Statistics
        $data['totalStudents'] = (new StudentModel())
            ->where('status', 'active')
            ->where('enrollment_status', 'active')
            ->countAllResults();

        $data['activeStudents'] = (new StudentModel())
            ->where('status', 'active')
            ->where('enrollment_status', 'active')
            ->countAllResults();

        $data['inactiveStudents'] = (new StudentModel())
            ->where('enrollment_status', 'inactive')
            ->countAllResults();

        $data['graduatedStudents'] = (new StudentModel())
            ->where('enrollment_status', 'graduated')
            ->countAllResults();

        $points = (new StudentModel())
            ->selectSum('points_balance')
            ->where('enrollment_status', 'active')
            ->first();

        $data['totalPoints'] = $points['points_balance'] ?? 0;

        return view('students/index', $data);
    }

    public function create()
    {
        return view('students/create');
    }

    public function show($student_id)
    {
        $studentModel     = new StudentModel();
        $studentFineModel = new StudentFineModel();
        $transactionModel = new TransactionModel();
        $redemptionModel  = new RedemptionModel();

        $student = $studentModel->find($student_id);

        if (!$student) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $fineHistory = $studentFineModel
            ->select('student_fines.*, fines.fine_name')
            ->join('fines', 'fines.fine_id = student_fines.fine_id')
            ->where('student_fines.student_id', $student_id)
            ->findAll();

        $transactionHistory = $transactionModel
            ->where('student_id', $student_id)
            ->findAll();

        $redemptionHistory = $redemptionModel
            ->where('student_id', $student_id)
            ->where('status', 'approved')
            ->findAll();

        $totalTransactions = count($transactionHistory);
        $totalFines        = count($fineHistory);
        $totalRedemptions  = count($redemptionHistory);

        $totalBottles = 0;
        foreach ($transactionHistory as $row) {
            $totalBottles += $row['bottle_count'];
        }

        return view('students/show', [
            'student'            => $student,
            'fineHistory'        => $fineHistory,
            'transactionHistory' => $transactionHistory,
            'redemptionHistory'  => $redemptionHistory,
            'totalTransactions'  => $totalTransactions,
            'totalFines'         => $totalFines,
            'totalRedemptions'   => $totalRedemptions,
            'totalBottles'       => $totalBottles
        ]);
    }

    public function store()
    {
        $rules = [
            'student_id' => [
                'label'  => 'Student ID',
                'rules'  => 'required|is_unique[students.student_id]',
                'errors' => [
                    'required'  => 'Student ID is required.',
                    'is_unique' => 'This Student ID already exists in our records.'
                ]
            ],
            'first_name' => [
                'label'  => 'First Name',
                'rules'  => 'required',
                'errors' => ['required' => 'First Name is required.']
            ],
            'last_name' => [
                'label'  => 'Last Name',
                'rules'  => 'required',
                'errors' => ['required' => 'Last Name is required.']
            ],
            'course' => [
                'label'  => 'Course',
                'rules'  => 'required',
                'errors' => ['required' => 'Please provide the student course.']
            ],
            'year_level' => [
                'label'  => 'Year Level',
                'rules'  => 'required|integer',
                'errors' => [
                    'required' => 'Year Level is required.',
                    'integer'  => 'Year Level must be a valid number.'
                ]
            ],
            'section' => [
                'label'  => 'Section',
                'rules'  => 'required',
                'errors' => ['required' => 'Section is required.']
            ],
            'email' => [
                'label'  => 'Email',
                'rules'  => 'permit_empty|valid_email',
                'errors' => ['valid_email' => 'Please enter a valid email address.']
            ],
            'student_photo' => [
                'label'  => 'Student Photo',
                'rules'  => 'permit_empty|is_image[student_photo]|max_size[student_photo,2048]',
                'errors' => [
                    'is_image' => 'Please upload a valid image file (jpg, png, etc.).',
                    'max_size' => 'Student photo must not exceed 2 MB.'
                ]
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $studentModel = new StudentModel();
        $photoName    = null;

        $file = $this->request->getFile('student_photo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $photoName = $file->getRandomName();

            $uploadPath = FCPATH . 'uploads/students';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $file->move($uploadPath, $photoName);
        }

        $studentModel->insert([
            'student_id'        => $this->request->getPost('student_id'),
            'first_name'        => $this->request->getPost('first_name'),
            'middle_name'       => $this->request->getPost('middle_name'),
            'last_name'         => $this->request->getPost('last_name'),
            'course'            => $this->request->getPost('course'),
            'year_level'        => $this->request->getPost('year_level'),
            'section'           => $this->request->getPost('section'),
            'academic_year'     => '2025-2026',
            'enrollment_status' => 'active',
            'email'             => $this->request->getPost('email'),
            'student_photo'     => $photoName,
            'points_balance'    => 0,
            'status'            => 'active'
        ]);

        return redirect()
            ->to('/students')
            ->with('success', 'Student added successfully.');
    }

    public function edit($student_id)
    {
        $studentModel = new StudentModel();
        $student = $studentModel->find($student_id);

        if (!$student) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('students/edit', ['student' => $student]);
    }

    public function editModal($student_id)
    {
        $studentModel = new StudentModel();
        $student = $studentModel->find($student_id);

        if (!$student) {
            return "Student not found.";
        }

        return view('students/edit_modal', ['student' => $student]);
    }

    public function update($student_id)
    {
        $studentModel = new StudentModel();
        $student      = $studentModel->find($student_id);

        if (!$student) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $photoName = $student['student_photo'];
        $file      = $this->request->getFile('student_photo');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $photoName  = $file->getRandomName();
            $uploadPath = FCPATH . 'uploads/students';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $file->move($uploadPath, $photoName);
        }

        $studentModel->update($student_id, [
            'first_name'    => $this->request->getPost('first_name'),
            'middle_name'   => $this->request->getPost('middle_name'),
            'last_name'     => $this->request->getPost('last_name'),
            'course'        => $this->request->getPost('course'),
            'year_level'    => $this->request->getPost('year_level'),
            'section'       => $this->request->getPost('section'),
            'email'         => $this->request->getPost('email'),
            'student_photo' => $photoName
        ]);

        return redirect()
            ->to('/students')
            ->with('success', 'Student updated successfully.');
    }

    public function deactivate($student_id)
    {
        $studentModel = new StudentModel();
        $student = $studentModel->find($student_id);

        if (!$student) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $studentModel->update($student_id, [
            'status' => 'inactive',
            'enrollment_status' => 'inactive'
        ]);

        return redirect()->to('/students')
            ->with('success', 'Student deactivated successfully.');
    }

    public function activate($student_id)
    {
        $studentModel = new StudentModel();
        $student = $studentModel->find($student_id);

        if (!$student) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $studentModel->update($student_id, [
            'status' => 'active',
            'enrollment_status' => 'active'
        ]);

        return redirect()->to('/students')
            ->with('success', 'Student activated successfully.');
    }

    public function graduate($student_id)
    {
        $studentModel = new StudentModel();
        $student = $studentModel->find($student_id);

        if (!$student) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $studentModel->update($student_id, [
            'enrollment_status' => 'graduated',
            'status'            => 'inactive'
        ]);

        return redirect()->to('/students')
            ->with('success', 'Student marked as graduated successfully.');
    }

    public function restore($student_id)
    {
        $studentModel = new StudentModel();
        $student = $studentModel->find($student_id);

        if (!$student) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $studentModel->update($student_id, [
            'enrollment_status' => 'active',
            'status'            => 'active'
        ]);

        return redirect()->to('/students?show=graduated')
            ->with('success', 'Student restored to active list.');
    }

    public function lookup($id)
    {
        $studentModel = new StudentModel();
        $student      = $studentModel->find($id);

        if (!$student) {
            return $this->response->setJSON(['status' => false]);
        }

        return $this->response->setJSON([
            'status'  => true,
            'student' => $student
        ]);
    }

    public function liveSearch()
    {
        $keyword = $this->request->getGet('keyword');

        $studentModel = new StudentModel();

        if (!empty($keyword)) {
            $studentModel
                ->groupStart()
                    ->like('student_id', $keyword)
                    ->orLike('first_name', $keyword)
                    ->orLike('middle_name', $keyword)
                    ->orLike('last_name', $keyword)
                    ->orLike('course', $keyword)
                    ->orLike('section', $keyword)
                ->groupEnd();
        }

        $studentModel
            ->orderBy('CAST(year_level AS UNSIGNED)', 'ASC', false)
            ->orderBy('last_name', 'ASC')
            ->orderBy('first_name', 'ASC');

        $students = $studentModel->findAll();

        return view('students/student_rows', ['students' => $students]);
    }

    public function viewModal($student_id)
    {
        $studentModel = new StudentModel();
        $student = $studentModel->find($student_id);

        if (!$student) {
            return "Student not found.";
        }

        return view('students/view_modal', ['student' => $student]);
    }
}
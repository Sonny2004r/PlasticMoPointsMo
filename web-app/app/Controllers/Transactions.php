<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\StudentModel;

class Transactions extends BaseController
{
    public function index()
    {
        $transactionModel = new TransactionModel();

        $keyword = $this->request->getGet('search');

        $transactionModel
    ->select('
        transactions.*,
        students.first_name,
        students.last_name
    ')
    ->join(
        'students',
        'students.student_id = transactions.student_id'
    )
    ->groupStart()
        ->where('transactions.bottle_count >', 0)
        ->orWhere('transactions.has_invalid_items', 1)
        ->orWhere('transactions.invalid_item_count >', 0)
    ->groupEnd();

        if($keyword)
        {
            $transactionModel
                ->groupStart()
                    ->like('transactions.student_id', $keyword)
                    ->orLike('students.first_name', $keyword)
                    ->orLike('students.last_name', $keyword)
                    ->orLike('transactions.transaction_uuid', $keyword)
                ->groupEnd();
        }

        $data['transactions'] = $transactionModel->orderBy('created_at', 'DESC')->findAll();

        // ==========================================
// Retrieve Bin Images for Each Transaction
// ==========================================
$imageMap = [];

$sessionIDs = array_values(array_unique(array_filter(
    array_column($data['transactions'], 'session_id')
)));

if (!empty($sessionIDs)) {

    $db = \Config\Database::connect();

    $images = $db->table('captured_images')
        ->select('image_id, session_id, review_status, captured_at')
        ->where('image_type', 'bin')
        ->whereIn('session_id', $sessionIDs)
        ->orderBy('captured_at', 'DESC')
        ->get()
        ->getResultArray();

    foreach ($images as $image) {
        $imageMap[$image['session_id']][] = $image;
    }
}

// Attach matching images to each transaction
foreach ($data['transactions'] as &$transaction) {
    $transaction['bin_images'] =
        $imageMap[$transaction['session_id'] ?? 0] ?? [];
}

unset($transaction);
        $data['search'] = $keyword;

        return view(
            'transactions/index',
            [
                'transactions' => $data['transactions'],
                'search' => $keyword,
                'css' => 'transactions.css',
                'title' => 'Transactions'
            ]
        );
    }

    public function create()
    {
        return view('transactions/create');
    }

    public function store()
{
    // --- 1. VALIDATION RULES ---
    $rules = [
        'student_id' => [
            'rules' => 'required',
            'errors' => [
                'required' => 'Student ID is required.'
            ]
        ],
        'bottle_count' => [
            'rules' => 'required|integer|greater_than[0]',
            'errors' => [
                'required' => 'Bottle count is required.',
                'integer' => 'Bottle count must be a number.',
                'greater_than' => 'Bottle count must be greater than zero.'
            ]
        ]
    ];

    if (!$this->validate($rules))
    {
        return redirect()
            ->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    // --- 2. TRANSACTION PROCESSING ---
    $transactionModel = new TransactionModel();
    $studentModel     = new StudentModel();

    $studentId = $this->request->getPost('student_id');
    $bottles   = $this->request->getPost('bottle_count');

    // 1 bottle = 5 points
    $pointsEarned = $bottles * 5;

    $now = date('Y-m-d H:i:s');

    // Save transaction
    $transactionModel->insert([
        'transaction_uuid'    => uniqid(),
        'student_id'          => $studentId,
        'bottle_count'        => $bottles,
        'points_earned'       => $pointsEarned,
        'has_invalid_items'   => 0,
        'invalid_item_count'  => 0,
        'sync_status'         => 'pending',
        'session_started_at'  => $now,
        'session_finished_at' => $now,
        'created_at'          => $now,   // ✅ Explicitly set
    ]);

    // Get current student
    $student = $studentModel->find($studentId);

    if ($student)
    {
        $newBalance = $student['points_balance'] + $pointsEarned;

        $studentModel->update($studentId, [
            'points_balance' => $newBalance
        ]);
    }

    return redirect()
        ->to('/transactions')
        ->with('success', 'Transaction saved successfully.');
}

    // --- STEP 2: AJAX STUDENT VERIFICATION ---
   public function verifyStudent()
{
    $student_id = $this->request->getPost('student_id');

    $studentModel = new StudentModel();

    $student = $studentModel->find($student_id);

    // Student does not exist
    if (!$student)
    {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Student not found.'
        ]);
    }

    // Student is inactive
    if ($student['status'] == 'inactive')
    {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'This student is inactive.'
        ]);
    }

    // Student is active
    return $this->response->setJSON([
        'status' => true,
        'student' => $student
    ]);
}
}
<?php

namespace App\Controllers;

use App\Models\RedemptionModel;
use App\Models\StudentModel;
use App\Models\StudentFineModel;
use App\Models\TransactionModel;

class Redemptions extends BaseController
{
  public function index()
{
    $redemptionModel = new RedemptionModel();
    $studentModel = new \App\Models\StudentModel(); // Added this
    $fineModel = new \App\Models\FineModel();       // Added this

    $keyword = $this->request->getGet('search');

    // Setup the query for the table list
    $redemptionModel
        ->select('
            redemptions.*,
            students.first_name,
            students.last_name,
            fines.fine_name,
            fines.event_date,
            fines.event_type
        ')
        ->join(
            'students',
            'students.student_id = redemptions.student_id'
        )
        ->join(
            'fines',
            'fines.fine_id = redemptions.fine_id',
            'left'
        )
        ->orderBy('redemptions.created_at', 'DESC');

    if($keyword)
    {
        $redemptionModel
            ->groupStart()
                ->like('students.student_id', $keyword)
                ->orLike('students.first_name', $keyword)
                ->orLike('students.last_name', $keyword)
                ->orLike('fines.fine_name', $keyword)
            ->groupEnd();
    }

    // Return the view with ALL the data the page and modal needs
    return view(
        'redemptions/index',
        [
            'redemptions' => $redemptionModel->findAll(),
            'students'    => $studentModel->where('status', 'active')->findAll(), // Added for Modal
            'fines'       => $fineModel->findAll(),                             // Added for Modal
            'search'      => $keyword,
            'title'       => 'Redemptions',
            'css'         => 'redemptions.css'
        ]
    );
}

    public function create()
    {
        $studentModel = new \App\Models\StudentModel();
        $fineModel = new \App\Models\FineModel();

        $data['students'] = $studentModel->findAll();
        $data['fines'] = $fineModel->findAll();

        return view('redemptions/create', $data);
    }

   public function store()
{
    $redemptionModel = new \App\Models\RedemptionModel();
    $studentModel = new \App\Models\StudentModel();

    $studentId = $this->request->getPost('student_id');
    $pointsUsed = $this->request->getPost('points_used');

    $student = $studentModel->find($studentId);

    if (!$student)
    {
        return redirect()->back();
    }

    if ($student['points_balance'] < $pointsUsed)
    {
        return redirect()->back()
            ->with('error', 'Insufficient Points');
    }

    $redemptionModel->insert([
        'student_id'  => $studentId,
        'fine_id'     => $this->request->getPost('fine_id'),
        'points_used' => $pointsUsed,
        'status'      => 'pending'
    ]);

    return redirect()->to('/redemptions')
        ->with('success', 'Redemption Request Submitted');
}

    public function approve($id)
    {
        $redemptionModel  = new RedemptionModel();
        $studentModel     = new StudentModel();
        $studentFineModel = new StudentFineModel();

        $redemption = $redemptionModel->find($id);

        if (!$redemption)
        {
            return redirect()->to('/redemptions')->with('error', 'Redemption request not found.');
        }

        if ($redemption['status'] !== 'pending')
        {
            return redirect()->to('/redemptions')->with('error', 'Redemption request has already been processed.');
        }

        $student = $studentModel->find($redemption['student_id']);

        if (!$student)
        {
            return redirect()->to('/redemptions')->with('error', 'Student not found.');
        }

        $pointsUsed = (int) $redemption['points_used'];

        if ((int) $student['points_balance'] < $pointsUsed)
        {
            return redirect()->to('/redemptions')->with('error', 'Student does not have enough points balance.');
        }

        // 1. Deduct points from student balance
        $newBalance = (int) $student['points_balance'] - $pointsUsed;
        $studentModel->update(
            $student['student_id'],
            [
                'points_balance' => $newBalance
            ]
        );

        // 2. Log transaction for student points redemption history
        $transModel = new TransactionModel();
        $now = date('Y-m-d H:i:s');
        $transModel->insert([
            'transaction_uuid'    => uniqid(),
            'student_id'          => $student['student_id'],
            'bottle_count'        => 0,
            'points_earned'       => -$pointsUsed,
            'sync_status'         => 'synced',
            'session_started_at'  => $now,
            'session_finished_at' => $now,
            'created_at'          => $now,
        ]);

        // 3. Deduct points from the student's unpaid fines
        $unpaidFines = $studentFineModel
            ->where('student_id', $redemption['student_id'])
            ->where('status', 'unpaid')
            ->orderBy('created_at', 'ASC')
            ->findAll();

        // If a specific fine_id was attached to this request, prioritize it
        if (!empty($redemption['fine_id'])) {
            usort($unpaidFines, function($a, $b) use ($redemption) {
                if ($a['fine_id'] == $redemption['fine_id'] && $b['fine_id'] != $redemption['fine_id']) return -1;
                if ($b['fine_id'] == $redemption['fine_id'] && $a['fine_id'] != $redemption['fine_id']) return 1;
                return 0;
            });
        }

        $remainingToDeduct = $pointsUsed;

        foreach ($unpaidFines as $fine) {
            if ($remainingToDeduct <= 0) {
                break;
            }

            $finePoints = (int) $fine['required_points'];

            if ($remainingToDeduct >= $finePoints) {
                // Fine is fully cleared by the redemption
                $remainingToDeduct -= $finePoints;
                $studentFineModel->update($fine['student_fine_id'], [
                    'status'  => 'paid',
                    'remarks' => trim(($fine['remarks'] ?? '') . " [Paid via Redemption #{$id}]")
                ]);
            } else {
                // Fine is partially deducted (e.g., 100 pt fine, deducted 50, remaining 50)
                $newFinePoints = $finePoints - $remainingToDeduct;
                $deductedAmount = $remainingToDeduct;
                $remainingToDeduct = 0;
                $studentFineModel->update($fine['student_fine_id'], [
                    'required_points' => $newFinePoints,
                    'status'          => 'unpaid',
                    'remarks'         => trim(($fine['remarks'] ?? '') . " [₱{$deductedAmount} deducted via Redemption #{$id}]")
                ]);
            }
        }

        // 4. Mark redemption as approved
        $adminId = session('admin_id') ?? 1;
        $redemptionModel->update(
            $id,
            [
                'status'           => 'approved',
                'approved_by'      => $adminId,
                'approved_at'      => $now,
                'student_notified' => 0
            ]
        );

        return redirect()->to('/redemptions')->with('success', 'Redemption request approved! Points and student fines have been deducted.');
    }

    public function reject($id)
    {
        $redemptionModel = new RedemptionModel();
        $redemption = $redemptionModel->find($id);

        if (!$redemption)
        {
            return redirect()->to('/redemptions')->with('error', 'Redemption request not found.');
        }

        if ($redemption['status'] !== 'pending')
        {
            return redirect()->to('/redemptions')->with('error', 'Redemption request has already been processed.');
        }

        $adminId = session('admin_id') ?? 1;
        $remarks = $this->request->getPost('remarks') ?? $this->request->getGet('remarks') ?? 'Rejected by admin';

        $redemptionModel->update(
            $id,
            [
                'status'           => 'rejected',
                'approved_by'      => $adminId,
                'approved_at'      => date('Y-m-d H:i:s'),
                'remarks'          => $remarks,
                'student_notified' => 0
            ]
        );

        return redirect()->to('/redemptions')->with('success', 'Redemption request has been rejected.');
    }
}
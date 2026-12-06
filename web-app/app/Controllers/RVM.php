<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\TransactionSessionModel;
use App\Models\TransactionModel;
use App\Models\StudentFineModel;

class RVM extends BaseController
{
    // =========================================
    // SPLASH
    // =========================================

    public function splash()
    {
        // Close any abandoned active sessions
        $sessionModel = new TransactionSessionModel();
        $sessionModel->where('status', 'ACTIVE')->set(['status' => 'FINISHED'])->update();
        session()->remove('rvm_student');
        session()->remove('current_session_id');

        return view('rvm/splash');
    }


    // =========================================
    // HOME
    // =========================================

    public function home()
    {
        // Close any abandoned active sessions when kiosk is back on home screen
        $sessionModel = new TransactionSessionModel();
        $sessionModel->where('status', 'ACTIVE')->set(['status' => 'FINISHED'])->update();
        session()->remove('rvm_student');
        session()->remove('current_session_id');

        return view('rvm/home');
    }


    // =========================================
    // STUDENT ID
    // =========================================

    public function studentID()
    {
        return view('rvm/student_id');
    }


    // =========================================
    // VERIFYING
    // =========================================

    public function verifying()
    {
        return view('rvm/verifying');
    }


    // =========================================
    // VERIFY STUDENT
    // =========================================

    public function verifyStudent()
    {
        $studentID = $this->request->getPost('student_id');

        $studentModel = new StudentModel();

        $student = $studentModel
            ->where('student_id', $studentID)
            ->where('status', 'active')
            ->first();

        if (!$student)
        {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Student ID Not Found.'
            ]);
        }

        // Save latest student information in session
        session()->set('rvm_student', $student);

        return $this->response->setJSON([
            'success' => true,
            'student' => $student
        ]);
    }


    // =========================================
    // DASHBOARD
    // =========================================

    public function dashboard()
    {
        // Get student currently logged into RVM
        $student = session('rvm_student');

        if (!$student)
        {
            return redirect()->to('/rvm');
        }

        $studentModel = new StudentModel();

        // =========================================
        // IMPORTANT:
        // Get the latest student data from database
        // =========================================

        $latestStudent = $studentModel
            ->where('student_id', $student['student_id'])
            ->where('status', 'active')
            ->first();

        if (!$latestStudent)
        {
            // Student no longer exists or is inactive
            session()->remove('rvm_student');

            return redirect()->to('/rvm');
        }

        // =========================================
        // Refresh session with latest information
        // =========================================

        session()->set('rvm_student', $latestStudent);

        // =========================================
        // Send fresh student and transactions data to dashboard
        // =========================================

        $transactionModel = new TransactionModel();
        $transactions = $transactionModel
            ->where('student_id', $latestStudent['student_id'])
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // =========================================
        // Fetch student fines with fine details
        // =========================================

        $db = \Config\Database::connect();
        $studentFines = $db->table('student_fines')
            ->select('student_fines.*, fines.fine_name, fines.event_date, fines.event_type')
            ->join('fines', 'fines.fine_id = student_fines.fine_id')
            ->where('student_fines.student_id', $latestStudent['student_id'])
            ->orderBy('student_fines.created_at', 'DESC')
            ->get()
            ->getResultArray();

        // =========================================
        // Fetch unnotified redemption updates (approved or rejected)
        // =========================================

        $redemptionModel = new \App\Models\RedemptionModel();
        $redemptionNotifications = $redemptionModel
            ->select('redemptions.*, fines.fine_name')
            ->join('fines', 'fines.fine_id = redemptions.fine_id', 'left')
            ->where('redemptions.student_id', $latestStudent['student_id'])
            ->whereIn('redemptions.status', ['approved', 'rejected'])
            ->where('redemptions.student_notified', 0)
            ->orderBy('redemptions.approved_at', 'DESC')
            ->findAll();

        if (!empty($redemptionNotifications)) {
            $idsToMark = array_column($redemptionNotifications, 'redemption_id');
            $redemptionModel
                ->whereIn('redemption_id', $idsToMark)
                ->set(['student_notified' => 1])
                ->update();
        }

        // Check if student currently has a pending redemption request
        $pendingRedemption = $redemptionModel
            ->where('student_id', $latestStudent['student_id'])
            ->where('status', 'pending')
            ->first();

        return view('rvm/dashboard', [
            'student'                 => $latestStudent,
            'transactions'            => $transactions,
            'studentFines'            => $studentFines,
            'redemptionNotifications' => $redemptionNotifications,
            'pendingRedemption'       => $pendingRedemption
        ]);
    }


    // =========================================
    // INSERT PLASTIC
    // =========================================

    public function insertPlastic()
    {
        $student = session('rvm_student');

        if (!$student)
        {
            return redirect()->to('/rvm');
        }

        $sessionModel = new TransactionSessionModel();

        /*
        --------------------------------
        Finish previous ACTIVE sessions
        --------------------------------
        */

        $sessionModel
            ->where('status', 'ACTIVE')
            ->set([
                'status' => 'FINISHED'
            ])
            ->update();


        /*
        --------------------------------
        Create new ACTIVE session
        --------------------------------
        */

        $sessionID = $sessionModel->insert([
            'student_id'         => $student['student_id'],
            'status'             => 'ACTIVE',
            'bottle_count'       => 0,
            'points'             => 0,
            'has_invalid_items'  => 0,
            'invalid_item_count' => 0
        ]);


        /*
        --------------------------------
        Save current session ID
        --------------------------------
        */

        session()->set('current_session_id', $sessionID);


        /*
        --------------------------------
        Go to waiting screen
        --------------------------------
        */

        return redirect()->to('/rvm/waiting');
    }


    // =========================================
    // WAITING
    // =========================================

    public function waiting()
    {
        $student = session('rvm_student');

        if (!$student)
        {
            return redirect()->to('/rvm');
        }

        return view('rvm/waiting', [
            'student' => $student
        ]);
    }

    public function completed()
{
    $student = session('rvm_student');

    if (!$student)
    {
        return redirect()->to('/rvm');
    }

    return view('rvm/completed', [
        'student' => $student
    ]);
}

// =========================================
// FINISH TRANSACTION
// =========================================


public function finishTransaction()
{
    $sessionID = session('current_session_id');

    $db = \Config\Database::connect();

    try {
        $db->transBegin();

        // Lock the active session so it cannot be completed twice.
        $session = $db->query(
            "SELECT * FROM transaction_sessions
             WHERE session_id = ? AND status = 'ACTIVE'
             FOR UPDATE",
            [$sessionID]
        )->getRowArray();

        if (!$session) {
            $db->transRollback();

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Active transaction not found or already completed.'
            ]);
        }

        $studentID  = $session['student_id'];
        $bottleCount = (int) $session['bottle_count'];
        $points      = (int) $session['points'];
        $hasInvalidItems = (int) ($session['has_invalid_items'] ?? 0);
        $invalidItemCount = (int) ($session['invalid_item_count'] ?? 0);

        if ($invalidItemCount > 0) {
            $hasInvalidItems = 1;
        }
        if ($hasInvalidItems === 1 && $invalidItemCount === 0) {
            $invalidItemCount = 1;
        }

        // Lock the student record before updating the balance.
        $student = $db->query(
            "SELECT student_id, points_balance
             FROM students
             WHERE student_id = ?
             FOR UPDATE",
            [$studentID]
        )->getRowArray();

        if (!$student) {
            $db->transRollback();

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Student record not found.'
            ]);
        }

        $now = date('Y-m-d H:i:s');

        // Generate a UUID v4 for the transaction record.
        $uuidBytes = random_bytes(16);
        $uuidBytes[6] = chr((ord($uuidBytes[6]) & 0x0f) | 0x40);
        $uuidBytes[8] = chr((ord($uuidBytes[8]) & 0x3f) | 0x80);

        $hex = bin2hex($uuidBytes);

        $transactionUUID =
            substr($hex, 0, 8) . '-' .
            substr($hex, 8, 4) . '-' .
            substr($hex, 12, 4) . '-' .
            substr($hex, 16, 4) . '-' .
            substr($hex, 20, 12);

        // Save one transaction record for the entire session.
        $db->table('transactions')->insert([
          'transaction_uuid'   => $transactionUUID,
          'session_id'         => $sessionID, // IMPORTANT FIX
          'student_id'         => $studentID,
          'bottle_count'       => $bottleCount,
          'points_earned'      => $points,
          'has_invalid_items'  => $hasInvalidItems,
          'invalid_item_count' => $invalidItemCount,
          'sync_status'        => 'pending',
          'session_started_at' => $session['created_at'],
          'session_finished_at'=> $now,
          'created_at'         => $now,
          'updated_at'         => $now
        ]);


        if ($db->affectedRows() !== 1) {
    throw new \RuntimeException(
        'Failed to save transaction record.'
    );
}

        // Credit the student's points only once, at completion.
        $db->query(
            "UPDATE students
             SET points_balance = COALESCE(points_balance, 0) + ?
             WHERE student_id = ?",
            [$points, $studentID]
        );

        // Mark this session as finished.
        $db->table('transaction_sessions')
            ->where('session_id', $sessionID)
            ->where('status', 'ACTIVE')
            ->update([
                'status' => 'FINISHED'
            ]);

        if (!$db->transStatus()) {
            throw new \RuntimeException('A database operation failed.');
        }

        $db->transCommit();

        // Clear the active session from the kiosk session.
        session()->remove('current_session_id');

        // Refresh the logged-in student's balance.
        $studentModel = new StudentModel();
        $latestStudent = $studentModel->find($studentID);

        if ($latestStudent) {
            session()->set('rvm_student', $latestStudent);
        }

        return $this->response->setJSON([
            'success'      => true,
            'message'      => 'Transaction finished successfully.',
            'session_id'   => $sessionID,
            'bottle_count' => $bottleCount,
            'points'       => $points,
            'has_invalid_items' => (bool) $hasInvalidItems,
            'invalid_item_count' => $invalidItemCount
        ]);

    } catch (\Throwable $e) {

        $db->transRollback();

        log_message('error', 'RVM transaction completion failed: ' . $e->getMessage());

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Unable to complete the transaction. Please try again.'
        ]);
    }
}


public function transactions()
{
    $student = session('rvm_student');

    if (!$student) {
        return redirect()->to('/rvm');
    }

    return redirect()->to('/rvm/dashboard?modal=transactions');
}

public function redemption()
{
    $student = session('rvm_student');
    if (!$student) {
        return redirect()->to('/rvm');
    }

    return redirect()->to('/rvm/dashboard?modal=redemption');
}

public function processRedemption()
{
    $student = session('rvm_student');
    if (!$student) {
        return $this->response->setJSON(['success' => false, 'message' => 'Session expired. Please log in again.']);
    }

    $amountToRedeem = (int) $this->request->getPost('points');

    // =========================================
    // Validate: minimum 50 and multiples of 50
    // =========================================

    if ($amountToRedeem < 50) {
        return $this->response->setJSON(['success' => false, 'message' => 'Minimum redemption is 50 points.']);
    }

    if ($amountToRedeem % 50 !== 0) {
        return $this->response->setJSON(['success' => false, 'message' => 'Points must be in multiples of 50.']);
    }

    // =========================================
    // Verify student has enough points
    // =========================================

    $studentModel = new \App\Models\StudentModel();
    $currentStudent = $studentModel->find($student['student_id']);

    if (!$currentStudent || $amountToRedeem > (int) $currentStudent['points_balance']) {
        return $this->response->setJSON(['success' => false, 'message' => 'Insufficient points balance.']);
    }

    // =========================================
    // Verify student has unpaid fines
    // =========================================

    $studentFineModel = new \App\Models\StudentFineModel();
    $unpaidFines = $studentFineModel
        ->where('student_id', $student['student_id'])
        ->where('status', 'unpaid')
        ->findAll();

    if (empty($unpaidFines)) {
        return $this->response->setJSON(['success' => false, 'message' => 'You have no outstanding fines to redeem points for.']);
    }

    // =========================================
    // Check for existing pending redemption
    // =========================================

    $redemptionModel = new \App\Models\RedemptionModel();
    $existingPending = $redemptionModel
        ->where('student_id', $student['student_id'])
        ->where('status', 'pending')
        ->first();

    if ($existingPending) {
        return $this->response->setJSON(['success' => false, 'message' => 'You already have a pending redemption request. Please wait for admin approval.']);
    }

    // =========================================
    // Get the first unpaid fine to link
    // =========================================

    $fineId = $unpaidFines[0]['fine_id'];

    // =========================================
    // Create PENDING redemption request
    // (Do NOT deduct points yet — admin must approve first)
    // =========================================

    $now = date('Y-m-d H:i:s');
    $redemptionModel->insert([
        'student_id'  => $student['student_id'],
        'fine_id'     => $fineId,
        'points_used' => $amountToRedeem,
        'status'      => 'pending',
        'remarks'     => 'Requested from RVM kiosk',
        'created_at'  => $now,
    ]);

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Redemption request submitted! Please wait for admin approval.',
    ]);
}

public function logout()
{
    $student   = session('rvm_student');
    $sessionID = session('current_session_id');

    $sessionModel = new TransactionSessionModel();

    // Cancel unfinished transaction sessions.
    if ($sessionID) {

        $sessionModel
            ->where('session_id', $sessionID)
            ->where('status', 'ACTIVE')
            ->set(['status' => 'CANCELLED'])
            ->update();

    } elseif ($student) {

        $sessionModel
            ->where('student_id', $student['student_id'])
            ->where('status', 'ACTIVE')
            ->set(['status' => 'CANCELLED'])
            ->update();
    }

    // Clear kiosk session.
    session()->remove('rvm_student');
    session()->remove('current_session_id');

    return redirect()->to('/rvm/home');
    }
}

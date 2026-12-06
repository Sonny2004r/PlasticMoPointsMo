<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\TransactionSessionModel;
use App\Models\StudentModel;
use App\Models\TransactionModel;

class ApiController extends ResourceController
{
    public function ping()
    {
        return $this->respond([
            'status'  => 'success',
            'message' => 'ESP32 Connected',
            'time'    => date('Y-m-d H:i:s')
        ]);
    }

    public function startTransaction()
    {
        $studentID = $this->request->getPost('student_id');

        $sessionModel = new TransactionSessionModel();

        /*
        -----------------------------------------
        Close any previous ACTIVE session
        -----------------------------------------
        */
        $sessionModel
            ->where('status', 'ACTIVE')
            ->set(['status' => 'FINISHED'])
            ->update();

        /*
        -----------------------------------------
        Create New Session
        -----------------------------------------
        */
        $sessionID = $sessionModel->insert([
            'student_id'   => $studentID,
            'status'       => 'ACTIVE',
            'bottle_count' => 0,
            'points'       => 0,
            'has_invalid_items' => 0,
            'invalid_item_count' => 0
        ]);

        return $this->respond([
            'status'     => 'success',
            'message'    => 'Transaction Started',
            'session_id' => $sessionID,
            'student_id' => $studentID
        ]);
    }

    public function checkSession()
    {
        $sessionModel = new TransactionSessionModel();

        $session = $sessionModel
            ->where('status', 'ACTIVE')
            ->orderBy('session_id', 'DESC')
            ->first();

        if (!$session) {
            return $this->respond([
                'status' => 'NONE'
            ]);
        }

        return $this->respond([
            'status'       => 'ACTIVE',
            'session_id'   => $session['session_id'],
            'student_id'   => $session['student_id'],
            'bottle_count' => $session['bottle_count'],
            'points'       => $session['points']
        ]);
    }

    
public function recordBottle()
{
    $sessionID = $this->request->getPost('session_id');

    // Validate session ID
    if (!is_numeric($sessionID) || (int) $sessionID <= 0) {
        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'status'  => 'error',
                'message' => 'Invalid session ID.'
            ]);
    }

    $sessionID = (int) $sessionID;

    $db = \Config\Database::connect();

    // Start database transaction
    $db->transBegin();

    // Increment bottle count and session points
    $db->table('transaction_sessions')
        ->set('bottle_count', 'bottle_count + 1', false)
        ->set('points', 'points + 5', false)
        ->where('session_id', $sessionID)
        ->where('status', 'ACTIVE')
        ->update();

    // Make sure an active session was updated
   if ($db->transStatus() === false || $db->affectedRows() !== 1) {
    $db->transRollback();

    return $this->response
        ->setStatusCode(409)
        ->setJSON([
            'status'  => 'error',
            'message' => 'No active session found or database update failed.'
        ]);
}

    // Get updated session information
    $session = $db->table('transaction_sessions')
        ->where('session_id', $sessionID)
        ->get()
        ->getRowArray();

    if (!$session || !$db->transStatus()) {
        $db->transRollback();

        return $this->response
            ->setStatusCode(500)
            ->setJSON([
                'status'  => 'error',
                'message' => 'Failed to record bottle.'
            ]);
    }

    // Commit database changes
    $db->transCommit();

    return $this->response->setJSON([
        'status'       => 'success',
        'message'      => 'Bottle successfully recorded.',
        'session_id'   => $sessionID,
        'bottle_count' => (int) $session['bottle_count'],
        'points'       => (int) $session['points'],
        'points_added' => 5
    ]);
}

public function recordInvalidItem()
{
    $sessionID = $this->request->getPost('session_id');

    $db = \Config\Database::connect();

    // If session ID is not passed or invalid, automatically resolve the current active session
    if (!is_numeric($sessionID) || (int) $sessionID <= 0) {
        $activeSession = $db->table('transaction_sessions')
            ->where('status', 'ACTIVE')
            ->orderBy('session_id', 'DESC')
            ->get()
            ->getRowArray();

        if ($activeSession) {
            $sessionID = (int) $activeSession['session_id'];
        } else {
            return $this->response
                ->setStatusCode(409)
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'No active session found.'
                ]);
        }
    } else {
        $sessionID = (int) $sessionID;
    }

    // Start database transaction
    $db->transBegin();

    // Increment invalid_item_count and mark has_invalid_items = 1
    $db->table('transaction_sessions')
        ->set('invalid_item_count', 'invalid_item_count + 1', false)
        ->set('has_invalid_items', 1)
        ->where('session_id', $sessionID)
        ->where('status', 'ACTIVE')
        ->update();

    // Make sure an active session was updated
    if ($db->transStatus() === false || $db->affectedRows() !== 1) {
        $db->transRollback();

        return $this->response
            ->setStatusCode(409)
            ->setJSON([
                'status'  => 'error',
                'message' => 'No active session found or database update failed.'
            ]);
    }

    // Get updated session information
    $session = $db->table('transaction_sessions')
        ->where('session_id', $sessionID)
        ->get()
        ->getRowArray();

    if (!$session || !$db->transStatus()) {
        $db->transRollback();

        return $this->response
            ->setStatusCode(500)
            ->setJSON([
                'status'  => 'error',
                'message' => 'Failed to record invalid item.'
            ]);
    }

    // Commit database changes
    $db->transCommit();

    return $this->response->setJSON([
        'status'             => 'success',
        'message'            => 'Invalid item successfully recorded.',
        'session_id'         => $sessionID,
        'invalid_item_count' => (int) ($session['invalid_item_count'] ?? 1),
        'has_invalid_items'  => 1
    ]);
}



public function uploadBottleImage()
{
    // Get session ID
    $sessionID = $this->request->getPost('session_id');

    if (!is_numeric($sessionID) || (int) $sessionID <= 0) {
        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'status' => 'error',
                'message' => 'Invalid session ID.'
            ]);
    }

    $sessionID = (int) $sessionID;

    // Verify that the session is active
    $db = \Config\Database::connect();

    $session = $db->table('transaction_sessions')
        ->where('session_id', $sessionID)
        ->where('status', 'ACTIVE')
        ->get()
        ->getRowArray();

    if (!$session) {
        return $this->response
            ->setStatusCode(409)
            ->setJSON([
                'status' => 'error',
                'message' => 'No active session found.'
            ]);
    }

    // Get uploaded image
    $image = $this->request->getFile('image');

    if (!$image || !$image->isValid()) {
        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'status' => 'error',
                'message' => 'Image upload failed.'
            ]);
    }

    // Accept JPEG images only
    if ($image->getMimeType() !== 'image/jpeg') {
        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'status' => 'error',
                'message' => 'Only JPEG images are allowed.'
            ]);
    }

    // Maximum image size: 5 MB
    if ($image->getSize() > 5 * 1024 * 1024) {
        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'status' => 'error',
                'message' => 'Image must not exceed 5 MB.'
            ]);
    }

    // Create storage directory if necessary
    $uploadPath = WRITEPATH . 'uploads/bottle_images/';

    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0775, true);
    }

    // Generate a unique filename
    $newName = $image->getRandomName();

    try {
        // Save JPEG file
        $image->move($uploadPath, $newName);

        // Save image information in database
        $db->table('captured_images')->insert([
            'transaction_uuid' => null,
            'session_id'       => $sessionID,
            'image_path'       => 'uploads/bottle_images/' . $newName,
            'review_status'    => 'pending',
            'captured_at'      => date('Y-m-d H:i:s')
        ]);

        if ($db->affectedRows() !== 1) {
            throw new \RuntimeException('Image record was not saved.');
        }

        return $this->response
            ->setStatusCode(201)
            ->setJSON([
                'status' => 'success',
                'message' => 'Bottle image uploaded successfully.',
                'session_id' => $sessionID,
                'image_id' => $db->insertID(),
                'image_path' => 'uploads/bottle_images/' . $newName
            ]);

    } catch (\Throwable $e) {

        // Remove uploaded file if database saving fails
        $savedFile = $uploadPath . $newName;

        if (is_file($savedFile)) {
            unlink($savedFile);
        }

        log_message('error', 'Bottle image upload failed: ' . $e->getMessage());

        return $this->response
            ->setStatusCode(500)
            ->setJSON([
                'status' => 'error',
                'message' => 'Failed to save bottle image.'
            ]);
    }
}


public function finishTransaction()
{
    $sessionID = $this->request->getPost('session_id');

    if (!is_numeric($sessionID) || (int) $sessionID <= 0) {
        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'status' => 'error',
                'message' => 'Invalid session ID.'
            ]);
    }

    $sessionID = (int) $sessionID;
    $db = \Config\Database::connect();

    try {
        $db->transBegin();

        // Find and lock the active session.
        $session = $db->query(
            "SELECT * FROM transaction_sessions
             WHERE session_id = ?
             AND status = 'ACTIVE'
             FOR UPDATE",
            [$sessionID]
        )->getRowArray();

        if (!$session) {
            $db->transRollback();

            return $this->response
                ->setStatusCode(409)
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Transaction not found or already finished.'
                ]);
        }

        $studentID = $session['student_id'];
        $bottleCount = (int) $session['bottle_count'];
        $points = (int) $session['points'];
        $hasInvalidItems = (int) ($session['has_invalid_items'] ?? 0);
        $invalidItemCount = (int) ($session['invalid_item_count'] ?? 0);

        if ($invalidItemCount > 0) {
            $hasInvalidItems = 1;
        }
        if ($hasInvalidItems === 1 && $invalidItemCount === 0) {
            $invalidItemCount = 1;
        }

        // Lock and verify the student.
        $student = $db->query(
            "SELECT * FROM students
             WHERE student_id = ?
             AND status = 'active'
             FOR UPDATE",
            [$studentID]
        )->getRowArray();

        if (!$student) {
            $db->transRollback();

            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Student not found or inactive.'
                ]);
        }

        $now = date('Y-m-d H:i:s');

        // Generate UUID v4.
        $uuidBytes = random_bytes(16);
        $uuidBytes[6] = chr((ord($uuidBytes[6]) & 0x0f) | 0x40);
        $uuidBytes[8] = chr((ord($uuidBytes[8]) & 0x3f) | 0x80);

        $hex = bin2hex($uuidBytes);

        $uuid = substr($hex, 0, 8) . '-' .
                substr($hex, 8, 4) . '-' .
                substr($hex, 12, 4) . '-' .
                substr($hex, 16, 4) . '-' .
                substr($hex, 20, 12);

        // Update student points balance safely.
        $db->query(
            "UPDATE students
             SET points_balance = COALESCE(points_balance, 0) + ?
             WHERE student_id = ?",
            [$points, $studentID]
        );

        // Save one completed transaction with insertion check.
        $inserted = $db->table('transactions')->insert([
            'transaction_uuid' => $uuid,
            'session_id' => $sessionID,
            'student_id' => $studentID,
            'bottle_count' => $bottleCount,
            'points_earned' => $points,
            'has_invalid_items' => $hasInvalidItems,
            'invalid_item_count' => $invalidItemCount,
            'sync_status' => 'pending',
            'session_started_at' => $session['created_at'],
            'session_finished_at' => $now,
            'created_at' => $now,
            'updated_at' => $now
        ]);

        if (!$inserted) {
            throw new \RuntimeException('Failed to insert transaction record.');
        }

        // Mark session as finished with affected rows verification.
        $updated = $db->table('transaction_sessions')
            ->where('session_id', $sessionID)
            ->where('status', 'ACTIVE')
            ->update([
                'status' => 'FINISHED'
            ]);

        if (!$updated || $db->affectedRows() !== 1) {
            throw new \RuntimeException('Failed to update transaction session status.');
        }

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Database operation failed.');
        }

        $db->transCommit();

        $newBalance = (int) ($student['points_balance'] ?? 0) + $points;

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Transaction completed successfully.',
            'session_id' => $sessionID,
            'transaction_uuid' => $uuid,
            'bottle_count' => $bottleCount,
            'points_earned' => $points,
            'has_invalid_items' => (bool) $hasInvalidItems,
            'invalid_item_count' => $invalidItemCount,
            'points_balance' => $newBalance
        ]);

    } catch (\Throwable $e) {
        $db->transRollback();

        log_message(
            'error',
            'API transaction completion failed: ' . $e->getMessage()
        );

        return $this->response
            ->setStatusCode(500)
            ->setJSON([
                'status' => 'error',
                'message' => 'Failed to finish transaction.'
            ]);
    }
}

public function uploadBinImage()
{
    // 1. Validate session ID
    $sessionID = $this->request->getPost('session_id');

    if (!is_numeric($sessionID) || (int) $sessionID <= 0) {
        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'status' => 'error',
                'message' => 'Invalid session ID.'
            ]);
    }

    $sessionID = (int) $sessionID;

    $db = \Config\Database::connect();

    // 2. Verify that the session is FINISHED
    $session = $db->table('transaction_sessions')
        ->where('session_id', $sessionID)
        ->where('status', 'FINISHED')
        ->get()
        ->getRowArray();

    if (!$session) {
        return $this->response
            ->setStatusCode(409)
            ->setJSON([
                'status' => 'error',
                'message' => 'Completed session not found.'
            ]);
    }

    // 3. Find the corresponding transaction
    $transaction = $db->table('transactions')
        ->where('session_id', $sessionID)
        ->get()
        ->getRowArray();

    if (!$transaction) {
        return $this->response
            ->setStatusCode(404)
            ->setJSON([
                'status' => 'error',
                'message' => 'Associated transaction not found.'
            ]);
    }

    // 4. Retrieve uploaded JPEG
    $image = $this->request->getFile('image');

    if (!$image || !$image->isValid() || $image->hasMoved()) {
        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'status' => 'error',
                'message' => 'Invalid image upload.'
            ]);
    }

    // 5. Validate JPEG format
    if ($image->getMimeType() !== 'image/jpeg') {
        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'status' => 'error',
                'message' => 'Only JPEG images are allowed.'
            ]);
    }

    // 6. Maximum image size: 5 MB
    if ($image->getSize() > 5 * 1024 * 1024) {
        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'status' => 'error',
                'message' => 'Image must not exceed 5 MB.'
            ]);
    }

    // 7. Prepare bin image directory
    $uploadPath = WRITEPATH . 'uploads/bin_images/';

    if (!is_dir($uploadPath)) {
        if (!mkdir($uploadPath, 0775, true) && !is_dir($uploadPath)) {
            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Unable to create image directory.'
                ]);
        }
    }

    $newName = $image->getRandomName();
    $savedFile = $uploadPath . $newName;

    try {

        // 8. Save photograph
        $image->move($uploadPath, $newName);

        // 9. Save image reference in database
        $db->transBegin();

        $db->table('captured_images')->insert([
            'transaction_uuid' => $transaction['transaction_uuid'],
            'session_id'       => $sessionID,
            'image_type'       => 'bin',
            'image_path'       => 'uploads/bin_images/' . $newName,
            'review_status'    => 'pending',
            'captured_at'      => date('Y-m-d H:i:s')
        ]);

        if ($db->transStatus() === false ||
            $db->affectedRows() !== 1) {

            throw new \RuntimeException(
                'Failed to save bin image record.'
            );
        }

        $imageID = $db->insertID();

        $db->transCommit();

        return $this->response
            ->setStatusCode(201)
            ->setJSON([
                'status' => 'success',
                'message' => 'Collection bin image uploaded successfully.',
                'session_id' => $sessionID,
                'transaction_uuid' => $transaction['transaction_uuid'],
                'image_id' => $imageID,
                'image_type' => 'bin',
                'image_path' => 'uploads/bin_images/' . $newName
            ]);

    } catch (\Throwable $e) {

        if ($db->transStatus() !== false) {
            $db->transRollback();
        }

        if (is_file($savedFile)) {
            unlink($savedFile);
        }

        log_message(
            'error',
            'Bin image upload failed: ' . $e->getMessage()
        );

        return $this->response
            ->setStatusCode(500)
            ->setJSON([
                'status' => 'error',
                'message' => 'Failed to save collection bin image.'
            ]);
    }
}



public function updateMachineStatus()
{
    $status = strtoupper(trim($this->request->getPost('status')));

    $allowedStatuses = [
        'WAITING_FOR_SESSION',
        'READY',
        'PROCESSING',
        'METAL',
        'REJECTED',
        'PLASTIC',
        'ERROR'
    ];

    if (!in_array($status, $allowedStatuses, true)) {
        return $this->response
            ->setStatusCode(400)
            ->setJSON([
                'status' => 'error',
                'message' => 'Invalid machine status.'
            ]);
    }

    $db = \Config\Database::connect();

    $existing = $db->table('machine_status')
        ->orderBy('id', 'ASC')
        ->get()
        ->getRowArray();

    if ($existing) {
        $db->table('machine_status')
            ->where('id', $existing['id'])
            ->update(['status' => $status]);
    } else {
        $db->table('machine_status')
            ->insert(['status' => $status]);
    }

    // IMPORTANT:
    // Machine status updates must not increment invalid_item_count.
    // Invalid materials are counted only through recordInvalidItem().

    return $this->response->setJSON([
        'status' => 'success',
        'machine_status' => $status
    ]);
}


public function machineStatus()
{
    $db = \Config\Database::connect();

    $machine = $db->table('machine_status')
        ->orderBy('id', 'ASC')
        ->get()
        ->getRowArray();

    if (!$machine) {
        return $this->response->setJSON([
            'status' => 'success',
            'machine_status' => 'READY'
        ]);
    }

    return $this->response->setJSON([
        'status' => 'success',
        'machine_status' => $machine['status']
    ]);
}

}
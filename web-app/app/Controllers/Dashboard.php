<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\TransactionModel;
use App\Models\FineModel;
use App\Models\RedemptionModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('admin_id')) {
            return redirect()->to('/');
        }

        $studentModel     = new StudentModel();
        $transactionModel = new TransactionModel();
        $fineModel        = new FineModel();
        $redemptionModel  = new RedemptionModel();

        // ==========================================
        // 1. Basic Student & Transaction Metrics
        // ==========================================
        $data['totalStudents'] = $studentModel->countAllResults();

        $data['activeStudents'] = $studentModel
            ->where('status', 'active')
            ->countAllResults();

        $data['totalTransactions'] = $transactionModel
            ->countAllResults();

        $data['totalBottles'] = (int) ($transactionModel
            ->selectSum('bottle_count')
            ->first()['bottle_count'] ?? 0);

        $data['totalPointsEarned'] = (int) ($transactionModel
            ->selectSum('points_earned')
            ->first()['points_earned'] ?? 0);

        // ==========================================
        // 2. Fines, Redemptions & Monetary Clearance
        // ==========================================
        $data['pendingRedemptions'] = $redemptionModel
            ->where('status', 'pending')
            ->countAllResults();

        $data['approvedRedemptions'] = $redemptionModel
            ->where('status', 'approved')
            ->countAllResults();

        $data['activeFines'] = $fineModel
            ->where('status', 'active')
            ->countAllResults();

        // Total points successfully redeemed to clear fines (1 pt = ₱1.00)
        $data['totalClearedPoints'] = (int) ($redemptionModel
            ->where('status', 'approved')
            ->selectSum('points_used')
            ->first()['points_used'] ?? 0);

        // ==========================================
        // 3. Hardware & Environmental Settings
        // ==========================================
        // Physical bin capacity limit (adjust according to your machine's physical bin size)
        $data['maxBinCapacity'] = 100; 

        // ==========================================
        // 4. Leaderboard: Top 5 Students
        // ==========================================
        $data['topStudents'] = $studentModel
            ->orderBy('points_balance', 'DESC')
            ->findAll(5);

        // ==========================================
        // 5. Monthly Bottle Collection (Chart.js)
        // ==========================================
        $data['monthlyBottles'] = $transactionModel
            ->select("MONTH(created_at) AS month, SUM(bottle_count) AS bottles")
            ->groupBy("MONTH(created_at)")
            ->orderBy("MONTH(created_at)", 'ASC')
            ->findAll();

        // ==========================================
        // 6. Recent Activity Feed
        // ==========================================
        $data['recentTransactions'] = $transactionModel
            ->select('transactions.*, students.first_name, students.last_name')
            ->join('students', 'students.student_id = transactions.student_id')
            ->orderBy('transactions.created_at', 'DESC')
            ->findAll(5);


        // ==========================================
        // 7. Recent Bin Images
         // ==========================================
$db = \Config\Database::connect();

$data['recentBinImages'] = $db->table('captured_images')
    ->where('image_type', 'bin')
    ->orderBy('captured_at', 'DESC')
    ->limit(6)
    ->get()
    ->getResultArray();

        return view('dashboard/index', $data);
    }

    // ==========================================
// Display Captured Bin Image
// ==========================================
public function binImage($imageID)
{
    if (!session()->get('admin_id')) {
        return redirect()->to('/');
    }

    $db = \Config\Database::connect();

    $image = $db->table('captured_images')
        ->where('image_id', $imageID)
        ->where('image_type', 'bin')
        ->get()
        ->getRowArray();

    if (!$image) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
            'Bin image not found.'
        );
    }

    // Only use the stored filename, not a user-supplied path.
    $filename = basename($image['image_path']);

    $filePath = WRITEPATH . 'uploads/bin_images/' . $filename;

    if (!is_file($filePath)) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
            'Image file not found.'
        );
    }

    return $this->response
        ->setContentType('image/jpeg')
        ->setHeader('Cache-Control', 'private, max-age=300')
        ->setBody(file_get_contents($filePath));
}
}
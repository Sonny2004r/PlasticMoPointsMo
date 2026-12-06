<?php

namespace App\Controllers;

use App\Models\RedemptionModel;
use App\Models\StudentModel;

class ClearedStudents extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $keyword    = $this->request->getGet('search');
        $yearFilter = $this->request->getGet('year_level');

        $builder = $db->table('redemptions')
            ->select('
                redemptions.redemption_id,
                redemptions.student_id,
                redemptions.fine_id,
                redemptions.points_used,
                redemptions.approved_by,
                redemptions.status,
                redemptions.remarks,
                redemptions.approved_at,
                redemptions.created_at AS requested_at,
                students.first_name,
                students.last_name,
                students.course,
                students.year_level,
                students.student_photo,
                students.points_balance,
                fines.fine_name,
                fines.event_type,
                fines.event_date,
                admins.first_name AS admin_first_name,
                admins.last_name AS admin_last_name,
                admins.username AS admin_username
            ')
            ->join('students', 'students.student_id = redemptions.student_id')
            ->join('fines', 'fines.fine_id = redemptions.fine_id', 'left')
            ->join('admins', 'admins.id = redemptions.approved_by', 'left')
            ->where('redemptions.status', 'approved')
            ->orderBy('redemptions.approved_at', 'DESC');

        if (!empty($keyword)) {
            $builder->groupStart()
                ->like('students.student_id', $keyword)
                ->orLike('students.first_name', $keyword)
                ->orLike('students.last_name', $keyword)
                ->orLike('fines.fine_name', $keyword)
                ->orLike('admins.first_name', $keyword)
                ->orLike('admins.last_name', $keyword)
                ->orLike('admins.username', $keyword)
            ->groupEnd();
        }

        if (!empty($yearFilter)) {
            $builder->where('students.year_level', $yearFilter);
        }

        $clearedRecords = $builder->get()->getResultArray();

        // Calculate summary metrics
        $totalRecords   = count($clearedRecords);
        $totalPoints    = array_sum(array_column($clearedRecords, 'points_used'));
        $totalAmount    = $totalPoints; // 1 point = 1 peso
        $uniqueStudents = count(array_unique(array_column($clearedRecords, 'student_id')));

        return view('cleared_students/index', [
            'clearedRecords' => $clearedRecords,
            'totalRecords'   => $totalRecords,
            'totalPoints'    => $totalPoints,
            'totalAmount'    => $totalAmount,
            'uniqueStudents' => $uniqueStudents,
            'search'         => $keyword,
            'currentYear'    => $yearFilter,
            'title'          => 'Cleared Students'
        ]);
    }
}

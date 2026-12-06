<?php

namespace App\Controllers;

use App\Models\StudentFineModel;
use App\Models\StudentModel;
use App\Models\FineModel;
use App\Models\StudentFineLogModel;

class StudentFines extends BaseController
{
    public function index()
    {
        $studentFineModel = new StudentFineModel();
        $keyword = $this->request->getGet('search');
        $yearFilter = $this->request->getGet('year_level');

        // ✅ Summary — ONLY non-voided fines
        $studentFineModel
            ->select('
                students.student_id, 
                students.first_name, 
                students.last_name, 
                students.course, 
                students.year_level,
                SUM(student_fines.required_points) as total_penalty, 
                COUNT(student_fines.student_fine_id) as total_incidents
            ')
            ->join('students', 'students.student_id = student_fines.student_id')
            ->where('student_fines.status !=', 'voided')
            ->groupBy('students.student_id');

        if (!empty($keyword)) {
            $studentFineModel->groupStart()
                ->like('students.student_id', $keyword)
                ->orLike('students.first_name', $keyword)
                ->orLike('students.last_name', $keyword)
            ->groupEnd();
        }

        if (!empty($yearFilter)) {
            $studentFineModel->where('students.year_level', $yearFilter);
        }

        $summaryData = $studentFineModel->asArray()->findAll();

        // ✅ Individual fines — EXCLUDE voided
        $db = \Config\Database::connect();
        $allFines = $db->table('student_fines')
            ->select('student_fines.*, fines.fine_name, fines.event_type, fines.required_points AS event_base_points')
            ->join('fines', 'fines.fine_id = student_fines.fine_id')
            ->where('student_fines.status !=', 'voided')
            ->get()->getResultArray();

        $logModel = new StudentFineLogModel();
        $recentLogs = $logModel->orderBy('created_at', 'DESC')->limit(100)->findAll();

        return view('student_fines/index', [
            'studentFines'       => $summaryData,
            'allIndividualFines' => $allFines,
            'students'           => (new StudentModel())->findAll(),
            'fines'              => (new FineModel())->where('status', 'active')->findAll(),
            'recentLogs'         => $recentLogs,
            'search'             => $keyword,
            'currentYear'        => $yearFilter,
            'title'              => 'Student Fine Management'
        ]);
    }

    public function store()
    {
        $studentFineModel = new StudentFineModel();
        $logModel         = new StudentFineLogModel();

        $sessions = $this->request->getPost('sessions');
        $sessionNotes = !empty($sessions) ? "Missed: " . implode(', ', $sessions) . ". " : "";
        
        $data = [
            'student_id'      => $this->request->getPost('student_id'),
            'fine_id'         => $this->request->getPost('fine_id'),
            'assigned_date'   => $this->request->getPost('assigned_date'),
            'required_points' => $this->request->getPost('calculated_fine'), 
            'status'          => 'unpaid',
            'remarks'         => $sessionNotes . $this->request->getPost('remarks')
        ];

        $insertId = $studentFineModel->insert($data);

        $logModel->insert([
            'student_fine_id' => $insertId,
            'student_id'      => $data['student_id'],
            'action'          => 'created',
            'old_values'      => null,
            'new_values'      => json_encode($data),
            'admin_id'        => session('admin_id') ?? null,
            'admin_username'  => session('admin_username') ?? session('username') ?? 'unknown',
            'ip_address'      => $this->request->getIPAddress(),
            'created_at'      => date('Y-m-d H:i:s')
        ]);

        return redirect()->to(base_url('student-fines'))->with('success', 'Fine assigned successfully.');
    }

    public function update()
    {
        $studentFineModel = new StudentFineModel();
        $logModel         = new StudentFineLogModel();
        $id = $this->request->getPost('student_fine_id');

        $oldRecord = $studentFineModel->find($id);

        $sessions     = $this->request->getPost('sessions');
        $sessionNotes = !empty($sessions) ? "Missed: " . implode(', ', $sessions) . ". " : "";
        $userRemarks  = trim($this->request->getPost('remarks') ?? '');
        $userRemarks  = preg_replace('/Missed:\s*[^.]+\.\s*/', '', $userRemarks);

        $newData = [
            'assigned_date'   => $this->request->getPost('assigned_date'),
            'required_points' => $this->request->getPost('required_points'),
            'status'          => $this->request->getPost('status'),
            'remarks'         => $sessionNotes . $userRemarks
        ];

        $studentFineModel->update($id, $newData);

        $logModel->insert([
            'student_fine_id' => $id,
            'student_id'      => $oldRecord['student_id'] ?? null,
            'action'          => 'edited',
            'old_values'      => json_encode($oldRecord),
            'new_values'      => json_encode($newData),
            'admin_id'        => session('admin_id') ?? null,
            'admin_username'  => session('admin_username') ?? session('username') ?? 'unknown',
            'ip_address'      => $this->request->getIPAddress(),
            'created_at'      => date('Y-m-d H:i:s')
        ]);

        return redirect()->to(base_url('student-fines'))->with('success', 'Student fine updated successfully.');
    }

    // ✅ Void (soft delete)
    public function void()
    {
        $studentFineModel = new StudentFineModel();
        $logModel         = new StudentFineLogModel();

        $id     = $this->request->getPost('student_fine_id');
        $reason = trim($this->request->getPost('void_reason') ?? '');

        if (empty($id)) {
            return redirect()->to(base_url('student-fines'))->with('error', 'Missing fine ID.');
        }

        $oldRecord = $studentFineModel->find($id);
        if (!$oldRecord) {
            return redirect()->to(base_url('student-fines'))->with('error', 'Fine record not found.');
        }

        // ✅ Mark status as 'voided' — the key to hiding it everywhere
        $newData = [
            'status'  => 'voided',
            'remarks' => trim(($oldRecord['remarks'] ?? '') . " [Voided by " .
                       (session('admin_username') ?? session('username') ?? 'admin') .
                       " on " . date('M d, Y h:i A') . ": " . ($reason ?: 'No reason provided') . "]")
        ];

        $studentFineModel->update($id, $newData);

        $logModel->insert([
            'student_fine_id' => $id,
            'student_id'      => $oldRecord['student_id'] ?? null,
            'action'          => 'voided',
            'old_values'      => json_encode($oldRecord),
            'new_values'      => json_encode(array_merge($newData, ['void_reason' => $reason])),
            'admin_id'        => session('admin_id') ?? null,
            'admin_username'  => session('admin_username') ?? session('username') ?? 'unknown',
            'ip_address'      => $this->request->getIPAddress(),
            'created_at'      => date('Y-m-d H:i:s')
        ]);

        return redirect()->to(base_url('student-fines'))->with('success', 'Fine removed successfully.');
    }
}
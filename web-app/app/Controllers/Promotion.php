<?php

namespace App\Controllers;

use App\Models\StudentModel;

class Promotion extends BaseController
{
    public function index()
    {
        $studentModel = new StudentModel();

        $stats = [
            'year1' => $studentModel->where('year_level', 1)->where('enrollment_status', 'active')->countAllResults(),
            'year2' => $studentModel->where('year_level', 2)->where('enrollment_status', 'active')->countAllResults(),
            'year3' => $studentModel->where('year_level', 3)->where('enrollment_status', 'active')->countAllResults(),
            'year4' => $studentModel->where('year_level', 4)->where('enrollment_status', 'active')->countAllResults(),
        ];

        // ✅ Check if there's an active snapshot that can be undone
        $db = \Config\Database::connect();
        $activeSnapshot = $db->table('promotion_snapshots')
            ->where('status', 'active')
            ->orderBy('snapshot_id', 'DESC')
            ->get()->getRowArray();

        return view('students/promotion_modal', [
            'stats'          => $stats,
            'activeSnapshot' => $activeSnapshot
        ]);
    }

    // ============================================
    // RUN PROMOTION
    // ============================================
    public function run()
    {
        $studentModel = new StudentModel();
        $db           = \Config\Database::connect();

        $newAY = $this->request->getPost('new_academic_year');
        if (empty($newAY)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'New Academic Year is required.'
            ]);
        }

        $archiveGraduates = $this->request->getPost('archive_graduates') === '1';

        // ============================================
        // ✅ STEP 0: SAVE SNAPSHOT BEFORE PROMOTION
        // ============================================
        $allStudents = $studentModel->findAll();

        if (empty($allStudents)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'No students found. Nothing to promote.'
            ]);
        }

        $currentAY = !empty($allStudents[0]['academic_year'])
                        ? $allStudents[0]['academic_year']
                        : '2025-2026';

        $snapshotCode = 'PROMO-' . date('Ymd-His');

        // Save the snapshot
        $db->table('promotion_snapshots')->insert([
            'snapshot_code'      => $snapshotCode,
            'from_academic_year' => $currentAY,
            'to_academic_year'   => $newAY,
            'student_data'       => json_encode($allStudents),
            'total_students'     => count($allStudents),
            'status'             => 'active',
            'performed_by'       => session('username') ?? 'admin',
            'created_at'         => date('Y-m-d H:i:s')
        ]);

        $snapshotId = $db->insertID();

        // ============================================
        // RUN THE PROMOTION
        // ============================================
        $db->transStart();

        try {
            $graduatedCount = 0;
            if ($archiveGraduates) {
                $graduatedCount = $studentModel
                    ->where('year_level', 4)
                    ->where('enrollment_status', 'active')
                    ->set([
                        'enrollment_status' => 'graduated',
                        'status'            => 'inactive',
                        'academic_year'     => $newAY
                    ])
                    ->update();
            }

            $promoted3to4 = $studentModel
                ->where('year_level', 3)
                ->where('enrollment_status', 'active')
                ->set(['year_level' => 4, 'academic_year' => $newAY])
                ->update();

            $promoted2to3 = $studentModel
                ->where('year_level', 2)
                ->where('enrollment_status', 'active')
                ->set(['year_level' => 3, 'academic_year' => $newAY])
                ->update();

            $promoted1to2 = $studentModel
                ->where('year_level', 1)
                ->where('enrollment_status', 'active')
                ->set(['year_level' => 2, 'academic_year' => $newAY])
                ->update();

            $db->transComplete();

            if ($db->transStatus() === false) {
                // Rollback the snapshot record too
                $db->table('promotion_snapshots')->where('snapshot_id', $snapshotId)->delete();

                return $this->response->setJSON([
                    'status'  => false,
                    'message' => 'Transaction failed. No changes were made.'
                ]);
            }

            // Update snapshot with results
            $db->table('promotion_snapshots')
                ->where('snapshot_id', $snapshotId)
                ->update([
                    'promoted_count'  => $promoted1to2 + $promoted2to3 + $promoted3to4,
                    'graduated_count' => $graduatedCount
                ]);

            return $this->response->setJSON([
                'status'      => true,
                'new_ay'      => $newAY,
                'snapshot_id' => $snapshotId,
                'promoted'    => [
                    'y1_to_y2' => $promoted1to2,
                    'y2_to_y3' => $promoted2to3,
                    'y3_to_y4' => $promoted3to4,
                ],
                'graduated' => $graduatedCount
            ]);

        } catch (\Exception $e) {
            $db->transRollback();
            $db->table('promotion_snapshots')->where('snapshot_id', $snapshotId)->delete();

            return $this->response->setJSON([
                'status'  => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    // ============================================
    // ✅ UNDO PROMOTION
    // ============================================
    public function undo()
    {
        $snapshotId = $this->request->getPost('snapshot_id');

        if (empty($snapshotId)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Missing snapshot ID.'
            ]);
        }

        $db = \Config\Database::connect();

        $snapshot = $db->table('promotion_snapshots')
            ->where('snapshot_id', $snapshotId)
            ->where('status', 'active')
            ->get()->getRowArray();

        if (!$snapshot) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'This promotion has already been undone or does not exist.'
            ]);
        }

        $studentModel = new StudentModel();
        $restoreData  = json_decode($snapshot['student_data'], true);

        if (empty($restoreData)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Snapshot data is corrupted or empty.'
            ]);
        }

        $db->transStart();

        try {
            // ==========================================
            // Restore every student to their original state
            // ==========================================
            $restoredCount = 0;

            foreach ($restoreData as $student) {
                // Only update if the student exists (avoid ghost inserts)
                $exists = $studentModel->find($student['student_id']);
                if (!$exists) continue;

                $studentModel->update($student['student_id'], [
                    'year_level'        => $student['year_level'],
                    'enrollment_status' => $student['enrollment_status'] ?? 'active',
                    'status'            => $student['status'] ?? 'active',
                    'academic_year'     => $student['academic_year'] ?? '2025-2026',
                ]);

                $restoredCount++;
            }

            // Mark snapshot as undone
            $db->table('promotion_snapshots')
                ->where('snapshot_id', $snapshotId)
                ->update([
                    'status'     => 'undone',
                    'undone_at'  => date('Y-m-d H:i:s'),
                    'undone_by'  => session('username') ?? 'admin'
                ]);

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON([
                    'status'  => false,
                    'message' => 'Undo failed. No changes were made.'
                ]);
            }

            return $this->response->setJSON([
                'status'         => true,
                'restored_count' => $restoredCount,
                'message'        => 'Promotion successfully undone. All students restored to original year levels.'
            ]);

        } catch (\Exception $e) {
            $db->transRollback();
            return $this->response->setJSON([
                'status'  => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    // ============================================
    // HISTORY (optional — list past promotions)
    // ============================================
    public function history()
    {
        $db = \Config\Database::connect();

        $snapshots = $db->table('promotion_snapshots')
            ->orderBy('snapshot_id', 'DESC')
            ->limit(20)
            ->get()->getResultArray();

        return $this->response->setJSON([
            'status'    => true,
            'snapshots' => $snapshots
        ]);
    }
}
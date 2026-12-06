<?php

namespace App\Controllers;

use App\Models\StudentModel;

class StudentImport extends BaseController
{
    public function index()
    {
        return view('students/import_modal');
    }

    public function preview()
    {
        $file = $this->request->getFile('csv_file');

        if (!$file || !$file->isValid()) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'No valid file uploaded.'
            ]);
        }

        $ext = strtolower($file->getClientExtension());
        if (!in_array($ext, ['csv', 'txt'])) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Only .csv or .txt files are allowed.'
            ]);
        }

        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/imports', $newName);
        $path = WRITEPATH . 'uploads/imports/' . $newName;

        $rows         = $this->parseCsv($path);
        $studentModel = new StudentModel();

        // ✅ DEBUG logging — check writable/logs/ to see these
        log_message('error', '=== CSV IMPORT DEBUG ===');
        log_message('error', 'File: ' . $newName);
        log_message('error', 'Rows parsed: ' . count($rows));
        if (!empty($rows[0])) {
            log_message('error', 'First row: ' . json_encode($rows[0]));
        }

        $existingIds = array_column(
            $studentModel->select('student_id')->findAll(),
            'student_id'
        );

        $preview    = [];
        $seenInFile = [];

        foreach ($rows as $i => $row) {
            $sid = $row['student_id'] ?? '';

            $isDuplicate = in_array($sid, $existingIds) || in_array($sid, $seenInFile);

            $row['_row']    = $i + 2;
            $row['_status'] = $isDuplicate ? 'duplicate' : 'new';
            $row['_error']  = '';

            $hasError = false;
            if (empty($row['student_id'])) { $row['_error'] = 'Missing Student ID'; $hasError = true; }
            if (empty($row['first_name'])) { $row['_error'] = 'Missing First Name'; $hasError = true; }
            if (empty($row['last_name']))  { $row['_error'] = 'Missing Last Name';  $hasError = true; }
            if (empty($row['year_level'])) { $row['_error'] = 'Missing Year Level'; $hasError = true; }

            if ($hasError) {
                $row['_status'] = 'error';
            }

            if (!$isDuplicate && $sid) {
                $seenInFile[] = $sid;
            }

            $preview[] = $row;
        }

        return $this->response->setJSON([
            'status' => true,
            'file'   => $newName,
            'rows'   => $preview,
            'total'  => count($preview)
        ]);
    }

    public function process()
    {
        $file           = $this->request->getPost('file');
        $course         = $this->request->getPost('course') ?: 'Bachelor of Science in Information Technology';
        $defaultSection = $this->request->getPost('default_section') ?: 'A';

        if (!$file) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Missing file reference.'
            ]);
        }

        $path = WRITEPATH . 'uploads/imports/' . basename($file);
        if (!file_exists($path)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Uploaded file no longer exists. Please re-upload.'
            ]);
        }

        $rows         = $this->parseCsv($path);
        $studentModel = new StudentModel();

        $existingIds = array_column(
            $studentModel->select('student_id')->findAll(),
            'student_id'
        );

        $inserted = 0;
        $skipped  = 0;
        $failed   = 0;
        $errors   = [];

        foreach ($rows as $i => $row) {
            if (empty($row['student_id']) || empty($row['first_name']) || empty($row['last_name']) || empty($row['year_level'])) {
                $failed++;
                $errors[] = 'Row ' . ($i + 2) . ': missing required field(s)';
                continue;
            }

            if (in_array($row['student_id'], $existingIds)) {
                $skipped++;
                continue;
            }

            try {
                $studentModel->insert([
                    'student_id'     => $row['student_id'],
                    'first_name'     => $row['first_name'],
                    'middle_name'    => $row['middle_name'] ?? '',
                    'last_name'      => $row['last_name'],
                    'course'         => $course,
                    'year_level'     => (int) $row['year_level'],
                    'section'        => !empty($row['section']) ? $row['section'] : $defaultSection,
                    'email'          => $row['email'] ?? '',
                    'student_photo'  => null,
                    'points_balance' => 0,
                    'status'         => 'active'
                ]);
                $existingIds[] = $row['student_id'];
                $inserted++;
            } catch (\Exception $e) {
                $failed++;
                $errors[] = 'Row ' . ($i + 2) . ': ' . $e->getMessage();
            }
        }

        @unlink($path);

        return $this->response->setJSON([
            'status'   => true,
            'inserted' => $inserted,
            'skipped'  => $skipped,
            'failed'   => $failed,
            'errors'   => $errors
        ]);
    }

    // ============================================
    // ✅ BULLETPROOF PARSER — handles ALL CSV quirks
    // ============================================
    private function parseCsv($path)
    {
        $rows = [];

        // Read entire file contents
        $contents = @file_get_contents($path);
        if ($contents === false) {
            log_message('error', 'CSV parse: cannot read file ' . $path);
            return $rows;
        }

        // ✅ Strip BOM if present (Excel sometimes adds it)
        $contents = preg_replace('/^\xEF\xBB\xBF/', '', $contents);

        // ✅ Normalize line endings (\r\n, \r → \n)
        $contents = str_replace(["\r\n", "\r"], "\n", $contents);

        // Split into lines
        $lines = explode("\n", $contents);

        // Remove completely empty lines
        $lines = array_values(array_filter($lines, function ($line) {
            return trim($line) !== '';
        }));

        if (count($lines) < 2) {
            log_message('error', 'CSV parse: less than 2 lines');
            return $rows;
        }

        // Auto-detect delimiter
        $firstLine = $lines[0];
        $delimiter = ',';
        if (substr_count($firstLine, "\t") > substr_count($firstLine, ',')) {
            $delimiter = "\t";
        } elseif (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
            $delimiter = ';';
        }

        log_message('error', 'CSV parse delimiter: "' . $delimiter . '"');
        log_message('error', 'CSV first line raw: ' . $firstLine);

        // ============================================
        // PARSE HEADER
        // ============================================
        $headerRaw = str_getcsv($firstLine, $delimiter);

        $header = [];
        foreach ($headerRaw as $h) {
            $h = trim($h);
            $h = rtrim($h, '. ');               // strip trailing dots/spaces
            $h = strtolower($h);                 // lowercase
            $h = preg_replace('/[\s\-\.]+/', '_', $h); // normalize
            $h = trim($h, '_');
            $header[] = $h;
        }

        // Remove trailing empty columns
        while (!empty($header) && end($header) === '') {
            array_pop($header);
        }

        // Alias map — accepts many variations
        $aliases = [
            'student_id'         => 'student_id',
            'student_no'         => 'student_id',
            'student_no_'        => 'student_id',
            'student_number'     => 'student_id',
            'studentno'          => 'student_id',
            'id'                 => 'student_id',
            'id_no'              => 'student_id',
            'id_number'          => 'student_id',
            'last_name'          => 'last_name',
            'lastname'           => 'last_name',
            'surname'            => 'last_name',
            'family_name'        => 'last_name',
            'first_name'         => 'first_name',
            'firstname'          => 'first_name',
            'given_name'         => 'first_name',
            'middle_name'        => 'middle_name',
            'middlename'         => 'middle_name',
            'middle_initial'     => 'middle_name',
            'middle_initials'    => 'middle_name',
            'middle_na'          => 'middle_name',
            'middle_n'           => 'middle_name',
            'mi'                 => 'middle_name',
            'm_i'                => 'middle_name',
            'section'            => 'section',
            'sec'                => 'section',
            'year_level'         => 'year_level',
            'yearlevel'          => 'year_level',
            'year'               => 'year_level',
            'yr'                 => 'year_level',
            'yr_level'           => 'year_level',
            'email'              => 'email',
            'email_address'      => 'email',
        ];

        $header = array_map(function ($h) use ($aliases) {
            return $aliases[$h] ?? $h;
        }, $header);

        log_message('error', 'CSV header normalized: ' . json_encode($header));

        // ============================================
        // PARSE DATA ROWS
        // ============================================
        for ($i = 1; $i < count($lines); $i++) {
            $data = str_getcsv($lines[$i], $delimiter);

            // Trim all values
            $data = array_map(function ($v) {
                return is_string($v) ? trim($v) : $v;
            }, $data);

            // Remove trailing empty cells
            while (!empty($data) && end($data) === '') {
                array_pop($data);
            }

            // Skip empty rows
            if (empty($data)) continue;

            // Pad or truncate to match header count
            $data = array_slice($data, 0, count($header));
            $data = array_pad($data, count($header), '');

            // Combine
            $row = @array_combine($header, $data);
            if ($row === false) continue;

            // Only add if student_id exists
            if (!empty($row['student_id'])) {
                $rows[] = $row;
            }
        }

        return $rows;
    }
}
<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\ResponseHelper;
use App\Helpers\ValidationHelper;
use App\Services\StudentService;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Csv as CsvReader;

class StudentController
{
    public function __construct(private StudentService $studentService)
    {
    }

    private function detectCsvDelimiter(string $path): string
    {
        $handle = fopen($path, 'r');
        if ($handle === false) {
            return ',';
        }
        $line = fgets($handle) ?: '';
        fclose($handle);

        foreach ([',', ';', "\t"] as $delimiter) {
            if (str_contains($line, $delimiter)) {
                return $delimiter;
            }
        }

        return ',';
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 15;
        $search = trim((string)($_GET['search'] ?? ''));

        $result = $this->studentService->getAll($page, $perPage, $search);

        view('pages/students/index', [
            'students' => $result['data'],
            'pagination' => $result['pagination'],
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        view('pages/students/create');
    }

    public function store(): void
    {
        $data = $_POST;
        $errors = ValidationHelper::validateStudent($data);

        $name = trim((string)($data['student_name'] ?? ''));
        if (!isset($errors['student_name']) && $this->studentService->exists($name)) {
            $errors['student_name'] = 'A student with this name already exists';
        }

        if ($errors !== []) {
            ResponseHelper::backWithErrors($errors, $data);
        }

        $this->studentService->create(['student_name' => $name]);
        ResponseHelper::redirectWithSuccess('/students', 'Student created successfully');
    }

    public function import(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            ResponseHelper::backWithErrors(['Please use the Excel import form'], []);
        }

        if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
            ResponseHelper::backWithErrors(['No file uploaded'], []);
        }

        $file = $_FILES['excel_file'];
        $tempPath = $file['tmp_name'];
        $fileName = $file['name'];
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($extension, ['xls', 'xlsx', 'csv'])) {
            ResponseHelper::backWithErrors(['Invalid file format. Please upload xls, xlsx, or csv'], []);
        }

        try {
            if ($extension === 'csv') {
                $reader = new CsvReader();
                $reader->setDelimiter($this->detectCsvDelimiter($tempPath));
                $spreadsheet = $reader->load($tempPath);
            } else {
                $spreadsheet = IOFactory::load($tempPath);
            }
            $worksheet = $spreadsheet->getActiveSheet();

            $rows = $worksheet->toArray(null, true, true, true);
            $imported = 0;
            $errors = [];
            $existingStudents = [];
            $headerKeywords = ['ឈ្មោះសិស្ស', 'student_name', 'student name', 'name'];

            foreach ($rows as $rowIndex => $row) {
                $studentName = trim((string)($row['A'] ?? ''));

                if ($studentName === '') {
                    continue;
                }

                if ($rowIndex === 1 && in_array(mb_strtolower($studentName), $headerKeywords, true)) {
                    continue;
                }

                if (!isset($existingStudents[$studentName])) {
                    $exists = $this->studentService->exists($studentName);
                    $existingStudents[$studentName] = $exists;
                }

                if ($existingStudents[$studentName]) {
                    $errors[] = "Student '{$studentName}' already exists, skipping";
                    continue;
                }

                $this->studentService->create(['student_name' => $studentName]);
                $imported++;
            }

            if ($imported > 0) {
                $_SESSION['success'] = "Imported {$imported} student(s) successfully";
            }
            if (!empty($errors)) {
                $_SESSION['errors'] = array_merge($_SESSION['errors'] ?? [], $errors);
            }

            header('Location: ' . url('/students'));
            exit;
        } catch (\Exception $e) {
            ResponseHelper::backWithErrors(['Error processing file: ' . $e->getMessage()], []);
        }
    }

    public function edit(int $id): void
    {
        $student = $this->studentService->findById($id);
        if (!$student) {
            ResponseHelper::notFound('Student not found');
        }

        view('pages/students/edit', compact('student'));
    }

    public function update(int $id): void
    {
        $student = $this->studentService->findById($id);
        if (!$student) {
            ResponseHelper::notFound('Student not found');
        }

        $data = $_POST;
        $errors = ValidationHelper::validateStudent($data, $id);

        $name = trim((string)($data['student_name'] ?? ''));
        if (!isset($errors['student_name']) && $this->studentService->exists($name, $id)) {
            $errors['student_name'] = 'A student with this name already exists';
        }

        if ($errors !== []) {
            ResponseHelper::backWithErrors($errors, $data);
        }

        $this->studentService->update($id, ['student_name' => $name]);
        ResponseHelper::redirectWithSuccess('/students', 'Student updated successfully');
    }

    public function destroy(int $id): void
    {
        $student = $this->studentService->findById($id);
        if (!$student) {
            ResponseHelper::notFound('Student not found');
        }

        $this->studentService->delete($id);
        ResponseHelper::redirectWithSuccess('/students', 'Student deleted successfully');
    }
}

<?php
declare(strict_types=1);

class TestCaseController extends BaseController
{
    private array $allowedStatuses = ['New', 'Testing', 'Pass', 'Fail'];

    public function index(): void
    {
        $filters = [
            'project_id' => $_GET['project_id'] ?? '',
            'status' => $_GET['status'] ?? '',
            'priority' => $_GET['priority'] ?? '',
        ];
        $cases = (new TestCase())->all($filters);
        $projects = (new Project())->all();
        $this->view('test_cases/index', ['cases' => $cases, 'projects' => $projects, 'filters' => $filters]);
    }

    public function detail(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $tc = (new TestCase())->get($id);
        if (!$tc) {
            $this->redirect('test-cases');
        }
        $attachments = (new Attachment())->getFor('test_case', $id);
        $projects = (new Project())->all();
        $linkedBugs = (new Bug())->getByTestCaseId($id);
        $this->view('test_cases/detail', [
            'tc' => $tc,
            'attachments' => $attachments,
            'projects' => $projects,
            'linkedBugs' => $linkedBugs,
        ]);
    }

    public function save(string $method): void
    {
        if ($method !== 'POST') {
            $this->redirect('test-cases');
        }
        $title = trim($_POST['title'] ?? '');
        if ($title === '') {
            $_SESSION['flash_error'] = 'Test case title is required';
            $this->redirect('test-cases');
        }

        $payload = [
            'id' => $_POST['id'] ?: null,
            'test_case_code' => 'TC-' . date('YmdHis'),
            'title' => $title,
            'description' => trim($_POST['description'] ?? ''),
            'preconditions' => trim($_POST['preconditions'] ?? ''),
            'steps' => trim($_POST['steps'] ?? ''),
            'expected_result' => trim($_POST['expected_result'] ?? ''),
            'actual_result' => trim($_POST['actual_result'] ?? ''),
            'status' => $this->normalizeStatus($_POST['status'] ?? 'New'),
            'priority' => $_POST['priority'] ?? 'Medium',
            'project_id' => (int)($_POST['project_id'] ?? 0),
        ];

        $id = (new TestCase())->save($payload);
        $uploads = $this->uploadEvidences($_FILES['evidence'] ?? null);
        foreach ($uploads as $upload) {
            (new Attachment())->add('test_case', $id, $upload['file_name'], $upload['file_path']);
        }
        $_SESSION['flash_success'] = 'Test case saved';
        if (!empty($_POST['id'])) {
            $this->redirect('test-case-detail&id=' . $id);
        }
        $this->redirect('test-cases');
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            (new TestCase())->delete($id);
            $_SESSION['flash_success'] = 'Test case deleted';
        }
        $this->redirect('test-cases');
    }

    public function bulkStatus(string $method): void
    {
        if ($method !== 'POST') {
            $this->redirect('test-cases');
        }
        $ids = array_map('intval', $_POST['ids'] ?? []);
        $status = $this->normalizeStatus($_POST['bulk_status'] ?? 'New');
        (new TestCase())->bulkStatus($ids, $status);
        $_SESSION['flash_success'] = 'Bulk status updated';
        $this->redirect('test-cases');
    }

    public function importCsv(string $method): void
    {
        if ($method !== 'POST') {
            $this->redirect('test-cases');
        }

        $projectId = (int)($_POST['import_project_id'] ?? 0);
        if ($projectId <= 0) {
            $_SESSION['flash_error'] = 'Select a project for CSV import';
            $this->redirect('test-cases');
        }

        $file = $_FILES['test_case_csv'] ?? null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $_SESSION['flash_error'] = 'Please upload a valid CSV file';
            $this->redirect('test-cases');
        }

        $ext = strtolower((string)pathinfo((string)$file['name'], PATHINFO_EXTENSION));
        if ($ext !== 'csv') {
            $_SESSION['flash_error'] = 'Only CSV files are allowed';
            $this->redirect('test-cases');
        }

        $handle = fopen((string)$file['tmp_name'], 'r');
        if (!$handle) {
            $_SESSION['flash_error'] = 'Unable to read CSV file';
            $this->redirect('test-cases');
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            $_SESSION['flash_error'] = 'CSV is empty';
            $this->redirect('test-cases');
        }

        $headerMap = array_map(static fn ($h): string => strtolower(trim((string)$h)), $header);
        $created = 0;
        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($headerMap, $row);
            if (!$data) {
                continue;
            }
            $title = trim((string)($data['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            (new TestCase())->save([
                'id' => null,
                'test_case_code' => 'TC-' . date('YmdHis') . '-' . ($created + 1),
                'title' => $title,
                'description' => trim((string)($data['description'] ?? '')),
                'preconditions' => trim((string)($data['preconditions'] ?? '')),
                'steps' => trim((string)($data['steps'] ?? '')),
                'expected_result' => trim((string)($data['expected_result'] ?? '')),
                'actual_result' => trim((string)($data['actual_result'] ?? '')),
                'status' => $this->normalizeStatus((string)($data['status'] ?? 'New')),
                'priority' => $this->normalizePriority((string)($data['priority'] ?? 'Medium')),
                'project_id' => $projectId,
            ]);
            $created++;
        }
        fclose($handle);

        $_SESSION['flash_success'] = "Imported {$created} test cases from CSV";
        $this->redirect('test-cases');
    }

    private function normalizeStatus(string $status): string
    {
        $status = trim($status);
        return in_array($status, $this->allowedStatuses, true) ? $status : 'New';
    }

    private function normalizePriority(string $priority): string
    {
        $priority = ucfirst(strtolower(trim($priority)));
        return in_array($priority, ['High', 'Medium', 'Low'], true) ? $priority : 'Medium';
    }
}

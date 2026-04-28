<?php
declare(strict_types=1);

class BugController extends BaseController
{
    public function index(): void
    {
        $filters = [
            'project_id' => $_GET['project_id'] ?? '',
            'status' => $_GET['status'] ?? '',
            'severity' => $_GET['severity'] ?? '',
        ];
        $bugs = (new Bug())->all($filters);
        $projects = (new Project())->all();
        $cases = (new TestCase())->all();
        $this->view('bugs/index', ['bugs' => $bugs, 'projects' => $projects, 'cases' => $cases, 'filters' => $filters]);
    }

    public function detail(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $bug = (new Bug())->get($id);
        if (!$bug) {
            $this->redirect('bugs');
        }
        $attachments = (new Attachment())->getFor('bug', $id);
        $projects = (new Project())->all();
        $cases = (new TestCase())->all();
        $this->view('bugs/detail', [
            'bug' => $bug,
            'attachments' => $attachments,
            'projects' => $projects,
            'cases' => $cases,
        ]);
    }

    public function save(string $method): void
    {
        if ($method !== 'POST') {
            $this->redirect('bugs');
        }

        $title = trim($_POST['title'] ?? '');
        if ($title === '') {
            $_SESSION['flash_error'] = 'Bug title is required';
            $this->redirect('bugs');
        }

        $isUpdate = isset($_POST['id']) && trim((string)$_POST['id']) !== '';
        $payload = [
            'id' => $isUpdate ? (int)$_POST['id'] : null,
            'bug_code' => 'BUG-' . date('YmdHis'),
            'title' => $title,
            'description' => trim($_POST['description'] ?? ''),
            'steps_to_reproduce' => trim($_POST['steps_to_reproduce'] ?? ''),
            'expected_result' => trim($_POST['expected_result'] ?? ''),
            'actual_result' => trim($_POST['actual_result'] ?? ''),
            'severity' => $_POST['severity'] ?? 'Medium',
            'status' => $_POST['status'] ?? 'Open',
            'project_id' => (int)($_POST['project_id'] ?? 0),
            'test_case_id' => ($_POST['test_case_id'] ?? '') !== '' ? (int)$_POST['test_case_id'] : null,
        ];

        $id = (new Bug())->save($payload);
        $uploads = $this->uploadEvidences($_FILES['evidence'] ?? null);
        foreach ($uploads as $upload) {
            (new Attachment())->add('bug', $id, $upload['file_name'], $upload['file_path']);
        }
        $_SESSION['flash_success'] = 'Bug saved';
        if ($isUpdate) {
            $this->redirect('bug-detail&id=' . $id);
        }
        $this->redirect('bugs');
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            (new Bug())->delete($id);
            $_SESSION['flash_success'] = 'Bug deleted';
        }
        $this->redirect('bugs');
    }
}

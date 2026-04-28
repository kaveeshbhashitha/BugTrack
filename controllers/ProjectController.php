<?php
declare(strict_types=1);

class ProjectController extends BaseController
{
    public function index(): void
    {
        $projects = (new Project())->all();
        $this->view('projects/index', ['projects' => $projects]);
    }

    public function save(string $method): void
    {
        if ($method !== 'POST') {
            $this->redirect('projects');
        }

        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $_SESSION['flash_error'] = 'Project name is required';
            $this->redirect('projects');
        }

        (new Project())->save([
            'id' => $_POST['id'] ?? null,
            'name' => $name,
            'description' => trim($_POST['description'] ?? ''),
        ]);

        $_SESSION['flash_success'] = 'Project saved';
        $this->redirect('projects');
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            (new Project())->delete($id);
            $_SESSION['flash_success'] = 'Project deleted';
        }
        $this->redirect('projects');
    }
}

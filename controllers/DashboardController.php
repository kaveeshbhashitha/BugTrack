<?php
declare(strict_types=1);

class DashboardController extends BaseController
{
    public function index(): void
    {
        $db = Database::getConnection();

        $stats = [
            'total_test_cases' => (int)$db->query('SELECT COUNT(*) c FROM test_cases')->fetch()['c'],
            'passed' => (int)$db->query("SELECT COUNT(*) c FROM test_cases WHERE status='Pass'")->fetch()['c'],
            'failed' => (int)$db->query("SELECT COUNT(*) c FROM test_cases WHERE status='Fail'")->fetch()['c'],
            'total_bugs' => (int)$db->query('SELECT COUNT(*) c FROM bugs')->fetch()['c'],
            'open_bugs' => (int)$db->query("SELECT COUNT(*) c FROM bugs WHERE status IN ('Open','In Progress','Retested')")->fetch()['c'],
            'closed_bugs' => (int)$db->query("SELECT COUNT(*) c FROM bugs WHERE status='Closed'")->fetch()['c'],
            'projects' => $db->query(
                "SELECT p.name,
                (SELECT COUNT(*) FROM test_cases t WHERE t.project_id=p.id) AS test_cases,
                (SELECT COUNT(*) FROM bugs b WHERE b.project_id=p.id) AS bugs
                 FROM projects p ORDER BY p.created_at DESC"
            )->fetchAll(),
        ];

        $this->view('dashboard/index', ['stats' => $stats]);
    }
}

<?php
declare(strict_types=1);

class ExportController extends BaseController
{
    public function index(): void
    {
        $projects = (new Project())->all();
        $this->view('exports/index', ['projects' => $projects]);
    }

    public function run(): void
    {
        $type = $_GET['type'] ?? 'test-cases';
        $format = $_GET['format'] ?? 'csv';
        $projectId = (int)($_GET['project_id'] ?? 0);

        $rows = $type === 'bugs'
            ? (new Bug())->all(['project_id' => $projectId ?: null])
            : (new TestCase())->all(['project_id' => $projectId ?: null]);
        $rows = $this->appendEvidenceColumns($type, $rows);

        switch ($format) {
            case 'csv':
                $this->exportCsv($type, $rows);
                break;
            case 'html':
                $this->exportHtml($type, $rows);
                break;
            case 'xlsx':
                $this->exportXlsx($type, $rows);
                break;
            case 'pdf':
                $this->exportPdf($type, $rows);
                break;
            default:
                $this->redirect('exports');
        }
    }

    private function exportCsv(string $type, array $rows): void
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $type . '-' . date('YmdHis') . '.csv"');
        $out = fopen('php://output', 'w');
        if (!$out) {
            exit;
        }
        if (!empty($rows)) {
            fputcsv($out, array_keys($rows[0]));
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
        }
        fclose($out);
    }

    private function exportHtml(string $type, array $rows): void
    {
        header('Content-Type: text/html');
        header('Content-Disposition: attachment; filename="' . $type . '-' . date('YmdHis') . '.html"');
        echo '<h2>' . htmlspecialchars(strtoupper($type), ENT_QUOTES, 'UTF-8') . " Report</h2><table border='1' cellpadding='6'>";
        if (!empty($rows)) {
            echo '<tr>';
            foreach (array_keys($rows[0]) as $head) {
                echo '<th>' . htmlspecialchars((string)$head, ENT_QUOTES, 'UTF-8') . '</th>';
            }
            echo '</tr>';
            foreach ($rows as $r) {
                echo '<tr>';
                foreach ($r as $val) {
                    echo '<td>' . htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8') . '</td>';
                }
                echo '</tr>';
            }
        }
        echo '</table>';
    }

    private function exportXlsx(string $type, array $rows): void
    {
        require_once __DIR__ . '/../vendor/autoload.php';

        $sheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $active = $sheet->getActiveSheet();
        if (!empty($rows)) {
            $col = 1;
            foreach (array_keys($rows[0]) as $head) {
                $active->setCellValueByColumnAndRow($col, 1, $head);
                $col++;
            }
            $r = 2;
            foreach ($rows as $row) {
                $c = 1;
                foreach ($row as $value) {
                    $active->setCellValueByColumnAndRow($c, $r, (string)$value);
                    $c++;
                }
                $r++;
            }
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $type . '-' . date('YmdHis') . '.xlsx"');
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($sheet);
        $writer->save('php://output');
    }

    private function exportPdf(string $type, array $rows): void
    {
        require_once __DIR__ . '/../vendor/autoload.php';
        $html = '<h2>' . htmlspecialchars(strtoupper($type), ENT_QUOTES, 'UTF-8') . ' Report</h2><table border="1" cellpadding="5" cellspacing="0">';
        if (!empty($rows)) {
            $html .= '<tr>';
            foreach (array_keys($rows[0]) as $head) {
                $html .= '<th>' . htmlspecialchars((string)$head, ENT_QUOTES, 'UTF-8') . '</th>';
            }
            $html .= '</tr>';
            foreach ($rows as $r) {
                $html .= '<tr>';
                foreach ($r as $v) {
                    $html .= '<td>' . htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8') . '</td>';
                }
                $html .= '</tr>';
            }
        }
        $html .= '</table>';

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream($type . '-' . date('YmdHis') . '.pdf');
    }

    private function appendEvidenceColumns(string $type, array $rows): array
    {
        if (empty($rows)) {
            return $rows;
        }

        $entityType = $type === 'bugs' ? 'bug' : 'test_case';
        $ids = array_map(static fn (array $row): int => (int)$row['id'], $rows);
        $grouped = (new Attachment())->getGroupedFor($entityType, $ids);

        foreach ($rows as &$row) {
            $evidences = $grouped[(int)$row['id']] ?? [];
            $row['evidence_count'] = (string)count($evidences);
            $row['evidence_files'] = implode(' | ', $evidences);
        }
        unset($row);

        return $rows;
    }
}

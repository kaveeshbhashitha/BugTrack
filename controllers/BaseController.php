<?php
declare(strict_types=1);

abstract class BaseController
{
    protected function view(string $path, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $path . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    protected function redirect(string $route): void
    {
        header('Location: index.php?route=' . $route);
        exit;
    }

    protected function uploadEvidence(?array $file): ?array
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return null;
        }

        if ((int)$file['size'] > 10 * 1024 * 1024) {
            return null;
        }

        $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9\.\-_]/', '_', (string)$file['name']);
        $dest = UPLOAD_DIR . $safeName;
        if (!move_uploaded_file((string)$file['tmp_name'], $dest)) {
            return null;
        }
        return ['file_name' => $file['name'], 'file_path' => 'uploads/' . $safeName];
    }

    protected function uploadEvidences(?array $files): array
    {
        if (!$files || !isset($files['name']) || !is_array($files['name'])) {
            return [];
        }

        $uploads = [];
        $totalFiles = count($files['name']);
        for ($i = 0; $i < $totalFiles; $i++) {
            $single = [
                'name' => $files['name'][$i] ?? '',
                'type' => $files['type'][$i] ?? '',
                'tmp_name' => $files['tmp_name'][$i] ?? '',
                'error' => $files['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                'size' => $files['size'][$i] ?? 0,
            ];
            $upload = $this->uploadEvidence($single);
            if ($upload) {
                $uploads[] = $upload;
            }
        }

        return $uploads;
    }
}

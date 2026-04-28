<h3>Reports / Exports</h3>
<div class="card">
    <div class="card-body">
        <form method="get" action="index.php" class="row g-2">
            <input type="hidden" name="route" value="export-run">
            <div class="col-md-3">
                <select class="form-select" name="type">
                    <option value="test-cases">Test Cases</option>
                    <option value="bugs">Bugs</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="format">
                    <option value="csv">CSV</option>
                    <option value="xlsx">Excel (.xlsx)</option>
                    <option value="pdf">PDF</option>
                    <option value="html">HTML</option>
                </select>
            </div>
            <div class="col-md-4">
                <select class="form-select" name="project_id">
                    <option value="0">All Projects</option>
                    <?php foreach ($projects as $p): ?>
                        <option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-success w-100">Export</button>
            </div>
        </form>
    </div>
</div>

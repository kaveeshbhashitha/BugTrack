<h3>Test Cases</h3>
<form class="row g-2 mb-3" method="get" action="index.php">
    <input type="hidden" name="route" value="test-cases">
    <div class="col-md-3">
        <select class="form-select" name="project_id">
            <option value="">All Projects</option>
            <?php foreach ($projects as $p): ?>
                <option value="<?= (int)$p['id'] ?>" <?= (string)$filters['project_id'] === (string)$p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <select class="form-select" name="status">
            <?php foreach (['', 'New', 'Testing', 'Pass', 'Fail'] as $s): ?>
                <option value="<?= $s ?>" <?= (string)$filters['status'] === $s ? 'selected' : '' ?>><?= $s ?: 'All Statuses' ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <select class="form-select" name="priority">
            <?php foreach (['', 'High', 'Medium', 'Low'] as $s): ?>
                <option value="<?= $s ?>" <?= (string)$filters['priority'] === $s ? 'selected' : '' ?>><?= $s ?: 'All Priorities' ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3"><button class="btn btn-outline-primary w-100">Apply Filters</button></div>
</form>

<div class="card mb-3">
    <div class="card-body">
        <form method="post" action="index.php?route=test-case-save" enctype="multipart/form-data" class="row g-2">
            <div class="col-md-4"><input class="form-control" name="title" placeholder="Title" required></div>
            <div class="col-md-2"><select class="form-select" name="priority"><option>High</option><option selected>Medium</option><option>Low</option></select></div>
            <div class="col-md-2"><select class="form-select" name="status"><option selected>New</option><option>Testing</option><option>Pass</option><option>Fail</option></select></div>
            <div class="col-md-4">
                <select class="form-select" name="project_id" required>
                    <option value="">Project</option>
                    <?php foreach ($projects as $p): ?><option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6"><textarea class="form-control" name="steps" placeholder="Steps"></textarea></div>
            <div class="col-md-6"><textarea class="form-control" name="expected_result" placeholder="Expected Result"></textarea></div>
            <div class="col-md-12"><textarea class="form-control" name="actual_result" placeholder="Actual Result"></textarea></div>
            <div class="col-md-6"><textarea class="form-control" name="description" placeholder="Description"></textarea></div>
            <div class="col-md-6"><textarea class="form-control" name="preconditions" placeholder="Preconditions"></textarea></div>
            <div class="col-md-4"><input type="file" class="form-control" name="evidence[]" multiple></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Add Test Case</button></div>
        </form>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <h6>Import Test Cases from CSV</h6>
        <form method="post" action="index.php?route=test-case-import-csv" enctype="multipart/form-data" class="row g-2">
            <div class="col-md-4">
                <select class="form-select" name="import_project_id" required>
                    <option value="">Select Project</option>
                    <?php foreach ($projects as $p): ?><option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6"><input type="file" class="form-control" name="test_case_csv" accept=".csv" required></div>
            <div class="col-md-2"><button class="btn btn-success w-100">Upload CSV</button></div>
            <div class="col-12">
                <small class="text-muted">CSV headers: title, description, preconditions, steps, expected_result, actual_result, status, priority</small>
            </div>
        </form>
    </div>
</div>

<form method="post" action="index.php?route=test-case-bulk-status">
    <div class="d-flex gap-2 mb-2">
        <select class="form-select w-auto" name="bulk_status">
            <option selected>New</option><option>Testing</option><option>Pass</option><option>Fail</option>
        </select>
        <button class="btn btn-warning">Bulk Update Status</button>
    </div>
    <table class="table table-sm table-bordered bg-white">
        <thead><tr><th></th><th>ID</th><th>Title</th><th>Project</th><th>Status</th><th>Priority</th><th>Created</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($cases as $case): ?>
            <tr>
                <td><input type="checkbox" name="ids[]" value="<?= (int)$case['id'] ?>"></td>
                <td><?= htmlspecialchars($case['test_case_code'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($case['title'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($case['project_name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($case['status'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($case['priority'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($case['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a class="btn btn-sm btn-info" href="index.php?route=test-case-detail&id=<?= (int)$case['id'] ?>">View</a>
                    <a class="btn btn-sm btn-danger" href="index.php?route=test-case-delete&id=<?= (int)$case['id'] ?>" onclick="return confirm('Delete test case?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</form>

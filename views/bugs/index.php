<h3>Bugs</h3>
<form class="row g-2 mb-3" method="get" action="index.php">
    <input type="hidden" name="route" value="bugs">
    <div class="col-md-4">
        <select class="form-select" name="project_id">
            <option value="">All Projects</option>
            <?php foreach ($projects as $p): ?><option value="<?= (int)$p['id'] ?>" <?= (string)$filters['project_id'] === (string)$p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <select class="form-select" name="severity">
            <?php foreach (['', 'Critical', 'High', 'Medium', 'Low'] as $s): ?><option value="<?= $s ?>" <?= (string)$filters['severity'] === $s ? 'selected' : '' ?>><?= $s ?: 'All Severities' ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <select class="form-select" name="status">
            <?php foreach (['', 'Open', 'In Progress', 'Fixed', 'Retested', 'Closed'] as $s): ?><option value="<?= $s ?>" <?= (string)$filters['status'] === $s ? 'selected' : '' ?>><?= $s ?: 'All Statuses' ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-primary w-100">Apply</button></div>
</form>

<div class="card mb-3">
    <div class="card-body">
        <form method="post" action="index.php?route=bug-save" enctype="multipart/form-data" class="row g-2">
            <div class="col-md-4"><input class="form-control" name="title" placeholder="Bug title" required></div>
            <div class="col-md-2"><select class="form-select" name="severity"><option>Critical</option><option>High</option><option selected>Medium</option><option>Low</option></select></div>
            <div class="col-md-2"><select class="form-select" name="status"><option selected>Open</option><option>In Progress</option><option>Fixed</option><option>Retested</option><option>Closed</option></select></div>
            <div class="col-md-4"><select class="form-select" name="project_id" required><option value="">Project</option><?php foreach ($projects as $p): ?><option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><textarea class="form-control" name="description" placeholder="Description"></textarea></div>
            <div class="col-md-6"><textarea class="form-control" name="steps_to_reproduce" placeholder="Steps to Reproduce"></textarea></div>
            <div class="col-md-6"><textarea class="form-control" name="expected_result" placeholder="Expected Result"></textarea></div>
            <div class="col-md-6"><textarea class="form-control" name="actual_result" placeholder="Actual Result"></textarea></div>
            <div class="col-md-4"><select class="form-select" name="test_case_id"><option value="">Linked Test Case (optional)</option><?php foreach ($cases as $tc): ?><option value="<?= (int)$tc['id'] ?>"><?= htmlspecialchars($tc['test_case_code'] . ' - ' . $tc['title'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div>
            <div class="col-md-4"><input type="file" class="form-control" name="evidence[]" multiple></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Add Bug</button></div>
        </form>
    </div>
</div>

<table class="table table-sm table-bordered bg-white">
    <thead><tr><th>ID</th><th>Title</th><th>Project</th><th>Severity</th><th>Status</th><th>Linked TC</th><th>Created</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($bugs as $bug): ?>
        <tr>
            <td><?= htmlspecialchars($bug['bug_code'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($bug['title'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($bug['project_name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($bug['severity'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($bug['status'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)$bug['test_case_code'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($bug['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <a href="index.php?route=bug-detail&id=<?= (int)$bug['id'] ?>" class="btn btn-sm btn-info">View</a>
                <a href="index.php?route=bug-delete&id=<?= (int)$bug['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete bug?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

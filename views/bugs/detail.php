<h3>Defect Detail</h3>
<div class="card mb-3">
    <div class="card-body">
        <h5><?= htmlspecialchars($bug['bug_code'] . ' - ' . $bug['title'], ENT_QUOTES, 'UTF-8') ?></h5>
        <p><strong>Status:</strong> <?= htmlspecialchars($bug['status'], ENT_QUOTES, 'UTF-8') ?> | <strong>Severity:</strong> <?= htmlspecialchars($bug['severity'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Project:</strong> <?= htmlspecialchars((string)$bug['project_name'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Linked Test Case:</strong> <?= htmlspecialchars((string)$bug['test_case_code'], ENT_QUOTES, 'UTF-8') ?: 'None' ?></p>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <h5>Edit Defect</h5>
        <form method="post" action="index.php?route=bug-save" enctype="multipart/form-data" class="row g-2">
            <input type="hidden" name="id" value="<?= (int)$bug['id'] ?>">
            <div class="col-md-4"><input class="form-control" name="title" value="<?= htmlspecialchars($bug['title'], ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div class="col-md-2"><select class="form-select" name="severity"><?php foreach (['Critical', 'High', 'Medium', 'Low'] as $s): ?><option value="<?= $s ?>" <?= (string)$bug['severity'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><select class="form-select" name="status"><?php foreach (['Open', 'In Progress', 'Fixed', 'Retested', 'Closed'] as $s): ?><option value="<?= $s ?>" <?= (string)$bug['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
            <div class="col-md-4"><select class="form-select" name="project_id" required><?php foreach ($projects as $p): ?><option value="<?= (int)$p['id'] ?>" <?= (int)$bug['project_id'] === (int)$p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><textarea class="form-control" name="description" placeholder="Description"><?= htmlspecialchars((string)$bug['description'], ENT_QUOTES, 'UTF-8') ?></textarea></div>
            <div class="col-md-6"><textarea class="form-control" name="steps_to_reproduce" placeholder="Steps to Reproduce"><?= htmlspecialchars((string)$bug['steps_to_reproduce'], ENT_QUOTES, 'UTF-8') ?></textarea></div>
            <div class="col-md-6"><textarea class="form-control" name="expected_result" placeholder="Expected Result"><?= htmlspecialchars((string)$bug['expected_result'], ENT_QUOTES, 'UTF-8') ?></textarea></div>
            <div class="col-md-6"><textarea class="form-control" name="actual_result" placeholder="Actual Result"><?= htmlspecialchars((string)$bug['actual_result'], ENT_QUOTES, 'UTF-8') ?></textarea></div>
            <div class="col-md-6"><select class="form-select" name="test_case_id"><option value="">Linked Test Case (optional)</option><?php foreach ($cases as $tc): ?><option value="<?= (int)$tc['id'] ?>" <?= (int)$bug['test_case_id'] === (int)$tc['id'] ? 'selected' : '' ?>><?= htmlspecialchars($tc['test_case_code'] . ' - ' . $tc['title'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><input type="file" class="form-control" name="evidence[]" multiple></div>
            <div class="col-md-3"><button class="btn btn-primary w-100">Save Defect</button></div>
            <div class="col-md-3"><a href="index.php?route=bugs" class="btn btn-outline-secondary w-100">Back</a></div>
        </form>
    </div>
</div>

<h5>Evidence</h5>
<ul class="list-group">
    <?php foreach ($attachments as $att): ?>
        <li class="list-group-item"><a href="<?= htmlspecialchars($att['file_path'], ENT_QUOTES, 'UTF-8') ?>" target="_blank"><?= htmlspecialchars($att['file_name'], ENT_QUOTES, 'UTF-8') ?></a></li>
    <?php endforeach; ?>
    <?php if (empty($attachments)): ?><li class="list-group-item">No evidence uploaded.</li><?php endif; ?>
</ul>

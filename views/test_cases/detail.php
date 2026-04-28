<h3>Test Case Detail</h3>
<div class="card mb-3">
    <div class="card-body">
        <h5><?= htmlspecialchars($tc['test_case_code'] . ' - ' . $tc['title'], ENT_QUOTES, 'UTF-8') ?></h5>
        <p><strong>Status:</strong> <?= htmlspecialchars($tc['status'], ENT_QUOTES, 'UTF-8') ?> | <strong>Priority:</strong> <?= htmlspecialchars($tc['priority'], ENT_QUOTES, 'UTF-8') ?></p>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <h5>Edit Test Case</h5>
        <form method="post" action="index.php?route=test-case-save" enctype="multipart/form-data" class="row g-2">
            <input type="hidden" name="id" value="<?= (int)$tc['id'] ?>">
            <div class="col-md-4"><input class="form-control" name="title" value="<?= htmlspecialchars($tc['title'], ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div class="col-md-2"><select class="form-select" name="priority"><?php foreach (['High', 'Medium', 'Low'] as $s): ?><option value="<?= $s ?>" <?= (string)$tc['priority'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><select class="form-select" name="status"><?php foreach (['New', 'Testing', 'Pass', 'Fail'] as $s): ?><option value="<?= $s ?>" <?= (string)$tc['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
            <div class="col-md-4"><select class="form-select" name="project_id" required><?php foreach ($projects as $p): ?><option value="<?= (int)$p['id'] ?>" <?= (int)$tc['project_id'] === (int)$p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><textarea class="form-control" name="description" placeholder="Description"><?= htmlspecialchars((string)$tc['description'], ENT_QUOTES, 'UTF-8') ?></textarea></div>
            <div class="col-md-6"><textarea class="form-control" name="preconditions" placeholder="Preconditions"><?= htmlspecialchars((string)$tc['preconditions'], ENT_QUOTES, 'UTF-8') ?></textarea></div>
            <div class="col-md-6"><textarea class="form-control" name="steps" placeholder="Steps"><?= htmlspecialchars((string)$tc['steps'], ENT_QUOTES, 'UTF-8') ?></textarea></div>
            <div class="col-md-6"><textarea class="form-control" name="expected_result" placeholder="Expected Result"><?= htmlspecialchars((string)$tc['expected_result'], ENT_QUOTES, 'UTF-8') ?></textarea></div>
            <div class="col-md-12"><textarea class="form-control" name="actual_result" placeholder="Actual Result"><?= htmlspecialchars((string)$tc['actual_result'], ENT_QUOTES, 'UTF-8') ?></textarea></div>
            <div class="col-md-6"><input type="file" class="form-control" name="evidence[]" multiple></div>
            <div class="col-md-3"><button class="btn btn-primary w-100">Save Test Case</button></div>
            <div class="col-md-3"><a href="index.php?route=test-cases" class="btn btn-outline-secondary w-100">Back</a></div>
        </form>
    </div>
</div>

<h5>Linked Defects</h5>
<ul class="list-group mb-3">
    <?php foreach ($linkedBugs as $bug): ?>
        <li class="list-group-item">
            <a href="index.php?route=bug-detail&id=<?= (int)$bug['id'] ?>"><?= htmlspecialchars($bug['bug_code'], ENT_QUOTES, 'UTF-8') ?></a>
            - <?= htmlspecialchars($bug['title'], ENT_QUOTES, 'UTF-8') ?>
        </li>
    <?php endforeach; ?>
    <?php if (empty($linkedBugs)): ?><li class="list-group-item">No linked defects.</li><?php endif; ?>
</ul>

<h5>Evidence</h5>
<ul class="list-group">
    <?php foreach ($attachments as $att): ?>
        <li class="list-group-item"><a href="<?= htmlspecialchars($att['file_path'], ENT_QUOTES, 'UTF-8') ?>" target="_blank"><?= htmlspecialchars($att['file_name'], ENT_QUOTES, 'UTF-8') ?></a></li>
    <?php endforeach; ?>
    <?php if (empty($attachments)): ?><li class="list-group-item">No evidence uploaded.</li><?php endif; ?>
</ul>

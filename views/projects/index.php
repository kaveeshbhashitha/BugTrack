<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Projects</h3>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="post" action="index.php?route=project-save" class="row g-2">
            <div class="col-md-4"><input class="form-control" name="name" placeholder="Project Name" required></div>
            <div class="col-md-6"><input class="form-control" name="description" placeholder="Description"></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Save</button></div>
        </form>
    </div>
</div>

<table class="table table-bordered table-sm bg-white">
    <thead><tr><th>Name</th><th>Description</th><th>Created</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($projects as $project): ?>
        <tr>
            <td><?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars((string)$project['description'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($project['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><a class="btn btn-sm btn-danger" href="index.php?route=project-delete&id=<?= (int)$project['id'] ?>" onclick="return confirm('Delete project?')">Delete</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

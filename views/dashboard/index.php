<h3 class="mb-4">Dashboard</h3>
<div class="row g-3 mb-4">
    <div class="col-md-2"><div class="card"><div class="card-body">Total Cases<br><strong><?= (int)$stats['total_test_cases'] ?></strong></div></div></div>
    <div class="col-md-2"><div class="card"><div class="card-body text-success">Passed<br><strong><?= (int)$stats['passed'] ?></strong></div></div></div>
    <div class="col-md-2"><div class="card"><div class="card-body text-danger">Failed<br><strong><?= (int)$stats['failed'] ?></strong></div></div></div>
    <div class="col-md-2"><div class="card"><div class="card-body">Total Bugs<br><strong><?= (int)$stats['total_bugs'] ?></strong></div></div></div>
    <div class="col-md-2"><div class="card"><div class="card-body text-warning">Open Bugs<br><strong><?= (int)$stats['open_bugs'] ?></strong></div></div></div>
    <div class="col-md-2"><div class="card"><div class="card-body text-primary">Closed Bugs<br><strong><?= (int)$stats['closed_bugs'] ?></strong></div></div></div>
</div>

<h5>Project Summary</h5>
<div class="row g-3">
    <?php foreach ($stats['projects'] as $project): ?>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6><?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8') ?></h6>
                    <small>Test Cases: <?= (int)$project['test_cases'] ?> | Bugs: <?= (int)$project['bugs'] ?></small>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

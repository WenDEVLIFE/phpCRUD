<?php
require_once("qrylogic.php");

$search = isset($_GET['search']) ? $_GET['search'] : "";
$filter = isset($_GET['filter']) ? $_GET['filter'] : "status";

$allpapers = $merwin->get_dashboard_data($search, $filter);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Research Paper Status Monitor</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <style>
        .wrapper { width: 1000px; margin: 0 auto; }
        .status-badge { font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="mt-5 mb-3 clearfix">
                        <h2 class="float-left">Research Status Monitor</h2>
                        <a href="create.php" class="btn btn-success float-right"><i class="fa fa-plus"></i> Add New Manuscript</a>
                    </div>
                    
                    <form action="index.php" method="get" class="mb-4">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
                            <select name="filter" class="form-control col-md-2">
                                <option value="status" <?php echo $filter == 'status' ? 'selected' : ''; ?>>By Status</option>
                                <option value="indexing" <?php echo $filter == 'indexing' ? 'selected' : ''; ?>>By Indexing</option>
                            </select>
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="index.php" class="btn btn-secondary">Clear</a>
                            </div>
                        </div>
                    </form>

                    <?php if(count($allpapers) > 0): ?>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Journal</th>
                                <th>Indexing</th>
                                <th>Status</th>
                                <th>Submission Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($allpapers as $index => $paper): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($paper['title']); ?></td>
                                <td><?php echo htmlspecialchars($paper['journal_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($paper['indexing'] ?? 'N/A'); ?></td>
                                <td>
                                    <span class="badge badge-info status-badge"><?php echo htmlspecialchars($paper['status']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($paper['submission_date'] ?? 'Not set'); ?></td>
                                <td>
                                    <a href="update.php?id=<?php echo $paper['paper_id']; ?>" class="btn btn-sm btn-warning" title="Manage Status">Manage</a>
                                    <a href="delete.php?id=<?php echo $paper['paper_id']; ?>" class="btn btn-sm btn-danger" title="Delete entry" onclick="return confirm('Are you sure you want to delete this manuscript?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                        <div class="alert alert-info">No research papers found.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

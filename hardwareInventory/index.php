<?php
require_once("qrylogic.php");

$alerts = $merwin->get_stock_alerts(5);
$all_components = $merwin->selectall('components');
$all_projects = $merwin->selectall('projects');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hardware Prototype Inventory</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .wrapper { width: 900px; margin: 0 auto; }
        .low-stock { color: #d9534f; font-weight: bold; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <h2 class="mt-5 mb-3">Laboratory Inventory Dashboard</h2>
            
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card border-danger">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0"><i class="fa fa-warning"></i> Stock Alerts (Below 5 units)</h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Part Name</th>
                                        <th>Category</th>
                                        <th>Available Stock</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(count($alerts) > 0): ?>
                                        <?php foreach($alerts as $comp): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($comp['part_name']); ?></td>
                                                <td><?php echo htmlspecialchars($comp['category']); ?></td>
                                                <td class="low-stock"><?php echo $comp['total_stock']; ?> units</td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="3" class="text-center text-muted">All components are well-stocked.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h4>Full Inventory</h4>
                        <div>
                            <a href="create_component.php" class="btn btn-sm btn-success">+ Register Part</a>
                            <a href="create_project.php" class="btn btn-sm btn-info">+ New Project</a>
                            <a href="allocate.php" class="btn btn-sm btn-primary">Allocate Parts</a>
                        </div>
                    </div>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Part Name</th>
                                <th>Category</th>
                                <th>Total Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($all_components as $comp): ?>
                                <tr>
                                    <td><?php echo $comp['comp_id']; ?></td>
                                    <td><?php echo htmlspecialchars($comp['part_name']); ?></td>
                                    <td><?php echo htmlspecialchars($comp['category']); ?></td>
                                    <td><?php echo $comp['total_stock']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <h4>Active Projects</h4>
                    <table class="table table-bordered">
                        <thead class="thead-dark">
                            <tr>
                                <th>Project Name</th>
                                <th>Lead Researcher</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($all_projects as $proj): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($proj['project_name']); ?></td>
                                    <td><?php echo htmlspecialchars($proj['lead_researcher']); ?></td>
                                    <td>
                                        <a href="decommission.php?id=<?php echo $proj['project_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Decommission project and return parts to stock?')">Decommission</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

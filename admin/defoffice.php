<?php
include_once(dirname(__DIR__) . "/config.php");

// Check if user is admin
if(!isset($_SESSION['user_type_id']) || $_SESSION['user_type_id'] != 1){
    die("Access denied. Super Admin only.");
}

// Set default session if not set
if(!isset($_SESSION['off_code_abhilekh'])){
    $sql = "SELECT OFFCODE FROM defoffice ORDER BY RAND() LIMIT 1";
    $result = mysqli_query($conn, $sql);
    if($row = mysqli_fetch_assoc($result)){
        $_SESSION['off_code_abhilekh'] = $row['OFFCODE'];
    } else {
        $_SESSION['off_code_abhilekh'] = 1; // fallback
    }
}

$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if($action == 'add' && isset($_POST['submit'])){
    $officename = trim($_POST['officename']);
    $office_unicode = trim($_POST['office_unicode']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $status = 1; // Default to active

    $sql = "INSERT INTO defoffice (OFFICENAME, OFFICE_UNICODE, ADDRESS, PHONE, STATUS) VALUES ('$officename', '$office_unicode', '$address', '$phone', $status)";
    mysqli_query($conn, $sql) or die(mysqli_error($conn));
    header("Location: index.php?page=admin/defoffice");
    exit;
}

if($action == 'edit' && isset($_POST['submit'])){
    $id = (int)$_POST['id'];
    $officename = trim($_POST['officename']);
    $office_unicode = trim($_POST['office_unicode']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $status = (int)$_POST['status'];

    $sql = "UPDATE defoffice SET OFFICENAME='$officename', OFFICE_UNICODE='$office_unicode', ADDRESS='$address', PHONE='$phone', STATUS=$status WHERE OFFCODE=$id";
    mysqli_query($conn, $sql) or die(mysqli_error($conn));
    header("Location: index.php?page=admin/defoffice");
    exit;
}

if($action == 'delete' && isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $sql = "DELETE FROM defoffice WHERE OFFCODE=$id";
    mysqli_query($conn, $sql) or die(mysqli_error($conn));
    header("Location: index.php?page=admin/defoffice");
    exit;
}

?>

<?php if($action == 'list'){ ?>
<div class="container-fluid py-4">
<div class="table-card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center w-100">
            <h4><i class="fas fa-building me-2"></i>Office Management</h4>
            <div class="header-right">
                <div class="window-dots me-3">
                    <span class="window-dot dot-red"></span>
                    <span class="window-dot dot-yellow"></span>
                    <span class="window-dot dot-green"></span>
                </div>
                <a href="index.php?page=admin/defoffice&action=add" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus-circle me-1"></i>Add New Office
                </a>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable mb-0">
                <thead class="table-dark">
                    <tr>
                        <th colspan="7" class="text-center py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-building me-2"></i>Office List</span>
                                <div class="window-dots">
                                    <span class="window-dot dot-red" onclick="$(this).closest('.table-responsive').fadeOut(300);"></span>
                                    <span class="window-dot dot-yellow" onclick="$(this).closest('.table-responsive').find('table').toggleClass('collapse');"></span>
                                    <span class="window-dot dot-green" onclick="$(this).closest('.table-responsive').toggleClass('fullscreen-table');"></span>
                                </div>
                            </div>
                        </th>
                    </tr>
                    <tr>
                        <th><i class="fas fa-hashtag me-1"></i>OFFCODE</th>
                        <th><i class="fas fa-building me-1"></i>OFFICENAME</th>
                        <th><i class="fas fa-font me-1"></i>OFFICE_UNICODE</th>
                        <th><i class="fas fa-map-marker-alt me-1"></i>ADDRESS</th>
                        <th><i class="fas fa-phone me-1"></i>PHONE</th>
                        <th><i class="fas fa-envelope me-1"></i>EMAIL</th>
                        <th><i class="fas fa-cogs me-1"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM defoffice ORDER BY OFFCODE";
                    $result = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_assoc($result)){
                        echo "<tr>";
                        echo "<td>{$row['OFFCODE']}</td>";
                        echo "<td>{$row['OFFICENAME']}</td>";
                        echo "<td>{$row['OFFICE_UNICODE']}</td>";
                        echo "<td>{$row['ADDRESS']}</td>";
                        echo "<td>{$row['PHONE']}</td>";
                        echo "<td>{$row['EMAIL']}</td>";
                        echo "<td>
                            <a href=\"index.php?page=admin/defoffice&action=edit&id={$row['OFFCODE']}\" class=\"btn btn-sm btn-warning\" title=\"Edit\"><i class=\"fas fa-edit\"></i></a>
                            <a href=\"index.php?page=admin/defoffice&action=delete&id={$row['OFFCODE']}\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Are you sure?')\" title=\"Delete\"><i class=\"fas fa-trash\"></i></a>
                        </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php } ?>

<?php if($action == 'add' || $action == 'edit'){
    $row = [];
    if($action == 'edit' && isset($_GET['id'])){
        $id = (int)$_GET['id'];
        $sql = "SELECT * FROM defoffice WHERE OFFCODE=$id";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
    }
?>
<div class="container-fluid py-4">
<div class="table-card">
    <div class="card-header">
        <h4><i class="fas fa-<?php echo $action == 'edit' ? 'pen-square' : 'plus-circle'; ?> me-2"></i><?php echo $action == 'edit' ? 'Edit Office' : 'Add New Office'; ?></h4>
        <div class="header-right">
            <div class="window-dots">
                <span class="window-dot dot-red"></span>
                <span class="window-dot dot-yellow"></span>
                <span class="window-dot dot-green"></span>
            </div>
        </div>
    </div>
    <div class="card-body">
        <form method="post" action="">
            <input type="hidden" name="id" value="<?php echo $row['OFFCODE'] ?? ''; ?>">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Office Name:</label>
                    <input type="text" name="officename" class="form-control" value="<?php echo $row['OFFICENAME'] ?? ''; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Office Unicode:</label>
                    <input type="text" name="office_unicode" class="form-control" value="<?php echo $row['OFFICE_UNICODE'] ?? ''; ?>" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Address:</label>
                    <input type="text" name="address" class="form-control" value="<?php echo $row['ADDRESS'] ?? ''; ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Phone:</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo $row['PHONE'] ?? ''; ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Status:</label>
                    <select name="status" class="form-select">
                        <option value="0" <?php echo ($row['STATUS'] ?? 1) == 0 ? 'selected' : ''; ?>>Inactive</option>
                        <option value="1" <?php echo ($row['STATUS'] ?? 1) == 1 ? 'selected' : ''; ?>>Active</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" name="submit" class="btn btn-<?php echo $action == 'edit' ? 'warning' : 'primary'; ?>">
                        <i class="fas fa-save me-2"></i><?php echo $action == 'edit' ? 'Update' : 'Save'; ?>
                    </button>
                    <a href="index.php?page=admin/defoffice" class="btn btn-secondary">
                        <i class="fas fa-times-circle me-2"></i>Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php } ?>

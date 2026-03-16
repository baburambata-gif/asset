<?php
// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$unitcode = $_SESSION['off_code_abhilekh'];

// Get office name
$sql = "SELECT OFFICE_UNICODE FROM defoffice WHERE OFFCODE = $unitcode";
$office_result = mysqli_query($conn, $sql);
$office_name = mysqli_fetch_assoc($office_result)['OFFICE_UNICODE'];

// Get all users from the same office
$sql = "SELECT u.id, u.username, u.user_full_name_np, u.personal_no, u.is_active, u.entry_date, 
               r.rank_unicode, u.user_type_id
        FROM tbl_user u 
        LEFT JOIN def_rank r ON u.rank_code = r.rank_code 
        WHERE u.unit_id = $unitcode
        ORDER BY r.rank_code DESC, u.user_full_name_np ASC";
$qry = mysqli_query($conn, $sql) or die(mysqli_error($conn));
?>

<div class="container-fluid py-4">
    <div class="table-card">
        <div class="card-header">
            <h4><i class="fas fa-users me-2"></i>श्री <?php echo htmlspecialchars($office_name); ?> - कार्यालय प्रयोगकर्ताहरु</h4>
            <div class="header-right">
                <div class="window-dots">
                    <span class="window-dot dot-red"></span>
                    <span class="window-dot dot-yellow"></span>
                    <span class="window-dot dot-green"></span>
                </div>
            </div>
        </div>
        <div class="card-body pt-3">
            <?php if(mysqli_num_rows($qry) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="officeUsersTable">
                    <thead class="table-dark">
                        <tr>
                            <th>क्र.सं</th>
                            <th>पद (Rank)</th>
                            <th>नाम (Name)</th>
                            <th>दर्जा नं (Personal No.)</th>
                            <th>Username</th>
                            <th>स्थिति (Status)</th>
                            <th>हिरा मिति (Created)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $count = 1;
                        while($user = mysqli_fetch_array($qry)): 
                        ?>
                        <tr>
                            <td><?php echo $count++; ?></td>
                            <td><?php echo htmlspecialchars($user['rank_unicode'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($user['user_full_name_np']); ?></td>
                            <td><?php echo htmlspecialchars($user['personal_no'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td>
                                <?php if($user['is_active'] == 'Y'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('2076-m-d', strtotime($user['entry_date'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    यस कार्यालयमा कुनै प्रयोगकर्ता भेटिएन।
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#officeUsersTable').DataTable({
        "language": {
            "sEmptyTable": "कुनै डाटा उपलब्ध छैन",
            "sInfo": "कुल _TOTAL_ मध्ये _START_ देखि _END_ हरू",
            "sInfoEmpty": "0 मध्ये 0 हरू देखाइएको",
            "sInfoFiltered": "(_MAX_ कुल रेकर्डबाट फिल्टर गरिएको)",
            "sLengthMenu": "_MENU_ हरू प्रति पृष्ठ",
            "sSearch": "खोज्नुहोस्:",
            "sZeroRecords": "कुनै मिल्दो रेकर्ड भेटिएन",
            "oPaginate": {
                "sFirst": "पहिलो",
                "sLast": "अन्तिम",
                "sNext": "अर्को",
                "sPrevious": "अघिल्लो"
            }
        },
        "pageLength": 10,
        "order": [[1, 'asc']]
    });
});
</script>

<?php
session_start();
include 'includes/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

include 'includes/header.php';

$date_start = isset($_GET['date_start']) ? $_GET['date_start'] : '';
$date_end = isset($_GET['date_end']) ? $_GET['date_end'] : '';

$sql = "SELECT o.id, o.total_amount, u.username as created_by, o.date_added FROM orders o JOIN users u ON o.created_by = u.id";
$params = [];
$types = '';

if ($date_start && $date_end) {
    $sql .= " WHERE o.date_added BETWEEN ? AND ?";
    $params[] = $date_start . ' 00:00:00';
    $params[] = $date_end . ' 23:59:59';
    $types .= 'ss';
}

$sql .= " ORDER BY o.date_added DESC";

$stmt = $conn->prepare($sql);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$total_sum = 0;
?>

<h2>Transaction History</h2>

<form method="GET" action="reports.php">
    <div class="form-group">
        <label for="date_start">Start Date</label>
        <input type="date" id="date_start" name="date_start" value="<?php echo htmlspecialchars($date_start); ?>">
    </div>
    <div class="form-group">
        <label for="date_end">End Date</label>
        <input type="date" id="date_end" name="date_end" value="<?php echo htmlspecialchars($date_end); ?>">
    </div>
    <button type="submit">Filter</button>
    <button id="download-pdf">Download PDF</button>
</form>

<table id="transactions-table">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Total Amount</th>
            <th>Created By</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>₱<?php echo htmlspecialchars($row['total_amount']); ?></td>
                    <td><?php echo htmlspecialchars($row['created_by']); ?></td>
                    <td><?php echo htmlspecialchars($row['date_added']); ?></td>
                </tr>
                <?php $total_sum += $row['total_amount']; ?>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No transactions found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" style="text-align:right;"><strong>Total:</strong></td>
            <td><strong>₱<?php echo number_format($total_sum, 2); ?></strong></td>
        </tr>
    </tfoot>
</table>

<?php
$stmt->close();
$conn->close();
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.min.js"></script>

<script>
    document.getElementById('download-pdf').addEventListener('click', function () {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        doc.autoTable({
            html: '#transactions-table',
            startY: 20,
            didDrawPage: function (data) {
                doc.setFontSize(18);
                doc.text('Transaction Report', data.settings.margin.left, 15);
            }
        });

        doc.save('transaction-report_<?php echo date('Y-m-d'); ?>.pdf');
    });
</script>

<?php include 'includes/footer.php'; 
?>

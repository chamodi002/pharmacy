<?php
session_start();
require_once '../includes/db.php';

// Check if admin is logged in
if(!isset($_SESSION['admin'])) header("Location: login.php");

// Handle Message Deletion
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $del_query = "DELETE FROM contact_messages WHERE id = $id";
    if (mysqli_query($conn, $del_query)) {
        header("Location: messages.php?msg=deleted");
    } else {
        header("Location: messages.php?msg=error");
    }
    exit();
}

// Handle "Mark as Replied" Logic (Optional logic to track status)
if (isset($_POST['send_reply'])) {
    $msg_id = intval($_POST['msg_id']);
    // If you have a 'status' column in your table, you can update it here:
    // mysqli_query($conn, "UPDATE contact_messages SET status = 'Replied' WHERE id = $msg_id");
    header("Location: messages.php?msg=sent");
    exit();
}

// Fetch all messages
$messages = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC");
$total_msgs = mysqli_num_rows($messages);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Messages | Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7fb; }
        .sidebar { position: fixed; left: 0; top: 0; width: 220px; height: 100%; background: #0d6efd; padding-top: 20px; color: #fff; z-index: 1000;}
        .sidebar a { display: flex; align-items: center; padding: 12px 20px; color: #fff; text-decoration: none; font-weight: 500; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); }
        .sidebar a i { margin-right: 10px; }
        .main { margin-left: 220px; padding: 30px; }
        .msg-card { background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: none; }
        .table thead { background: #f8f9fa; }
        .badge-count { font-size: 0.8rem; vertical-align: middle; }
        
        /* Message Preview Style */
        .text-truncate-custom {
            max-width: 250px;
            display: inline-block;
            vertical-align: middle;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        @media(max-width:768px){
            .sidebar { width: 60px; }
            .sidebar span, .sidebar h2 { display: none; }
            .main { margin-left: 60px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2 class="text-center mb-4">Siri Admin</h2>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a>
    <a href="products.php"><i class="bi bi-box-seam"></i> <span>Products</span></a>
    <a href="orders.php"><i class="bi bi-cart-check"></i> <span>Orders</span></a>
    <a href="prescriptions.php"><i class="bi bi-file-earmark-medical-fill"></i> <span>Prescriptions</span></a>
    <a href="messages.php" class="active"><i class="bi bi-envelope-paper"></i> <span>Messages</span></a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> <span>Logout</span></a>
</div>

<div class="main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Customer Inquiries <span class="badge bg-primary badge-count"><?= $total_msgs ?> Total</span></h3>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <?php if($_GET['msg'] == 'deleted'): ?>
            <div class="alert alert-success alert-dismissible fade show">Message deleted! <button class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php elseif($_GET['msg'] == 'sent'): ?>
            <div class="alert alert-info alert-dismissible fade show">Reply recorded! (Opening Email Client...) <button class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="card msg-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Sender</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($total_msgs > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($messages)): ?>
                        <tr>
                            <td class="ps-3">
                                <div class="fw-bold"><?= htmlspecialchars($row['name']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($row['email']) ?></small>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['subject']) ?></span></td>
                            <td>
                                <span class="text-secondary small text-truncate-custom" title="<?= htmlspecialchars($row['message']) ?>">
                                    <?= htmlspecialchars($row['message']) ?>
                                </span>
                            </td>
                            <td class="small text-muted"><?= date("M d, H:i", strtotime($row['created_at'] ?? date("Y-m-d H:i"))) ?></td>
                            <td class="text-end pe-3">
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#replyModal" 
                                        data-email="<?= $row['email'] ?>" 
                                        data-name="<?= $row['name'] ?>" 
                                        data-subject="<?= $row['subject'] ?>"
                                        data-msg="<?= $row['message'] ?>"
                                        data-id="<?= $row['id'] ?>">
                                    <i class="bi bi-reply"></i> Reply
                                </button>
                                
                                <a href="messages.php?delete_id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger border-0 ms-1" onclick="return confirm('Delete permanently?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">No inquiries found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="replyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="messages.php" method="POST" id="replyForm">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-chat-dots-fill me-2"></i> Reply to <span id="replyToName"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="msg_id" id="modal_msg_id">
                    <div class="mb-3 bg-light p-2 rounded border">
                        <small class="text-muted d-block">Original Message:</small>
                        <i id="originalMsgDisplay" class="small"></i>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Your Response</label>
                        <textarea name="reply_content" id="reply_content" rows="5" class="form-control" placeholder="Write your reply here..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="send_reply" class="btn btn-primary px-4" id="confirmSendBtn">
                        <i class="bi bi-send-fill me-1"></i> Send Reply
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Handle Data Passing to Modal
    const replyModal = document.getElementById('replyModal');
    replyModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        
        // Extract info from data-* attributes
        const email = button.getAttribute('data-email');
        const name = button.getAttribute('data-name');
        const subject = button.getAttribute('data-subject');
        const originalMsg = button.getAttribute('data-msg');
        const msgId = button.getAttribute('data-id');

        // Update modal content
        document.getElementById('replyToName').textContent = name;
        document.getElementById('originalMsgDisplay').textContent = '"' + originalMsg + '"';
        document.getElementById('modal_msg_id').value = msgId;

        // Form Submission Logic
        document.getElementById('confirmSendBtn').onclick = function() {
            const replyText = document.getElementById('reply_content').value;
            if(replyText.trim() !== "") {
                // This builds the mailto link to open the admin's email client
                const mailtoLink = `mailto:${email}?subject=Re: ${encodeURIComponent(subject)}&body=${encodeURIComponent(replyText + "\n\n--- Original Message ---\n" + originalMsg)}`;
                window.location.href = mailtoLink;
            }
        };
    });
</script>

</body>
</html>
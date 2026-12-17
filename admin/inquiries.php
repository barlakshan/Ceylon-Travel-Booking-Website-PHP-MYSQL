<?php
$active = 'inquiries';
$page_title = 'Inquiries';
require 'header.php';

$inquiries = mysqli_query($con, "SELECT * FROM inquiry_form ORDER BY id DESC");
?>
        <div class="page-body">
            <?php include '../message.php'; ?>

            <div class="panel">
                <div class="panel-title">
                    <h2>All Inquiries</h2>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Address</th>
                                <th>Location</th>
                                <th>Message</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($inquiries) > 0): ?>
                                <?php foreach ($inquiries as $inquiry): ?>
                                <tr>
                                    <td><?= e($inquiry['id']) ?></td>
                                    <td><?= e($inquiry['name']) ?></td>
                                    <td>
                                        <a href="mailto:<?= e($inquiry['email']) ?>"><?= e($inquiry['email']) ?></a>
                                        <div class="text-muted small"><?= e($inquiry['phone']) ?></div>
                                    </td>
                                    <td><?= e($inquiry['address']) ?></td>
                                    <td><?= e($inquiry['location']) ?></td>
                                    <td class="message-cell"><?= nl2br(e($inquiry['message'])) ?></td>
                                    <td class="text-end">
                                        <form action="run.php" method="POST" class="d-inline">
                                            <button type="submit" name="delete_inquiries" onclick="return confirm('Delete this inquiry?');" value="<?= e($inquiry['id']) ?>" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">No inquiries yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

<?php require 'footer.php'; ?>

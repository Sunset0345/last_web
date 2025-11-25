<?php defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed'); ?>
<h1>Admin Dashboard</h1>
<p>Welcome back, <?php echo htmlspecialchars(isset($admin_name) ? $admin_name : 'Admin'); ?> — manage rooms, bookings and users.</p>

<div class="grid">
    <div class="stat"><strong>Rooms</strong><div><?php echo intval(isset($rooms) ? $rooms : 0); ?></div></div>
    <div class="stat"><strong>Bookings</strong><div><?php echo intval(isset($bookings) ? $bookings : 0); ?></div></div>
    <div class="stat"><strong>Users</strong><div><?php echo intval(isset($users) ? $users : 0); ?></div></div>
    <div class="stat"><strong>Revenue</strong><div>₱<?php echo number_format(isset($revenue) ? $revenue : 0, 2); ?></div></div>
</div>

<div style="margin-top:18px">
    <a class="btn" href="<?php echo site_url('admin/rooms'); ?>" data-ajax>View Rooms</a>
    <a class="btn" href="<?php echo site_url('admin/logout'); ?>" style="background:#ff6b6b;margin-left:8px">Logout</a>
</div>

<!-- Quick pending bookings panel (allow actions only from dashboard) -->
<div style="margin-top:18px;margin-top:22px;">
    <h3 style="margin:8px 0 10px 0;color:#fff">Pending Bookings</h3>
    <div style="background:rgba(255,255,255,0.02);padding:12px;border-radius:8px">
        <?php if(!empty($pending_bookings)): ?>
            <table style="width:100%;border-collapse:collapse;color:#fff;font-size:0.95rem">
                <thead>
                    <tr style="text-align:left;border-bottom:1px solid rgba(255,255,255,0.04)"><th style="padding:6px">ID</th><th style="padding:6px">Guest</th><th style="padding:6px">Room</th><th style="padding:6px">Dates</th><th style="padding:6px">Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach($pending_bookings as $pb): ?>
                    <tr data-booking-id="<?php echo intval($pb['booking_id']); ?>">
                        <td style="padding:6px;vertical-align:top"><?php echo intval($pb['booking_id']); ?></td>
                        <td style="padding:6px;vertical-align:top"><?php echo htmlspecialchars($pb['full_name'] ?? 'Guest'); ?></td>
                        <td style="padding:6px;vertical-align:top"><?php echo htmlspecialchars($pb['room_number'] ?? ''); ?></td>
                        <td style="padding:6px;vertical-align:top"><?php echo htmlspecialchars($pb['check_in']); ?> → <?php echo htmlspecialchars($pb['check_out']); ?></td>
                        <td style="padding:6px;vertical-align:top">
                            <?php $token = isset($admin_action_token) ? $admin_action_token : ''; ?>
                            <a href="<?php echo site_url('admin/bookings/update/' . intval($pb['booking_id']) . '?status=approved'); ?>" class="btn small" data-ajax-booking data-admin-token="<?php echo htmlspecialchars($token); ?>" style="background:#2ecc71">Approve</a>
                            <a href="<?php echo site_url('admin/bookings/update/' . intval($pb['booking_id']) . '?status=rejected'); ?>" class="btn small" data-ajax-booking data-admin-token="<?php echo htmlspecialchars($token); ?>" style="background:#ff6b6b;margin-left:6px">Decline</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="color:#ddd">No pending bookings.</div>
        <?php endif; ?>
    </div>
</div>

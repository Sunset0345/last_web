<?php defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed'); ?>
<div style="padding:18px">
    <h2>Available Rooms</h2>

    <?php if(empty($rooms)): ?>
        <div style="padding:12px;color:#999">No available rooms.</div>
    <?php else: ?>
        <div style="display:flex;flex-wrap:wrap;gap:18px;align-items:flex-start;">
            <?php foreach($rooms as $r): ?>
                <div style="background:#fff;border-radius:10px;box-shadow:0 2px 8px #0001;padding:18px;flex:0 0 calc(33.333% - 12px);max-width:calc(33.333% - 12px);box-sizing:border-box;display:flex;flex-direction:column;gap:10px;position:relative">
                    <div style="display:flex;align-items:center;gap:12px">
                        <?php if(!empty($r['image'])): ?>
                            <img src="<?php echo base_url() . PUBLIC_DIR . '/' . $r['image']; ?>" alt="room" style="width:90px;height:70px;object-fit:cover;border-radius:6px" />
                        <?php else: ?>
                            <div style="width:90px;height:70px;background:#eee;display:flex;align-items:center;justify-content:center;color:#999;border-radius:6px">No Image</div>
                        <?php endif; ?>
                        <div>
                            <div style="font-weight:600;font-size:1.1em">Room <?php echo htmlspecialchars($r['room_number']); ?></div>
                            <div style="color:#666;font-size:0.95em"><?php echo htmlspecialchars($r['room_type']); ?></div>
                            <div style="color:#0b74de;font-weight:500">₱<?php echo number_format($r['price_per_night'],2); ?></div>
                        </div>
                    </div>
                    <div style="color:#444;font-size:0.97em;min-height:38px"><?php echo htmlspecialchars($r['description']); ?></div>
                    <div style="display:flex;align-items:center;gap:10px">
                        <span style="background:#f5f5f5;padding:3px 10px;border-radius:6px;font-size:0.95em">Capacity: <?php echo intval($r['capacity']); ?></span>
                        <span style="background:#f5f5f5;padding:3px 10px;border-radius:6px;font-size:0.95em">Status: <?php echo htmlspecialchars($r['status']); ?></span>
                    </div>
                    <div style="margin-top:8px;display:flex;gap:10px">
                        <a href="<?php echo site_url('admin/rooms/toggle/'.$r['room_id']); ?>" data-ajax onclick="return confirm('Mark as not available?');" style="background:#eaf4ff;color:#0b74de;padding:7px 12px;border-radius:6px;text-decoration:none;font-weight:500;display:inline-block">Mark Not Available</a>
                        <a href="<?php echo site_url('admin/rooms/edit/'.$r['room_id']); ?>" data-ajax style="background:#0b74de;color:#fff;padding:7px 12px;border-radius:6px;text-decoration:none;font-weight:500">Edit</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
            $cp = isset($current_page) ? intval($current_page) : 1;
            $lp = isset($last_page) ? intval($last_page) : 1;
            $total = isset($total) ? intval($total) : (is_array($rooms) ? count($rooms) : 0);
        ?>
        <?php if($lp > 1): ?>
            <div style="margin-top:14px;display:flex;align-items:center;gap:8px">
                <div style="font-size:13px;color:#666">Showing page <?php echo $cp; ?> of <?php echo $lp; ?> (<?php echo $total; ?> rooms)</div>
                <div style="margin-left:auto;display:flex;gap:6px">
                    <?php if($cp > 1): ?>
                        <a href="<?php echo site_url('admin/rooms_available?page='.($cp-1)); ?>" style="padding:6px 10px;border-radius:6px;border:1px solid #ddd;text-decoration:none;background:#fff;color:#333">Prev</a>
                    <?php endif; ?>
                    <?php
                        // show up to 7 page links centered around current
                        $start = max(1, $cp - 3);
                        $end = min($lp, $cp + 3);
                        for($i = $start; $i <= $end; $i++):
                    ?>
                        <?php if($i == $cp): ?>
                            <span style="padding:6px 10px;border-radius:6px;background:#0b74de;color:#fff;font-weight:600"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="<?php echo site_url('admin/rooms_available?page='.$i); ?>" style="padding:6px 10px;border-radius:6px;border:1px solid #eee;text-decoration:none;background:#fff;color:#333"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    <?php if($cp < $lp): ?>
                        <a href="<?php echo site_url('admin/rooms_available?page='.($cp+1)); ?>" style="padding:6px 10px;border-radius:6px;border:1px solid #ddd;text-decoration:none;background:#fff;color:#333">Next</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
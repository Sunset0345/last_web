<?php defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed'); ?>
<h2>Rooms</h2>
<?php if(!empty($rooms)): ?>
    <div class="rooms">
    <?php foreach($rooms as $r): ?>
        <div class="room-card">
            <?php
                // Prepare room image or a lightweight SVG placeholder data URI
                // simple SVG placeholder (keeps file size tiny and no external asset required)
                $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="450" viewBox="0 0 800 450" preserveAspectRatio="xMidYMid slice">'
                    . '<rect fill="#e6e9ef" width="800" height="450"/>'
                    . '<g fill="#c7d2fe"><circle cx="120" cy="120" r="56"/></g>'
                    . '<text x="50%" y="80%" font-family="Arial, Helvetica, sans-serif" font-size="28" fill="#94a3b8" text-anchor="middle">No image available</text>'
                    . '</svg>';
                $placeholder_data = 'data:image/svg+xml;utf8,' . rawurlencode($svg);

                if (!empty($r['image'])) {
                    $img_url = base_url() . PUBLIC_DIR . '/' . ltrim(str_replace('\\','/',$r['image']), '/');
                    // Attempt to add a cache-busting timestamp when the file exists on disk
                    $fs_path = ROOT_DIR . ltrim(PUBLIC_DIR . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $r['image']), DIRECTORY_SEPARATOR);
                    // Normalize for Windows paths; try a simpler fallback if the exact path doesn't exist
                    if (! file_exists($fs_path)) {
                        $fs_path_alt = ROOT_DIR . PUBLIC_DIR . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $r['image']);
                        if (file_exists($fs_path_alt)) {
                            $fs_path = $fs_path_alt;
                        }
                    }
                    if (file_exists($fs_path)) {
                        $img_url .= (strpos($img_url, '?') === false ? '?' : '&') . 'v=' . filemtime($fs_path);
                    }
                } else {
                    $img_url = $placeholder_data;
                }
            ?>
            <div class="room-image">
                <img src="<?php echo htmlspecialchars($img_url, ENT_QUOTES); ?>" alt="room image" style="width:100%;height:180px;object-fit:cover;display:block" onerror="this.onerror=null;this.src='<?php echo $placeholder_data; ?>'" />
            </div>
            <?php if(isset($r['booking_state']) && strtolower($r['booking_state']) === 'pending'): ?>
                <div style="position:absolute;top:12px;left:12px;z-index:30">
                    <span style="display:inline-block;padding:6px 10px;background:#f59e0b;color:#fff;border-radius:6px;font-weight:700;box-shadow:0 4px 10px rgba(0,0,0,0.12);font-size:13px">Pending</span>
                </div>
            <?php endif; ?>
            <div class="room-body">
                <strong><?php echo htmlspecialchars($r['room_number']); ?></strong>
                <div style="color:#666"><?php echo htmlspecialchars($r['room_type']); ?></div>
                <div style="margin-top:8px">₱<?php echo number_format($r['price_per_night'],2); ?> · <?php echo intval($r['capacity']); ?> guests</div>
                <div style="margin-top:12px">
                <?php
                    // only consider a room reserved when it's currently occupied ('booked')
                    $isReserved = (isset($r['booking_state']) && $r['booking_state'] === 'booked');
                    // detect logged in user (views can access the controller instance)
                    $currentUser = function_exists('lava_instance') && isset(lava_instance()->session) ? lava_instance()->session->userdata('user') : null;
                ?>
                <?php if($isReserved): ?>
                        <span class="badge-reserved">Reserved</span>
                    <?php else: ?>
                            <?php if(empty($currentUser)): ?>
                                <a href="<?php echo site_url('auth/login') . '?redirect=' . urlencode('bookings/create/'.$r['room_id']); ?>" class="btn btn-book">Book</a>
                            <?php else: ?>
                                <a href="<?php echo site_url('bookings/create/'.$r['room_id']); ?>" class="btn btn-book">Book</a>
                            <?php endif; ?>
                    <?php endif; ?>
                    </div>
                </div>
        </div>
    <?php endforeach; ?>
    </div>
<?php else: ?>
    <p>No rooms found.</p>
<?php endif; ?>

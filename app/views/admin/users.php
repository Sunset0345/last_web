<?php defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed'); ?>
<div style="padding:12px">
    <h2 style="margin-top:0">Users Management</h2>

    <div style="margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <div style="display:flex;gap:8px;align-items:center">
            <form id="users-search" method="get" action="<?php echo site_url('admin/users'); ?>" style="display:flex;gap:8px;align-items:center">
                <input type="text" name="q" placeholder="Search name or email" value="<?php echo isset($q) ? htmlspecialchars($q) : ''; ?>" style="padding:8px;border-radius:6px;border:1px solid #ccc;background:rgba(255,255,255,0.03);color:#fff" />
                <button type="submit" class="btn small">Search</button>
                <button type="button" onclick="clearSearch()" class="btn small" style="background:#666;margin-left:6px">Clear</button>
            </form>
        </div>

        <div style="display:flex;gap:8px;align-items:center">
            <div>Showing <?php echo count($users); ?> of <?php echo intval(isset($total) ? $total : 0); ?> users</div>
            <button type="button" onclick="loadVerificationRequests()" class="btn small" style="background:#b65d00;color:#fff;padding:6px 8px;border-radius:6px;border:none">Verification requests (<?php echo intval($pending_verifications ?? 0); ?>)</button>
        </div>
    </div>

    <table style="width:100%;border-collapse:collapse;background:rgba(255,255,255,0.02)">
        <thead>
            <tr style="text-align:left;border-bottom:1px solid rgba(255,255,255,0.04)">
                <th style="padding:8px;width:64px">#</th>
                <th style="padding:8px">ID</th>
                <th style="padding:8px">Name</th>
                <th style="padding:8px">Email</th>
                <th style="padding:8px">Phone</th>
                <th style="padding:8px">Verified</th>
                <th style="padding:8px">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($users)): 
                $start_index = (isset($current_page) && isset($per_page)) ? (($current_page - 1) * $per_page) : 0;
                foreach($users as $k => $u): ?>
            <tr style="border-bottom:1px solid rgba(255,255,255,0.02)">
                <td style="padding:8px;vertical-align:top"><?php echo intval($start_index + $k + 1); ?></td>
                <td style="padding:8px;vertical-align:top"><?php echo intval($u['user_id']); ?></td>
                <td style="padding:8px;vertical-align:top"><?php echo htmlspecialchars($u['full_name']); ?></td>
                <td style="padding:8px;vertical-align:top"><?php echo htmlspecialchars($u['email']); ?></td>
                <td style="padding:8px;vertical-align:top"><?php echo htmlspecialchars(isset($u['phone']) ? $u['phone'] : ''); ?></td>
                <td style="padding:8px;vertical-align:top">
                    <?php if(!empty($u['is_verified'])): ?>
                        <span style="display:inline-block;background:#0b7a3a;color:#fff;padding:3px 7px;border-radius:6px;font-size:0.8rem">Verified</span>
                    <?php elseif(!empty($u['verification_requested'])): ?>
                        <span style="display:inline-block;background:#b65d00;color:#fff;padding:3px 7px;border-radius:6px;font-size:0.8rem">Pending</span>
                    <?php else: ?>
                        <span style="display:inline-block;background:#888;color:#fff;padding:3px 7px;border-radius:6px;font-size:0.8rem">No</span>
                    <?php endif; ?>
                </td>
                <td style="padding:8px;vertical-align:top">
                    <a href="<?php echo site_url('admin/users/edit/' . intval($u['user_id'])); ?>" class="btn small" data-ajax> Edit</a>
                    <?php if(!empty($u['verification_requested']) && empty($u['is_verified'])): ?>
                        <button type="button" onclick="openVerificationFor(<?php echo intval($u['user_id']); ?>)" class="btn small" style="background:#b65d00;color:#fff;margin-left:8px">Review</button>
                    <?php endif; ?>
                    <?php $blocked = isset($u['is_blocked']) && $u['is_blocked'] ? true : false; ?>
                    <a href="<?php echo site_url('admin/users/block/' . intval($u['user_id'])); ?>" class="btn small" data-ajax-block style="background:<?php echo $blocked ? '#2ecc71' : '#ff6b6b'; ?>;margin-left:8px"><?php echo $blocked ? 'Unblock' : 'Block'; ?></a>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="7" style="padding:12px">No users found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if(isset($last_page) && $last_page > 1): ?>
    <div style="margin-top:12px;display:flex;gap:6px;flex-wrap:wrap;align-items:center">
        <?php
            $cp = isset($current_page) ? intval($current_page) : 1;
            $lp = isset($last_page) ? intval($last_page) : 1;
            $qparam = isset($q) && $q !== '' ? '&q=' . urlencode($q) : '';
        ?>
        <?php if($cp > 1): ?>
            <a href="<?php echo site_url('admin/users') . '?page=' . ($cp - 1) . $qparam; ?>" class="btn small" data-ajax>Prev</a>
        <?php endif; ?>
        <?php for($p = 1; $p <= $lp; $p++): ?>
            <a href="<?php echo site_url('admin/users') . '?page=' . $p . $qparam; ?>" class="btn small" data-ajax style="<?php echo ($p == $cp) ? 'background:#2995ff;color:#fff' : ''; ?>"><?php echo $p; ?></a>
        <?php endfor; ?>
        <?php if($cp < $lp): ?>
            <a href="<?php echo site_url('admin/users') . '?page=' . ($cp + 1) . $qparam; ?>" class="btn small" data-ajax>Next</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <script>
    (function(){
        // Attach AJAX handlers for edit/delete links that have data-ajax attribute
        const main = document.getElementById('admin-main');
        if(!main) return;

        main.querySelectorAll('a[data-ajax]').forEach(a => a.addEventListener('click', function(e){
            e.preventDefault();
            fetch(this.href, { headers:{'X-Requested-With':'XMLHttpRequest'} }).then(r=>r.text()).then(html=>{ main.innerHTML = html; }).catch(err=>{ alert('Unable to load'); });
        }));

        main.querySelectorAll('a[data-ajax-block]').forEach(a => a.addEventListener('click', function(e){
            e.preventDefault();
            const confirmText = this.textContent.trim().toLowerCase().startsWith('un') ? 'Unblock this user?' : 'Block this user?';
            if(!confirm(confirmText)) return;
            fetch(this.href, { method:'GET', headers:{'X-Requested-With':'XMLHttpRequest'} }).then(r=>r.text()).then(txt=>{
                if(txt.trim() === 'OK'){
                    // reload the users list
                    // preserve current search and page
                    const form = document.getElementById('users-search');
                    let url = '<?php echo site_url('admin/users'); ?>';
                    if(form){ const params = new URLSearchParams(new FormData(form)); url += '?' + params.toString(); }
                    fetch(url, { headers:{'X-Requested-With':'XMLHttpRequest'} }).then(r=>r.text()).then(html=>{ main.innerHTML = html; });
                }else{
                    alert('Action failed: '+txt);
                }
            });
        }));
    })();
    </script>
    <script>
    // wire search form to AJAX load
    (function(){
        const form = document.getElementById('users-search');
        const main = document.getElementById('admin-main');
        if(!form || !main) return;
        form.addEventListener('submit', function(e){
            e.preventDefault();
            const params = new URLSearchParams(new FormData(form));
            const url = form.action + '?' + params.toString();
            fetch(url, { headers:{'X-Requested-With':'XMLHttpRequest'} }).then(r=>r.text()).then(html=>{ main.innerHTML = html; });
        });
    })();
    function clearSearch(){
        const form = document.getElementById('users-search'); if(!form) return;
        form.q.value = '';
        form.dispatchEvent(new Event('submit'));
    }
    </script>
    <script>
    function loadVerificationRequests(){
        const main = document.getElementById('admin-main');
        if(!main) return;
        fetch('<?php echo site_url('admin/verification_requests'); ?>', { headers:{'X-Requested-With':'XMLHttpRequest'} }).then(r=>r.text()).then(html=>{ main.innerHTML = html; }).catch(err=>{ alert('Unable to load verification requests'); });
    }
    function openVerificationFor(userId){
        const url = '<?php echo site_url('admin/verification_requests'); ?>' + '?user_id=' + encodeURIComponent(userId);
        const main = document.getElementById('admin-main'); if(!main) return;
        fetch(url, { headers:{'X-Requested-With':'XMLHttpRequest'} }).then(r=>r.text()).then(html=>{ main.innerHTML = html; }).catch(err=>{ alert('Unable to load verification request'); });
    }
    </script>
</div>
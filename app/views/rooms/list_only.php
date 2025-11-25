<?php defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Rooms — Hotel Booking System</title>
    <style>
        /* Reuse hero background from welcome page for consistent look */
        body{font-family:Segoe UI, Roboto, Helvetica, Arial, sans-serif;color:#fff;margin:0;padding:0;background:#081a2b}
        .hero { position: fixed; top:0; left:0; right:0; bottom:0; background-image: url('https://www.kayak.com.ph/rimg/himg/e1/5b/f8/expediav2-42996-f561b3-210999.jpg?width=2000&height=1200&crop=true'); background-size:cover; background-position:center; background-attachment: fixed; z-index:-1 }
        .hero-overlay { position:absolute; inset:0; background: linear-gradient(180deg, rgba(3,37,65,0.45), rgba(3,37,65,0.85)); }
        .wrap{max-width:1100px;margin:0 auto;padding:24px;padding-top:5rem;position:relative;z-index:2}
        h1{margin:0 0 18px;font-size:28px;color:#fff}

        /* Rooms grid styling */
        .rooms{
            display:flex;
            flex-wrap:wrap;
            gap:20px; /* larger gap for clearer separation */
            justify-content:center; /* center the cards */
            align-items:flex-start;
            margin-top:8px;
            padding:6px;
        }
        .room-card{
            width:300px;
            background:#fff;
            color:#0f172a;
            border:1px solid #e6e9ef;
            border-radius:8px;
            overflow:hidden;
            box-shadow: 0 8px 20px rgba(2,6,23,0.08);
            display:flex;
            flex-direction:column;
        }
        .room-image{height:180px;background-size:cover;background-position:center;background-repeat:no-repeat}
        .room-body{padding:12px;flex:1}
        .btn{display:inline-block;padding:8px 12px;background:#0b74de;color:#fff;border-radius:6px;text-decoration:none}
        .btn-book{padding:8px 12px;background:#0b74de;color:#fff;border-radius:6px;text-decoration:none;display:inline-block}
        .badge-reserved{display:inline-block;padding:8px 12px;background:#6b7280;color:#fff;border-radius:6px}

        .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px}
        .back{color:#fff;text-decoration:none;font-weight:600}
        .card-grid { display: grid; grid-template-columns: 1fr; gap: 16px; }
        @media(min-width:900px){ .card-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="hero" aria-hidden="true"><div class="hero-overlay"></div></div>
    <div class="wrap">
        <div class="topbar">
            <h1>Available Rooms</h1>
            <a class="back" href="<?php echo site_url(''); ?>">← Back to Home</a>
        </div>

        <div class="card-grid">
            <?php
            // include the existing partial that renders the list
            // the partial expects $rooms to be defined (Invoker already extracted it)
            require_once APP_DIR . 'views' . DIRECTORY_SEPARATOR . 'rooms' . DIRECTORY_SEPARATOR . 'index.php';
            ?>
        </div>
    </div>
</body>
</html>
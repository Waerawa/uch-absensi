<?php 
session_start();
// Proteksi: Hanya Owner
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'owner'){ header("location:login_staff.php"); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCH Live Monitor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* LIGHT MODE APPLE STYLE */
        body { background-color: #f2f2f7; font-family: -apple-system, BlinkMacSystemFont, sans-serif; color: #1d1d1f; overflow-x: hidden; padding: 20px; }
        
        /* Header */
        .tv-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding: 0 10px; }
        .tv-title { font-size: 28px; font-weight: 800; letter-spacing: -0.5px; }
        .tv-clock { font-size: 28px; font-weight: 300; color: #86868b; font-variant-numeric: tabular-nums; }

        /* Kartu Statistik */
        .stat-card { background: #fff; border-radius: 16px; padding: 15px 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: center; height: 100%; }
        .stat-label { font-size: 11px; font-weight: 600; color: #86868b; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-num { font-size: 28px; font-weight: 700; color: #1d1d1f; }
        
        /* Tabel Container */
        .panel-title { font-size: 14px; font-weight: 700; text-transform: uppercase; color: #86868b; margin-bottom: 15px; padding-left: 10px; }
        .card-table { background: #fff; border-radius: 18px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.04); min-height: 400px; }
        
        /* Tabelnya */
        .table-custom { width: 100%; border-collapse: collapse; }
        .table-custom th { text-align: left; padding: 15px 20px; font-size: 12px; font-weight: 600; color: #86868b; text-transform: uppercase; background: #f9f9f9; border-bottom: 1px solid #e5e5ea; }
        .table-custom td { padding: 15px 20px; border-bottom: 1px solid #f2f2f7; font-size: 15px; vertical-align: middle; }
        .table-custom tr:last-child td { border-bottom: none; }
        
        /* Badges */
        .badge-room { background: #eef7ff; color: #0071e3; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; }
        .text-visit { color: #34c759; font-weight: 600; }
        .text-present { color: #0071e3; font-weight: 600; }

        .animate-blink { animation: fadeIn 1s; }
        @keyframes fadeIn { from{opacity:0;} to{opacity:1;} }
    </style>
</head>
<body>

    <div class="tv-header">
        <div>
            <div class="tv-title">UCH Live Monitor</div>
            <div class="text-secondary small">Real-time Visitor Tracking</div>
        </div>
        <div class="tv-clock" id="clock">00:00</div>
    </div>

    <div id="realtime-content">
        <div class="text-center py-5 text-secondary">Sedang memuat data...</div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function updateClock() {
            const now = new Date();
            document.getElementById('clock').innerText = now.toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'});
        }
        setInterval(updateClock, 1000);

        function loadData() {
            // Panggil file get_data_owner.php
            $("#realtime-content").load("get_data_owner.php");
        }
        
        loadData(); 
        setInterval(loadData, 3000); // Refresh tiap 3 detik
    </script>
</body>
</html>
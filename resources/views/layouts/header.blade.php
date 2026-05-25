<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opportunity to Order Conversion Board</title>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .workflow-header {
            background-color: #0b2240;
            color: white;
            padding: 20px;
            border-radius: 4px;
        }
        .stage-box {
            padding: 15px;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
            background: #10315b;
            color: #a4cbd6;
            border: 1px solid #1c457d;
            font-size: 0.9rem;
        }
        .stage-active {
            background-color: #3b71ca !important;
            color: white !important;
        }
        .outcome-win {
            background-color: #386f14 !important;
            color: white !important;
        }
        main {
            flex: 1;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #07162c; border-bottom: 2px solid #10315b;">
        <div class="container">
            <a class="navbar-brand fw-bold text-info" href="{{ route('opportunities.index') }}">
                <span class="text-white">Layer 3 |</span> Pipeline Tracker
            </a>
        </div>
    </nav>

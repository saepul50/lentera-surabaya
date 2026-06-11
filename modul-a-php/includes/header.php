<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $pageTitle ?? 'Lentera Surabaya' ?> - Layanan Elektronik Terpadu Rakyat</title>
  
  <!-- Fonts & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- Bootstrap 5.3 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Custom Styles -->
  <style>
    :root {
      --primary: #1B4F72;
      --secondary: #2E86C1;
      --accent: #F39C12;
      --success: #27AE60;
      --danger: #E74C3C;
      --bg-light: #F4F6F9;
      --text-dark: #2C3E50;
      --white: #FFFFFF;
      --font-heading: 'Poppins', sans-serif;
      --font-body: 'Inter', sans-serif;
    }

    body {
      font-family: var(--font-body);
      background-color: var(--bg-light);
      color: var(--text-dark);
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    h1, h2, h3, h4, h5, h6, .navbar-brand {
      font-family: var(--font-heading);
      font-weight: 600;
    }

    /* Premium elements */
    .bg-gradient-primary {
      background: linear-gradient(135deg, #1B4F72 0%, #2E86C1 100%);
    }

    .btn-primary {
      background-color: var(--primary);
      border-color: var(--primary);
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-primary:hover, .btn-primary:focus {
      background-color: #153e5b;
      border-color: #153e5b;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(27, 79, 114, 0.2);
    }

    .btn-accent {
      background-color: var(--accent);
      color: var(--white);
      font-weight: 500;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-accent:hover {
      background-color: #d6820c;
      color: var(--white);
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(243, 156, 18, 0.2);
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card-hover:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .badge-menunggu { background-color: var(--accent); color: white; }
    .badge-diproses { background-color: var(--secondary); color: white; }
    .badge-selesai { background-color: var(--success); color: white; }
    .badge-ditolak { background-color: var(--danger); color: white; }
    
    footer {
      margin-top: auto;
      background-color: var(--primary);
      color: rgba(255, 255, 255, 0.8);
      font-size: 0.9rem;
    }
  </style>
  <?php
  // Inject base URL agar semua JS fetch() bisa menggunakan path yang benar
  $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
  $appRoot = '';
  if (preg_match('#^(.*?/modul-a-php)#', $scriptName, $m)) {
      $appRoot = $m[1];
  }
  ?>
  <script>
    window.APP_BASE = <?= json_encode($appRoot) ?>;
    window.apiUrl = function(path) {
      return window.APP_BASE + '/' + path.replace(/^\/+/, '');
    };
  </script>
</head>
<body>


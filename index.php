<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, follow">
  <title>Totally RAD Radio is Now Offline</title>
  <style>
    :root {
      --bg-color: #0f172a;
      --card-bg: #1e293b;
      --border-color: #334155;
      --text-main: #f8fafc;
      --text-muted: #94a3b8;
      --btn-primary: #2563eb;
      --btn-primary-hover: #1d4ed8;
      --btn-secondary: #334155;
      --btn-secondary-hover: #475569;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      background-color: var(--bg-color);
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
      line-height: 1.6;
    }

    .card {
      background-color: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 16px;
      padding: 2.5rem 2rem;
      max-width: 520px;
      width: 100%;
      text-align: center;
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.35), 0 8px 10px -6px rgba(0, 0, 0, 0.25);
    }

    .badge {
      display: inline-block;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #fca5a5;
      background-color: rgba(239, 68, 68, 0.15);
      border: 1px solid rgba(239, 68, 68, 0.3);
      padding: 0.3rem 0.75rem;
      border-radius: 999px;
      margin-bottom: 1.25rem;
    }

    h1 {
      font-size: 1.75rem;
      font-weight: 700;
      letter-spacing: -0.02em;
      margin-bottom: 0.75rem;
    }

    p {
      color: var(--text-muted);
      font-size: 1rem;
      margin-bottom: 2rem;
    }

    .buttons {
      display: flex;
      flex-direction: column;
      gap: 0.875rem;
    }

    .btn {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      color: #ffffff;
      padding: 1rem 1.25rem;
      border-radius: 10px;
      transition: background-color 0.2s ease, transform 0.15s ease;
    }

    .btn:active {
      transform: scale(0.98);
    }

    .btn-title {
      font-size: 1.05rem;
      font-weight: 600;
    }

    .btn-sub {
      font-size: 0.8rem;
      font-weight: 400;
      opacity: 0.85;
      margin-top: 0.15rem;
    }

    .btn-primary {
      background-color: var(--btn-primary);
    }

    .btn-primary:hover {
      background-color: var(--btn-primary-hover);
    }

    .btn-secondary {
      background-color: var(--btn-secondary);
      border: 1px solid #475569;
    }

    .btn-secondary:hover {
      background-color: var(--btn-secondary-hover);
    }

    @media (max-width: 480px) {
      .card {
        padding: 2rem 1.25rem;
      }

      h1 {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <main class="card">
    <div class="badge">Station Update</div>
    <h1>Totally RAD Radio is Now Offline</h1>
    <p>Thanks for listening! Our programming has moved. Please click either link below to keep tuning in:</p>

    <div class="buttons">
      <a href="https://americascountryclassics.com" class="btn btn-primary">
        <span class="btn-title">America's Country Classics</span>
        <span class="btn-sub">90s &amp; 2000s Country Favorites</span>
      </a>

      <a href="https://americascountry.us" class="btn btn-secondary">
        <span class="btn-title">America's Country</span>
        <span class="btn-sub">Today's Country &amp; Classics</span>
      </a>
    </div>
  </main>
</body>
</html>

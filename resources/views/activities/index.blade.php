<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskVibe - Dashboard</title>
    <script>
    (function () {
        const savedTheme = localStorage.getItem('taskvibe_theme') || 'dark';

        if (savedTheme === 'light') {
            document.documentElement.classList.add('light-mode');
        } else {
            document.documentElement.classList.remove('light-mode');
        }
    })();
</script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            background: #050a14;
        }

        /* ===== BACKGROUND MEWAH (foto yul.jpg) ===== */
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #f1f5f9;
            min-height: 100vh;
            background-color: #050a14;
            background-image:
                radial-gradient(900px 500px at 90% -10%, rgba(212, 175, 55, 0.18), transparent 60%),
                radial-gradient(1000px 600px at 5% 105%, rgba(20, 184, 166, 0.15), transparent 60%),
                radial-gradient(800px 500px at 50% 40%, rgba(14, 116, 144, 0.10), transparent 70%),
                linear-gradient(rgba(255, 255, 255, 0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.025) 1px, transparent 1px),
                linear-gradient(180deg, rgba(5, 10, 20, 0.70) 0%, rgba(5, 10, 20, 0.55) 50%, rgba(5, 10, 20, 0.80) 100%),
                url('{{ asset("images/yul.jpg") }}');
            background-size: auto, auto, auto, 48px 48px, 48px 48px, auto, cover;
            background-position: center;
            background-attachment: fixed;
        }

        /* Vignette */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background: radial-gradient(ellipse at center, transparent 70%, rgba(0, 0, 0, 0.4) 100%);
        }

        /* Orb cahaya bergerak */
        body::after {
            content: "";
            position: fixed;
            width: 640px;
            height: 640px;
            top: 10%;
            left: 55%;
            pointer-events: none;
            z-index: 0;
            background: radial-gradient(circle, rgba(34, 211, 238, 0.22), transparent 65%);
            filter: blur(60px);
            animation: floatOrb 18s ease-in-out infinite alternate;
        }

        @keyframes floatOrb {
            from { transform: translate(0, 0) scale(1); }
            to   { transform: translate(-180px, 120px) scale(1.25); }
        }

        button, input, textarea {
            font-family: inherit;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 245px;
            background: linear-gradient(180deg, rgba(10, 18, 36, 0.75) 0%, rgba(5, 10, 20, 0.85) 100%);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-right: 1px solid rgba(212, 175, 55, 0.18);
            box-shadow: 4px 0 40px rgba(0, 0, 0, 0.45),
                        inset -1px 0 0 rgba(34, 211, 238, 0.08);
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 55px;
            color: white;
            letter-spacing: 0.5px;
            text-shadow: 0 0 24px rgba(34, 211, 238, 0.35);
        }

        .logo span {
            background: linear-gradient(90deg, #f3d97a, #d4af37, #f3d97a);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 14px rgba(212, 175, 55, 0.6));
        }

        .menu-title {
            font-size: 11px;
            color: #b8a25a;
            margin-bottom: 15px;
            letter-spacing: 2px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #aab6c8;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 9px;
            border: 1px solid transparent;
            transition: all .25s ease;
        }

        .menu a:hover {
            background: rgba(34, 211, 238, 0.08);
            border-color: rgba(34, 211, 238, 0.25);
            color: #e6fbff;
            transform: translateX(4px);
        }

        .menu a.active {
            background: linear-gradient(90deg, #06b6d4, #25d4bd);
            color: #06121f;
            font-weight: 700;
            box-shadow: 0 6px 24px rgba(6, 182, 212, 0.35),
                        0 0 0 1px rgba(212, 175, 55, 0.25);
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout-button {
            width: 100%;
            padding: 13px;
            border: 1px solid rgba(212, 175, 55, 0.35);
            background: rgba(6, 182, 212, 0.05);
            color: #22d3ee;
            border-radius: 10px;
            cursor: pointer;
            transition: all .25s ease;
        }

        .logout-button:hover {
            background: linear-gradient(90deg, #06b6d4, #25d4bd);
            color: #06121f;
            border-color: transparent;
            box-shadow: 0 6px 24px rgba(6, 182, 212, 0.35);
        }

        /* ===== MAIN ===== */
        .main {
            flex: 1;
            padding: 35px 45px;
            min-width: 0;
            background: transparent;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 35px;
        }

        .topbar h1 {
            font-size: 27px;
            margin-bottom: 7px;
            background: linear-gradient(90deg, #ffffff 30%, #f3d97a 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .topbar p {
            color: #94a3b8;
            font-size: 14px;
        }

        .user-badge {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.15), rgba(15, 25, 45, 0.6));
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: #f3d97a;
            border: 1px solid rgba(212, 175, 55, 0.6);
            padding: 12px 18px;
            border-radius: 14px;
            font-weight: 600;
            box-shadow: 0 0 25px rgba(212, 175, 55, 0.2);
        }

        /* ===== GAMIFIKASI (level, streak, XP) ===== */
        .gamify {
            background: linear-gradient(135deg, rgba(13, 148, 136, 0.18), rgba(6, 182, 212, 0.14));
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.55);
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4),
                        0 0 35px rgba(212, 175, 55, 0.15);
        }

        .gamify-badges {
            display: flex;
            gap: 10px;
            margin-bottom: 8px;
        }

        .badge {
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: bold;
        }

        .badge-level {
            background: rgba(212, 175, 55, 0.15);
            color: #f3d97a;
            border: 1px solid rgba(212, 175, 55, 0.5);
        }

        .badge-streak {
            background: rgba(249, 115, 22, 0.2);
            color: #fb923c;
            border: 1px solid rgba(249, 115, 22, 0.4);
        }

        .gamify h3 {
            color: #ffffff;
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 4px 0;
        }

        .gamify p {
            color: #94a3b8;
            font-size: 13px;
            margin: 0;
        }

        .xp-box {
            background: rgba(5, 10, 20, 0.6);
            border: 1px solid rgba(6, 182, 212, 0.25);
            padding: 12px 16px;
            border-radius: 12px;
            min-width: 220px;
        }

        .xp-info {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-bottom: 6px;
            color: #cbd5e1;
            font-weight: 600;
        }

        .xp-info .xp-value {
            color: #22d3ee;
        }

        .xp-track {
            width: 100%;
            background: rgba(255, 255, 255, 0.08);
            height: 8px;
            border-radius: 9999px;
            overflow: hidden;
        }

        .xp-fill {
            background: linear-gradient(90deg, #d4af37, #22d3ee, #14b8a6);
            height: 100%;
            transition: width 0.5s ease;
        }

        /* ===== WELCOME ===== */
        .welcome-card {
            background: linear-gradient(120deg, #0e7490, #0891b2, #14b8a6);
            color: white;
            border: 1px solid rgba(243, 217, 122, 0.7);
            box-shadow: 0 15px 60px rgba(6, 182, 212, 0.35),
                        0 0 40px rgba(212, 175, 55, 0.25);
            border-radius: 22px;
            padding: 30px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        /* Kilau cahaya yang lewat sesekali */
        .welcome-card::after {
            content: "";
            position: absolute;
            top: 0;
            left: -60%;
            width: 40%;
            height: 100%;
            background: linear-gradient(100deg, transparent, rgba(255, 255, 255, 0.18), transparent);
            transform: skewX(-20deg);
            animation: shine 6s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes shine {
            0%, 55% { left: -60%; }
            100%    { left: 130%; }
        }

        .welcome-card h2 {
            font-size: 25px;
            margin-bottom: 10px;
        }

        .welcome-card p {
            color: #d9faff;
            line-height: 1.7;
            font-size: 14px;
        }

        .welcome-decoration {
            position: absolute;
            right: 35px;
            top: 15px;
            font-size: 85px;
            opacity: .2;
        }

        /* ===== STATISTIK & KARTU ===== */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card,
        .card {
            background: linear-gradient(145deg, rgba(25, 40, 70, 0.55), rgba(8, 14, 28, 0.5));
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(212, 175, 55, 0.22);
            border-top: 2px solid rgba(212, 175, 55, 0.7);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4),
                        inset 0 1px 0 rgba(255, 255, 255, 0.06);
            transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
        }

        .stat-card:hover,
        .card:hover {
            transform: translateY(-3px);
            border-color: rgba(243, 217, 122, 0.6);
            box-shadow: 0 14px 50px rgba(0, 0, 0, 0.45),
                        0 0 30px rgba(212, 175, 55, 0.15);
        }

        .stat-card {
            border-radius: 18px;
            padding: 23px;
        }

        .stat-card small {
            color: #94a3b8;
            font-size: 13px;
        }

        .stat-card h2 {
            color: #f8fafc;
            font-size: 30px;
            margin: 12px 0 5px;
        }

        .stat-card .icon {
            font-size: 25px;
        }

        .purple { color: #22d3ee; }
        .green  { color: #2dd4bf; }
        .orange { color: #fbbf24; }

        /* ===== CONTENT ===== */
        .content-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 22px;
            align-items: start;
        }

        .card {
            padding: 25px;
            border-radius: 18px;
            margin-bottom: 22px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
        }

        .card-header h3 {
            font-size: 17px;
            color: #f6e3a1;
        }

        .card-header span {
            color: #94a3b8;
            font-size: 12px;
        }

        /* ===== PROGRESS ===== */
        .progress-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 13px;
            gap: 10px;
        }

        .progress-track {
            width: 100%;
            height: 11px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #d4af37, #22d3ee);
            box-shadow: 0 0 14px rgba(212, 175, 55, 0.6);
            border-radius: 20px;
            transition: width .3s;
        }

        .activity-chart {
            display: block;
            width: 100%;
            height: auto;
            overflow: visible;
        }

        .activity-chart-grid {
            stroke: rgba(148, 163, 184, 0.2);
            stroke-dasharray: 4 6;
            stroke-width: 1;
        }

        .activity-chart-line {
            fill: none;
            stroke: #22d3ee;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 4;
            filter: drop-shadow(0 0 6px rgba(34, 211, 238, 0.45));
        }

        .activity-chart-dot {
            fill: #0b1728;
            stroke: #67e8f9;
            stroke-width: 3;
        }

        .activity-chart-label {
            fill: #94a3b8;
            font-family: inherit;
            font-size: 11px;
            text-anchor: middle;
        }

        /* ===== FORM ===== */
        .add-form {
            display: grid;
            gap: 13px;
        }

        .add-form input,
        .add-form textarea,
        .add-form select,
        .filter-form input,
        .filter-form select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 11px;
            outline: none;
            font-size: 14px;
            background: rgba(5, 10, 20, 0.6);
            color: #f1f5f9;
        }

        .add-form select,
        .filter-form select {
            color-scheme: dark;
        }

        .add-form input[type="time"],
        .add-form input[type="datetime-local"] {
            color-scheme: dark;
        }

        .add-form input::placeholder,
        .add-form textarea::placeholder {
            color: #64748b;
        }

        .add-form input:focus,
        .add-form textarea:focus,
        .add-form select:focus,
        .filter-form input:focus,
        .filter-form select:focus {
            border-color: #06b6d4;
            box-shadow: 0 0 0 2px #06b6d420;
        }

        .add-form textarea {
            resize: vertical;
            min-height: 75px;
        }

        .add-form label {
            color: #cbd5e1;
        }

        .primary-button {
            background: linear-gradient(90deg, #d4af37, #22d3b9);
            color: #06121f;
            border: none;
            padding: 14px;
            border-radius: 11px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 6px 25px rgba(212, 175, 55, 0.35);
            transition: .2s;
        }

        .primary-button:hover {
            background: linear-gradient(90deg, #f3d97a, #2dd4bf);
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 20px;
        }

        .filter-field label {
            display: block;
            color: #94a3b8;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .filter-actions {
            display: flex;
            align-items: end;
            gap: 8px;
        }

        .secondary-button {
            display: inline-block;
            text-align: center;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.15);
            background: rgba(15, 23, 42, 0.8);
            color: #cbd5e1;
            padding: 12px 14px;
            border-radius: 11px;
            cursor: pointer;
            font-size: 12px;
        }

        .filter-actions .primary-button {
            flex: 1;
            padding: 12px 14px;
        }

        /* ===== DAFTAR AKTIVITAS ===== */
        .activity-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 17px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-info {
            min-width: 0;
        }

        .activity-info strong {
            display: block;
            color: #f1f5f9;
            font-size: 14px;
            margin-bottom: 6px;
            overflow-wrap: anywhere;
        }

        .activity-info small {
            color: #94a3b8;
            font-size: 12px;
        }

        .activity-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 8px;
        }

        .activity-tag {
            border: 1px solid rgba(34, 211, 238, 0.25);
            background: rgba(34, 211, 238, 0.08);
            color: #a5f3fc;
            border-radius: 999px;
            padding: 3px 8px;
            font-size: 10px;
        }

        .priority-high {
            color: #fda4af;
            border-color: rgba(251, 113, 133, 0.35);
            background: rgba(251, 113, 133, 0.1);
        }

        .priority-low {
            color: #cbd5e1;
            border-color: rgba(148, 163, 184, 0.25);
            background: rgba(148, 163, 184, 0.08);
        }

        .done {
            text-decoration: line-through;
            color: #64748b !important;
        }

        .activity-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 6px;
        }

        .action-button {
            border: none;
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 11px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .edit-button {
            background: #123047;
            color: #38bdf8;
        }

        .done-button {
            background: #103b3b;
            color: #2dd4bf;
        }

        .delete-button {
            background: #451e2a;
            color: #fb7185;
        }

        .action-button:hover {
            filter: brightness(1.2);
        }

        .activity-actions form {
            display: inline;
        }

        .empty-state {
            text-align: center;
            padding: 30px 10px;
            color: #94a3b8;
            font-size: 14px;
        }

        .empty-state div {
            font-size: 35px;
            margin-bottom: 10px;
        }

        /* ===== DEADLINE / HITUNG MUNDUR ===== */
        .deadline {
            display: inline-block;
            margin-top: 6px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px !important;
            font-weight: 700;
            background: rgba(34, 211, 238, 0.12);
            color: #22d3ee !important;
            border: 1px solid rgba(34, 211, 238, 0.35);
        }

        .deadline-urgent {
            background: rgba(251, 191, 36, 0.12);
            color: #fbbf24 !important;
            border-color: rgba(251, 191, 36, 0.45);
        }

        .deadline-late {
            background: rgba(251, 113, 133, 0.12);
            color: #fb7185 !important;
            border-color: rgba(251, 113, 133, 0.45);
        }

        .deadline-done {
            background: rgba(45, 212, 191, 0.12);
            color: #2dd4bf !important;
            border-color: rgba(45, 212, 191, 0.4);
        }

        /* ===== NOTIFIKASI ===== */
        .success {
            background: #103b36;
            color: #5eead4;
            border: 1px solid #0f766e;
            padding: 13px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .error {
            color: #fda4af;
            font-size: 12px;
        }

        /* ===== MOTIVASI ===== */
        .card p {
            color: #94a3b8;
        }

        /* ===== ANIMASI: hormati pengaturan "kurangi gerakan" ===== */
        @media (prefers-reduced-motion: reduce) {
            body::after,
            .welcome-card::after {
                animation: none;
            }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 900px) {
            .main {
                padding: 25px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .dashboard {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .logo {
                margin-bottom: 20px;
            }

            .menu-title,
            .sidebar-bottom {
                display: none;
            }

            .menu {
                display: flex;
                gap: 7px;
                overflow-x: auto;
            }

            .menu a {
                white-space: nowrap;
                margin: 0;
                padding: 10px;
                font-size: 13px;
            }

            .main {
                padding: 20px 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome-decoration {
                right: 15px;
                font-size: 60px;
            }

            .activity-item {
                align-items: flex-start;
                flex-direction: column;
            }

            .activity-actions {
                justify-content: flex-start;
            }

            .filter-form {
                grid-template-columns: 1fr 1fr;
            }
        }


/* =========================================
   TASKVIBE - LIGHT MODE
   Futuristic Blue Glass Theme
========================================= */

/* LIGHT MODE BACKGROUND */
html.light-mode {
    background-color: #dceaf5 !important;
    color: #172b43 !important;
}

html.light-mode body {
    background-color: #dceaf5 !important;
    color: #172b43 !important;

    /* Pertahankan gambar background asli Dashboard */
    background-blend-mode: screen;
    background-attachment: fixed;
}

/* Background decoration */
html.light-mode body::before,
html.light-mode body::after {
    opacity: 0.15;
}

/* SIDEBAR */
html.light-mode .sidebar {
    background: linear-gradient(
        180deg,
        rgba(232, 242, 250, 0.97),
        rgba(211, 226, 240, 0.97)
    ) !important;
    color: #172b43 !important;
    border-right: 1px solid rgba(148, 163, 184, 0.45) !important;
    box-shadow: 5px 0 25px rgba(15, 35, 60, 0.06);
}

html.light-mode .logo {
    color: #10243b !important;
    text-shadow: 0 0 15px rgba(20, 184, 166, 0.12);
}

/* SIDEBAR MENU */
html.light-mode .menu a {
    color: #52677e !important;
    transition: all 0.25s ease;
}

html.light-mode .menu a:hover {
    color: #087f91 !important;
    background: rgba(20, 184, 166, 0.12) !important;
}

html.light-mode .menu a.active {
    color: #082638 !important;
    box-shadow: 0 5px 18px rgba(20, 184, 166, 0.20);
}

/* MAIN CONTENT */
html.light-mode .main {
    background: transparent !important;
}

/* HEADER */
html.light-mode .topbar h1 {
    background: none !important;
    -webkit-text-fill-color: #10243b !important;
    color: #10243b !important;
}

html.light-mode .topbar p {
    color: #63788e !important;
}

html.light-mode .user-badge {
    background: rgba(255, 255, 255, 0.55) !important;
    color: #946b12 !important;
    border-color: rgba(212, 175, 55, 0.75) !important;
    box-shadow: 0 4px 15px rgba(15, 35, 60, 0.06);
}

/* GAMIFICATION CARD */
html.light-mode .gamify {
    background: linear-gradient(
        120deg,
        rgba(220, 237, 247, 0.96),
        rgba(209, 233, 237, 0.94)
    ) !important;
    color: #172b43 !important;
    border-color: rgba(212, 175, 55, 0.75) !important;
    box-shadow: 0 8px 28px rgba(15, 35, 60, 0.09);
}

html.light-mode .gamify h3 {
    color: #10243b !important;
}

html.light-mode .gamify p,
html.light-mode .xp-info {
    color: #526b80 !important;
}

html.light-mode .xp-box {
    background: rgba(255, 255, 255, 0.55) !important;
    color: #172b43 !important;
    border-color: rgba(148, 163, 184, 0.4) !important;
}

/* STATISTICS & CONTENT CARDS */
html.light-mode .stat-card,
html.light-mode .card {
    background: linear-gradient(
        145deg,
        rgba(241, 248, 253, 0.94),
        rgba(224, 237, 247, 0.92)
    ) !important;
    color: #172b43 !important;
    border-color: rgba(148, 163, 184, 0.45) !important;
    box-shadow:
        0 8px 25px rgba(15, 35, 60, 0.07),
        inset 0 1px 0 rgba(255, 255, 255, 0.8) !important;
}

html.light-mode .stat-card h2,
html.light-mode .card-header h3 {
    color: #10243b !important;
}

html.light-mode .stat-card small,
html.light-mode .card p,
html.light-mode .card-header span {
    color: #63788e !important;
}

/* ACTIVITY */
html.light-mode .activity-info strong {
    color: #172b43 !important;
}

html.light-mode .activity-info small {
    color: #63788e !important;
}

html.light-mode .activity-item {
    border-bottom-color: rgba(148, 163, 184, 0.35) !important;
}

html.light-mode .activity-chart-label {
    fill: #63788e !important;
}

html.light-mode .activity-chart-dot {
    fill: #f8fcff !important;
}

/* FORM */
html.light-mode .filter-field label,
html.light-mode .add-form label {
    color: #52677e !important;
}

html.light-mode .add-form input,
html.light-mode .add-form textarea,
html.light-mode .add-form select,
html.light-mode .filter-form input,
html.light-mode .filter-form select {
    background: rgba(248, 252, 255, 0.88) !important;
    color: #172b43 !important;
    border-color: rgba(148, 163, 184, 0.55) !important;
}

html.light-mode .add-form input:focus,
html.light-mode .add-form textarea:focus,
html.light-mode .add-form select:focus,
html.light-mode .filter-form input:focus,
html.light-mode .filter-form select:focus {
    border-color: #14b8a6 !important;
    box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.12) !important;
    outline: none;
}

html.light-mode .add-form select,
html.light-mode .filter-form select,
html.light-mode .add-form input[type="time"],
html.light-mode .add-form input[type="datetime-local"] {
    color-scheme: light;
}

/* BUTTON */
html.light-mode .secondary-button {
    background: linear-gradient(135deg, #dce8f2, #cbdce9) !important;
    color: #29445d !important;
    border-color: rgba(148, 163, 184, 0.5) !important;
}

html.light-mode .secondary-button:hover {
    background: #c8dce9 !important;
}

/* PROGRESS */
html.light-mode .progress-track,
html.light-mode .xp-track {
    background: rgba(148, 163, 184, 0.25) !important;
}

/* EMPTY STATE */
html.light-mode .empty-state {
    color: #63788e !important;
}


/* =========================================
   LIGHT MODE - TEXT READABILITY
========================================= */

/* Judul dan teks utama */
html.light-mode .main,
html.light-mode .main h1,
html.light-mode .main h2,
html.light-mode .main h3,
html.light-mode .main h4 {
    color: #10243b !important;
}

/* Deskripsi dan teks pendukung */
html.light-mode .main p,
html.light-mode .main small,
html.light-mode .main label,
html.light-mode .main span {
    color: #40566d;
}

/* Judul kartu */
html.light-mode .card-header h3,
html.light-mode .stat-card h2,
html.light-mode .gamify h3 {
    color: #10243b !important;
    font-weight: 700;
}

/* Informasi aktivitas */
html.light-mode .activity-info strong {
    color: #10243b !important;
    font-weight: 700;
}

html.light-mode .activity-info small {
    color: #52677e !important;
}

/* Form dan placeholder */
html.light-mode input,
html.light-mode textarea,
html.light-mode select {
    color: #172b43 !important;
}

html.light-mode input::placeholder,
html.light-mode textarea::placeholder {
    color: #71849a !important;
    opacity: 1;
}

/* Teks status */
html.light-mode .empty-state {
    color: #52677e !important;
}


    </style>
</head>

<body>

@php
    $pending = $total - $done;
    $percentage = $total > 0 ? round(($done / $total) * 100) : 0;
@endphp

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            TASK<span>VIBE.</span>
        </div>

        <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">
    <a href="#dashboard" class="active">⌂ Dashboard</a>
    <a href="#aktivitas">▣ Aktivitas</a>
    <a href="{{ route('activities.calendar') }}">▦ Kalender</a>
    <a href="#tambah">＋ Tambah Pengingat</a>
    <a href="{{ route('settings') }}"
       class="{{ request()->routeIs('settings') ? 'active' : '' }}">
        ⚙ Pengaturan
    </a>
    </nav>

        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">
                    ↪ Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main" id="dashboard">

        <!-- HEADER -->
        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Kelola aktivitas dan produktivitas harianmu.</p>
            </div>

            <div class="user-badge">
                👋 Halo, {{ auth()->user()->name }}
            </div>
        </header>

        <!-- GAMIFIKASI -->
        @php
            $currentExp = auth()->user()->exp ?? 0;
            $expInCurrentLevel = $currentExp % 100;
        @endphp

        <div class="gamify">
            <div>
                <div class="gamify-badges">
                    <span class="badge badge-level">
                        ⭐ Level {{ auth()->user()->level ?? 1 }}
                    </span>
                    <span class="badge badge-streak">
                        🔥 Streak: {{ auth()->user()->streak_count ?? 0 }} Hari
                    </span>
                </div>
                <h3>Misi Operator: {{ auth()->user()->name }}</h3>
                <p>Selesaikan tugas di bawah untuk menambah XP dan menaikkan level!</p>
            </div>

            <div class="xp-box">
                <div class="xp-info">
                    <span>XP Progress</span>
                    <span class="xp-value">{{ $expInCurrentLevel }} / 100 XP</span>
                </div>
                <div class="xp-track">
                    <div class="xp-fill" style="width: {{ $expInCurrentLevel }}%;"></div>
                </div>
            </div>
        </div>

        <!-- WELCOME -->
        <section class="welcome-card">
            <div class="welcome-decoration">🏆</div>

            <h2>Welcome To Our Project</h2>

            <p>
                Setiap langkah kecil membawa kamu lebih dekat
                dengan tujuanmu. Yuk, selesaikan aktivitas hari ini!
            </p>
        </section>

        <!-- SUCCESS MESSAGE -->
        @if (session('success'))
            <div class="success">
                ✓ {{ session('success') }}
            </div>
        @endif

        <!-- VALIDATION ERROR -->
        @if ($errors->any())
            <div class="success" style="background:#451e2a;color:#fda4af;">
                <strong>Periksa kembali data yang dimasukkan:</strong>

                @foreach ($errors->all() as $error)
                    <div class="error">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- STATISTICS -->
        <section class="stats">

            <div class="stat-card">
                <div class="icon purple">▣</div>
                <small>Total Aktivitas</small>
                <h2>{{ $total }}</h2>
                <small>Semua pengingat</small>
            </div>

            <div class="stat-card">
                <div class="icon green">✓</div>
                <small>Sudah Selesai</small>
                <h2>{{ $done }}</h2>
                <small>Aktivitas terselesaikan</small>
            </div>

            <div class="stat-card">
                <div class="icon orange">◷</div>
                <small>Belum Selesai</small>
                <h2>{{ $pending }}</h2>
                <small>Aktivitas tersisa</small>
            </div>

        </section>

        <!-- CONTENT GRID -->
        <section class="content-grid">

            <div>

                <!-- ACTIVITY CHART -->
                <div class="card">
                    <div class="card-header">
                        <h3>Aktivitas Selesai - 7 Hari Terakhir</h3>
                        <span>Per hari</span>
                    </div>

                    <svg class="activity-chart"
                         viewBox="0 0 700 210"
                         role="img"
                         aria-labelledby="activity-chart-title activity-chart-description">
                        <title id="activity-chart-title">Aktivitas selesai selama tujuh hari terakhir</title>
                        <desc id="activity-chart-description">Grafik garis jumlah aktivitas selesai per hari.</desc>

                        @foreach ([28, 65, 102, 139] as $gridLineY)
                            <line class="activity-chart-grid"
                                  x1="30"
                                  y1="{{ $gridLineY }}"
                                  x2="670"
                                  y2="{{ $gridLineY }}" />
                        @endforeach

                        <polyline class="activity-chart-line" points="{{ $activityChartLine }}" />

                        @foreach ($activityChartPoints as $point)
                            <g aria-label="{{ $point['label'] }}: {{ $point['count'] }} aktivitas selesai">
                                <circle class="activity-chart-dot"
                                        cx="{{ $point['x'] }}"
                                        cy="{{ $point['y'] }}"
                                        r="5">
                                    <title>{{ $point['label'] }}: {{ $point['count'] }} aktivitas selesai</title>
                                </circle>
                                <text class="activity-chart-label" x="{{ $point['x'] }}" y="{{ $point['countY'] }}">{{ $point['count'] }}</text>
                                <text class="activity-chart-label" x="{{ $point['x'] }}" y="170">{{ $point['weekday'] }}</text>
                                <text class="activity-chart-label" x="{{ $point['x'] }}" y="190">{{ $point['date'] }}</text>
                            </g>
                        @endforeach
                    </svg>
                </div>

                <!-- PROGRESS -->
                <div class="card">

                    <div class="card-header">
                        <h3>Progress Aktivitas</h3>
                        <span>{{ $percentage }}%</span>
                    </div>

                    <div class="progress-info">
                        <span>{{ $done }} dari {{ $total }} aktivitas selesai</span>
                        <strong>{{ $percentage }}%</strong>
                    </div>

                    <div class="progress-track">
                        <div class="progress-fill"
                             style="width: {{ $percentage }}%;">
                        </div>
                    </div>

                </div>

                <!-- ACTIVITY LIST -->
                <div class="card" id="aktivitas">

                    <div class="card-header">
                        <h3>Daftar Aktivitas</h3>
                        <span>{{ $activities->count() }} ditampilkan / {{ $total }} total</span>
                    </div>

                    <form class="filter-form" method="GET" action="{{ route('activities.index') }}">
                        <div class="filter-field">
                            <label for="filter-q">Cari aktivitas</label>
                            <input id="filter-q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama atau deskripsi">
                        </div>
                        <div class="filter-field">
                            <label for="filter-status">Status</label>
                            <select id="filter-status" name="status">
                                <option value="">Semua status</option>
                                <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Belum selesai</option>
                                <option value="done" @selected(($filters['status'] ?? '') === 'done')>Selesai</option>
                            </select>
                        </div>
                        <div class="filter-field">
                            <label for="filter-category">Kategori</label>
                            <select id="filter-category" name="category">
                                <option value="">Semua kategori</option>
                                @foreach (\App\Models\Activity::CATEGORIES as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['category'] ?? '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter-field">
                            <label for="filter-priority">Prioritas</label>
                            <select id="filter-priority" name="priority">
                                <option value="">Semua prioritas</option>
                                @foreach (\App\Models\Activity::PRIORITIES as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['priority'] ?? '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter-actions">
                            <button type="submit" class="primary-button">Filter</button>
                            <a class="secondary-button" href="{{ route('activities.index') }}">Reset</a>
                        </div>
                    </form>

                    @forelse ($activities as $activity)

                        <div class="activity-item">

                            <div class="activity-info">

                                <strong class="{{ $activity->is_done ? 'done' : '' }}">
                                    {{ $activity->name }}
                                </strong>

                                <div class="activity-badges">
                                    <span class="activity-tag">
                                        {{ \App\Models\Activity::CATEGORIES[$activity->category] ?? ucfirst($activity->category) }}
                                    </span>
                                    <span class="activity-tag {{ $activity->priority === 'tinggi' ? 'priority-high' : ($activity->priority === 'rendah' ? 'priority-low' : '') }}">
                                        Prioritas {{ \App\Models\Activity::PRIORITIES[$activity->priority] ?? ucfirst($activity->priority) }}
                                    </span>
                                </div>

                                <small>
                                    ◷ Pukul {{ substr($activity->remind_at, 0, 5) }}
                                </small>

                                @if ($activity->deadline_at)
                                    <br>
                                    <small class="deadline"
                                           data-deadline="{{ $activity->deadline_at->toIso8601String() }}"
                                           data-done="{{ $activity->is_done ? '1' : '0' }}">
                                    </small>
                                @endif

                                @if ($activity->description)
                                    <br>
                                    <small>{{ $activity->description }}</small>
                                @endif

                            </div>

                            <div class="activity-actions">

                                <a href="{{ route('activities.edit', $activity) }}"
                                   class="action-button edit-button">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('activities.toggle', $activity) }}">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="action-button done-button">
                                        {{ $activity->is_done ? 'Batal' : 'Selesai' }}
                                    </button>
                                </form>

                                <form method="POST"
                                      action="{{ route('activities.destroy', $activity) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus aktivitas ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="action-button delete-button">
                                        Hapus
                                    </button>
                                </form>

                            </div>

                        </div>

                    @empty

                        <div class="empty-state">
                            <div>📝</div>
                            <strong>{{ count(array_filter($filters)) ? 'Aktivitas tidak ditemukan' : 'Belum Ada Aktivitas' }}</strong>
                            <p>{{ count(array_filter($filters)) ? 'Coba ubah atau reset filter pencarian.' : 'Tambahkan pengingat pertamamu sekarang!' }}</p>
                        </div>

                    @endforelse

                </div>

            </div>

            <!-- ADD ACTIVITY -->
            <div>

                <div class="card" id="tambah">

                    <div class="card-header">
                        <h3>Tambah Pengingat</h3>
                        <span>＋ Baru</span>
                    </div>

                    <form class="add-form"
                          method="POST"
                          action="{{ route('activities.store') }}">

                        @csrf

                        <label>
                            <small>Nama Aktivitas</small>
                        </label>

                        <input
                            type="text"
                            name="name"
                            placeholder="Contoh: Belajar Laravel"
                            value="{{ old('name') }}"
                            required
                        >

                        <label>
                            <small>Deskripsi</small>
                        </label>

                        <textarea
                            name="description"
                            placeholder="Tambahkan deskripsi (opsional)"
                        >{{ old('description') }}</textarea>

                        <label>
                            <small>Kategori</small>
                        </label>

                        <select name="category" required>
                            @foreach (\App\Models\Activity::CATEGORIES as $value => $label)
                                <option value="{{ $value }}" @selected(old('category', 'lainnya') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>

                        <label>
                            <small>Prioritas</small>
                        </label>

                        <select name="priority" required>
                            @foreach (\App\Models\Activity::PRIORITIES as $value => $label)
                                <option value="{{ $value }}" @selected(old('priority', 'sedang') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>

                        <label>
                            <small>Waktu Pengingat</small>
                        </label>

                        <input
                            type="time"
                            name="remind_at"
                            value="{{ old('remind_at') }}"
                            required
                        >

                        <label>
        <small>🔔 Nada Dering</small>
    </label>

    <div style="display:flex; gap:10px;">
    <select id="ringtone" name="ringtone">
        <option value="default">Default</option>
        <option value="bell">Bell</option>
        <option value="digital">Digital</option>
        <option value="gentle">Gentle</option>
        <option value="none">Tanpa Suara</option>
    </select>

    <button type="button"
        onclick="previewRingtone()"
        class="secondary-button">
        ▶ Preview
    </button>
    </div>

                        <label>
                            <small>Batas Waktu Selesai (opsional)</small>
                        </label>

                        <input
                            type="datetime-local"
                            name="deadline_at"
                            value="{{ old('deadline_at') }}"
                        >

                        <button type="submit" class="primary-button">
                            + Tambah Pengingat
                        </button>

                    </form>

                </div>

                <!-- MOTIVATION -->
                <div class="card">

                    <div class="card-header">
                        <h3>Daily Reminder ✨</h3>
                    </div>

                    <p style="font-size:14px;line-height:1.8;">
                        "Produktivitas bukan tentang melakukan semuanya
                        sekaligus, tetapi tentang menyelesaikan satu hal
                        dengan baik."
                    </p>

                    <br>

                    <strong class="purple">Keep Going!</strong>

                </div>

                <div class="card">
                    <div class="card-header">
                        <h3>Notifikasi Browser</h3>
                    </div>
                    <p id="notification-status" aria-live="polite" style="font-size:13px;line-height:1.7;">
                        Aktifkan notifikasi untuk mendapatkan pengingat saat dashboard ini terbuka.
                    </p>
                    <button id="enable-notifications" type="button" class="primary-button" style="width:100%;margin-top:14px;">
                        Aktifkan Notifikasi
                    </button>
                </div>

            </div>

        </section>

    </main>

</div>

<script>
   async function previewRingtone() {
    const ringtone = document.getElementById('ringtone').value;

    if (ringtone === 'none') {
        alert('Nada dering dinonaktifkan.');
        return;
    }

    try {
        const AudioContext = window.AudioContext || window.webkitAudioContext;
        const audioContext = new AudioContext();

        await audioContext.resume();

        const frequencies = {
            default: 600,
            bell: 1000,
            digital: 1300,
            gentle: 400
        };

        const oscillator = audioContext.createOscillator();
        const gain = audioContext.createGain();

        oscillator.type = 'sine';
        oscillator.frequency.value = frequencies[ringtone] || 600;

        oscillator.connect(gain);
        gain.connect(audioContext.destination);

        gain.gain.setValueAtTime(0.5, audioContext.currentTime);
        gain.gain.setValueAtTime(0.5, audioContext.currentTime + 0.5);
        gain.gain.exponentialRampToValueAtTime(
            0.001,
            audioContext.currentTime + 1
        );

        oscillator.start();
        oscillator.stop(audioContext.currentTime + 1);

        setTimeout(() => audioContext.close(), 1500);

    } catch (error) {
        alert('Gagal memutar suara: ' + error.message);
        console.error(error);
    }
}
    function pad(n) {
        return String(n).padStart(2, '0');
    }

    function updateTimers() {
        document.querySelectorAll('.deadline').forEach(function (el) {
            if (el.dataset.done === '1') {
                el.textContent = '✓ Tugas selesai';
                el.className = 'deadline deadline-done';
                return;
            }

            var diff = new Date(el.dataset.deadline) - new Date();

            if (diff <= 0) {
                el.textContent = '⚠ Terlambat';
                el.className = 'deadline deadline-late';
                return;
            }

            var days  = Math.floor(diff / 86400000);
            var hours = Math.floor((diff % 86400000) / 3600000);
            var mins  = Math.floor((diff % 3600000) / 60000);
            var secs  = Math.floor((diff % 60000) / 1000);

            var text = (days > 0 ? days + ' hari ' : '') +
                       pad(hours) + ':' + pad(mins) + ':' + pad(secs);

            el.textContent = '⏳ ' + text;
            el.className = diff < 3600000 ? 'deadline deadline-urgent' : 'deadline';
        });
    }

    updateTimers();
    setInterval(updateTimers, 1000);

    const reminders = @json($reminders);
    const notificationButton = document.getElementById('enable-notifications');
    const notificationStatus = document.getElementById('notification-status');

    function updateNotificationControls() {
        if (!window.isSecureContext) {
            notificationStatus.textContent = 'Notifikasi browser memerlukan HTTPS atau localhost.';
            notificationButton.hidden = true;
            return;
        }

        if (!('Notification' in window)) {
            notificationStatus.textContent = 'Browser ini tidak mendukung notifikasi.';
            notificationButton.hidden = true;
            return;
        }

        if (Notification.permission === 'granted') {
            notificationStatus.textContent = 'Notifikasi aktif selama dashboard terbuka.';
            notificationButton.hidden = true;
        } else if (Notification.permission === 'denied') {
            notificationStatus.textContent = 'Izin notifikasi diblokir. Ubah izin TaskVibe dari pengaturan situs di browser.';
            notificationButton.disabled = true;
        }
    }

    function checkReminders() {
        if (!('Notification' in window) || Notification.permission !== 'granted') {
            return;
        }

        const now = new Date();
        const today = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
        const currentTime = `${pad(now.getHours())}:${pad(now.getMinutes())}`;

        reminders.forEach(function (reminder) {
            if (reminder.remindAt !== currentTime) {
                return;
            }

            const storageKey = `taskvibe-reminder-${today}-${reminder.id}`;
            if (localStorage.getItem(storageKey)) {
                return;
            }

            localStorage.setItem(storageKey, 'sent');
            new Notification(`Pengingat: ${reminder.name}`, {
                body: 'Waktunya mengerjakan aktivitasmu.',
                tag: storageKey
            });
        });
    }

    notificationButton.addEventListener('click', function () {
        if (!window.isSecureContext || !('Notification' in window)) {
            updateNotificationControls();
            return;
        }

        Notification.requestPermission().then(function () {
            updateNotificationControls();
            checkReminders();
        }).catch(function () {
            notificationStatus.textContent = 'Izin notifikasi gagal diminta. Coba ubah izin dari pengaturan browser.';
        });
    });

    updateNotificationControls();
    checkReminders();
    setInterval(checkReminders, 30000);
</script>

</body>
</html>
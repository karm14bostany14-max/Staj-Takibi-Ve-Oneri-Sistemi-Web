<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'company') {
    header('Location: ../auth/login.php');
    exit();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$stmt = $db->prepare("SELECT * FROM companies WHERE user_id=? LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$company = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$company) {
    die('Şirket kaydı bulunamadı.');
}

$stmt = $db->prepare("
    SELECT * FROM applications
    WHERE company_id = ?
    AND status = 'Kabul Edildi'
    ORDER BY created_at DESC
");
$stmt->execute([$company['id']]);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kabul Edilen Öğrenciler</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        :root{
            --bg:#070A14;
            --bg2:#0B1024;
            --card:rgba(255,255,255,.07);
            --card2:rgba(255,255,255,.045);
            --border:rgba(255,255,255,.12);
            --text:#EAF0FF;
            --muted:rgba(234,240,255,.68);
            --blue:#31A7FF;
            --orange:#FF8A1F;
            --green:#22c55e;
            --red:#ef4444;
            --yellow:#f59e0b;
        }

        body{
            margin:0;
            min-height:100vh;
            background:
                radial-gradient(900px 600px at 20% 15%, rgba(49,167,255,.20), transparent 55%),
                radial-gradient(800px 540px at 90% 20%, rgba(255,138,31,.18), transparent 55%),
                linear-gradient(180deg, var(--bg), var(--bg2));
            color:var(--text);
            font-family:Inter, Arial, sans-serif;
        }

        .layout{
            display:flex;
            min-height:100vh;
        }

        .sidebar{
            width:260px;
            padding:24px 18px;
            background:rgba(0,0,0,.28);
            border-right:1px solid var(--border);
            backdrop-filter:blur(14px);
            box-sizing:border-box;
        }

        .sidebar h2,
        .sidebar h4{
            margin:0 0 24px;
            color:var(--text);
            font-size:26px;
        }

        .sidebar a{
            display:block;
            color:var(--muted);
            text-decoration:none;
            padding:13px 14px;
            border-radius:14px;
            margin-bottom:8px;
            font-weight:800;
            transition:.2s;
        }

        .sidebar a:hover,
        .sidebar a.active{
            color:#fff;
            background:linear-gradient(135deg, rgba(49,167,255,.18), rgba(255,138,31,.14));
            border:1px solid var(--border);
        }

        main{
            flex:1;
            padding:28px;
            overflow-x:auto;
        }

        .page-head{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:16px;
            margin-bottom:20px;
        }

        .page-head h1{
            margin:0;
            font-size:32px;
        }

        .top-badge{
            display:inline-flex;
            padding:9px 13px;
            border-radius:999px;
            font-size:13px;
            font-weight:900;
            background:rgba(34,197,94,.14);
            color:#bbf7d0;
            border:1px solid rgba(34,197,94,.25);
        }

        .card{
            background:linear-gradient(180deg, var(--card), var(--card2));
            border:1px solid var(--border);
            border-radius:22px;
            box-shadow:0 24px 70px rgba(0,0,0,.30);
            padding:20px;
        }

        .card h3{
            margin:0 0 16px;
            font-size:22px;
        }

      .table-wrapper{
    width:100%;
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:separate;
    border-spacing:0 10px;
}

th,
td{
    white-space:nowrap;
}

        th{
            color:rgba(234,240,255,.62);
            text-align:left;
            font-size:13px;
            padding:0 12px 8px;
        }

        td{
            background:rgba(255,255,255,.055);
            border-top:1px solid rgba(255,255,255,.08);
            border-bottom:1px solid rgba(255,255,255,.08);
            padding:14px 12px;
            color:rgba(234,240,255,.90);
            font-weight:650;
            vertical-align:middle;
        }

        tr td:first-child{
            border-left:1px solid rgba(255,255,255,.08);
            border-radius:14px 0 0 14px;
        }

        tr td:last-child{
            border-right:1px solid rgba(255,255,255,.08);
            border-radius:0 14px 14px 0;
        }

        .btn{
            min-height:38px;
            padding:9px 13px;
            border-radius:13px;
            border:1px solid rgba(49,167,255,.30);
            color:#bfdbfe;
            text-decoration:none;
            font-weight:900;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
            transition:.2s;
            background:rgba(49,167,255,.14);
        }

        .btn:hover{
            transform:translateY(-1px);
            filter:brightness(1.06);
        }

        .muted{
            color:rgba(234,240,255,.45);
            font-weight:800;
        }

        .empty{
            text-align:center;
            color:var(--muted);
            padding:28px;
            font-weight:900;
        }

        @media(max-width:768px){
            .layout{
                flex-direction:column;
            }

            .sidebar{
                width:100%;
                border-right:0;
                border-bottom:1px solid var(--border);
            }

            main{
                padding:18px;
            }

            .page-head{
                align-items:flex-start;
                flex-direction:column;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <?php include 'company_sidebar.php'; ?>

    <main>

        <div class="page-head">
            <h1>Kabul Edilen Öğrenciler</h1>
            <span class="top-badge">Kabul Edildi</span>
        </div>

        <div class="card">
            <h3>Öğrenci Listesi</h3>

            <table>
                <tr>
                    <th>Ad Soyad</th>
                    <th>Email</th>
                    <th>Telefon</th>
                    <th>Üniversite</th>
                    <th>Bölüm</th>
                    <th>Sınıf</th>
                    <th>Staj Türü</th>
                    <th>Başlangıç</th>
                    <th>Bitiş</th>
                    <th>CV</th>
                </tr>

                <?php if ($students): ?>
                    <?php foreach ($students as $s): ?>
                        <tr>
                            <td><?= e($s['fullname']) ?></td>
                            <td><?= e($s['email']) ?></td>
                            <td><?= e($s['phone']) ?></td>
                            <td><?= e($s['university']) ?></td>
                            <td><?= e($s['department']) ?></td>
                            <td><?= e($s['class_year']) ?></td>
                            <td><?= e($s['internship_type']) ?></td>
                            <td><?= e($s['internship_start']) ?></td>
                            <td><?= e($s['internship_end']) ?></td>
                            <td>
                                <?php if (!empty($s['cv_path'])): ?>
                                    <a class="btn" target="_blank" href="../<?= e($s['cv_path']) ?>">PDF</a>
                                <?php else: ?>
                                    <span class="muted">Yok</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="empty">Henüz kabul edilen öğrenci yok.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>

    </main>

</div>

</body>
</html>
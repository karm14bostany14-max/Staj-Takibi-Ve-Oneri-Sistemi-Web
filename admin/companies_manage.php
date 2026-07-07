<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if (isset($_GET['delete'])) {
    $stmt = $db->prepare('DELETE FROM companies WHERE id=?');
    $stmt->execute([(int)$_GET['delete']]);
    header('Location: companies_manage.php');
    exit();
}

$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$edit_data = null;

if ($edit_id) {
    $stmt = $db->prepare('SELECT * FROM companies WHERE id=?');
    $stmt->execute([$edit_id]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_POST['save_company'])) {
    $company_name = trim($_POST['company_name']);
    $field = trim($_POST['field']);
    $location = trim($_POST['location']);
    $description = trim($_POST['description']);
    $status = $_POST['status'] ?? 'approved';

    if (!empty($_POST['id'])) {
        $stmt = $db->prepare('UPDATE companies SET company_name=?, field=?, location=?, description=?, status=? WHERE id=?');
        $stmt->execute([$company_name,$field,$location,$description,$status,(int)$_POST['id']]);
    } else {
        $stmt = $db->prepare('INSERT INTO companies (company_name, field, location, description, status) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$company_name,$field,$location,$description,$status]);
    }

    header('Location: companies_manage.php');
    exit();
}

$companies = $db->query('SELECT * FROM companies ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Şirketler</title>
    <link rel="stylesheet" href="admin_dashboard.css">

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

        .container{
            display:flex;
            min-height:100vh;
        }

        .sidebar{
            width:260px;
            padding:24px 18px;
            background:rgba(0,0,0,.28);
            border-right:1px solid var(--border);
            backdrop-filter:blur(14px);
        }

        .sidebar h2{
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

        .content{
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

        .card{
            background:linear-gradient(180deg, var(--card), var(--card2));
            border:1px solid var(--border);
            border-radius:22px;
            box-shadow:0 24px 70px rgba(0,0,0,.30);
            padding:20px;
            margin-bottom:20px;
        }

        .card h3{
            margin:0 0 16px;
            font-size:22px;
        }

        .form-grid{
            display:grid;
            grid-template-columns:repeat(2, minmax(0,1fr));
            gap:14px;
        }

        .form-group{
            margin-bottom:14px;
        }

        .form-group.full{
            grid-column:1 / -1;
        }

        label{
            display:block;
            margin-bottom:8px;
            color:var(--muted);
            font-weight:800;
            font-size:14px;
        }

        input,
        textarea,
        select{
            width:100%;
            min-height:46px;
            border-radius:14px;
            border:1px solid var(--border);
            background:rgba(0,0,0,.25);
            color:var(--text);
            padding:0 14px;
            outline:none;
            font-weight:700;
            box-sizing:border-box;
        }

        textarea{
            min-height:110px;
            resize:vertical;
            padding:14px;
        }

        select option{
            background:#0B1024;
            color:#fff;
        }

        .btn{
            min-height:42px;
            padding:10px 14px;
            border-radius:13px;
            border:1px solid var(--border);
            color:#fff;
            text-decoration:none;
            font-weight:900;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
            transition:.2s;
        }

        .btn:hover{
            transform:translateY(-1px);
            filter:brightness(1.06);
        }

        .accept{
            background:linear-gradient(135deg, var(--orange), #ff5a00);
            border-color:rgba(255,138,31,.35);
        }

        .edit{
            background:rgba(49,167,255,.14);
            border-color:rgba(49,167,255,.30);
            color:#bfdbfe;
        }

        .reject{
            background:rgba(239,68,68,.14);
            border-color:rgba(239,68,68,.35);
            color:#fecaca;
        }

        table{
            width:100%;
            border-collapse:separate;
            border-spacing:0 10px;
            min-width:980px;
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
        }

        tr td:first-child{
            border-left:1px solid rgba(255,255,255,.08);
            border-radius:14px 0 0 14px;
        }

        tr td:last-child{
            border-right:1px solid rgba(255,255,255,.08);
            border-radius:0 14px 14px 0;
        }

        .badge{
            display:inline-flex;
            padding:7px 10px;
            border-radius:999px;
            font-size:12px;
            font-weight:900;
            border:1px solid var(--border);
        }

        .badge-status-approved{
            background:rgba(34,197,94,.14);
            color:#bbf7d0;
        }

        .badge-status-pending{
            background:rgba(245,158,11,.14);
            color:#fde68a;
        }

        .badge-status-rejected{
            background:rgba(239,68,68,.14);
            color:#fecaca;
        }

        .actions{
            display:flex;
            gap:8px;
            flex-wrap:wrap;
        }

        .empty{
            text-align:center;
            color:var(--muted);
            padding:28px;
            font-weight:900;
        }

        @media(max-width:1100px){
            .sidebar{
                width:220px;
            }

            .form-grid{
                grid-template-columns:1fr;
            }
        }

        @media(max-width:760px){
            .container{
                flex-direction:column;
            }

            .sidebar{
                width:100%;
                border-right:0;
                border-bottom:1px solid var(--border);
            }

            .content{
                padding:18px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="sidebar">
        <h2>Admin</h2>
        <a href="admin_dashboard.php">Başvurular</a>
        <a href="pending_companies.php">Şirket Onayları</a>
        <a class="active" href="companies_manage.php">Şirketler</a>
        <a href="users.php">Kullanıcılar</a>
        <a href="../auth/logout.php">Çıkış</a>
    </div>

    <div class="content">

        <div class="page-head">
            <h1>Şirketler</h1>
        </div>

        <div class="card">
            <h3><?= $edit_id ? 'Şirket Düzenle' : 'Yeni Şirket Ekle' ?></h3>

            <form method="POST">
                <input type="hidden" name="id" value="<?= e($edit_id ?? '') ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label>Şirket Adı</label>
                        <input name="company_name" required value="<?= e($edit_data['company_name'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label>Alan</label>
                        <input name="field" required value="<?= e($edit_data['field'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label>Konum</label>
                        <input name="location" required value="<?= e($edit_data['location'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label>Durum</label>
                        <select name="status">
                            <option value="approved" <?= (($edit_data['status'] ?? '') === 'approved') ? 'selected' : '' ?>>approved</option>
                            <option value="pending" <?= (($edit_data['status'] ?? '') === 'pending') ? 'selected' : '' ?>>pending</option>
                            <option value="rejected" <?= (($edit_data['status'] ?? '') === 'rejected') ? 'selected' : '' ?>>rejected</option>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label>Açıklama</label>
                        <textarea name="description"><?= e($edit_data['description'] ?? '') ?></textarea>
                    </div>
                </div>

                <button class="btn accept" name="save_company">Kaydet</button>
            </form>
        </div>

        <div class="card">
            <h3>Şirketler</h3>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Şirket</th>
                    <th>Alan</th>
                    <th>Konum</th>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>

                <?php if (count($companies) > 0): ?>
                    <?php foreach($companies as $c): ?>
                        <tr>
                            <td><?= e($c['id']) ?></td>
                            <td><?= e($c['company_name']) ?></td>
                            <td><?= e($c['field']) ?></td>
                            <td><?= e($c['location']) ?></td>
                            <td>
                                <span class="badge badge-status-<?= e($c['status']) ?>">
                                    <?= e($c['status']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn edit" href="companies_manage.php?edit=<?= e($c['id']) ?>">Düzenle</a>
                                    <a class="btn reject"
                                       onclick="return confirm('Silmek istediğine emin misin?')"
                                       href="companies_manage.php?delete=<?= e($c['id']) ?>">Sil</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="empty">Şirket bulunamadı.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>

    </div>
</div>
</body>
</html>
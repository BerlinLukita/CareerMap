<?php
session_start();

if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/database.php";

$ticket_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$ticket_id) {
    header("Location: bantuan.php");
    exit;
}

$sql = "
    SELECT
        st.id,
        st.user_id,
        st.topic,
        st.subject,
        st.description,
        st.attachment_path,
        st.email,
        st.whatsapp,
        st.created_at,
        st.status,
        u.email AS account_email,
        u.role AS sender_role
    FROM support_tickets st
    INNER JOIN users u ON u.id = st.user_id
    WHERE st.id = :id
      AND u.role IN ('student', 'company')
    LIMIT 1
";

$stmt = $pdo->prepare($sql);
$stmt->execute(["id" => $ticket_id]);
$ticket = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ticket) {
    http_response_code(404);
    $not_found = true;
} else {
    $not_found = false;
}

function e($value) {
    return htmlspecialchars((string) ($value ?? ""), ENT_QUOTES, "UTF-8");
}

function roleLabel($role) {
    if ($role === "student") return "Mahasiswa";
    if ($role === "company") return "Perusahaan";
    return ucfirst((string) $role);
}

function statusClass($status) {
    if ($status === "Selesai") return "status-selesai";
    if ($status === "Sedang Diproses") return "status-proses";
    return "status-baru";
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="id" xml:lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Detail Laporan Bantuan - CareerMap</title>
    <link rel="stylesheet" href="../assets/admin.css" />

    <style type="text/css">
        .detail-card {
            padding: 24px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
        }

        .detail-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 22px;
        }

        .detail-header h2 {
            margin: 0 0 7px;
            color: #12366b;
        }

        .detail-meta {
            color: #64748b;
            font-size: 13px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .detail-field {
            padding: 14px;
            border: 1px solid #edf1f7;
            border-radius: 9px;
            min-width: 0;
        }

        .detail-field.full {
            grid-column: 1 / -1;
        }

        .detail-label {
            display: block;
            margin-bottom: 7px;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .detail-value {
            color: #243b5a;
            line-height: 1.65;
            overflow-wrap: anywhere;
        }

        .detail-message {
            white-space: pre-wrap;
        }

        .ticket-role {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: #eaf2ff;
            color: #1455a5;
            font-size: 12px;
            font-weight: 700;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-baru { background: #fff3d6; color: #946200; }
        .status-proses { background: #e6f0ff; color: #1455a5; }
        .status-selesai { background: #e4f7ec; color: #187342; }

        .detail-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
        }

        .detail-button {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 8px;
            background: #1455a5;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
        }

        .detail-button.secondary {
            background: #eaf2ff;
            color: #1455a5;
        }

        .detail-empty {
            padding: 30px;
            border-radius: 10px;
            background: #fff;
            color: #64748b;
            text-align: center;
        }

        @media (max-width: 650px) {
            .detail-grid { grid-template-columns: 1fr; }
            .detail-field.full { grid-column: auto; }
            .detail-card { padding: 17px; }
        }
    </style>
</head>

<body>
<div class="admin-layout">
    <?php include "../includes/admin-sidebar.php"; ?>

    <main class="main-content">
        <div class="page-header">
            <div>
                <h1>Detail Laporan Bantuan</h1>
                <p>Informasi lengkap permintaan bantuan CareerMap.</p>
            </div>
        </div>

        <?php if ($not_found): ?>
            <div class="detail-empty">
                <h2>Laporan tidak ditemukan</h2>
                <p>Data laporan mungkin sudah tidak tersedia atau nomor tiket tidak valid.</p>
                <a class="detail-button" href="bantuan.php">Kembali ke Daftar Bantuan</a>
            </div>
        <?php else: ?>
            <?php
                $attachment = "";
                if (!empty($ticket["attachment_path"])) {
                    $attachment = "../" . str_replace(
                        "\\",
                        "/",
                        ltrim((string) $ticket["attachment_path"], "/\\")
                    );
                }
            ?>

            <section class="detail-card">
                <div class="detail-header">
                    <div>
                        <h2><?= e($ticket["subject"]) ?></h2>
                        <div class="detail-meta">
                            Tiket #<?= (int) $ticket["id"] ?> ·
                            <?= e(date("d/m/Y H:i", strtotime($ticket["created_at"]))) ?>
                        </div>
                    </div>
                    <span class="ticket-role"><?= e(roleLabel($ticket["sender_role"])) ?></span>
                </div>

                <div class="detail-grid">
                    <div class="detail-field">
                        <span class="detail-label">Pengirim</span>
                        <div class="detail-value"><?= e(roleLabel($ticket["sender_role"])) ?></div>
                    </div>

                    <div class="detail-field">
                        <span class="detail-label">Status Laporan</span>
                        <div class="detail-value">
                            <span class="status-badge <?= e(statusClass($ticket["status"])) ?>">
                                <?= e($ticket["status"]) ?>
                            </span>
                        </div>
                    </div>

                    <div class="detail-field">
                        <span class="detail-label">Topik</span>
                        <div class="detail-value"><?= e($ticket["topic"]) ?></div>
                    </div>

                    <div class="detail-field">
                        <span class="detail-label">Email Akun</span>
                        <div class="detail-value"><?= e($ticket["account_email"]) ?></div>
                    </div>

                    <div class="detail-field">
                        <span class="detail-label">Email Kontak</span>
                        <div class="detail-value"><?= e($ticket["email"]) ?></div>
                    </div>

                    <div class="detail-field">
                        <span class="detail-label">WhatsApp</span>
                        <div class="detail-value">
                            <?= !empty($ticket["whatsapp"]) ? e($ticket["whatsapp"]) : "Tidak dicantumkan" ?>
                        </div>
                    </div>

                    <div class="detail-field full">
                        <span class="detail-label">Isi Laporan</span>
                        <div class="detail-value detail-message"><?= e($ticket["description"]) ?></div>
                    </div>

                    <div class="detail-field full">
                        <span class="detail-label">Lampiran</span>
                        <div class="detail-value">
                            <?php if ($attachment !== ""): ?>
                                <a href="<?= e($attachment) ?>" target="_blank" rel="noopener">Lihat / Unduh Lampiran</a>
                            <?php else: ?>
                                Tidak ada lampiran.
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="detail-actions">
                    <a class="detail-button secondary" href="bantuan.php">Kembali ke Daftar Bantuan</a>
                </div>
            </section>
        <?php endif; ?>
    </main>
</div>
</body>
</html>

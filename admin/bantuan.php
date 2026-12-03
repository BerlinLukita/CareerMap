
<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/database.php";

// Token keamanan form
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$csrf_token = $_SESSION["csrf_token"];

$allowed_statuses = [
    "Baru",
    "Sedang Diproses",
    "Selesai"
];

// ========================================
// PROSES PERUBAHAN STATUS TIKET
// ========================================

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["action"] ?? "") === "ubah_status"
) {
    $ticket_id = filter_input(
        INPUT_POST,
        "ticket_id",
        FILTER_VALIDATE_INT
    );

    $new_status = trim($_POST["status"] ?? "");
    $posted_token = $_POST["csrf_token"] ?? "";

    if (
        !$ticket_id ||
        !in_array($new_status, $allowed_statuses, true) ||
        !hash_equals($csrf_token, $posted_token)
    ) {
        $_SESSION["flash_message"] =
            "Permintaan perubahan status tidak valid.";

        $_SESSION["flash_type"] = "error";

    } else {

        $update = $pdo->prepare("
            UPDATE support_tickets
            SET status = :status
            WHERE id = :id
        ");

        $update->execute([
            "status" => $new_status,
            "id" => $ticket_id
        ]);

        $_SESSION["flash_message"] =
            "Status tiket berhasil diperbarui.";

        $_SESSION["flash_type"] = "success";
    }

    // Mempertahankan filter setelah perubahan status
    $redirect_params = [];

    $current_keyword = trim(
        $_POST["current_keyword"] ?? ""
    );

    $current_role = trim(
        $_POST["current_role"] ?? ""
    );

    if ($current_keyword !== "") {
        $redirect_params["keyword"] = $current_keyword;
    }

    if (in_array($current_role, ["student", "company"], true)) {
        $redirect_params["role"] = $current_role;
    }

    $redirect_url = "bantuan.php";

    if ($redirect_params) {
        $redirect_url .= "?" . http_build_query($redirect_params);
    }

    header("Location: " . $redirect_url);
    exit;
}

// ========================================
// FILTER PENGIRIM DAN PENCARIAN
// ========================================

$role = trim($_GET["role"] ?? "");
$keyword = trim($_GET["keyword"] ?? "");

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

    INNER JOIN users u
        ON u.id = st.user_id

    WHERE u.role IN ('student', 'company')
";

$params = [];

if (in_array($role, ["student", "company"], true)) {
    $sql .= " AND u.role = :role";
    $params["role"] = $role;
}

if ($keyword !== "") {
    $sql .= "
        AND (
            st.subject LIKE :keyword
            OR st.topic LIKE :keyword
            OR st.description LIKE :keyword
            OR st.email LIKE :keyword
            OR u.email LIKE :keyword
        )
    ";

    $params["keyword"] = "%" . $keyword . "%";
}

$sql .= "
    ORDER BY st.created_at DESC, st.id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_tickets = count($tickets);

// ========================================
// FUNGSI BANTU
// ========================================

function e($value)
{
    return htmlspecialchars(
        (string) ($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

function roleLabel($role)
{
    if ($role === "student") {
        return "Mahasiswa";
    }

    if ($role === "company") {
        return "Perusahaan";
    }

    return ucfirst((string) $role);
}

function statusClass($status)
{
    if ($status === "Selesai") {
        return "status-selesai";
    }

    if ($status === "Sedang Diproses") {
        return "status-proses";
    }

    return "status-baru";
}

// Notifikasi
$flash_message = $_SESSION["flash_message"] ?? "";
$flash_type = $_SESSION["flash_type"] ?? "success";

unset(
    $_SESSION["flash_message"],
    $_SESSION["flash_type"]
);
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml"
      lang="id"
      xml:lang="id">

<head>

    <meta http-equiv="Content-Type"
          content="text/html; charset=UTF-8" />

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0" />

    <title>Bantuan &amp; Pusat Dukungan - CareerMap</title>

    <link rel="stylesheet"
          href="../assets/admin.css" />

    <style type="text/css">

        .ticket-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 18px 0 22px;
        }

        .ticket-filter input,
        .ticket-filter select {
            min-height: 42px;
            padding: 9px 12px;
            border: 1px solid #d7deea;
            border-radius: 8px;
            font: inherit;
            background: #fff;
        }

        .ticket-filter input {
            flex: 1 1 260px;
        }

        .ticket-filter select {
            flex: 0 1 190px;
        }

        .ticket-filter button,
        .status-form button {
            min-height: 42px;
            padding: 9px 18px;
            border: 0;
            border-radius: 8px;
            background: #1455a5;
            color: #fff;
            font: inherit;
            cursor: pointer;
        }

        .ticket-filter a {
            align-self: center;
            color: #1455a5;
            text-decoration: none;
        }

        .ticket-list {
            display: grid;
            gap: 16px;
        }

        .ticket-item {
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
        }

        .ticket-item-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .ticket-item h3 {
            margin: 0 0 6px;
            color: #12366b;
            font-size: 18px;
        }

        .ticket-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 16px;
            color: #64748b;
            font-size: 13px;
        }

        .ticket-role {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #eaf2ff;
            color: #1455a5;
            font-size: 12px;
            font-weight: 700;
        }

        .ticket-topic {
            margin: 10px 0;
            color: #475569;
            font-size: 13px;
            font-weight: 700;
        }

        .ticket-description {
            margin: 0;
            color: #334155;
            line-height: 1.65;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .ticket-contact {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 18px;
            margin-top: 14px;
            color: #64748b;
            font-size: 13px;
        }

        .ticket-attachment {
            display: inline-block;
            margin-top: 14px;
            color: #1455a5;
            font-weight: 700;
            text-decoration: none;
        }

        /* TOMBOL DETAIL */

        .ticket-detail-link {
            display: inline-block;
            margin-top: 14px;
            color: #1455a5;
            font-weight: 700;
            text-decoration: none;
        }

        .ticket-detail-link:hover {
            text-decoration: underline;
        }

        /* STATUS TIKET */

        .ticket-status-area {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid #edf1f7;
        }

        .ticket-status-label {
            color: #475569;
            font-size: 13px;
            font-weight: 700;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-baru {
            background: #fff3d6;
            color: #946200;
        }

        .status-proses {
            background: #e6f0ff;
            color: #1455a5;
        }

        .status-selesai {
            background: #e4f7ec;
            color: #187342;
        }

        .status-form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-left: auto;
        }

        .status-form select {
            min-height: 38px;
            padding: 7px 10px;
            border: 1px solid #d7deea;
            border-radius: 8px;
            background: #fff;
            font: inherit;
        }

        .status-form button {
            min-height: 38px;
            padding: 7px 14px;
        }

        /* NOTIFIKASI */

        .ticket-alert {
            margin: 0 0 18px;
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 14px;
        }

        .ticket-alert.success {
            background: #e4f7ec;
            color: #187342;
        }

        .ticket-alert.error {
            background: #fde8e8;
            color: #a12626;
        }

        .ticket-empty {
            padding: 35px 20px;
            color: #64748b;
            text-align: center;
            background: #f8fafc;
            border-radius: 10px;
        }

        @media (max-width: 600px) {

            .ticket-item {
                padding: 16px;
            }

            .status-form {
                width: 100%;
                margin-left: 0;
            }

        }

    </style>

</head>

<body>

<div class="admin-layout">

    <?php include "../includes/admin-sidebar.php"; ?>

    <main class="main-content">

        <div class="page-header">

            <div>

                <h1>Bantuan &amp; Pusat Dukungan</h1>

                <p>
                    Baca dan kelola permintaan bantuan
                    yang dikirim oleh mahasiswa
                    dan perusahaan CareerMap.
                </p>

            </div>

        </div>

        <section class="content-card">

            <div class="card-heading">

                <div>

                    <h2>Daftar Permintaan Bantuan</h2>

                    <p>
                        Menampilkan
                        <?= number_format(
                            $total_tickets,
                            0,
                            ",",
                            "."
                        ) ?>
                        permintaan bantuan.
                    </p>

                </div>

            </div>

            <?php if ($flash_message !== ""): ?>

                <div class="ticket-alert <?= e($flash_type) ?>">

                    <?= e($flash_message) ?>

                </div>

            <?php endif; ?>

            <!-- FORM PENCARIAN DAN FILTER -->

            <form method="GET"
                  action="bantuan.php"
                  class="ticket-filter">

                <input
                    type="text"
                    name="keyword"
                    placeholder="Cari subjek, topik, email, atau isi pesan..."
                    value="<?= e($keyword) ?>"
                />

                <select name="role">

                    <option value="">
                        Semua Pengirim
                    </option>

                    <option
                        value="student"
                        <?= $role === "student" ? "selected" : "" ?>
                    >
                        Mahasiswa
                    </option>

                    <option
                        value="company"
                        <?= $role === "company" ? "selected" : "" ?>
                    >
                        Perusahaan
                    </option>

                </select>

                <button type="submit">
                    Terapkan
                </button>

                <?php if ($keyword !== "" || $role !== ""): ?>

                    <a href="bantuan.php">
                        Reset
                    </a>

                <?php endif; ?>

            </form>

            <!-- DAFTAR TIKET -->

            <?php if (count($tickets) > 0): ?>

                <div class="ticket-list">

                    <?php foreach ($tickets as $ticket): ?>

                        <article class="ticket-item">

                            <div class="ticket-item-header">

                                <div>

                                    <h3>
                                        <?= e($ticket["subject"]) ?>
                                    </h3>

                                    <div class="ticket-meta">

                                        <span>
                                            Tiket #<?= (int) $ticket["id"] ?>
                                        </span>

                                        <span>
                                            <?= e(
                                                date(
                                                    "d/m/Y H:i",
                                                    strtotime($ticket["created_at"])
                                                )
                                            ) ?>
                                        </span>

                                    </div>

                                </div>

                                <span class="ticket-role">

                                    <?= e(
                                        roleLabel($ticket["sender_role"])
                                    ) ?>

                                </span>

                            </div>

                            <div class="ticket-topic">

                                Topik:
                                <?= e($ticket["topic"]) ?>

                            </div>

                            <p class="ticket-description">
                                <?= e($ticket["description"]) ?>
                            </p>

                            <div class="ticket-contact">

                                <span>
                                    Email:
                                    <?= e($ticket["email"]) ?>
                                </span>

                                <?php if (!empty($ticket["whatsapp"])): ?>

                                    <span>
                                        WhatsApp:
                                        <?= e($ticket["whatsapp"]) ?>
                                    </span>

                                <?php endif; ?>

                                <span>
                                    Akun:
                                    <?= e($ticket["account_email"]) ?>
                                </span>

                            </div>

                            <!-- LAMPIRAN -->

                            <?php if (!empty($ticket["attachment_path"])): ?>

                                <?php

                                $attachment = ltrim(
                                    (string) $ticket["attachment_path"],
                                    "/\\"
                                );

                                $attachment_url = "../" .
                                    str_replace(
                                        "\\",
                                        "/",
                                        $attachment
                                    );

                                ?>

                                <a
                                    class="ticket-attachment"
                                    href="<?= e($attachment_url) ?>"
                                    target="_blank"
                                    rel="noopener"
                                >
                                    Lihat Lampiran
                                </a>

                            <?php endif; ?>

                            <!-- TOMBOL LIHAT DETAIL -->

                            <div>

                                <a
                                    class="ticket-detail-link"
                                    href="detail-bantuan.php?id=<?= (int) $ticket["id"] ?>"
                                >
                                    Lihat Detail &rarr;
                                </a>

                            </div>

                            <!-- STATUS DAN FORM PERUBAHAN STATUS -->

                            <div class="ticket-status-area">

                                <span class="ticket-status-label">
                                    Status:
                                </span>

                                <span class="status-badge <?= e(
                                    statusClass($ticket["status"])
                                ) ?>">

                                    <?= e($ticket["status"]) ?>

                                </span>

                                <form
                                    method="POST"
                                    action="bantuan.php"
                                    class="status-form"
                                >

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="ubah_status"
                                    />

                                    <input
                                        type="hidden"
                                        name="ticket_id"
                                        value="<?= (int) $ticket["id"] ?>"
                                    />

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e($csrf_token) ?>"
                                    />

                                    <input
                                        type="hidden"
                                        name="current_keyword"
                                        value="<?= e($keyword) ?>"
                                    />

                                    <input
                                        type="hidden"
                                        name="current_role"
                                        value="<?= e($role) ?>"
                                    />

                                    <select name="status">

                                        <?php foreach (
                                            $allowed_statuses as $status_option
                                        ): ?>

                                            <option
                                                value="<?= e($status_option) ?>"
                                                <?= $ticket["status"] === $status_option
                                                    ? "selected"
                                                    : "" ?>
                                            >
                                                <?= e($status_option) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                    <button type="submit">
                                        Simpan Status
                                    </button>

                                </form>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="ticket-empty">

                    Belum ada permintaan bantuan
                    yang sesuai dengan pencarian ini.

                </div>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>
</html>

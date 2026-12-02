
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $topik     = trim($_POST["topik"] ?? "");
    $judul     = trim($_POST["judul"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    $email     = trim($_POST["email"] ?? "");
    $whatsapp  = trim($_POST["whatsapp"] ?? "");

    if ($topik && $judul && $deskripsi && $email) {
        $pesan = "Permintaan bantuan berhasil dikirim.";
    } else {
        $pesan = "Mohon lengkapi seluruh kolom wajib.";
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="id" xml:lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Formulir Bantuan - CareerMap</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/mahasiswa-sidebar.css" />
    <link rel="stylesheet" type="text/css" href="../assets/css/form%20bantuan.css?v=107" />
</head>

<body>

<div class="layout cm-layout">

    <?php
    $activePage = "bantuan";
    require_once __DIR__ . "/../includes/mahasiswa-sidebar.php";
    ?>

    <!-- KONTEN UTAMA -->
    <div class="main-content cm-main">

        <!-- BREADCRUMB -->
        <div class="cm-breadcrumb">
            <span>Bantuan &amp; Pusat Dukungan</span>
            <span class="cm-chevron">›</span>
            <strong>Formulir Bantuan</strong>
        </div>

        <!-- HEADER -->
        <div class="cm-page-header">
            <h1>Formulir Bantuan</h1>

            <p>
                Kirimkan pertanyaan, kendala, atau permintaan bantuan.
                Tim dukungan CareerMap akan menindaklanjuti secepatnya.
            </p>
        </div>

        <!-- NOTIFIKASI -->
        <?php if ($pesan): ?>
            <div class="cm-alert">
                <?php echo htmlspecialchars($pesan, ENT_QUOTES, "UTF-8"); ?>
            </div>
        <?php endif; ?>

        <!-- KARTU FORMULIR -->
        <div class="cm-form-card">

            <form method="post" enctype="multipart/form-data">

                <h2>Informasi Permintaan Bantuan</h2>

                <!-- TOPIK BANTUAN -->
                <div class="cm-field cm-topic-field">

                    <label for="topik">
                        Topik Bantuan <span>*</span>
                    </label>

                    <div class="cm-select-wrap">
                        <select name="topik" id="topik" required="required">
                            <option value="">Pilih topik bantuan</option>
                            <option value="Akun dan Profil">Akun dan Profil</option>
                            <option value="Lowongan Pekerjaan">Lowongan Pekerjaan</option>
                            <option value="Lamaran Pekerjaan">Lamaran Pekerjaan</option>
                            <option value="Kendala Teknis">Kendala Teknis</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                </div>

                <!-- JUDUL PERMOHONAN -->
                <div class="cm-field">

                    <label for="judul">
                        Judul Permohonan <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="judul"
                        id="judul"
                        placeholder="Tuliskan ringkasan masalah atau kebutuhan bantuan..."
                        required="required"
                    />

                </div>

                <!-- DESKRIPSI -->
                <div class="cm-field cm-description-field">

                    <label for="deskripsi">
                        Deskripsi Permasalahan <span>*</span>
                    </label>

                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        maxlength="500"
                        placeholder="Jelaskan secara rinci kendala yang Anda alami..."
                        required="required"
                    ></textarea>

                    <div class="cm-counter">
                        <span id="cm-count">0</span>/500
                    </div>

                </div>

                <!-- LAMPIRAN -->
                <div class="cm-field cm-upload-field">

                    <label>Lampiran (Opsional)</label>

                    <label for="lampiran" class="cm-upload-box">

                        <span class="cm-upload-icon">
                            <span class="cm-upload-arrow"></span>
                            <span class="cm-upload-base"></span>
                        </span>

                        <span class="cm-upload-title" id="cm-file-label">
                            Unggah file pendukung (screenshot, dokumen, dll.)
                        </span>

                        <span class="cm-upload-info">
                            Format: JPG, PNG, PDF (Maks. 5 MB)
                        </span>

                    </label>

                    <input
                        type="file"
                        name="lampiran"
                        id="lampiran"
                        accept=".jpg,.jpeg,.png,.pdf"
                        hidden="hidden"
                    />

                </div>

                <!-- KONTAK -->
                <div class="cm-contact-section">

                    <h3>Kontak yang Dapat Dihubungi</h3>

                    <div class="cm-contact-grid">

                        <div class="cm-field">

                            <label for="email">
                                Email <span>*</span>
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                placeholder="nama@contoh.com"
                                required="required"
                            />

                        </div>

                        <div class="cm-field">

                            <label for="whatsapp">
                                Nomor WhatsApp (Opsional)
                            </label>

                            <input
                                type="tel"
                                name="whatsapp"
                                id="whatsapp"
                                placeholder="08xxxxxxxxxx"
                            />

                        </div>

                    </div>

                </div>

                <!-- TOMBOL -->
                <div class="cm-actions">

                    <a href="index.php" class="cm-btn cm-btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="cm-btn cm-btn-submit">
                        Kirim Permintaan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- JAVASCRIPT EKSTERNAL -->
<script type="text/javascript" src="../assets/js/form-bantuan.js"></script>

</body>
</html>

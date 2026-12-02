
<?php
session_start();

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "student") {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";

$userId = (int) $_SESSION["user_id"];

function e($v): string
{
    return htmlspecialchars((string)($v ?? ""), ENT_QUOTES, "UTF-8");
}

// Mengambil data profil mahasiswa
function loadProfile(PDO $pdo, int $id): array
{
    $q = $pdo->prepare("
        SELECT
            u.name,
            u.email,
            sp.nim,
            sp.study_program,
            sp.photo_path,
            sp.cv_path,
            sp.portfolio_url
        FROM users u
        JOIN student_profiles sp ON sp.user_id = u.id
        WHERE u.id = ?
    ");

    $q->execute([$id]);
    $row = $q->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        http_response_code(404);
        exit("Data profil mahasiswa tidak ditemukan.");
    }

    return $row;
}

$profile = loadProfile($pdo, $userId);

$error = "";

$success = isset($_GET["cv"]) && $_GET["cv"] === "success"
    ? "CV berhasil diunggah atau diperbarui."
    : "";


// ======================================
// PROSES UPLOAD CV
// ======================================

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["upload_cv"])) {

    if (!isset($_FILES["cv"]) || $_FILES["cv"]["error"] === UPLOAD_ERR_NO_FILE) {

        $error = "Pilih file CV terlebih dahulu.";

    } elseif ($_FILES["cv"]["error"] !== UPLOAD_ERR_OK) {

        $error = "Terjadi kesalahan saat mengunggah CV.";

    } elseif ($_FILES["cv"]["size"] > 5 * 1024 * 1024) {

        $error = "Ukuran CV maksimal 5 MB.";

    } else {

        $tmp = $_FILES["cv"]["tmp_name"];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        $ext = strtolower(pathinfo($_FILES["cv"]["name"], PATHINFO_EXTENSION));

        if ($mime !== "application/pdf" || $ext !== "pdf") {

            $error = "CV harus berupa file PDF.";

        } else {

            $dir = dirname(__DIR__) . "/uploads/cvs/";

            if (!is_dir($dir) && !mkdir($dir, 0755, true)) {

                $error = "Folder penyimpanan CV tidak dapat dibuat.";

            } else {

                $filename = bin2hex(random_bytes(16)) . ".pdf";
                $destination = $dir . $filename;

                if (!move_uploaded_file($tmp, $destination)) {

                    $error = "Gagal menyimpan file CV.";

                } else {

                    $newPath = "uploads/cvs/" . $filename;

                    try {

                        $up = $pdo->prepare("
                            UPDATE student_profiles
                            SET cv_path = ?
                            WHERE user_id = ?
                        ");

                        $up->execute([$newPath, $userId]);

                        // Hapus CV lama jika berada di folder uploads/cvs
                        if (
                            !empty($profile["cv_path"]) &&
                            strpos($profile["cv_path"], "uploads/cvs/") === 0
                        ) {
                            $old = dirname(__DIR__) . "/" . $profile["cv_path"];

                            if (is_file($old)) {
                                unlink($old);
                            }
                        }

                        header("Location: profile.php?cv=success");
                        exit;

                    } catch (PDOException $ex) {

                        if (is_file($destination)) {
                            unlink($destination);
                        }

                        $error = "CV gagal disimpan ke database.";
                    }
                }
            }
        }
    }

    $profile = loadProfile($pdo, $userId);
}


// ======================================
// DATA PROFIL MAHASISWA
// ======================================

$name = $profile["name"] ?: "Mahasiswa";

$initials = mb_strtoupper(
    mb_substr(trim($name), 0, 2, "UTF-8"),
    "UTF-8"
);

$fields = [
    $profile["name"],
    $profile["email"],
    $profile["nim"],
    $profile["study_program"],
    $profile["portfolio_url"],
    $profile["cv_path"]
];

$percent = (int) round(
    count(array_filter($fields, fn($v) => trim((string)$v) !== ""))
    / count($fields) * 100
);

$photo = !empty($profile["photo_path"])
    ? "../" . e($profile["photo_path"])
    : "";

$cv = !empty($profile["cv_path"])
    ? "../" . e($profile["cv_path"])
    : "";

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="id" xml:lang="id">

<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Profil Saya | CareerMap</title>

    <!-- CSS PROFIL -->
    <link
        rel="stylesheet"
        type="text/css"
        href="../assets/css/profile_mahasiswa.css"
    />

    <!-- CSS SIDEBAR BERSAMA -->
    <link
        rel="stylesheet"
        type="text/css"
        href="../assets/css/mahasiswa-sidebar.css"
    />

</head>

<body>

<div class="cm-layout">

    <!-- SIDEBAR BERSAMA -->
    <?php
    $activePage = "profile";

    require_once __DIR__ . "/../includes/mahasiswa-sidebar.php";
    ?>


    <!-- KONTEN UTAMA -->
    <div class="cm-main">

        <div class="cm-page-header">

            <h1>Profil Saya</h1>

            <p>
                Kelola informasi pribadi, foto profil, dan dokumen kariermu.
            </p>

        </div>


        <!-- NOTIFIKASI BERHASIL -->
        <?php if ($success): ?>

            <div class="cm-alert success">
                <?php echo e($success); ?>
            </div>

        <?php endif; ?>


        <!-- NOTIFIKASI ERROR -->
        <?php if ($error): ?>

            <div class="cm-alert error">
                <?php echo e($error); ?>
            </div>

        <?php endif; ?>


        <div class="cm-profile-panel">

            <div class="cm-profile-grid">


                <!-- KARTU PROFIL KIRI -->
                <div class="cm-card cm-summary-card">

                    <div class="cm-avatar">

                        <?php if ($photo): ?>

                            <img
                                src="<?php echo $photo; ?>"
                                alt="Foto profil"
                            />

                        <?php else: ?>

                            <span>
                                <?php echo e($initials); ?>
                            </span>

                        <?php endif; ?>

                    </div>


                    <h2>
                        <?php echo e($profile["name"]); ?>
                    </h2>

                    <p class="cm-study">
                        <?php echo e($profile["study_program"]); ?> • Mahasiswa UAJY
                    </p>


                    <!-- PROGRES KELENGKAPAN PROFIL -->
                    <div class="cm-progress-wrap">

                        <div class="cm-progress-label">
                            Profil <?php echo $percent; ?>% Lengkap
                        </div>

                        <div class="cm-progress">
                            <span style="width:<?php echo $percent; ?>%"></span>
                        </div>

                    </div>


                    <!-- CURRICULUM VITAE -->
                    <div class="cm-cv-heading">
                        Curriculum Vitae (CV)
                    </div>


                    <div class="cm-cv-file">

                        <?php if ($cv): ?>

                            <a
                                href="<?php echo $cv; ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <?php echo e(basename($profile["cv_path"])); ?>
                            </a>

                            <small>PDF • Maks. 5 MB</small>

                        <?php else: ?>

                            <strong>CV belum diunggah</strong>

                            <small>Unggah CV dalam format PDF</small>

                        <?php endif; ?>

                    </div>


                    <!-- FORM UPLOAD CV -->
                    <form
                        method="post"
                        enctype="multipart/form-data"
                        class="cm-cv-form"
                    >

                        <label for="cv" class="cm-outline-button">
                            <?php echo $cv ? "Ganti CV" : "Unggah CV"; ?>
                        </label>

                        <input
                            type="file"
                            name="cv"
                            id="cv"
                            accept=".pdf,application/pdf"
                            hidden="hidden"
                        />

                        <button
                            type="submit"
                            name="upload_cv"
                            class="cm-cv-submit"
                            id="cv-submit"
                            hidden="hidden"
                        >
                            Simpan CV
                        </button>

                    </form>

                </div>



                <!-- KARTU INFORMASI KANAN -->
                <div class="cm-card cm-info-card">

                    <div class="cm-info-heading">

                        <h2>Informasi Pribadi</h2>

                        <a href="edit_profile.php" class="cm-outline-button">
                            Edit Profil
                        </a>

                    </div>


                    <div class="cm-info-list">


                        <!-- NAMA LENGKAP -->
                        <div class="cm-info-item">

                            <span>Nama Lengkap</span>

                            <div>
                                <?php echo e($profile["name"]); ?>
                            </div>

                        </div>


                        <!-- EMAIL -->
                        <div class="cm-info-item">

                            <span>Email</span>

                            <div>
                                <?php echo e($profile["email"]); ?>
                            </div>

                        </div>


                        <!-- NIM -->
                        <div class="cm-info-item">

                            <span>NIM</span>

                            <div>
                                <?php echo e($profile["nim"]); ?>
                            </div>

                        </div>


                        <!-- PROGRAM STUDI -->
                        <div class="cm-info-item">

                            <span>Program Studi</span>

                            <div>
                                <?php echo e($profile["study_program"]); ?>
                            </div>

                        </div>


                        <!-- LINKEDIN / PORTOFOLIO -->
                        <div class="cm-info-item">

                            <span>LinkedIn / Portofolio</span>

                            <div>

                                <?php if (!empty($profile["portfolio_url"])): ?>

                                    <a
                                        href="<?php echo e($profile["portfolio_url"]); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        <?php echo e($profile["portfolio_url"]); ?>
                                    </a>

                                <?php else: ?>

                                    <span class="cm-empty">
                                        Belum diisi
                                    </span>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>


                    <!-- FOTO PROFIL -->
                    <div class="cm-photo-row">

                        <span>Foto Profil</span>

                        <small>JPG / PNG • Maks. 2 MB</small>

                        <a
                            href="edit_profile.php#foto"
                            class="cm-outline-button"
                        >
                            Ganti Foto
                        </a>

                    </div>

                </div>


            </div>

        </div>

    </div>

</div>


<!-- JAVASCRIPT UPLOAD CV -->
<script
    type="text/javascript"
    src="../assets/js/profile.js"
></script>

</body>
</html>

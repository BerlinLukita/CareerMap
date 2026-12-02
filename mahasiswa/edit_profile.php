
<?php
session_start();

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "student") {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";

$userId = (int) $_SESSION["user_id"];

function e($v): string {
    return htmlspecialchars((string)($v ?? ""), ENT_QUOTES, "UTF-8");
}

$sql = "SELECT
            u.name,
            u.email,
            sp.nim,
            sp.study_program,
            sp.photo_path,
            sp.cv_path,
            sp.portfolio_url
        FROM users u
        JOIN student_profiles sp ON sp.user_id = u.id
        WHERE u.id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$userId]);

$profile = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$profile) {
    http_response_code(404);
    exit("Data profil mahasiswa tidak ditemukan.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $nim = trim($_POST["nim"] ?? "");
    $study = trim($_POST["study_program"] ?? "");
    $portfolio = trim($_POST["portfolio_url"] ?? "");

    $photoPath = $profile["photo_path"];
    $newPhotoPath = "";
    $destination = "";

    if ($name === "" || $nim === "" || $study === "") {

        $error = "Nama lengkap, NIM, dan program studi wajib diisi.";

    } elseif (
        $portfolio !== "" &&
        !filter_var($portfolio, FILTER_VALIDATE_URL)
    ) {

        $error = "Masukkan tautan LinkedIn/portofolio yang valid.";

    }


    // UPLOAD FOTO PROFIL
    if (
        $error === "" &&
        isset($_FILES["photo"]) &&
        $_FILES["photo"]["error"] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES["photo"]["error"] !== UPLOAD_ERR_OK) {

            $error = "Terjadi kesalahan saat mengunggah foto.";

        } elseif ($_FILES["photo"]["size"] > 2 * 1024 * 1024) {

            $error = "Ukuran foto maksimal 2 MB.";

        } else {

            $tmp = $_FILES["photo"]["tmp_name"];

            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);

            $ext = $mime === "image/jpeg"
                ? "jpg"
                : ($mime === "image/png" ? "png" : "");

            if ($ext === "" || getimagesize($tmp) === false) {

                $error = "Foto harus berupa JPG atau PNG yang valid.";

            } else {

                $dir = dirname(__DIR__) . "/uploads/profiles/";

                if (!is_dir($dir) && !mkdir($dir, 0755, true)) {

                    $error = "Folder penyimpanan foto tidak dapat dibuat.";

                } else {

                    $filename = bin2hex(random_bytes(16)) . "." . $ext;

                    $destination = $dir . $filename;

                    if (!move_uploaded_file($tmp, $destination)) {

                        $error = "Gagal menyimpan foto profil.";

                    } else {

                        $newPhotoPath = "uploads/profiles/" . $filename;
                        $photoPath = $newPhotoPath;

                    }
                }
            }
        }
    }


    // SIMPAN PERUBAHAN PROFIL
    if ($error === "") {

        try {

            $pdo->beginTransaction();

            $u = $pdo->prepare(
                "UPDATE users SET name = ? WHERE id = ?"
            );

            $u->execute([$name, $userId]);


            $sp = $pdo->prepare(
                "UPDATE student_profiles
                 SET nim = ?,
                     study_program = ?,
                     portfolio_url = ?,
                     photo_path = ?
                 WHERE user_id = ?"
            );

            $sp->execute([
                $nim,
                $study,
                $portfolio,
                $photoPath,
                $userId
            ]);

            $pdo->commit();


            // HAPUS FOTO LAMA JIKA ADA FOTO BARU
            if (
                $newPhotoPath !== "" &&
                !empty($profile["photo_path"]) &&
                strpos($profile["photo_path"], "uploads/profiles/") === 0
            ) {

                $old = dirname(__DIR__) . "/" . $profile["photo_path"];

                if (is_file($old)) {
                    unlink($old);
                }

            }

            $_SESSION["name"] = $name;

            header("Location: profile.php?updated=success");
            exit;


        } catch (PDOException $ex) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            if ($newPhotoPath !== "" && is_file($destination)) {
                unlink($destination);
            }

            $error = $ex->getCode() === "23000"
                ? "NIM sudah digunakan akun lain."
                : "Profil gagal diperbarui. Silakan coba lagi.";

        }

    } elseif ($newPhotoPath !== "" && is_file($destination)) {

        unlink($destination);

    }


    // PERTAHANKAN INPUT JIKA TERJADI ERROR
    $profile["name"] = $name;
    $profile["nim"] = $nim;
    $profile["study_program"] = $study;
    $profile["portfolio_url"] = $portfolio;

    if ($newPhotoPath !== "") {
        $profile["photo_path"] = $newPhotoPath;
    }

}


$initials = mb_strtoupper(
    mb_substr(trim($profile["name"] ?: "Mahasiswa"), 0, 2, "UTF-8"),
    "UTF-8"
);

$photo = !empty($profile["photo_path"])
    ? "../" . e($profile["photo_path"])
    : "";

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="id" xml:lang="id">

<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Edit Profil Saya | CareerMap</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/mahasiswa-sidebar.css" />
    <link rel="stylesheet" type="text/css" href="../assets/css/profile_mahasiswa.css" />

</head>

<body>

<div class="layout cm-layout">

    <?php
    $activePage = "profile";
    require_once __DIR__ . "/../includes/mahasiswa-sidebar.php";
    ?>


    <!-- KONTEN UTAMA -->
    <div class="main-content cm-main">


        <div class="cm-page-header">

            <h1>Edit Profil Saya</h1>

            <p>
                Ubah informasi profil yang ditampilkan kepada perusahaan.
            </p>

        </div>


        <?php if ($error): ?>

            <div class="cm-alert error">
                <?php echo e($error); ?>
            </div>

        <?php endif; ?>


        <div class="cm-edit-panel">


            <form
                method="post"
                enctype="multipart/form-data"
                class="cm-edit-card"
            >


                <div class="cm-edit-heading">

                    <h2>Edit Informasi Profil</h2>

                    <p>
                        Perbarui informasi pribadi dan tautan portofoliomu.
                    </p>

                </div>


                <!-- FORM INFORMASI PROFIL -->
                <div class="cm-edit-grid">


                    <div class="cm-field">

                        <label for="name">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="<?php echo e($profile["name"]); ?>"
                            required="required"
                        />

                    </div>


                    <div class="cm-field">

                        <label for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            value="<?php echo e($profile["email"]); ?>"
                            disabled="disabled"
                        />

                    </div>


                    <div class="cm-field">

                        <label for="nim">
                            NIM
                        </label>

                        <input
                            type="text"
                            id="nim"
                            name="nim"
                            value="<?php echo e($profile["nim"]); ?>"
                            required="required"
                        />

                    </div>


                    <div class="cm-field">

                        <label for="study_program">
                            Program Studi
                        </label>

                        <input
                            type="text"
                            id="study_program"
                            name="study_program"
                            value="<?php echo e($profile["study_program"]); ?>"
                            required="required"
                        />

                    </div>


                    <div class="cm-field full">

                        <label for="portfolio_url">
                            LinkedIn / Portofolio
                        </label>

                        <input
                            type="url"
                            id="portfolio_url"
                            name="portfolio_url"
                            placeholder="https://linkedin.com/in/nama"
                            value="<?php echo e($profile["portfolio_url"]); ?>"
                        />

                    </div>


                </div>


                <!-- FOTO PROFIL -->
                <div class="cm-photo-edit" id="foto">

                    <label>Foto Profil</label>


                    <div class="cm-photo-edit-row">


                        <div
                            class="cm-avatar cm-avatar-small"
                            id="photo-preview"
                        >

                            <?php if ($photo): ?>

                                <img
                                    src="<?php echo $photo; ?>"
                                    alt="Foto profil"
                                />

                            <?php else: ?>

                                <span><?php echo e($initials); ?></span>

                            <?php endif; ?>

                        </div>


                        <div class="cm-photo-control">

                            <label
                                for="photo"
                                class="cm-outline-button"
                            >
                                Ganti Foto
                            </label>


                            <input
                                type="file"
                                id="photo"
                                name="photo"
                                accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                hidden="hidden"
                            />


                            <small>
                                JPG / PNG • Maks. 2 MB
                            </small>


                            <span id="photo-name"></span>

                        </div>


                    </div>

                </div>


                <!-- TOMBOL -->
                <div class="cm-edit-actions">

                    <a
                        href="profile.php"
                        class="cm-button cm-button-cancel"
                    >
                        Batal
                    </a>


                    <button
                        type="submit"
                        class="cm-button cm-button-primary"
                    >
                        Simpan
                    </button>

                </div>


            </form>

        </div>


    </div>

</div>


<script type="text/javascript" src="../assets/js/edit-profile.js"></script>

</body>
</html>

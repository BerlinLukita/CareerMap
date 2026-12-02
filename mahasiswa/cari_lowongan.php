
<?php
session_start();

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "student") {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";

/* ==========================================
   HELPER
========================================== */

function e($value): string {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

$name = $_SESSION["name"] ?? "Mahasiswa";
$userId = (int) $_SESSION["user_id"];

/* ==========================================
   CSRF TOKEN
========================================== */

if (empty($_SESSION["csrf_saved_jobs"])) {
    $_SESSION["csrf_saved_jobs"] = bin2hex(random_bytes(32));
}

/* ==========================================
   SIMPAN / HAPUS LOWONGAN
========================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["saved_action"])) {

    $token = $_POST["csrf_token"] ?? "";
    $postedJobId = filter_input(INPUT_POST, "job_id", FILTER_VALIDATE_INT);
    $action = $_POST["saved_action"];

    if (
        !is_string($token) ||
        !hash_equals($_SESSION["csrf_saved_jobs"], $token)
    ) {
        $_SESSION["saved_job_notice"] = "Sesi tidak valid. Silakan coba kembali.";

    } elseif (!$postedJobId || $postedJobId <= 0) {
        $_SESSION["saved_job_notice"] = "Lowongan tidak valid.";

    } elseif (!in_array($action, ["save", "remove"], true)) {
        $_SESSION["saved_job_notice"] = "Aksi tidak valid.";

    } else {

        try {

            if ($action === "save") {

                $saveStmt = $pdo->prepare("
                    INSERT IGNORE INTO saved_jobs (student_id, job_id)
                    SELECT :student_id, j.id
                    FROM job_vacancies j
                    WHERE j.id = :job_id
                    AND j.status = 'published'
                ");

                $saveStmt->execute([
                    ":student_id" => $userId,
                    ":job_id" => $postedJobId
                ]);

                $_SESSION["saved_job_notice"] = $saveStmt->rowCount() > 0
                    ? "Lowongan berhasil disimpan."
                    : "Lowongan sudah tersimpan atau tidak tersedia.";

            } elseif ($action === "remove") {

                $removeStmt = $pdo->prepare("
                    DELETE FROM saved_jobs
                    WHERE student_id = :student_id
                    AND job_id = :job_id
                ");

                $removeStmt->execute([
                    ":student_id" => $userId,
                    ":job_id" => $postedJobId
                ]);

                $_SESSION["saved_job_notice"] = "Lowongan dihapus dari simpanan.";
            }

        } catch (PDOException $ex) {

            error_log("Saved jobs error: " . $ex->getMessage());

            $_SESSION["saved_job_notice"] =
                "Tidak dapat memperbarui daftar simpanan. Pastikan profil mahasiswa sudah tersedia.";
        }
    }

    $queryString = $_SERVER["QUERY_STRING"] ?? "";

    header(
        "Location: cari_lowongan.php" .
        ($queryString !== "" ? "?" . $queryString : "")
    );

    exit;
}

/* ==========================================
   NOTIFIKASI
========================================== */

$savedNotice = $_SESSION["saved_job_notice"] ?? "";
unset($_SESSION["saved_job_notice"]);

/* ==========================================
   DAFTAR LOWONGAN TERSIMPAN
========================================== */

$savedStmt = $pdo->prepare("
    SELECT job_id
    FROM saved_jobs
    WHERE student_id = :student_id
");

$savedStmt->execute([
    ":student_id" => $userId
]);

$savedJobIds = array_map(
    "intval",
    $savedStmt->fetchAll(PDO::FETCH_COLUMN)
);

/* ==========================================
   FILTER PENCARIAN
========================================== */

$keyword = trim($_GET["keyword"] ?? "");
$type = trim($_GET["type"] ?? "");
$category = trim($_GET["category"] ?? "");

$allowedDistances = [5, 10, 25, 50];

$distance = (int)($_GET["distance"] ?? 10);

if (!in_array($distance, $allowedDistances, true)) {
    $distance = 10;
}

/* ==========================================
   DATA KATEGORI
========================================== */

$categoryStmt = $pdo->query("
    SELECT category_name
    FROM job_categories
    ORDER BY category_name
");

$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);

/* ==========================================
   QUERY LOWONGAN
========================================== */

$where = ["j.status = 'published'"];
$params = [];

if ($keyword !== "") {

    $where[] = "(
        j.title LIKE :keyword_title
        OR j.description LIKE :keyword_description
        OR j.department LIKE :keyword_department
        OR cp.company_name LIKE :keyword_company
        OR j.location LIKE :keyword_location
        OR jc.category_name LIKE :keyword_category
    )";

    $searchKeyword = "%" . $keyword . "%";

    $params["keyword_title"] = $searchKeyword;
    $params["keyword_description"] = $searchKeyword;
    $params["keyword_department"] = $searchKeyword;
    $params["keyword_company"] = $searchKeyword;
    $params["keyword_location"] = $searchKeyword;
    $params["keyword_category"] = $searchKeyword;
}

if ($type !== "") {
    $where[] = "j.job_type = :job_type";
    $params["job_type"] = $type;
}

if ($category !== "") {
    $where[] = "jc.category_name = :category";
    $params["category"] = $category;
}

$sql = "
    SELECT
        j.id,
        j.title AS position,
        cp.company_name AS company,
        j.location,
        j.latitude,
        j.longitude,
        j.job_type AS type,
        jc.category_name AS category,
        cp.logo_path

    FROM job_vacancies j

    INNER JOIN company_profiles cp
        ON cp.user_id = j.company_id

    INNER JOIN job_categories jc
        ON jc.id = j.category_id

    WHERE " . implode(" AND ", $where) . "

    ORDER BY
        j.published_at DESC,
        j.created_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$filteredJobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ==========================================
   URL FILTER JARAK
========================================== */

function distanceUrl($value, $keyword, $type, $category): string {

    return "?" . http_build_query([
        "keyword" => $keyword,
        "type" => $type,
        "category" => $category,
        "distance" => $value
    ]);
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="id" xml:lang="id">

<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Cari Lowongan | CareerMap</title>

    <!-- CSS HALAMAN -->
    <link rel="stylesheet" type="text/css" href="../assets/css/cari-lowongan.css" />

    <!-- CSS SIDEBAR BERSAMA -->
    <link rel="stylesheet" type="text/css" href="../assets/css/mahasiswa-sidebar.css" />

    <!-- LEAFLET CSS -->
    <link
        rel="stylesheet"
        type="text/css"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin="anonymous"
    />

    <style type="text/css">
        #career-map {
            width: 100%;
            height: 380px;
            min-height: 300px;
            border-radius: 12px;
            z-index: 1;
        }

        .map-container {
            min-width: 0;
        }

        .map-help {
            padding: 10px 12px;
            font-size: 12px;
            color: #7589A7;
            background: #ffffff;
        }
    </style>

</head>

<body>

<div class="layout">

    <!-- =================================
         SIDEBAR MAHASISWA
    ================================== -->

    <?php
    $activePage = "cari_lowongan";
    require_once __DIR__ . "/../includes/mahasiswa-sidebar.php";
    ?>


    <!-- =================================
         MAIN CONTENT
    ================================== -->

    <div class="main-content">

        <!-- NOTIFIKASI SIMPANAN -->

        <?php if ($savedNotice !== ""): ?>

            <div class="saved-notice">
                <?php echo e($savedNotice); ?>
            </div>

        <?php endif; ?>


        <!-- HEADER -->

        <div class="page-header">

            <div>

                <h1>Cari Lowongan</h1>

                <p>
                    Temukan peluang kerja dan magang berdasarkan minat serta lokasi.
                </p>

            </div>

        </div>


        <!-- =================================
             SEARCH FILTER
        ================================== -->

        <div class="search-section">

            <form
                method="get"
                action="cari_lowongan.php"
                class="search-form"
            >

                <!-- KATA KUNCI -->

                <div class="form-group">

                    <label for="keyword">
                        Kata kunci
                    </label>

                    <input
                        type="text"
                        id="keyword"
                        name="keyword"
                        placeholder="Posisi, keahlian, atau perusahaan..."
                        value="<?php echo e($keyword); ?>"
                    />

                </div>


                <!-- TIPE PEKERJAAN -->

                <div class="form-group">

                    <label for="type">
                        Tipe pekerjaan
                    </label>

                    <select name="type" id="type">

                        <option value="">Semua Tipe</option>

                        <option
                            value="Magang"
                            <?php echo $type === "Magang" ? 'selected="selected"' : ""; ?>
                        >
                            Magang
                        </option>

                        <option
                            value="Full-time"
                            <?php echo $type === "Full-time" ? 'selected="selected"' : ""; ?>
                        >
                            Full-time
                        </option>

                        <option
                            value="Part-time"
                            <?php echo $type === "Part-time" ? 'selected="selected"' : ""; ?>
                        >
                            Part-time
                        </option>

                    </select>

                </div>


                <!-- KATEGORI -->

                <div class="form-group">

                    <label for="category">
                        Kategori
                    </label>

                    <select name="category" id="category">

                        <option value="">Semua Kategori</option>

                        <?php foreach ($categories as $cat): ?>

                            <option
                                value="<?php echo e($cat["category_name"]); ?>"
                                <?php echo $category === $cat["category_name"] ? 'selected="selected"' : ""; ?>
                            >
                                <?php echo e($cat["category_name"]); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <button type="submit" class="search-button">
                    Cari
                </button>

            </form>

        </div>


        <!-- =================================
             LOCATION SECTION
        ================================== -->

        <div class="location-section">

            <div class="location-icon">
                ⌖
            </div>

            <div class="location-information">

                <h2>Cari Lowongan di Sekitarmu</h2>

                <p>
                    Gunakan lokasi perangkatmu untuk menemukan perusahaan
                    dan lowongan terdekat.
                </p>

                <span id="location-status">
                    Lokasi belum diaktifkan • Kamu juga bisa memilih lokasi secara manual.
                </span>

            </div>

            <button
                type="button"
                class="location-button"
                id="location-button"
            >
                Gunakan Lokasi Saya
            </button>

        </div>


        <!-- =================================
             RESULT SECTION
        ================================== -->

        <div class="result-section">

            <div class="result-heading">

                <div>

                    <h2>Hasil Lowongan Terdekat</h2>

                    <p>
                        Atur jarak pencarian dari lokasimu.
                    </p>

                </div>

            </div>


            <!-- FILTER JARAK -->

            <div class="filter-toolbar">

                <div class="distance-filter">

                    <span class="distance-label">
                        Jarak
                    </span>

                    <?php foreach ($allowedDistances as $km): ?>

                        <a
                            href="<?php echo e(distanceUrl($km, $keyword, $type, $category)); ?>"
                            class="distance-button <?php echo $distance === $km ? "active" : ""; ?>"
                        >
                            <?php echo $km; ?> km
                        </a>

                    <?php endforeach; ?>

                </div>


                <button
                    type="button"
                    class="map-toggle"
                    id="map-toggle"
                >
                    Sembunyikan Peta
                </button>

            </div>


            <!-- =================================
                 MAP AND JOB LIST
            ================================== -->

            <div class="results-layout" id="results-layout">


                <!-- PETA -->

                <div class="map-container" id="map-container">

                    <div
                        id="career-map"
                        role="application"
                        aria-label="Peta lokasi mahasiswa dan lowongan"
                    ></div>

                    <div class="map-help">
                        Peta OpenStreetMap. Tekan "Gunakan Lokasi Saya"
                        untuk menampilkan posisi perangkat dan lowongan terdekat.
                    </div>

                    <p
                        id="map-message"
                        class="map-caption"
                        style="position:static; padding:10px 12px;"
                    >
                        Peta siap. Izinkan akses lokasi untuk melihat posisi kamu.
                    </p>

                    <p
                        id="coordinate-display"
                        style="font-size:12px; padding:0 12px;"
                    ></p>

                </div>


                <!-- DAFTAR LOWONGAN -->

                <div class="nearby-jobs">

                    <div class="nearby-header">

                        <h2>Lowongan di Sekitarmu</h2>

                        <p>
                            <?php echo count($filteredJobs); ?>
                            peluang ditemukan dalam radius
                            <?php echo $distance; ?> km
                        </p>

                    </div>


                    <div class="job-list">

                        <?php if (count($filteredJobs) > 0): ?>

                            <?php foreach ($filteredJobs as $job): ?>

                                <?php
                                $jobId = (int) $job["id"];

                                $isSaved = in_array(
                                    $jobId,
                                    $savedJobIds,
                                    true
                                );
                                ?>

                                <div
                                    class="job-item"
                                    data-job-id="<?php echo $jobId; ?>"
                                    data-lat="<?php echo e($job["latitude"]); ?>"
                                    data-lng="<?php echo e($job["longitude"]); ?>"
                                >

                                    <div class="job-detail">

                                        <h3>
                                            <?php echo e($job["position"]); ?>
                                        </h3>

                                        <p>
                                            <?php echo e($job["company"]); ?>
                                            •
                                            <?php echo e($job["location"]); ?>
                                        </p>

                                        <span class="job-type <?php echo $job["type"] === "Full-time" ? "fulltime" : "internship"; ?>">
                                            <?php echo e($job["type"]); ?>
                                        </span>

                                        <small
                                            class="distance-result"
                                            style="display:block; margin-top:7px; color:#21834c;"
                                        ></small>

                                    </div>


                                    <!-- TOMBOL SIMPAN DAN DETAIL -->

                                    <div class="job-item-actions">

                                        <form
                                            method="post"
                                            action="cari_lowongan.php<?php echo !empty($_SERVER["QUERY_STRING"]) ? "?" . e($_SERVER["QUERY_STRING"]) : ""; ?>"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?php echo e($_SESSION["csrf_saved_jobs"]); ?>"
                                            />

                                            <input
                                                type="hidden"
                                                name="job_id"
                                                value="<?php echo $jobId; ?>"
                                            />

                                            <button
                                                type="submit"
                                                name="saved_action"
                                                value="<?php echo $isSaved ? "remove" : "save"; ?>"
                                                class="save-job-button <?php echo $isSaved ? "is-saved" : ""; ?>"
                                                aria-label="<?php echo $isSaved ? "Hapus dari simpanan" : "Simpan lowongan"; ?>"
                                                title="<?php echo $isSaved ? "Tersimpan - klik untuk menghapus" : "Simpan lowongan"; ?>"
                                            >

                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M6 4.75A2.75 2.75 0 0 1 8.75 2h6.5A2.75 2.75 0 0 1 18 4.75V22l-6-3.8L6 22V4.75Z" />
                                                </svg>

                                            </button>

                                        </form>


                                        <a
                                            href="detail_lowongan.php?id=<?php echo $jobId; ?>"
                                            class="job-detail-button"
                                        >
                                            Detail →
                                        </a>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <!-- EMPTY STATE -->

                            <div class="empty-state">

                                <div class="empty-icon">
                                    ⌕
                                </div>

                                <h3>Lowongan tidak ditemukan</h3>

                                <p>
                                    Coba ubah kata kunci, kategori,
                                    tipe pekerjaan, atau jarak pencarian.
                                </p>

                                <a href="cari_lowongan.php">
                                    Reset Pencarian
                                </a>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- =========================================
     LEAFLET JAVASCRIPT
========================================= -->

<script
    type="text/javascript"
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
    crossorigin="anonymous"
></script>


<script type="text/javascript" src="../assets/js/cari-lowongan.js"></script>

</body>
</html>

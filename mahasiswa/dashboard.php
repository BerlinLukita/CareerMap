
<?php
session_start();

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "student") {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

$userId = (int) $_SESSION["user_id"];

$userStmt = $pdo->prepare("
    SELECT u.name, u.email, sp.nim, sp.study_program, sp.photo_path, sp.cv_path, sp.portfolio_url
    FROM users u
    LEFT JOIN student_profiles sp ON sp.user_id = u.id
    WHERE u.id = :id AND u.role = 'student'
    LIMIT 1
");
$userStmt->execute(["id" => $userId]);
$student = $userStmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    session_destroy();
    header("Location: ../auth/login.php");
    exit;
}

$_SESSION["name"] = $student["name"];
$name = e($student["name"]);
$initial = strtoupper(mb_substr($student["name"], 0, 1));
$photo = !empty($student["photo_path"]) ? "../" . ltrim($student["photo_path"], "/\\") : "";

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE student_id = ?");
$countStmt->execute([$userId]);
$totalApplications = (int) $countStmt->fetchColumn();

$processStmt = $pdo->prepare("
    SELECT COUNT(*) FROM applications
    WHERE student_id = ? AND status IN ('submitted','under_review')
");
$processStmt->execute([$userId]);
$inProcessCount = (int) $processStmt->fetchColumn();

$interviewStmt = $pdo->prepare("
    SELECT COUNT(*) FROM applications
    WHERE student_id = ? AND status = 'interview'
");
$interviewStmt->execute([$userId]);
$interviewCount = (int) $interviewStmt->fetchColumn();

// Belum ada tabel pencatatan kunjungan lowongan pada database.
$viewsCount = 0;

$jobsStmt = $pdo->prepare("
    SELECT j.id, j.title, j.job_type, j.location, cp.company_name
    FROM job_vacancies j
    INNER JOIN company_profiles cp ON cp.user_id = j.company_id
    WHERE j.status = 'published'
    ORDER BY j.published_at DESC, j.created_at DESC
    LIMIT 3
");
$jobsStmt->execute();
$recommendedJobs = $jobsStmt->fetchAll(PDO::FETCH_ASSOC);

$profileFields = [
    !empty($student["name"]),
    !empty($student["email"]),
    !empty($student["nim"]),
    !empty($student["study_program"]),
    !empty($student["cv_path"]),
    !empty($student["portfolio_url"])
];

$profileCompletion = (int) round(
    count(array_filter($profileFields)) / count($profileFields) * 100
);

$cvFileName = !empty($student["cv_path"])
    ? basename($student["cv_path"])
    : "";
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml"
      lang="id"
      xml:lang="id">

<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Dashboard Mahasiswa | CareerMap</title>

    <link
        rel="stylesheet"
        type="text/css"
        href="../assets/css/dashboard-mahasiswa.css"
    />

    <link
        rel="stylesheet"
        type="text/css"
        href="../assets/css/mahasiswa-sidebar.css"
    />

</head>

<body>

<div class="layout">

    <?php
    $activePage = 'dashboard';
    require_once __DIR__ . "/../includes/mahasiswa-sidebar.php";
    ?>

    <div class="main-content">

        <!-- HEADER -->

        <div class="page-header">

            <div>

                <h1>Halo, <?php echo $name; ?>! 👋</h1>

                <p>
                    Temukan peluang karier yang sesuai dengan minat
                    dan kemampuanmu.
                </p>

            </div>

            <div class="user-avatar">

                <?php if ($photo !== ""): ?>

                    <img
                        src="<?php echo e($photo); ?>"
                        alt="Foto profil <?php echo $name; ?>"
                        style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block;"
                    />

                <?php else: ?>

                    <?php echo $initial; ?>

                <?php endif; ?>

            </div>

        </div>


        <!-- SEARCH -->

        <div class="search-box">

            <h3>CARI LOWONGAN</h3>

            <form action="cari_lowongan.php" method="GET" class="search-form">

                <input
                    type="text"
                    name="keyword"
                    placeholder="Cari posisi, keahlian, atau perusahaan..."
                />

                <select name="location">

                    <option value="">Semua Lokasi</option>

                    <option value="Yogyakarta">Yogyakarta</option>

                    <option value="Jakarta">Jakarta</option>

                    <option value="Remote">Remote</option>

                </select>

                <select name="type">

                    <option value="">Tipe Pekerjaan</option>

                    <option value="Magang">Magang</option>

                    <option value="Full-time">Full-time</option>

                    <option value="Part-time">Part-time</option>

                </select>

                <button type="submit">Cari Lowongan</button>

            </form>

        </div>


        <!-- STATISTICS -->

        <div class="statistics">

            <div class="stat-card">

                <h2><?php echo (int)$viewsCount; ?></h2>

                <p>Lowongan dilihat</p>

            </div>


            <div class="stat-card">

                <h2><?php echo (int)$totalApplications; ?></h2>

                <p>Lamaran terkirim</p>

            </div>


            <div class="stat-card">

                <h2><?php echo (int)$inProcessCount; ?></h2>

                <p>Dalam proses</p>

            </div>


            <div class="stat-card">

                <h2><?php echo (int)$interviewCount; ?></h2>

                <p>Interview</p>

            </div>

        </div>


        <!-- RECOMMENDATION -->

        <div class="content-grid">

            <div class="recommendations">

                <div class="section-header">

                    <h2>Rekomendasi untukmu</h2>

                    <a href="cari_lowongan.php">
                        Lihat semua →
                    </a>

                </div>


                <?php if (!empty($recommendedJobs)): ?>

                    <?php foreach ($recommendedJobs as $job): ?>

                        <div class="job-card">

                            <div class="company-logo blue-logo">

                                <?php echo e(mb_substr($job["company_name"], 0, 1)); ?>

                            </div>


                            <div class="job-info">

                                <h3>
                                    <?php echo e($job["title"]); ?>
                                </h3>

                                <p>
                                    <?php echo e($job["company_name"]); ?>
                                    &#8226;
                                    <?php echo e($job["location"]); ?>
                                </p>

                                <span class="badge <?php echo $job["job_type"] === "Full-time" ? "fulltime" : "internship"; ?>">

                                    <?php echo e($job["job_type"]); ?>

                                </span>

                            </div>


                            <a
                                href="detail_lowongan.php?id=<?php echo (int)$job["id"]; ?>"
                                class="detail-button"
                            >
                                Lihat Detail →
                            </a>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>Belum ada lowongan yang dipublikasikan.</p>

                <?php endif; ?>

            </div>


            <!-- PROFILE PANEL -->

            <div class="profile-panel">

                <div class="profile-card">

                    <h3>Lengkapi Profil</h3>

                    <p class="percentage">
                        Profilmu <?php echo (int)$profileCompletion; ?>% lengkap
                    </p>

                    <div class="progress">

                        <div
                            class="progress-value"
                            style="width: <?php echo (int)$profileCompletion; ?>%;"
                        ></div>

                    </div>

                    <h4>Tingkatkan peluang dilirik</h4>

                    <p class="profile-description">
                        Tambahkan portofolio dan CV
                    </p>

                    <h3 class="document-title">Dokumen Karier</h3>

                    <div class="document">

                        <?php echo $cvFileName ? e($cvFileName) : "CV belum diunggah"; ?>

                    </div>

                    <a href="profile.php" class="edit-button">
                        Edit Profil
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>

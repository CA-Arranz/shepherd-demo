declare(strict_types=1);
<?php
require_once __DIR__ . '/config.php';

/*
    Very simple fake "logged in" demo user.
    In a real app, this would come from your login/session system.
*/
$username = 'demo_user';

$stmt = $pdo->prepare('SELECT id, username, tour_completed FROM users WHERE username = ? LIMIT 1');
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!$user) {
    $insert = $pdo->prepare('INSERT INTO users (username, tour_completed) VALUES (?, 0)');
    $insert->execute([$username]);

    $stmt->execute([$username]);
    $user = $stmt->fetch();
}

$userId = (int)$user['id'];
$tourCompleted = (int)$user['tour_completed'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shepherd.js PHP Demo</title>

    <!-- Shepherd official CSS include pattern -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/shepherd.js@latest/dist/css/shepherd.css">

    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar" id="topbar">
        <div>
            <h1>Demo Dashboard</h1>
            <p class="sub">PHP + MySQL + Shepherd.js guided tour</p>
        </div>

        <div class="topbar-actions">
            <button id="startTourBtn" class="btn btn-primary" type="button">Start Tour</button>
            <button id="resetTourBtn" class="btn btn-secondary" type="button">Reset Tour</button>
        </div>
    </header>

    <div class="layout">
        <aside class="sidebar" id="sidebar">
            <h2>Navigation</h2>
            <nav>
                <a href="#" class="nav-link active" id="navDashboard">Dashboard</a>
                <a href="#" class="nav-link" id="navProjects">Projects</a>
                <a href="#" class="nav-link" id="navReports">Reports</a>
                <a href="#" class="nav-link" id="navSettings">Settings</a>
            </nav>
        </aside>

        <main class="content">
            <section class="hero card" id="welcomeCard">
                <h2>Welcome back, <?php echo htmlspecialchars($user['username']); ?></h2>
                <p>
                    This is a small demo page that shows how to build a website tour.
                    The tour can auto-run once for a user, and PHP/MySQL can remember whether they completed it.
                </p>
            </section>

            <section class="cards">
                <article class="card" id="projectCard">
                    <h3>Projects</h3>
                    <p>View current project activity.</p>
                    <button class="btn btn-primary" id="newProjectBtn" type="button">New Project</button>
                </article>

                <article class="card" id="reportCard">
                    <h3>Reports</h3>
                    <p>See analytics and generated reports.</p>
                    <button class="btn btn-secondary" id="viewReportsBtn" type="button">Open Reports</button>
                </article>

                <article class="card" id="helpCard">
                    <h3>Help</h3>
                    <p>Run the tour again any time.</p>
                    <button class="btn btn-secondary" id="helpTourBtn" type="button">Show Help Tour</button>
                </article>
            </section>

            <section class="card" id="tableCard">
                <h3>Recent Items</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Item</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Website Setup</td>
                            <td>Done</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Tour Integration</td>
                            <td>In Progress</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>User Testing</td>
                            <td>Pending</td>
                        </tr>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

    <script>
        window.APP_CONFIG = {
            userId: <?php echo json_encode($userId); ?>,
            tourCompleted: <?php echo json_encode($tourCompleted); ?>
        };
    </script>

    <!-- Shepherd official JS include pattern -->
    <script src="https://cdn.jsdelivr.net/npm/shepherd.js@latest/dist/js/shepherd.min.js"></script>
    <script src="assets/app.js"></script>
</body>
</html>
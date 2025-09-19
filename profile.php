<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$userId = $_GET['user'] ?? null;

if ($userId != $_SESSION['user']['id']) {
    echo "Unauthorized access.";
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>User Profile</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            background: #f8f9fa;
        }

        .profile-card {
            border: none;
            border-radius: 1rem;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
        }

        .card-header {
            border-radius: 1rem 1rem 0 0;
        }

        .info-icon {
            width: 1.5em;
            height: 1.5em;
        }

        .logout-btn {
            width: 100%;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card profile-card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h3><i class="bi bi-person-circle me-2"></i>User Profile</h3>
                </div>
                <div class="card-body text-center p-4">

                    <!-- Avatar -->
                    <img src="https://via.placeholder.com/120x120.png?text=User" alt="Profile Picture" class="profile-avatar mb-3" />

                    <h4 class="mb-1"><?php echo htmlspecialchars($user['name']); ?></h4>
                    <p class="text-muted mb-4"><?php echo htmlspecialchars($user['email']); ?></p>

                    <!-- User Info -->
                    <div class="text-start mt-4">
                        <h5 class="mb-3"><i class="bi bi-info-circle me-2"></i>Personal Information</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <i class="bi bi-envelope-fill me-2 text-primary"></i>
                                <strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?>
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-person-badge-fill me-2 text-primary"></i>
                                <strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?>
                            </li>
                            <!-- Add more fields as needed -->
                        </ul>
                    </div>

                    <!-- Actions -->
                    <div class="mt-4">
                        <a href="logout.php" class="btn btn-danger logout-btn">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

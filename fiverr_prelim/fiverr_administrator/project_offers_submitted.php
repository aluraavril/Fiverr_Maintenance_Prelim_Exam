<?php require_once 'classloader.php'; ?>
<?php
// --- Access control
if (!$userObj->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

// if ($userObj->isAdmin()) {
//     header("Location: ../fiverr_admin/index.php");
//     exit;
// }

// if ($userObj->isFreelancer()) {
//     header("Location: ../freelancer/index.php");
//     exit;
// }

// --- Get current user id (client)
$user_id = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Your Submitted Offers</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <style>
        body {
            font-family: "Arial";
        }

        .card {
            border-radius: 8px;
        }

        .small-muted {
            font-size: .9rem;
            color: #6c757d;
        }
    </style>
</head>

<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container-fluid">
        <div class="display-4 mt-4 text-center">
            Hello, <span class="text-success"><?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?></span>!
        </div>
        <h4 class="text-center mb-4">Here are the project offers you submitted.</h4>

        <div class="row justify-content-center">
            <div class="col-md-10">
                <?php
                $offers_to_show = [];

                if (isset($offerObj) && method_exists($offerObj, 'getOffers')) {
                    $all_offers = $offerObj->getOffers() ?: [];
                    foreach ($all_offers as $o) {
                        if ((isset($o['user_id']) && (int)$o['user_id'] === $user_id)
                            || (isset($o['offers.user_id']) && (int)$o['offers.user_id'] === $user_id)
                        ) {
                            $offers_to_show[] = $o;
                        }
                    }
                } else {
                    echo '<div class="alert alert-warning">Internal: offer service not available. Please check classloader.php</div>';
                }

                if (!empty($offers_to_show)):
                    foreach ($offers_to_show as $offer):
                        $offer_user_id = $offer['user_id'] ?? ($offer['offers.user_id'] ?? '');
                        $username = $offer['username'] ?? ($offer['fiverr_clone_users.username'] ?? 'Unknown');
                        $date_added = $offer['offer_date_added'] ?? ($offer['date_added'] ?? '');
                        $description = $offer['description'] ?? '';
                        $proposal_id = $offer['proposal_id'] ?? '';
                ?>
                        <div class="card shadow mb-4">
                            <div class="card-body">
                                <!-- Proposal by (freelancer) -->
                                <p class="mb-3">
                                    <strong>Proposal by:</strong>
                                    <a href="other_profile_view.php?user_id=<?php echo urlencode($offer_user_id); ?>">
                                        <?php echo htmlspecialchars($username); ?>
                                    </a>
                                </p>

                                <!-- Offer date -->
                                <?php if (!empty($date_added)): ?>
                                    <p class="mb-3">
                                        <strong>You made an offer at:</strong> <?php echo htmlspecialchars($date_added); ?>
                                    </p>
                                <?php endif; ?>

                                <!-- Offer Context (client's offer description) -->
                                <p class="mb-3">
                                    <strong>Offer Context:</strong>
                                    <?php echo nl2br(htmlspecialchars($description)); ?>
                                </p>

                                <!-- View Proposal button -->
                                <?php if (!empty($proposal_id)): ?>
                                    <a href="index.php" class="btn btn-sm btn-primary">
                                        View Proposal
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                    <?php
                    endforeach;
                else:
                    ?>
                    <div class="alert alert-info">You haven't submitted any offers yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>
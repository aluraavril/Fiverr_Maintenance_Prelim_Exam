<?php require_once 'classloader.php'; ?>
<?php
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
  exit;
}
if ($userObj->isClient()) {
  header("Location: ../client/index.php");
}
if ($userObj->isFreelancer()) {
  header("Location: ../freelancer/index.php");
}

$allCategories = $categoryObj->getCategories();
$selectedCategoryId = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
$subcategories = $selectedCategoryId ? $subcategoryObj->getSubcategoriesByCategory($selectedCategoryId) : [];
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body {
      font-family: "Arial", sans-serif;
      background-color: #f4f6f9;
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .card-header {
      background: #fff;
      border-bottom: 1px solid #eee;
      font-weight: bold;
      font-size: 1.2rem;
      color: #007bff;
    }

    .btn {
      border-radius: 8px;
    }

    .form-control,
    .btn {
      height: 45px;
    }

    .inline-message h5 {
      font-weight: normal;
    }

    .table th {
      background: #f8f9fa;
    }
  </style>
</head>

<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container-fluid mt-4">
    <div class="text-center">
      <h1 class="display-4 mb-1">Hello, <span class="text-success"><?= $_SESSION['username']; ?></span>!</h1>
      <p class="lead text-muted"> Manage categories & Subcategories</p>
    </div>

    <!-- Inline message -->
    <div class="text-center inline-message">
      <?php
      if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
        echo "<h5 style='color:" . ($_SESSION['status'] == "200" ? "green" : "red") . "'>{$_SESSION['message']}</h5>";
        unset($_SESSION['message']);
        unset($_SESSION['status']);
      }
      ?>
    </div>

    <div class="row mt-4">
      <!-- LEFT SIDE -->
      <div class="col-lg-5">
        <div class="card mb-4">
          <div class="card-header">➕ Add New Category</div>
          <div class="card-body">
            <form action="core/handleForms.php" method="POST">
              <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="category_name" class="form-control" placeholder="e.g. Web Development" required>
              </div>
              <button type="submit" name="insertCategoryBtn" class="btn btn-primary btn-block">
                Create Category
              </button>
            </form>
          </div>
        </div>

        <div class="card">
          <div class="card-header">➕ Add New Subcategory</div>
          <div class="card-body">
            <form action="core/handleForms.php" method="POST">
              <div class="form-group">
                <label>Select Category</label>
                <select name="category_id" class="form-control" required>
                  <option value="">Select</option>
                  <?php foreach ($allCategories as $cat): ?>
                    <option value="<?= $cat['category_id']; ?>"><?= $cat['category_name']; ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label>Subcategory Name</label>
                <input type="text" name="subcategory_name" class="form-control" placeholder="e.g. Frontend" required>
              </div>
              <button type="submit" name="insertSubcategoryBtn" class="btn btn-success btn-block">
                Create Subcategory
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- RIGHT SIDE -->
      <div class="col-lg-7">
        <div class="card">
          <div class="card-header">All Categories</div>
          <div class="card-body">

            <!-- Filter -->
            <form method="GET" action="categories.php" class="form-inline mb-3 align-items-center">
              <label for="filter_category_id" class="mr-2 font-weight-bold text-secondary mb-0">Filter:</label>
              <select id="filter_category_id" name="category_id" class="form-control form-control-sm mr-3" style="min-width: 200px;">
                <option value="0" <?= $selectedCategoryId === 0 ? 'selected' : ''; ?>>Show All</option>
                <?php foreach ($allCategories as $cat): ?>
                  <option value="<?= htmlspecialchars($cat['category_id']); ?>" <?= $selectedCategoryId === intval($cat['category_id']) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($cat['category_name']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <button type="submit" class="btn btn-sm btn-primary mr-2 px-4" style="height: 34px;">Apply</button>
              <?php if ($selectedCategoryId > 0): ?>
                <a href="categories.php" class="btn btn-sm btn-outline-secondary px-5" style="height: 34px; min-width: 90px; display: inline-flex; align-items: center; justify-content: center;">
                  Reset
                </a>
              <?php endif; ?>
            </form>

            <!-- Categories/Subcategories Table -->
            <?php if ($selectedCategoryId > 0):
              $category = $categoryObj->getCategoryById($selectedCategoryId);
              $subcategories = $subcategoryObj->getSubcategoriesByCategory($selectedCategoryId); ?>
              <h5 class="mb-3 text-primary font-weight-bold">Subcategories under <span class="text-dark"><?= htmlspecialchars($category['category_name']); ?></span></h5>
              <?php if (!empty($subcategories)): ?>
                <div class="table-responsive">
                  <table class="table table-hover table-bordered mb-0">
                    <thead>
                      <tr>
                        <th style="width: 60px;">#</th>
                        <th>Subcategory Name</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($subcategories as $i => $sub): ?>
                        <tr>
                          <td><?= $i + 1; ?></td>
                          <td><?= htmlspecialchars($sub['subcategory_name']); ?></td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              <?php else: ?>
                <div class="alert alert-warning text-center mb-0">No subcategories found for this category.</div>
              <?php endif; ?>
            <?php else: ?>
              <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                  <thead>
                    <tr>
                      <th style="width: 60px;">#</th>
                      <th>Category</th>
                      <th style="width: 130px;">Subcategories</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($allCategories as $i => $cat):
                      $count = count($subcategoryObj->getSubcategoriesByCategory($cat['category_id'])); ?>
                      <tr>
                        <td><?= $i + 1; ?></td>
                        <td><?= htmlspecialchars($cat['category_name']); ?></td>
                        <td style="font-weight: 600; font-size: 1rem; color: #212529;">
                          <?= $count; ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>
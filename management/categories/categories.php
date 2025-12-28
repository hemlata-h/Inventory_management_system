<?php
include __DIR__ . '/../header.php';
// include __DIR__ . '/../sidebar.php';
?>

<div class="container-fluid">
  <div class="row">

    <!-- Categories Table -->
    <div class="col-md-8">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">
            <i class="bi bi-tags me-2"></i> Categories List
          </h5>
        </div>

        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>Category ID</th>
                <th>Category Name</th>
                <th>Description</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>
              <!-- Sample Row -->
              <tr>
                <td>C001</td>
                <td>Electronics</td>
                <td>Electronic devices and accessories</td>
                <td>
                  <button class="btn btn-sm btn-warning">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <button class="btn btn-sm btn-danger">
                    <i class="bi bi-trash"></i>
                  </button>
                </td>
              </tr>

              <!-- Empty State -->
              <!--
              <tr>
                <td colspan="4" class="text-center text-muted">
                  No categories available
                </td>
              </tr>
              -->
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Add Category Form -->
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
          <h5 class="mb-0">
            <i class="bi bi-plus-circle me-2"></i> Add New Category
          </h5>
        </div>

        <div class="card-body">
          <form method="POST" action="add-category.php">

            <div class="mb-3">
              <label class="form-label">Category ID</label>
              <input type="text" name="category_id" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Category Name</label>
              <input type="text" name="category_name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-success w-100">
              <i class="bi bi-plus-lg"></i> Add Category
            </button>

          </form>
        </div>
      </div>
    </div>

  </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>

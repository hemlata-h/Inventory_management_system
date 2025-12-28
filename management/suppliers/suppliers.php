<?php
include __DIR__ . '/../header.php';
// include __DIR__ . '/../sidebar.php';
?>

<div class="container-fluid">
  <div class="row">

    <!-- Suppliers Table -->
    <div class="col-md-8">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">
            <i class="bi bi-truck me-2"></i> Suppliers List
          </h5>
        </div>

        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>Supplier ID</th>
                <th>Supplier Name</th>
                <th>Contact Person</th>
                <th>Phone</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>
              <!-- Sample Row -->
              <tr>
                <td>S001</td>
                <td>ABC Distributors</td>
                <td>Ramesh Kumar</td>
                <td>9876543210</td>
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
                <td colspan="5" class="text-center text-muted">
                  No suppliers available
                </td>
              </tr>
              -->
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Add Supplier Form -->
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
          <h5 class="mb-0">
            <i class="bi bi-plus-circle me-2"></i> Add New Supplier
          </h5>
        </div>

        <div class="card-body">
          <form method="POST" action="add-supplier.php">

            <div class="mb-3">
              <label class="form-label">Supplier ID</label>
              <input type="text" name="supplier_id" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Supplier Name</label>
              <input type="text" name="supplier_name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Contact Person</label>
              <input type="text" name="contact_person" class="form-control">
            </div>

            <div class="mb-3">
              <label class="form-label">Phone Number</label>
              <input type="text" name="phone" class="form-control">
            </div>

            <button type="submit" class="btn btn-success w-100">
              <i class="bi bi-plus-lg"></i> Add Supplier
            </button>

          </form>
        </div>
      </div>
    </div>

  </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>

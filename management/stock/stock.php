<?php
include __DIR__ . '/../header.php';
// include __DIR__ . '/../sidebar.php';
?>

<div class="container-fluid">
  <div class="row">

    <!-- Stock History Table -->
    <div class="col-md-8">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">
            <i class="bi bi-arrow-left-right me-2"></i> Stock IN / OUT History
          </h5>
        </div>

        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>Date</th>
                <th>Product</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Remarks</th>
              </tr>
            </thead>

            <tbody>
              <!-- Sample Row -->
              <tr>
                <td>2025-01-10</td>
                <td>Wireless Mouse</td>
                <td>
                  <span class="badge bg-success">IN</span>
                </td>
                <td>20</td>
                <td>New stock arrival</td>
              </tr>

              <tr>
                <td>2025-01-12</td>
                <td>Wireless Mouse</td>
                <td>
                  <span class="badge bg-danger">OUT</span>
                </td>
                <td>5</td>
                <td>Sold items</td>
              </tr>

              <!-- Empty State -->
              <!--
              <tr>
                <td colspan="5" class="text-center text-muted">
                  No stock transactions found
                </td>
              </tr>
              -->
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Stock IN / OUT Form -->
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
          <h5 class="mb-0">
            <i class="bi bi-plus-circle me-2"></i> Update Stock
          </h5>
        </div>

        <div class="card-body">
          <form method="POST" action="add-stock.php">

            <div class="mb-3">
              <label class="form-label">Product</label>
              <select name="product_id" class="form-select" required>
                <option value="">Select Product</option>
                <option value="1">Wireless Mouse</option>
                <option value="2">Keyboard</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Stock Type</label>
              <select name="type" class="form-select" required>
                <option value="">Select Type</option>
                <option value="IN">Stock IN</option>
                <option value="OUT">Stock OUT</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Quantity</label>
              <input type="number" name="quantity" class="form-control" min="1" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Remarks</label>
              <textarea name="remarks" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-success w-100">
              <i class="bi bi-check-lg"></i> Update Stock
            </button>

          </form>
        </div>
      </div>
    </div>

  </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>

<?php
include __DIR__ . '/../header.php';
// include __DIR__ . '/../sidebar.php';
?>

<div class="container-fluid">

  <!-- Page Heading -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4>
      <i class="bi bi-file-earmark-text me-2"></i> Inventory Reports
    </h4>
  </div>

  <!-- Filters -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <form method="GET" class="row g-3">

        <div class="col-md-3">
          <label class="form-label">Product</label>
          <select class="form-select" name="product_id">
            <option value="">All Products</option>
            <option value="1">Wireless Mouse</option>
            <option value="2">Keyboard</option>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label">Category</label>
          <select class="form-select" name="category_id">
            <option value="">All Categories</option>
            <option>Electronics</option>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label">Stock Type</label>
          <select class="form-select" name="type">
            <option value="">IN & OUT</option>
            <option value="IN">Stock IN</option>
            <option value="OUT">Stock OUT</option>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label">Date Range</label>
          <input type="date" name="from_date" class="form-control mb-2">
          <input type="date" name="to_date" class="form-control">
        </div>

        <div class="col-12 text-end">
          <button class="btn btn-primary">
            <i class="bi bi-search"></i> Generate Report
          </button>
        </div>

      </form>
    </div>
  </div>

  <!-- Report Table -->
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
      <h6 class="mb-0">Stock Movement Report</h6>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-secondary">
          <tr>
            <th>Date</th>
            <th>Product</th>
            <th>Category</th>
            <th>Type</th>
            <th>Quantity</th>
            <th>Balance</th>
          </tr>
        </thead>

        <tbody>
          <!-- Sample Row -->
          <tr>
            <td>2025-01-10</td>
            <td>Wireless Mouse</td>
            <td>Electronics</td>
            <td>
              <span class="badge bg-success">IN</span>
            </td>
            <td>20</td>
            <td>120</td>
          </tr>

          <tr>
            <td>2025-01-12</td>
            <td>Wireless Mouse</td>
            <td>Electronics</td>
            <td>
              <span class="badge bg-danger">OUT</span>
            </td>
            <td>5</td>
            <td>115</td>
          </tr>

          <!-- Empty State -->
          <!--
          <tr>
            <td colspan="6" class="text-center text-muted">
              No data found for selected filters
            </td>
          </tr>
          -->
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include __DIR__ . '/../footer.php'; ?>

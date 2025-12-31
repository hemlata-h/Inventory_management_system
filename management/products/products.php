<?php
include __DIR__ . '/../header.php';

$Encryption = new Encryption();
$page_data = get_product_pagging_list();
$category_data = get_category_list();
$supplier_data = get_supplier_list();
$next_id = 1000;
$max_productId = get_next_max_product_id();
if(isset($max_productId['next_id'])){
 $next_id = $max_productId['next_id'];
}
// echo "<pre>";
// print_r($category_data);
// print_r($supplier_data);
// die;

?>
	<div class="modal fade" tabindex="-1" role="dialog" id="edit_prod">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Edit Product</h5>
					<button type="button" class="close close_modal" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body"></div>
			</div>
		</div>
	</div>
<div class="container-fluid">
  <div class="row">

    <!-- Products Table -->
    <div class="col-md-8">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">
            <i class="bi bi-box-seam me-2"></i> Products List
          </h5>
        </div>

        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>Product ID</th>
                <th>Description</th>
                <th>Category</th>                
                <th>Supplier</th>
                <th>Quantity</th>
                <th>Price (₹)</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>
              <!-- Sample Row -->
              
              <!-- <tr>
                <td>P001</td>
                <td>Wireless Mouse</td>
                <td>Logitech</td>
                <td>50</td>
                <td>799</td>
                <td>
                  <button class="btn btn-sm btn-warning">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <button class="btn btn-sm btn-danger">
                    <i class="bi bi-trash"></i>
                  </button>
                </td>
              </tr> -->
              

              <?php 
              if(!empty($page_data['pagging_list'])){
                foreach($page_data['pagging_list'] as $pagg_row){
                     
                ?>
                <tr>
                <input type="hidden" name="product_id" value="<?php echo $Encryption->encode($pagg_row['id'] ?? '') ; ?>"> 
                <td><?php echo $pagg_row['product_sku']  ?? '' ?></td>
                <td><?php echo $pagg_row['product_name'] ?? '' ?></td>
                <td><?php echo $pagg_row['category_name'] ?? '' ?></td>
                <td><?php echo $pagg_row['supplier_name'] ?? '' ?></td>
                <td><?php echo $pagg_row['quantity'] ?? '' ?></td>
                <td><?php echo $pagg_row['price'] ?? '' ?></td>
                <td>
                  <div class="d-flex">
                  <button class="btn btn-sm prd-action-btn" data-type="1">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <button class="btn btn-sm prd-action-btn" data-type="2">
                    <i class="bi bi-trash"></i>
                  </button>
                  </div>
                </td>
                </tr>
                        
                      <?Php
                 }
              } else {
                ?>
                <tr>
                <td colspan="7" class="text-center text-muted">
                    No products available
                </td>
              </tr>
                <?php
              }
                 
              ?>
          

              <!-- Empty State -->
              <!-- <tr>
                <td colspan="6" class="text-center text-muted">
                  No products available
                </td>
              </tr> -->
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Add Product Form -->
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
          <h5 class="mb-0">
            <i class="bi bi-plus-circle me-2"></i> Add New Product
          </h5>
        </div>

        <div class="card-body">
          <form id="add_product_form">
            <input type="hidden" name="action" value="add_product">

            <div class="mb-3">
              <label class="form-label">Product ID</label>
              <input type="text" name="product_id" value="<?php echo $next_id; ?>" class="form-control validate[required]" disabled>
            </div>

            <div class="mb-3">
              <label class="form-label">Description</label>
              <input type="text" name="description" class="form-control validate[required]">
            </div>

             <div class="mb-3">
              <label class="form-label">Category</label>
              <select name="category" class="form-select validate[required]">
                <option value="">Select Category</option>
                <?php
                if(!empty($category_data['pagging_list'])){
                  foreach($category_data['pagging_list'] as $category_row){
                    ?>
                      <option value="<?php echo $category_row['id']; ?>"><?php echo $category_row['category_name']; ?></option>
                    <?php
                  }
                }
                ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Supplier</label>
              <select name="supplier" class="form-select validate[required]">
                <option value="">Select Supplier</option>
                <?php
                if(!empty($supplier_data['pagging_list'])){
                  foreach($supplier_data['pagging_list'] as $supplier_row){
                    ?>
                      <option value="<?php echo $supplier_row['id']; ?>"><?php echo $supplier_row['supplier_name']; ?></option>
                    <?php
                  }
                }
                ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Quantity</label>
              <input type="number" name="quantity" class="form-control validate[required]" min="0">
            </div>

            <div class="mb-3">
              <label class="form-label">Price (₹)</label>
              <input type="number" name="price" class="form-control validate[required]" step="0.01">
            </div>

            <button type="submit" class="btn btn-success w-100">
              <i class="bi bi-plus-lg"></i> Add Product
            </button>

          </form>
        </div>
      </div>
    </div>

  </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>

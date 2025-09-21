<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>

<div class="content-wrapper p-4">
  <div class="content-header">
    <h1>Dashboard</h1>
  </div>

  <div class="row">
    <div class="col-lg-3 col-6">
      <div class="small-box bg-info">
        <div class="inner">
          <h3>2</h3>
          <p>Customer</p>
        </div>
        <div class="icon"><i class="fa fa-users"></i></div>
        <a href="customer.php" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
    <div class="col-lg-3 col-6">
      <div class="small-box bg-success">
        <div class="inner">
          <h3>2</h3>
          <p>Total Sales</p>
        </div>
        <div class="icon"><i class="fa fa-cash-register"></i></div>
        <a href="sales.php" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
    <div class="col-lg-3 col-6">
      <div class="small-box bg-warning">
        <div class="inner">
          <h3>2</h3>
          <p>Item</p>
        </div>
        <div class="icon"><i class="fa fa-box"></i></div>
        <a href="item.php" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
    <div class="col-lg-3 col-6">
      <div class="small-box bg-danger">
        <div class="inner">
          <h3>220k</h3>
          <p>Transaksi</p>
        </div>
        <div class="icon"><i class="fa fa-receipt"></i></div>
        <a href="transaksi.php" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>

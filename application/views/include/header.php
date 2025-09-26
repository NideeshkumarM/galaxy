<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Movie Management</title>

  <link href="<?= base_url('static/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('static/css/dataTables.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('static/css/dataTables.bootstrap5.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('static/css/bootstrap-icons.css') ?>">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <script src="<?= base_url('static/js/jquery-3.6.0.min.js') ?>"></script>
  <script src="<?= base_url('static/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('static/js/jquery.dataTables.min.js') ?>"></script>
  <script src="<?= base_url('static/js/dataTables.bootstrap5.min.js') ?>"></script>
  <script src="<?= base_url('static/js/sweetalert2@11') ?>"></script>

  <style>
    #userTable td, #userTable th {
      text-align: center;
      vertical-align: middle;
    }
  .navbar .bi-person-circle {
    vertical-align: middle;
  }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Movie Management</a>

    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav">
        <li class="nav-item">
          <?php if ($this->session->userdata('is_admin') == 1): ?>
            <a class="nav-link" href="<?= base_url('auth/admin_home') ?>">Home</a>
          <?php else: ?>
            <a class="nav-link" href="<?= base_url('auth/user_home') ?>">Home</a>
          <?php endif; ?>
        </li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('auth/about') ?>">About</a></li>

        <li class="nav-item"><a class="nav-link" href="<?= base_url('category') ?>">Category</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('movie') ?>">Movie</a></li>
        

        <?php $firstname = $this->session->userdata('name'); ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
            href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle fs-5"></i>
            <span class="text-capitalize"><?= $firstname?></span>
          </a>

          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
            <li><a class="dropdown-item" href="<?= base_url('auth/change_password') ?>">Change Password</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="#" id="logoutBtn">Logout</a></li>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>

<script>
  $(document).ready(function () {
    $("#logoutBtn").click(function (e) {
      e.preventDefault();
      Swal.fire({
        title: 'Are you sure?',
        text: "You want to logout!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, logout!'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = "<?= base_url('auth/logout') ?>";
        }
      });
    });
  });
</script>

</body>
</html>
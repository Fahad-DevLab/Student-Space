<?php
include_once 'includes/header.php';
include_once '../app/helpers/session_helper.php';
?>

<section class="add container-xxl shadow">
  <a href="index.php" style="font-size: 1.5rem;">
    <i class="fas fa-chevron-circle-left"></i>
  </a>
  <h2 class="text-center my-4">Adding A New Student</h2>
  
  <form class="row g-3" method="post" action="../app/Students.php" enctype="multipart/form-data">
    <input type="hidden" name="type" value="add">
    <?php flash('add') ?>

    <div class="col-md-6">
      <label for="prenom" class="form-label">First Name</label>
      <input type="text" class="form-control" id="prenom" name="prenom" placeholder="M'hamed" required>
    </div>
    <div class="col-md-6">
      <label for="nom" class="form-label">Last Name</label>
      <input type="text" class="form-control" id="nom" name="nom" placeholder="Bouguerra" required>
    </div>

    <div class="col-md-4">
      <label for="age" class="form-label">Age</label>
      <input type="number" min="17" class="form-control" name="age" id="age" placeholder="20">
    </div>

    <div class="col-md-4">
      <label for="gender" class="form-label">Gender</label>
      <select class="form-select" name="gender" id="gender">
        <option selected disabled>Choose...</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
      </select>
    </div>

    <div class="col-md-4">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" name="email" id="email" placeholder="email@example.com" required>
    </div>

    <div class="col-12">
      <label for="profile_picture" class="form-label">Profile Picture</label>
      <input type="file" class="form-control" name="profile_picture" id="profile_picture" accept="image/*">
    </div>

    <div class="col-12 d-grid gap-2 d-md-flex my-5">
      <button type="submit" class="btn btn-primary">
        <i class="fas fa-user-plus" style="margin-right: 8px;"></i>
        <span>Add Student</span>
      </button>
      <a href="index.php" class="btn btn-outline-danger">
        <i class="fas fa-times" style="margin-right: 8px;"></i> Cancel
      </a>
    </div>
  </form>
</section>

<?php
include_once 'includes/footer.php';
?>
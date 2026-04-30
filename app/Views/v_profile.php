<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<section class="section profile">
  <div class="row">
    <div class="col-xl-12">

      <div class="card">
        <div class="card-body pt-3">            
            <div class="tab-content pt-2">
                <div class="tab-pane fade show active profile-overview" id="profile-overview">
                  <h5 class="card-title mt-2">Profile Information</h5>

                  <div class="row mb-3">
                    <div class="col-lg-2 col-md-4 label text-primary" style="font-weight: 600;">Username</div>
                    <div class="col-lg-10 col-md-8">
                        <?= session()->get('username') ?> 
                        <span class="badge bg-danger"><?= session()->get('role') ?></span>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <div class="col-lg-2 col-md-4 label text-primary" style="font-weight: 600;">Email</div>
                    <div class="col-lg-10 col-md-8 text-primary">
                        <?= session()->get('email') ?>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <div class="col-lg-2 col-md-4 label text-primary" style="font-weight: 600;">Login Time</div>
                    <div class="col-lg-10 col-md-8">
                        <?= session()->get('login_time') ?>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <div class="col-lg-2 col-md-4 label text-primary" style="font-weight: 600;">Status</div>
                    <div class="col-lg-10 col-md-8">
                        <?php if(session()->get('isLoggedIn')): ?>
                            <span class="badge bg-success">Sudah Login</span>
                        <?php endif; ?>
                    </div>
                  </div>

                </div>
            </div>
          </div>
      </div>

    </div>
  </div>
</section>

<?= $this->endSection() ?>
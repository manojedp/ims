<?= $this->extend('layout/master') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- ===================== Page Header ===================== -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h3 class="mb-1">
                <i class="fas fa-user-shield text-primary"></i>
                Role Management
            </h3>

            <small class="text-muted">
                Manage application roles and access permissions.
            </small>
        </div>

        <div>

            <button class="btn btn-primary shadow-sm" id="btnAddRole">

                <i class="fas fa-plus-circle mr-1"></i>

                Add New Role

            </button>

        </div>

    </div>


    <!-- ===================== Breadcrumb ===================== -->

    <nav aria-label="breadcrumb">

        <ol class="breadcrumb bg-white shadow-sm">

            <li class="breadcrumb-item">
                <a href="<?= base_url('dashboard') ?>">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>
            </li>

            <li class="breadcrumb-item">
                Administration
            </li>

            <li class="breadcrumb-item active">
                Roles
            </li>

        </ol>

    </nav>



    <!-- ===================== Statistics ===================== -->

    <div class="row mb-4">

        <div class="col-lg-3 col-md-6">

            <div class="small-box bg-info">

                <div class="inner">

                    <h3><?= count($roles) ?></h3>

                    <p>Total Roles</p>

                </div>

                <div class="icon">

                    <i class="fas fa-users-cog"></i>

                </div>

            </div>

        </div>



        <div class="col-lg-3 col-md-6">

            <div class="small-box bg-success">

                <div class="inner">

                    <h3>

                        <?= count(array_filter($roles,function($r){

                            return $r['is_active']==1;

                        })) ?>

                    </h3>

                    <p>Active Roles</p>

                </div>

                <div class="icon">

                    <i class="fas fa-check-circle"></i>

                </div>

            </div>

        </div>




        <div class="col-lg-3 col-md-6">

            <div class="small-box bg-danger">

                <div class="inner">

                    <h3>

                        <?= count(array_filter($roles,function($r){

                            return $r['is_active']==0;

                        })) ?>

                    </h3>

                    <p>Inactive Roles</p>

                </div>

                <div class="icon">

                    <i class="fas fa-ban"></i>

                </div>

            </div>

        </div>



        <div class="col-lg-3 col-md-6">

            <div class="small-box bg-warning">

                <div class="inner">

                    <h3>0</h3>

                    <p>Permissions</p>

                </div>

                <div class="icon">

                    <i class="fas fa-key"></i>

                </div>

            </div>

        </div>

    </div>




    <!-- ===================== Main Card ===================== -->

    <div class="card card-outline card-primary shadow-sm">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-list mr-1"></i>

                Role List

            </h3>


            <div class="card-tools">

                <button class="btn btn-tool" data-card-widget="collapse">

                    <i class="fas fa-minus"></i>

                </button>

                <button class="btn btn-tool" data-card-widget="maximize">

                    <i class="fas fa-expand"></i>

                </button>

            </div>

        </div>



        <div class="card-body">


            <?php if(empty($roles)): ?>


                <!-- ================= Empty State ================= -->

                <div class="text-center py-5">

                    <i class="fas fa-user-shield fa-5x text-secondary mb-3"></i>

                    <h3 class="font-weight-bold">

                        No Roles Available

                    </h3>

                    <p class="text-muted">

                        No application roles have been created yet.

                    </p>

                    <button class="btn btn-primary btn-lg mt-2">

                        <i class="fas fa-plus-circle mr-2"></i>

                        Create First Role

                    </button>

                </div>



            <?php else: ?>


                <div class="table-responsive">

                    <table id="roleTable"
                           class="table table-bordered table-hover table-striped">

                        <thead class="bg-primary">

                        <tr>

                            <th width="60">#</th>

                            <th width="120">Code</th>

                            <th>Role Name</th>

                            <th>Description</th>

                            <th width="120">Status</th>

                            <th width="180">Action</th>

                        </tr>

                        </thead>

                        <tbody>

                        <?php $i=1; ?>

                        <?php foreach($roles as $row): ?>

                            <tr>

                                <td><?= $i++ ?></td>

                                <td>

                                    <span class="badge badge-dark">

                                        <?= esc($row['code']) ?>

                                    </span>

                                </td>

                                <td>

                                    <strong>

                                        <?= esc($row['name']) ?>

                                    </strong>

                                </td>

                                <td>

                                    <?= esc($row['description']) ?>

                                </td>

                                <td>

                                    <?php if($row['is_active']): ?>

                                        <span class="badge badge-success">

                                            <i class="fas fa-check-circle"></i>

                                            Active

                                        </span>

                                    <?php else: ?>

                                        <span class="badge badge-danger">

                                            <i class="fas fa-times-circle"></i>

                                            Inactive

                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <button
                                            class="btn btn-sm btn-info"
                                            title="View">

                                        <i class="fas fa-eye"></i>

                                    </button>

                                    <button
                                            class="btn btn-sm btn-warning"
                                            title="Edit">

                                        <i class="fas fa-edit"></i>

                                    </button>

                                    <button
                                            class="btn btn-sm btn-danger"
                                            title="Delete">

                                        <i class="fas fa-trash"></i>

                                    </button>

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

<?= $this->endSection() ?>
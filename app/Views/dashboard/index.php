<?= $this->extend('layout/master') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="row">

        <div class="col-md-3">

            <div class="small-box bg-info">

                <div class="inner">

                    <h3>0</h3>

                    <p>Total Incidents</p>

                </div>

                <div class="icon">

                    <i class="fas fa-ticket-alt"></i>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="small-box bg-success">

                <div class="inner">

                    <h3>0</h3>

                    <p>Open Incidents</p>

                </div>

                <div class="icon">

                    <i class="fas fa-folder-open"></i>

                </div>

            </div>

        </div>

    </div>

</div>

<?= $this->endSection() ?>
<?php include "layout/header.php";
include 'layout/sidebar.php';?>
<section class="user-table">
    <div class="container">
        <div class="row">
        <div class="col-lg-3"></div>    
            <div class="col-lg-9 row">
            <h1>Dashboard</h1>
                <div class="col-lg-6">
                    <canvas id="myChart1" style="width:100%;max-width:600px"></canvas>
                </div>
                <div class="col-lg-6">
                <canvas id="myChart3" style="width:100%;max-width:600px"></canvas>
                </div>
            </div>
            <div class="col-lg-12 pt-5 row">
                <div class="col-lg-8">
                <canvas id="myChart2" style="width:100%;max-width:600px"></canvas>
                </div>
                <div class="col-lg-4">
                <canvas id="myChart4" style="width:100%;max-width:600px"></canvas>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include "layout/footer.php"?>
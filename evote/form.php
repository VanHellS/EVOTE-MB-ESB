<?php defined('BASEPATH') or die("No Access Allowed");?>

<h1 class="index-header" style="padding-top: 50px;">Selamat Datang di Aplikasi E - Voting<br />
Marching Band Ekalavya Suara Brawijaya</h1>
<div class="row" style="padding-top: 50px;">
    <div class="col-md-4 col-md-offset-1">
        <div id="content-slider">
            <img src="./assets/img/esb2.png" class="img" alt="Slideshow 2" >
            <img src="./assets/img/voting.png" class="img" alt="Slideshow 3" >
            <img src="./assets/img/esb1.png" class="img" alt="Slideshow 4" >
        </div>
    </div>
    <div class="col-md-6 form">
        <span class="info-login">Silahkan Login untuk dapat melakukan pemilihan</span>
        <br />
        <br />
        <form action="" method="post">
            <div class="form-group">
                <label>Masukkan No. KTA :</label>
                <input type="number" class="form-control" placeholder="NIS" required="NIS" name="nis"/>
            </div>
            <br />
            <div class="row">
                <div class="text-right" style="padding-right:15px;">
                    <input type="submit" name="submit" class="btn btn-danger btn-lg" value="Login">
                </div>
            </div>
        </form>
    </div>
</div>

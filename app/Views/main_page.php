
<?= $this->extend("Layout/template"); ?>
<?=$this->section("content"); ?>
<!-- Carousel -->
<div id="demo" class="carousel slide" data-bs-ride="carousel">

<!-- Indicators/dots -->
<div class="carousel-indicators">
  <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
  <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
  <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
</div>

<!-- The slideshow/carousel -->
<div class="carousel-inner m-5">
  <div class="carousel-item active">
    <div class="container">
      <div class="row align-items-center">
        <!-- Levá polovina - obrázek -->
        <div class="col-md-6 text-center">
        <img src="<?= base_url('images/csk_logo.png'); ?>" alt="SIGMA" class="img-fluid w-75">
        </div>
        <!-- Pravá polovina - text -->
        <div class="col-md-6">
          <h3>ČSK - fotbal</h3>
          <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Fugiat repudiandae velit consectetur, fuga dolorem repellendus ipsa voluptatum itaque. Dolorem fuga dolor ab modi ratione nesciunt, quia vero dolores assumenda adipisci!</p>
        </div>
      </div>
    </div>
  </div>
  <div class="carousel-item">
    <div class="container">
      <div class="row align-items-center">
        <!-- Levá polovina - obrázek -->
        <div class="col-md-6 text-center">
        <img src="<?= base_url('images/karvina_logo.png'); ?>" alt="SIGMA" class="img-fluid w-75">
        </div>
        <!-- Pravá polovina - text -->
        <div class="col-md-6">
          <h3>MFK - fotbal</h3>
          <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Fugiat repudiandae velit consectetur, fuga dolorem repellendus ipsa voluptatum itaque. Dolorem fuga dolor ab modi ratione nesciunt, quia vero dolores assumenda adipisci!</p>
        </div>
      </div>
    </div>
  </div>
  <div class="carousel-item">
    <div class="container">
      <div class="row align-items-center">
        <!-- Levá polovina - obrázek -->
        <div class="col-md-6 text-center">
        <img src="<?= base_url('images/sigma_logo.png'); ?>" alt="SIGMA" class="img-fluid w-75">
        </div>
        <!-- Pravá polovina - text -->
        <div class="col-md-6">
          <h3>SIGMA - fotbal</h3>
          <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Fugiat repudiandae velit consectetur, fuga dolorem repellendus ipsa voluptatum itaque. Dolorem fuga dolor ab modi ratione nesciunt, quia vero dolores assumenda adipisci!</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Left and right controls/icons -->
<button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
  <span class="carousel-control-prev-icon"></span>
</button>
<button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
  <span class="carousel-control-next-icon"></span>
</button>
</div>
<?=$this->endSection();?>
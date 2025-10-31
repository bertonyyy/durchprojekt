<?= $this->extend("Layout/template"); ?>
<?=$this->section("content"); ?>

<div class="container mt-5">
    <div class="row g-3">
      <!-- Velká karta vlevo -->
      <div class="col-lg-7">
        <a href="https://www.cskub.cz/cs/s/2-vysledky/1-csk-uhersky-brod/11761-csk-uhersky-brod-msk-breclav" target="_blank" class="text-decoration-none">
          <div class="card text-white" style="height: 400px;">
            <img src="<?= base_url('images/aktualita1.png'); ?>" class="card-img-top h-100" style="object-fit: cover;" alt="Velka karta">
            <div class="card-img-overlay d-flex flex-column justify-content-end" style="background: rgba(0, 0, 0, 0.3);">
              <h5 class="text-white">S Břeclaví jsme v závěru vybojovali alespoň bod</h5>
              <small class="text-white">06.09.2025</small>
            </div>
          </div>
        </a>
      </div>
  
      <!-- Pravý sloupec -->
      <div class="col-lg-5 d-flex flex-column gap-2" style="height: 400px;">
        
        <!-- Horní menší karta (40%) -->
        <a href="https://www.cskub.cz/cs/s/4-novinky/1505-predzapasove-preview-msk-breclav" target="_blank" class="text-decoration-none" style="flex: 0 0 40%;">
          <div class="card text-white h-100" style="position: relative;">
            <img src="<?= base_url('images/aktualita2.png'); ?>" class="card-img-top h-100" style="object-fit: cover;" alt="Mala karta 1">
            <div class="card-img-overlay d-flex flex-column justify-content-end" style="background: rgba(0, 0, 0, 0.3);">
              <h6 class="text-white">PŘEDZÁPASOVÉ PREVIEW - MSK Břeclav</h6>
              <small class="text-white">05.09.2025</small>
            </div>
          </div>
        </a>
  
        <!-- Spodní větší karta (60%) -->
        <a href="https://www.cskub.cz/cs/s/4-novinky/1503-predstavujeme-vam-jakub-kelisek-7" target="_blank" class="text-decoration-none" style="flex: 0 0 60%;">
          <div class="card text-white h-100" style="position: relative;">
            <img src="<?= base_url('images/aktualita3.png'); ?>" class="card-img-top h-100" style="object-fit: cover;" alt="Mala karta 2">
            <div class="card-img-overlay d-flex flex-column justify-content-end" style="background: rgba(0, 0, 0, 0.3);">
              <h6 class="text-white">PŘEDSTAVUJEME VÁM... Jakub Kelíšek #7</h6>
              <small class="text-white">03.09.2025</small>
            </div>
          </div>
        </a>
  
      </div>
    </div>
  </div>


<?=$this->endSection();?>
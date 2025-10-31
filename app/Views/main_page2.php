<?= $this->extend("Layout/template"); ?>
<?=$this->section("content"); ?>

<div class="container my-4">
    <table class="table table-bordered table-striped text-center w-100">
      <thead class="table-dark">
        <tr>
          <th>Datum</th>
          <th>Domácí</th>
          <th>Hosté</th>
          <th>Výsledek</th> <!-- Nový sloupec -->
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>5. 9. 2025</td>
          <td> <span class="fi fi-cz"></span> ČSK Uherský Brod</td>
          <td> <span class="fi fi-cz"></span> Sigma Olomouc</td>
          <td>1:1</td> <!-- Skóre -->
        </tr>
        <tr>
          <td>12. 9. 2025</td>
          <td> <span class="fi fi-cz"></span> Sparta Praha</td>
          <td> <span class="fi fi-cz"></span> Slavia Praha</td>
          <td>2:0</td>
        </tr>
        <tr>
          <td>19. 9. 2025</td>
          <td> <span class="fi fi-cz"></span> Baník Ostrava</td>
          <td> <span class="fi fi-cz"></span> ČSK Uherský Brod</td>
          <td>0:3</td>
        </tr>
        <tr>
          <td>26. 9. 2025</td>
          <td> <span class="fi fi-cz"></span> Viktoria Plzeň</td>
          <td> <span class="fi fi-cz"></span> MFK Karviná</td>
          <td>1:2</td>
        </tr>
        <tr>
          <td>3. 10. 2025</td>
          <td> <span class="fi fi-cz"></span> Sigma Olomouc</td>
          <td> <span class="fi fi-cz"></span> Slovan Liberec</td>
          <td>3:1</td>
        </tr>
      </tbody>
    </table>
  </div>
  <br>
  <div>
    <h5 class="text-center">ČSK Výhra!!!</h5>
  </div>


<?=$this->endSection();?>
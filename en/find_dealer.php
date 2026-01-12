<?php include "../templates/header-en.php"; ?>

<div class="container my-5">
  <h1 class="mb-4 fw-bold">Find a Dealer</h1>

  <!-- Search Bar -->
  <form class="mb-4">
    <div class="input-group">
      <input type="text" class="form-control" placeholder="City, State or Zip" id="searchInput">
      <button class="btn btn-primary" type="button" id="searchBtn">Search</button>
    </div>
  </form>

  <div class="row">
    <!-- Dealer List -->
    <div class="col-md-5">
      <?php
      $dealers = [
        [
          "name" => "PT. Anugerah Idea Lestari",
          "address" => "Kw. Industri Pulogadung, Jl. Pulo Kambing II, RT.12/RW.4, Jatinegara, Kec. Cakung, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13920",
          "phone" => "(021) 4613888",
          "lat" => -6.1982,
          "lng" => 106.9090
        ],
      ];

      foreach ($dealers as $d) {
        echo '
        <div class="card mb-3 dealer-card shadow-sm">
          <div class="card-body" onclick="showOnMap(' . $d['lat'] . ', ' . $d['lng'] . ', \'' . addslashes($d['name']) . '\')">
            <h5 class="card-title fw-bold">' . $d['name'] . '</h5>
            <p class="card-text mb-1">' . $d['address'] . '</p>
            <p class="card-text text-muted mb-2">' . $d['phone'] . '</p>
            <div class="text-end">
                <button class="btn btn-primary btn-sm" onclick="showOnMap(' . $d['lat'] . ', ' . $d['lng'] . ', \'' . addslashes($d['name']) . '\')">View on Map</button>
            </div>
          </div>
        </div>';
      }
      ?>
    </div>

    <!-- Map Section -->
    <div class="col-md-7">
      <div class="ratio ratio-4x3 shadow-sm">
        <iframe id="mapFrame"
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.4932907623247!2d106.90644317499017!3d-6.198462493789253!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f4b47ccff2bd%3A0xc98388dd9b1de724!2sPT.%20Anugerah%20Idealestari!5e0!3m2!1sid!2sid!4v1761015359517!5m2!1sid!2sid"
          allowfullscreen
          loading="lazy"
          style="border:0;">
        </iframe>
      </div>
    </div>
  </div>
</div>

<script>
function showOnMap(lat, lng, name) {
  const mapUrl = `https://www.google.com/maps?q=${lat},${lng} (${encodeURIComponent(name)})&output=embed`;
  document.getElementById('mapFrame').src = mapUrl;
}

// Optional: Basic search simulation
document.getElementById('searchBtn').addEventListener('click', () => {
  const query = document.getElementById('searchInput').value.toLowerCase();
  const cards = document.querySelectorAll('.dealer-card');
  cards.forEach(card => {
    const text = card.innerText.toLowerCase();
    card.style.display = text.includes(query) ? '' : 'none';
  });
});
</script>

<?php include "../templates/footer-en.php"; ?>
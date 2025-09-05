<?php
include 'config.php';
$result = $conn->query("SELECT * FROM dwellings ORDER BY created_at DESC");

$dwellings = [];
while ($row = $result->fetch_assoc()) {
    $stmt = $conn->prepare("SELECT image_path FROM dwelling_images WHERE dwelling_id = ?");
    $stmt->bind_param("i", $row['id']);
    $stmt->execute();
    $imagesResult = $stmt->get_result();
    $additionalImages = [];
    while ($img = $imagesResult->fetch_assoc()) {
        $additionalImages[] = $img['image_path'];
    }
    $stmt->close();
    $row['additional_images'] = $additionalImages;
    $dwellings[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dwellings</title>
  <style>
    body {
      margin: 0;
      font-family: sans-serif;
      background: #f0f0f0;
    }

    h1 {
      text-align: center;
      padding: 1rem;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1rem;
      padding: 1rem;
    }

    .card {
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      cursor: pointer;
      overflow: hidden;
      transition: transform 0.2s;
    }

    .card:hover {
      transform: scale(1.02);
    }

    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .card-content {
      padding: 1rem;
    }

    .card-title {
      font-size: 1.1rem;
      font-weight: bold;
    }

    .card-desc {
      color: #555;
      font-size: 0.9rem;
      margin-top: 0.4rem;
    }

    .side-panel {
      position: fixed;
      top: 0;
      right: -100%;
      width: 100%;
      max-width: 600px;
      height: 100%;
      background: white;
      z-index: 1000;
      transition: right 0.3s ease;
      overflow-y: auto;
      box-shadow: -2px 0 10px rgba(0,0,0,0.2);
      display: flex;
      flex-direction: column;
    }

    .side-panel.open {
      right: 0;
    }

    .panel-header {
      position: relative;
    }

    .panel-image {
      width: 100%;
      height: 300px;
      object-fit: cover;
    }

    .panel-controls {
      display: flex;
      justify-content: space-between;
      padding: 0.5rem 1rem;
      align-items: center;
    }

    .panel-controls button {
      background: #4caf50;
      color: white;
      border: none;
      padding: 0.4rem 0.8rem;
      border-radius: 5px;
      cursor: pointer;
    }

    .panel-content {
      padding: 1rem;
    }

    .close-btn {
      position: absolute;
      top: 10px;
      right: 10px;
      background: #f44336;
      color: white;
      border: none;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      font-size: 18px;
      cursor: pointer;
    }

    button#panelMap {
      background: #2196f3;
      color: white;
      padding: 0.5rem 1rem;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-top: 1rem;
    }

    /* Map modal styles */
    .modal {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: white;
      z-index: 2000;
      padding: 1rem;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      width: 90%;
      max-width: 500px;
      display: none;
      flex-direction: column;
    }

    .modal iframe {
      width: 100%;
      height: 300px;
      border: none;
      border-radius: 8px;
    }

    .modal.show {
      display: flex;
    }

    .modal-close {
      align-self: flex-end;
      background: #f44336;
      color: white;
      border: none;
      padding: 4px 10px;
      border-radius: 4px;
      cursor: pointer;
      margin-bottom: 0.5rem;
    }

    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.4);
      z-index: 1000;
      display: none;
    }

    .overlay.show {
      display: block;
    }

    @media (max-width: 600px) {
      .panel-image {
        height: 220px;
      }
    }
  </style>
</head>
<body>

<h1>Dwellings</h1>

<div class="grid" id="dwellingsGrid"></div>

<!-- Side Panel -->
<div class="side-panel" id="sidePanel">
  <div class="panel-header">
    <img id="panelImage" class="panel-image" src="" alt="Dwelling Image" />
    <button class="close-btn" onclick="closePanel()">×</button>
  </div>
  <div class="panel-controls">
    <button onclick="prevImage()">Prev</button>
    <button onclick="nextImage()">Next</button>
  </div>
  <div class="panel-content">
    <h2 id="panelTitle"></h2>
    <p id="panelDesc"></p>
    <button id="panelMap">📍 View on Map</button>
  </div>
</div>

<!-- Map Modal -->
<div class="overlay" id="overlay" onclick="closeModal()"></div>
<div class="modal" id="mapModal">
  <button class="modal-close" onclick="closeModal()">Close</button>
  <iframe id="mapFrame" loading="lazy" allowfullscreen></iframe>
</div>

<script>
const dwellings = <?= json_encode($dwellings) ?>;
const grid = document.getElementById('dwellingsGrid');
const sidePanel = document.getElementById('sidePanel');
const panelImage = document.getElementById('panelImage');
const panelTitle = document.getElementById('panelTitle');
const panelDesc = document.getElementById('panelDesc');
const panelMap = document.getElementById('panelMap');

let currentDwelling = null;
let currentImageIndex = 0;

// Render cards
dwellings.forEach((dwelling, i) => {
  const card = document.createElement('div');
  card.className = 'card';
  card.innerHTML = `
    <img src="${dwelling.main_image}" alt="Main Image">
    <div class="card-content">
      <div class="card-title">${dwelling.title}</div>
      <div class="card-desc">${dwelling.short_description}</div>
    </div>
  `;
  card.addEventListener('click', () => openPanel(i));
  grid.appendChild(card);
});

function openPanel(index) {
  currentDwelling = dwellings[index];
  currentImageIndex = 0;
  updatePanel();
  sidePanel.classList.add('open');
}

function updatePanel() {
  const images = [currentDwelling.main_image, ...currentDwelling.additional_images];
  panelImage.src = images[currentImageIndex] || currentDwelling.main_image;
  panelTitle.textContent = currentDwelling.title;
  panelDesc.innerHTML = currentDwelling.long_description.replace(/\n/g, "<br>");
  panelMap.onclick = () => {
    const mapFrame = document.getElementById('mapFrame');
    mapFrame.src = `https://maps.google.com/maps?q=${currentDwelling.location_lat},${currentDwelling.location_lng}&hl=es;z=14&output=embed`;
    document.getElementById('mapModal').classList.add('show');
    document.getElementById('overlay').classList.add('show');
  };
}

function nextImage() {
  const images = [currentDwelling.main_image, ...currentDwelling.additional_images];
  if (currentImageIndex < images.length - 1) {
    currentImageIndex++;
    updatePanel();
  }
}

function prevImage() {
  if (currentImageIndex > 0) {
    currentImageIndex--;
    updatePanel();
  }
}

function closePanel() {
  sidePanel.classList.remove('open');
}

function closeModal() {
  document.getElementById('mapModal').classList.remove('show');
  document.getElementById('overlay').classList.remove('show');
}
</script>

</body>
</html>

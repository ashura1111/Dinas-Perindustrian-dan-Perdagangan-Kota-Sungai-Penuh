<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   Temukan Produk Kami
  </title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
  <style>
        /* RESPONSIVE HEADER NAVIGATION */
        body {
            background-color: #f5f7fa;
            background-image: linear-gradient(180deg, #f5f7fa 0%, #e4e9f0 100%);
        }
        
        header {
            position: sticky !important;
            top: 0 !important;
            z-index: 40 !important;
        }
        
        .active-nav {
            background: #3b82f6 !important;
            color: white !important;
        }
        
        nav a {
            font-weight: 500 !important;
            text-decoration: none !important;
            transition: all 0.2s ease !important;
        }
        
        nav a:hover {
            transform: translateY(-1px) !important;
        }
        
        /* MOBILE RESPONSIVE ADJUSTMENTS */
        @media (max-width: 768px) {
            .container {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
            
            nav {
                gap: 0.5rem !important;
            }
            
            nav a {
                padding: 0.5rem !important;
                font-size: 0.875rem !important;
            }
        }
        
        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background: #ffffff;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        .button {
            background: #3b82f6;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            transition: transform 0.2s ease, background-color 0.2s ease;
        }
        .button:hover {
            transform: translateY(-2px);
            background-color: #2563eb;
        }
        .fade-in {
            animation: simpleFadeIn 0.5s ease-out forwards;
        }
        @keyframes simpleFadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .product-image {
            transition: transform 0.2s ease;
        }
        .card:hover .product-image {
            transform: scale(1.03);
        }
        .category-badge {
            background: #3b82f6;
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            color: white;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: inline-block;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 20px;
            width: 90%;
            max-width: 600px;
            border-radius: 8px;
            position: relative;
        }
        .close-modal {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 24px;
            cursor: pointer;
        }
        .dropdown {
            position: relative;
            display: inline-block;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 200px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border-radius: 8px;
            z-index: 1;
            margin-top: 8px;
            text-align: left;
        }
        .dropdown-content a {
            color: #1f2937;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            transition: background-color 0.2s;
        }
        .dropdown-content a:hover {
            background-color: #f3f4f6;
        }
        .show {
            display: block;
        }
  </style>
 </head>
 <body class="font-poppins flex flex-col min-h-screen">
  <header class="bg-white shadow-md">
   <div class="container mx-auto px-4 py-4 flex items-center justify-between flex-wrap">
    <div class="flex items-center">
     <img alt="Logo Dinas Perindustrian dan Perdagangan" class="w-12 h-12 md:w-16 md:h-16 mr-3" src="/media_promosi/img/logo.png"/>
     <h1 class="text-lg md:text-3xl font-bold text-gray-800">
      Dinas Perindustrian dan Perdagangan Kota Sungai Penuh
     </h1>
    </div>
    <nav class="flex space-x-4 mt-2 md:mt-0">
     <a class="bg-blue-500 text-white flex items-center transition duration-200 px-3 py-2 rounded-md hover:bg-blue-600 active-nav" href="index.php">
      <i class="fas fa-home mr-1 md:mr-2"></i>
      <span class="hidden sm:inline">Beranda</span>
     </a>
     <a class="hover:text-blue-500 text-gray-900 flex items-center transition duration-200 px-3 py-2 rounded-md hover:bg-blue-50" href="halamanLogin.php">
      <i class="fas fa-sign-in-alt mr-1 md:mr-2"></i>
      <span class="hidden sm:inline">Masuk</span>
     </a>
    </nav>
   </div>
  </header>
  <main class="container mx-auto mt-10 px-4 flex-grow">
   <div class="text-center mb-10">
    <h1 class="text-5xl font-bold mb-4 text-gray-800">
     Temukan Produk Kami
    </h1>
    <p class="text-lg text-gray-600">
     Jelajahi berbagai produk unggulan dari Dinas Perindustrian dan Perdagangan Kota Sungai Penuh
    </p>
   </div>
   <div class="text-center mb-6">
    <button class="button mx-1" data-category="all">Semua</button>
    <div class="dropdown inline-block">
        <button class="button mx-1" onclick="toggleDropdown(event)">
            <i class="fas fa-calendar-alt mr-2"></i>Jadwal Kegiatan
            <i class="fas fa-chevron-down ml-2"></i>
        </button>
        <div id="eventDropdown" class="dropdown-content">
            <?php
            include 'config/koneksi.php';
            if (!$conn) {
                die("Koneksi database gagal: " . mysqli_connect_error());
            }
            
            $event_query = "SELECT id_jadwal, judul FROM jadwal_kegiatan ORDER BY waktu_mulai";
            $event_result = mysqli_query($conn, $event_query);
            while($event = mysqli_fetch_assoc($event_result)) {
                echo "<a href='#' class='event-option' data-event='" . $event['id_jadwal'] . "'>" 
                    . htmlspecialchars($event['judul']) . "</a>";
            }
            ?>
        </div>
    </div>
    <?php
    $cat_query = "SELECT DISTINCT nama_kategori FROM kategori_produk";
    $cat_result = mysqli_query($conn, $cat_query);
    while ($category = mysqli_fetch_assoc($cat_result)) {
        echo "<button class='button mx-1' data-category='" . htmlspecialchars($category['nama_kategori'], ENT_QUOTES) . "'>" 
           . htmlspecialchars($category['nama_kategori'], ENT_QUOTES) . "</button>";
    }
    ?>
   </div>
   <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 fade-in" id="product-grid">
    <?php
    $query = "SELECT 
        p.nama_produk, 
        p.foto_produk, 
        p.deskripsi, 
        k.nama_kategori,
        pi.nama_kelompok_usaha,
        j.id_jadwal,
        j.judul as event_title,
        j.waktu_mulai,
        j.waktu_berakhir,
        j.penyelenggara
      FROM produk p 
      JOIN kategori_produk k ON p.id_kategori = k.id_kategori
      JOIN pelaku_ikm pi ON p.id_pelaku = pi.id_pelaku
      LEFT JOIN jadwal_kegiatan j ON p.id_jadwal = j.id_jadwal AND j.id_jadwal != 6";
    
    $result = mysqli_query($conn, $query);
    if (!$result) {
        die("Query error: " . mysqli_error($conn));
    }

    while ($row = mysqli_fetch_assoc($result)) {
        $foto = htmlspecialchars($row['foto_produk'], ENT_QUOTES);
        $nama = htmlspecialchars($row['nama_produk'], ENT_QUOTES);
        $deskripsi = htmlspecialchars($row['deskripsi'], ENT_QUOTES);
        $kategori = htmlspecialchars($row['nama_kategori'], ENT_QUOTES);
        $pelaku = htmlspecialchars($row['nama_kelompok_usaha'], ENT_QUOTES);
        
        // Handle event data - check if event exists (not null)
        $event_id = $row['id_jadwal'] ?? '';
        $event_title = $row['event_title'] ? htmlspecialchars($row['event_title'], ENT_QUOTES) : '';
        $event_start = $row['waktu_mulai'] ? htmlspecialchars($row['waktu_mulai'], ENT_QUOTES) : '';
        $event_end = $row['waktu_berakhir'] ? htmlspecialchars($row['waktu_berakhir'], ENT_QUOTES) : '';
        $event_organizer = $row['penyelenggara'] ? htmlspecialchars($row['penyelenggara'], ENT_QUOTES) : '';
        
        echo "<div class='bg-white rounded-xl shadow-lg p-6 card hover:shadow-2xl cursor-pointer' 
            data-category='$kategori'
            data-event='$event_id'
            onclick='showModal(this)' 
            data-nama='$nama' 
            data-deskripsi='$deskripsi' 
            data-kategori='$kategori' 
            data-pelaku='$pelaku' 
            data-foto='$foto'
            data-event-title='$event_title'
            data-event-start='$event_start'
            data-event-end='$event_end'
            data-event-organizer='$event_organizer'>";
        echo "<div class='relative overflow-hidden rounded-lg'>";
        echo "<img alt='Gambar $nama' class='w-full h-56 object-cover rounded-lg product-image' src='$foto' onerror='this.src=\"assets/images/default-product.jpg\"'/>";
        echo "</div>";
        echo "<h5 class='text-xl font-bold text-gray-800 mt-4 hover:text-blue-600 transition'>$nama</h5>";
        echo "<p class='text-gray-600 mt-2 line-clamp-2'>$deskripsi</p>";
        echo "<span class='category-badge'>$kategori</span>";
        echo "<p class='text-sm text-gray-500 mt-2'>Oleh: $pelaku</p>";
        echo "</div>";
    }
    ?>
   </div>
  </main>
  
  <!-- Modal -->
  <div id="productModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <img id="modalImage" class="w-full h-64 object-cover rounded-lg mb-4" src="" alt="">
        <h2 id="modalTitle" class="text-2xl font-bold mb-2"></h2>
        <span id="modalCategory" class="category-badge mb-2"></span>
        <p id="modalDescription" class="text-gray-600 my-4"></p>
        <p id="modalPelaku" class="text-sm text-gray-500"></p>
        
        <!-- Event Information Section -->
        <div class="mt-4 p-4 bg-blue-50 rounded-lg">
            <h3 class="text-lg font-semibold text-blue-800 mb-2">Jadwal Kegiatan</h3>
            <p id="modalEventTitle" class="text-blue-700 font-medium"></p>
            <p id="modalEventTime" class="text-blue-600 text-sm mt-1"></p>
            <p id="modalEventOrganizer" class="text-blue-600 text-sm mt-1"></p>
        </div>
    </div>
  </div>

  <footer class="bg-gray-800 text-white mt-10">
   <div class="container mx-auto px-4 py-6 grid grid-cols-1 md:grid-cols-4 gap-4">
    <div>
     <h5 class="font-bold mb-2">
      Tentang Kami
     </h5>
     <p class="text-gray-400">
      Informasi tentang Dinas Perindustrian dan Perdagangan Kota Sungai Penuh.
     </p>
    </div>
    <div>
     <h5 class="font-bold mb-2">
      Bantuan
     </h5>
     <p class="text-gray-400">
      FAQ
     </p>
     <p class="text-gray-400">
      Kontak
     </p>
    </div>
    <div>
     <h5 class="font-bold mb-2">
      Kontak
     </h5>
     <p class="text-gray-400">
      Email: info@dinasperindustrian.go.id
     </p>
     <p class="text-gray-400">
      Telepon: (021) 123-4567
     </p>
    </div>
    <div>
     <h5 class="font-bold mb-2">
      Sosial Media
     </h5>
     <div class="flex space-x-4">
      <a class="text-gray-400 hover:text-white" href="#">
       <i class="fab fa-facebook-f">
       </i>
      </a>
      <a class="text-gray-400 hover:text-white" href="#">
       <i class="fab fa-twitter">
       </i>
      </a>
      <a class="text-gray-400 hover:text-white" href="#">
       <i class="fab fa-instagram">
       </i>
      </a>
     </div>
    </div>
   </div>
   <div class="text-center py-4 border-t border-gray-700 mt-4">
    <p>
     © 2025 Dinas Perindustrian dan Perdagangan Kota Sungai Penuh. Hak cipta dilindungi undang-undang.
    </p>
   </div>
  </footer>
  <script>
    // Enhanced Navigation Functions
    function initializeNavigation() {
      // Add active state management
      const currentPage = window.location.pathname;
      const navLinks = document.querySelectorAll('nav a');
      
      navLinks.forEach(link => {
        const linkPath = new URL(link.href).pathname;
        if (linkPath === currentPage) {
          link.classList.add('active-nav');
        }
      });
      
      // Smooth scroll for anchor links
      navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
          // Allow normal navigation for external links
          if (this.href.includes('#')) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
              target.scrollIntoView({ behavior: 'smooth' });
            }
          }
        });
      });
    }

    // Initialize navigation on page load
    document.addEventListener('DOMContentLoaded', initializeNavigation);

    function toggleDropdown(event) {
        event.stopPropagation();
        document.getElementById("eventDropdown").classList.toggle("show");
    }

    // Close dropdown when clicking outside
    window.onclick = function(event) {
        if (!event.target.matches('.button')) {
            var dropdowns = document.getElementsByClassName("dropdown-content");
            for (var i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.classList.contains('show')) {
                    openDropdown.classList.remove('show');
                }
            }
        }
        
        // Existing modal close code
        const productModal = document.getElementById('productModal');
        if (event.target == productModal) {
            closeModal();
        }
    }

    // Add event listeners for dropdown options
    document.querySelectorAll('.event-option').forEach(option => {
        option.addEventListener('click', (e) => {
            e.preventDefault();
            const eventId = option.dataset.event;
            const products = document.querySelectorAll('#product-grid > div');
            
            products.forEach(product => {
                product.style.display = product.dataset.event === eventId ? '' : 'none';
            });
            
            // Update active button state and close dropdown
            document.querySelectorAll('.button').forEach(btn => {
                btn.style.opacity = '0.7';
            });
            option.closest('.dropdown').querySelector('.button').style.opacity = '1';
            document.getElementById("eventDropdown").classList.remove('show');
        });
    });

    // Update existing button click handler
    document.querySelectorAll('.button').forEach(button => {
        if (!button.closest('.dropdown')) {
            button.addEventListener('click', () => {
                const category = button.dataset.category;
                const products = document.querySelectorAll('#product-grid > div');
                
                products.forEach(product => {
                    if (category === 'all') {
                        product.style.display = '';
                    } else {
                        product.style.display = product.dataset.category === category ? '' : 'none';
                    }
                });
                
                // Update active button state
                document.querySelectorAll('.button').forEach(btn => {
                    btn.style.opacity = btn === button ? '1' : '0.7';
                });
            });
        }
    });

    function showModal(card) {
        const modal = document.getElementById('productModal');
        const modalImage = document.getElementById('modalImage');
        const modalTitle = document.getElementById('modalTitle');
        const modalCategory = document.getElementById('modalCategory');
        const modalDescription = document.getElementById('modalDescription');
        const modalPelaku = document.getElementById('modalPelaku');
        const modalEventTitle = document.getElementById('modalEventTitle');
        const modalEventTime = document.getElementById('modalEventTime');
        const modalEventOrganizer = document.getElementById('modalEventOrganizer');
        const eventSection = document.querySelector('.bg-blue-50'); // Event information section

        modalImage.src = card.dataset.foto;
        modalTitle.textContent = card.dataset.nama;
        modalCategory.textContent = card.dataset.kategori;
        modalDescription.textContent = card.dataset.deskripsi;
        modalPelaku.textContent = 'Oleh: ' + card.dataset.pelaku;

        // Check if event data exists
        const hasEventData = card.dataset.eventTitle && card.dataset.eventStart && card.dataset.eventEnd;
        
        if (hasEventData) {
            // Show event section and populate data
            eventSection.style.display = 'block';
            
            // Format dates for event display
            const startDate = new Date(card.dataset.eventStart);
            const endDate = new Date(card.dataset.eventEnd);
            const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };

            modalEventTitle.textContent = card.dataset.eventTitle;
            modalEventTime.textContent = `${startDate.toLocaleDateString('id-ID', dateOptions)} - ${endDate.toLocaleDateString('id-ID', dateOptions)}`;
            modalEventOrganizer.textContent = 'Penyelenggara: ' + card.dataset.eventOrganizer;
        } else {
            // Hide event section if no event data
            eventSection.style.display = 'none';
        }

        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('productModal');
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
  </script>
 </body>
</html>

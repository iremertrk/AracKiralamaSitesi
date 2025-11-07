 // Menü toggle (mobil için)
    const menuToggle = document.getElementById('mobile-menu');
    const navLinks = document.getElementById('nav-links');
  
    menuToggle.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });
  
    // Dropdown menüleri aç/kapat
    const dropdowns = document.querySelectorAll('.dropdown');
  
    dropdowns.forEach(dropdown => {
      dropdown.addEventListener('click', function (e) {
        // Başka açık dropdown varsa kapat
        dropdowns.forEach(d => {
          if (d !== dropdown) d.classList.remove('open');
        });
  
        // Kendi dropdown'ını toggle et
        this.classList.toggle('open');
        e.stopPropagation(); // Tıklama olayı menünün dışına yayılmasın
      });
    });
  
    // Sayfanın herhangi bir yerine tıklandığında tüm dropdownları kapat
    document.addEventListener('click', () => {
      dropdowns.forEach(dropdown => dropdown.classList.remove('open'));
    });

// Wait for DOM content to load
document.addEventListener('DOMContentLoaded', () => {
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileLinks = document.querySelectorAll('.mobile-link');
    const contactForm = document.getElementById('contact-form');

    // Toggle Mobile Menu Visibility
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Close mobile menu when a navigation link is clicked
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });
    }

    // Handle Contact Form Submission
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            // 1. Ambil nilai dari input form
        const dataForm = {
            nama: document.getElementById('nama').value,
            email: document.getElementById('email').value,
            subjek: document.getElementById('subjek').value,
            pesan: document.getElementById('pesan').value,
            waktu: new Date().toLocaleString('id-ID')
        };

        // 2. Tampilkan data di Console Browser
        console.log("=== DATA FORM FLIPPLAY MASUK ===");
        console.table(dataForm);

        alert(`Terima kasih ${dataForm.nama}! Pesan kamu berhasil dikirim (Cek console browser untuk melihat data).`);
        contactForm.reset();
    });
}
    
    
});
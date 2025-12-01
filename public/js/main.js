document.addEventListener('DOMContentLoaded', function(){
    AOS.init();

    const toggleBtn = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebarMenu');
    const closeBtn = document.getElementById('closeSidebar');

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.add('active');
    });

    closeBtn.addEventListener('click', () => {
        sidebar.classList.remove('active');
    });

    document.addEventListener('click', function(e) {
        if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
            sidebar.classList.remove('active');
        }
    });

    const words = ["Keluarga", "Hidup", "Masa Depan", "Mimpi"];
    const rotatingText = document.querySelector(".rotating-text");
    const rotatingWrapper = document.querySelector(".rotating-text-wrapper");
    const headline = document.querySelector(".headline-animated");
    let currentIndex = 0;
    let toggle = false;

    // Fungsi bantu ukur panjang kata dan atur lebar wrapper-nya
    function updateWrapperWidth(text) {
        const temp = document.createElement("span");
        temp.style.visibility = "hidden";
        temp.style.position = "absolute";
        temp.style.whiteSpace = "nowrap";
        temp.style.fontFamily = window.getComputedStyle(rotatingText).fontFamily;
        temp.style.fontSize = window.getComputedStyle(rotatingText).fontSize;
        temp.style.fontWeight = window.getComputedStyle(rotatingText).fontWeight;
        temp.innerText = text;
        document.body.appendChild(temp);
        rotatingWrapper.style.width = `${temp.offsetWidth}px`;
        document.body.removeChild(temp);
    }

    // Set lebar awal
    updateWrapperWidth(words[0]);

    setInterval(() => {
        // Geser headline kanan/kiri
        headline.classList.add(toggle ? 'shift-left' : 'shift-right');

        // Slide out
        rotatingText.classList.add("slide-out");

        setTimeout(() => {
            // Ganti teks
            currentIndex = (currentIndex + 1) % words.length;
            const newText = words[currentIndex];
            rotatingText.textContent = newText;

            // Update lebar wrapper agar transisi halus
            updateWrapperWidth(newText);

            // Slide in
            rotatingText.classList.remove("slide-out");
            rotatingText.classList.add("slide-in");

            setTimeout(() => {
                rotatingText.classList.remove("slide-in");
                headline.classList.remove("shift-left", "shift-right");
            }, 500);

            toggle = !toggle;
        }, 500);
    }, 3000);

    window.addEventListener('scroll', function() {
        var whatsappIcon = document.querySelector('.whatsapp-icon');
        if (window.scrollY > 500) {
            whatsappIcon.classList.add('show');
        } else {
            whatsappIcon.classList.remove('show');
        }
    });
});

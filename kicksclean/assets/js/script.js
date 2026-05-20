function togglePassword(inputId, iconId) {
    const passwordInput = document.getElementById(inputId);
    const eyeIcon = document.getElementById(iconId);
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.add('viewing');
    } else {
        passwordInput.type = 'password';
        eyeIcon.classList.remove('viewing');
    }
}

function toggleDropdown() {
    document.getElementById("dropdownMenu").classList.toggle("show");
}


window.onclick = function(event) {
    if (!event.target.closest('.nav-dropdown')) {
        const dropdowns = document.getElementsByClassName("dropdown-content");
        for (let i = 0; i < dropdowns.length; i++) {
            const openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('show')) {
                openDropdown.classList.remove('show');
            }
        }
    }
}

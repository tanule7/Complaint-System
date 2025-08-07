    const btn = document.getElementById('showPermissionBtn');
    const box = document.getElementById('permissionBox');

    btn.addEventListener('click', () => {
        box.classList.toggle('invisible'); // Sakriva/prikazuje ali ostaje u prostoru
    });

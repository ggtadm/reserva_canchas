// funciones.js – Funciones JS personalizadas

function confirmarEliminacion() {
    return confirm("¿Estás seguro de que deseas eliminar esta reservación?");
}

// Alerta automática que se desvanece después de 5 segundos
document.addEventListener('DOMContentLoaded', () => {
    const alerta = document.querySelector('.alert');
    if (alerta) {
        setTimeout(() => {
            alerta.classList.add('fade');
            alerta.style.opacity = '0';
        }, 5000);
    }
});

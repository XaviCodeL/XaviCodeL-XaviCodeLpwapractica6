console.log("Sistema del Hotel cargado correctamente");

// Ejemplo: Una confirmación simple antes de borrar algo
document.querySelectorAll('.btn-danger').forEach(button => {
    button.addEventListener('click', function(e) {
        if (!confirm("¿Estás seguro de que deseas eliminar este registro?")) {
            e.preventDefault();
        }
    });
});
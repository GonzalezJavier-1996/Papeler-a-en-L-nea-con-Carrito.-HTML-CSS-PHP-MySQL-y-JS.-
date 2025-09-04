
//FUNCION PARA CERRAR SESIÓN
function cerrarSesion() {
            alert("¡Hasta pronto! Gracias por visitarnos.");
            setTimeout(function() {
                window.location.href = '../php/cerrar_sesion.php';
            }, 500); 
        }

//AGREGAR AL CARRITO 
function agregarAlCarrito(boton) {
    const productoId = boton.getAttribute('data-producto-id');
    const inputCantidad = document.getElementById('cantidad_' + productoId);
    const cantidad = parseInt(inputCantidad.value) || 1;

    if (cantidad <= 0) {
        alert('La cantidad debe ser mayor que cero');
        return;
    }
    // Deshabilitar el botón temporalmente para evitar múltiples clics
    boton.disabled = true;
    boton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Agregando...';

    const formData = new FormData();
    formData.append('id_producto', productoId);
    formData.append('cantidad', cantidad);

    fetch('../php/agregar_al_carrito.php', {
        
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) throw new Error('Error en la respuesta del servidor');
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const cartCount = document.getElementById('cartCount');
            const cartBubble = document.querySelector('.cart-bubble');
            
            // Actualizar contador
            cartCount.innerText = data.total_items;
            
            // Aplicar animaciones
            cartBubble.classList.add('cart-animation');
            cartCount.classList.add('resaltar');
            
            // Restaurar el botón
            boton.disabled = false;
            boton.innerHTML = 'Agregar al carrito';
            
            // Quitar clases de animación después de que termine
            setTimeout(() => {
                cartBubble.classList.remove('cart-animation');
                cartCount.classList.remove('resaltar');
            }, 1000);
            
        } else {
            alert(data.mensaje || 'Error al agregar al carrito');
            boton.disabled = false;
            boton.innerHTML = 'Agregar al carrito';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert(error.message);
        boton.disabled = false;
        boton.innerHTML = 'Agregar al carrito';
    });
}

//RESUMEN DE COMPRA
function resumen_compra() {
        window.location.href = '../php/resumen_compra.php';
    }

document.addEventListener("DOMContentLoaded", function() {
    // Agregar evento de clic a los botones de "Cambiar a Principal"
    document.querySelectorAll(".cambiar-principal").forEach(function(btn) {
        btn.addEventListener("click", function(event) {
            event.preventDefault();  // Prevenir el comportamiento por defecto del formulario
        
            var direccionId = this.getAttribute("data-id"); // Obtener el ID de la dirección desde el atributo data-id
            var row = this.closest("tr"); // Obtener la fila (tr) donde está el botón

            // Hacer la solicitud AJAX para cambiar la dirección principal
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "../php/cambiar_direccion_principal.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            // Enviar la solicitud con el ID de la dirección
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText); // Parsear la respuesta JSON

                    if (response.success) {
                        alert(response.success); // Mostrar el mensaje de éxito

                        // Actualizar la fila para mostrar que esta es la dirección principal
                        row.querySelector(".principal-status").textContent = '✅ Sí'; // Cambiar a "Sí"
                        row.querySelector(".principal-status").classList.add("principal"); // Opcional, para cambiar estilo

                        // Deshabilitar el botón de cambiar a principal para esta dirección
                        var btnPrincipal = row.querySelector(".cambiar-principal");
                        btnPrincipal.disabled = true; // Desactivar el botón
                    } else if (response.error) {
                        alert(response.error); // Mostrar el mensaje de error
                    }
                }
            };

            // Enviar el ID de la dirección en la solicitud
            xhr.send("direccion_id=" + direccionId);
        });
    });
});

//MODIFICAR CANTIDADES

function modificarCantidad(id, accion) {
    // Mostrar feedback visual (opcional)
    const button = event.target;
    button.disabled = true;
    button.style.opacity = '0.5';
    
    fetch('../php/modificar_carrito.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}&accion=${accion}`
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Recargar la página para ver los cambios
            location.reload();
        } else {
            alert(data.message || "Error al modificar el carrito.");
            button.disabled = false;
            button.style.opacity = '1';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("Ocurrió un error al procesar la solicitud.");
        button.disabled = false;
        button.style.opacity = '1';
    });
}

//CONFIRMACION PARA ELIMINAR PRODUCTO
document.querySelectorAll('button[onclick*="eliminar"]').forEach(button => {
    button.onclick = function(e) {
        if (confirm('¿Estás seguro de que quieres eliminar este producto de tu carrito?')) {
            const id = this.getAttribute('onclick').match(/\d+/)[0];
            modificarCantidad(id, 'eliminar');
        }
    };
});

//VALIDACIÓN DE QUE LAS CONTRASEÑAS CONINCIDADN
 $(document).ready(function(){
        $("form").on("submit", function(e){
            let password = $("input[name='password']").val();
            let confirmar = $("#confirmar_contrasena").val();

            if(password !== confirmar){
                alert("Las contraseñas no coinciden.");
                e.preventDefault();
            }
        });
    });

//FUNCIÓN PARA PODER OBSERVAR LA CONTRASEÑA.
function verContra(inputId, iconId) {
        const passwordField = document.getElementById(inputId);
        const toggleIcon = document.getElementById(iconId);

        if (passwordField.type === "password") {
            passwordField.type = "text";
            toggleIcon.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            passwordField.type = "password";
            toggleIcon.classList.replace("fa-eye-slash", "fa-eye");
        }
    }

function verificarDirecciones(event) {
    event.preventDefault(); // Evitar envío inmediato

    fetch('../php/validar_direccion.php', {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.tieneDireccion) {
            // Tiene dirección, enviar el formulario
            document.getElementById('form_finalizar').submit();
        } else {
            // No tiene dirección, redirigir a mis_datos.php con mensaje
            alert('Debes agregar al menos una dirección antes de finalizar la compra.');
            window.location.href = 'mis_datos.php?mensaje=sin_direccion';
        }
    })
    .catch(error => {
        alert('Error al verificar direcciones, intenta de nuevo.');
        console.error(error);
    });
    return false; // para seguridad no enviar el form aquí
}
function verificarDatos(event) {
    event.preventDefault();

    const metodoPago = document.getElementById('metodo_pago').value;

    if (metodoPago === "") {
        alert("Por favor selecciona un método de pago antes de finalizar la compra.");
        return false; // Aquí es importante retornar false para evitar el envío
    }

    // Luego verifica las direcciones y tarjetas como ya haces:
    fetch('../php/validar_direccion.php', { method: 'POST' })
    .then(res => res.json())
    .then(data => {
        if (!data.tieneDireccion) {
            alert('Debes agregar al menos una dirección antes de finalizar la compra.');
            window.location.href = 'mis_datos.php?mensaje=sin_direccion';
            return false;
        }

        if (metodoPago === 'tarjeta') {
            fetch('../php/validar_tarjeta.php', { method: 'POST' })
            .then(res2 => res2.json())
            .then(data2 => {
                if (!data2.tieneTarjeta) {
                    alert('Debes agregar al menos una tarjeta para pagar con tarjeta.');
                    window.location.href = '../mis_datos.php?mensaje=sin_tarjeta';
                    return false;
                }
                // Todo ok, enviar el formulario
                document.getElementById('form_finalizar').submit();
            })
            .catch(err => {
                alert('Error al verificar tarjetas.');
                console.error(err);
            });
        } else {
            document.getElementById('form_finalizar').submit();
        }
    })
    .catch(err => {
        alert('Error al verificar direcciones.');
        console.error(err);
    });

    return false; // Evitar que se envíe inmediatamente
}
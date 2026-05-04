// Supongamos que la barbería abre de 9:00 a 18:00
function generarHorarios(fechaSeleccionada, horasOcupadas) {
    let contenedor = document.getElementById('horarios');
    contenedor.innerHTML = ''; 

    // Horario de inicio (9:00 AM) a fin (6:00 PM) en minutos
    let inicio = 9 * 60; 
    let fin = 18 * 60;

    for (let minutos = inicio; minutos < fin; minutos += 30) {
        let horas = Math.floor(minutos / 60);
        let mins = minutos % 60;
        
        // Formatear a HH:MM:00 (para que coincida con la BD)
        let horaStr = (horas < 10 ? "0" + horas : horas) + ":" + (mins === 0 ? "00" : "30") + ":00";
        
        let boton = document.createElement('button');
        boton.innerText = horaStr.substring(0, 5); // Mostrar solo HH:MM
        
        // Si la hora está en la lista que nos dio PHP, bloqueamos el botón
        if (horasOcupadas.includes(horaStr)) {
            boton.disabled = true;
            boton.innerText += " (Reservado)";
            boton.style.backgroundColor = "red";
        } else {
            boton.onclick = () => agendarCita(fechaSeleccionada, horaStr);
            boton.style.backgroundColor = "green";
        }
        
        contenedor.appendChild(boton);
    }
}
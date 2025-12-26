// Datos de las mantenciones
const mantenciones = [
    {
        title: "Mantención Simple",
        image: "img/revisar-MTB.jpg",
        details: [
            "Limpieza total",
            "Engrase de motor y dirección",
            "Ajustes de cambios y frenos",
            "Aprete total"
        ],
        producto: "Mantención Simple"
    },
    {
        title: "Mantención Completa",
        image: "img/bici.jpg",
        details: [
            "Desarme completo de la bicicleta",
            "Limpieza total",
            "Lubricación de mazas, eje motor, transmisión y dirección",
            "Mantenimiento pata de cambio",
            "Cambio de piolas",
            "Lubricación de pedales",
            "Ajuste de cambios y frenos",
            "Aprete total"
        ],
        producto: "Mantención Completa"
    },
    {
        title: "Mantención Full",
        image: "img/completa.jpeg",
        details: [
            "Desarme completo de la bicicleta",
            "Limpieza total",
            "Lubricación mazas, eje motor, transmisión y dirección",
            "Cambio de piolas y fundas",
            "Mantenimiento completo de suspensión cambiando su aceite y lubricación de esponjas y retenes",
            "Lubricación de pedales",
            "Ajuste de cambios y frenos",
            "Sangrado de freno",
            "Aprete total",
            "Mantenimiento completo para la transmisión (pata de cambio, shifter)"
        ],
        producto: "Mantención Full"
    },
    {
        title: "Reparación de tu Bike",
        image: "img/25961227-una-ilustración-del-dueño-de-la-tienda-de-bicicletas-en-su-taller-de-reparación-de-bicicletas.jpg",
        details: ["Explícanos qué problemas ha tenido tu bicicleta para poder repararla."],
        producto: "Reparación de tu Bike"
    }
];

// Generar tarjetas dinámicamente
const contenedor = document.getElementById("mantenciones");

mantenciones.forEach(mantencion => {
    const card = document.createElement("div");
    card.className = "card col-xs-12 col-sm-6 col-md-4 col-lg-3";

    const detailsList = mantencion.details.map(detail => `<li>${detail}</li>`).join("");

    card.innerHTML = `
        <img src="${mantencion.image}" class="card-img-top" alt="${mantencion.title}">
        <div class="card-body">
            <h5 class="card-title fw-bold">${mantencion.title}</h5>
            <ul class="card-text">${detailsList}</ul>
            <a href="https://api.whatsapp.com/send?phone=+56981873771&text=Hola!%20Estoy%20interesado%20en%20${encodeURIComponent(mantencion.producto)}" 
               class="btn btn-warning" target="_blank">Lo quiero</a>
        </div>
    `;
    contenedor.appendChild(card);
});

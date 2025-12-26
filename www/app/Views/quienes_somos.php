<?= $this->extend('layout/main') ?> <!-- Indica que extiende el layout -->

<?= $this->section('content') ?> <!-- Inicio de la sección 'content' -->
<div class="clearfix mt-2">
            <img src="img/conocenos.jpg" class="img-fluid col-md-6 float-md-end mb-3 ms-md-3">
          
            <h2 class="text-center">Conócenos</h2>
            <h2 class="text-center">Bienvenidos a Central Rider</h2>
            <p class="text-justify">
                En Central Rider nos apasiona mantener en óptimas condiciones tu bicicleta y ofrecerte los mejores repuestos y accesorios del mercado. Somos una empresa dedicada a proporcionar soluciones integrales para el mantenimiento y la mejora de tu medio de transporte.
            </p>
          
            <h2 class="text-center">¿Quiénes Somos?</h2>
            <p class="text-justify">
                Somos un equipo de profesionales con años de experiencia en el sector. Nuestra misión es ofrecer productos de alta calidad y servicios excepcionales para garantizar la satisfacción y seguridad de nuestros clientes. En Central Rider, entendemos la importancia de tener una bicicleta en perfectas condiciones y estamos aquí para ayudarte a lograrlo.
            </p>
          
            <h2 class="text-center">¿Qué Ofrecemos?</h2>
            <p class="text-justify">
                Mantenimiento de Bicicletas: Nuestros técnicos altamente capacitados se encargan de mantener tu bicicleta en excelente estado. Ofrecemos servicios de revisión, reparación y mantenimiento preventivo para garantizar que tu medio de transporte esté siempre listo para cualquier viaje.<br><br>
          
                Venta de Repuestos y Accesorios: Disponemos de una amplia variedad de repuestos originales y de calidad garantizada, así como accesorios que mejoran el rendimiento y la apariencia de tu bici. Desde pedal y frenos hasta accesorios de personalización, lo tenemos todo.<br><br>
          
                Asesoramiento Especializado: Nuestro equipo está siempre dispuesto a brindarte el mejor consejo y orientación para que puedas tomar decisiones informadas sobre el mantenimiento y mejora de tu bicicleta. Ya sea que necesites ayuda para elegir el repuesto adecuado o recomendaciones de mantenimiento, estamos aquí para ayudarte.
            </p>
          
            <h2 class="text-center">Nuestra Filosofía</h2>
            <p class="text-justify">
                En Central Rider, nos regimos por valores de integridad, calidad y compromiso. Creemos en la importancia de construir relaciones duraderas con nuestros clientes basadas en la confianza y el respeto mutuo. Nos esforzamos por ofrecer productos y servicios que superen las expectativas y contribuyan a una experiencia de conducción segura y placentera.
            </p>
          
            <h2 class="text-center">Contacto</h2>
            <p class="text-justify">
                No dudes en ponerte en contacto con nosotros para cualquier consulta o para programar una cita. Puedes visitarnos en nuestra tienda o escribirnos por nuestras redes sociales. En Central Rider, estamos siempre a tu disposición para ayudarte a mantener tu vehículo en las mejores condiciones posibles.
            </p>
        </div>
        <?= $this->endSection() ?> <!-- Fin de la sección 'content' -->
<?= $this->section('scripts') ?>
<script src="js/catalogo.js"></script>
<?= $this->endSection() ?>
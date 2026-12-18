<?php
// Carga la configuración y los componentes reutilizables.
require_once __DIR__ . '/config/config.php';
$pageTitle = APP_NAME . ' | Inicio';
require __DIR__ . '/includes/header.php';
?>

<main id="contenido">
    <!-- Hero principal -->
    <section class="hero container" aria-labelledby="hero-title">
        <div class="hero__content">
            <p class="eyebrow">PLANTILLA INICIAL · PHP + JAVASCRIPT</p>
            <h1 id="hero-title">Una base clara para construir <span>tu próximo proyecto web.</span></h1>
            <p class="hero__description">
                Una estructura ligera, adaptable y fácil de ampliar. Empieza con lo esencial
                y agrega funcionalidades conforme crezca tu aplicación.
            </p>
            <a class="button button--primary" href="#demostracion">Probar la conexión</a>
        </div>
        <div class="hero__visual" aria-hidden="true">
            <div class="code-card">
                <div class="code-card__top"><i></i><i></i><i></i><span>proyecto.php</span></div>
                <pre><code><b>&lt;?php</b>
<span class="code-purple">$proyecto</span> = <span class="code-green">'Tu idea'</span>;

<span class="code-purple">echo</span> <span class="code-green">'¡A construir!'</span>;
<b>?&gt;</b></code></pre>
            </div>
            <div class="hero__orb hero__orb--one"></div>
            <div class="hero__orb hero__orb--two"></div>
        </div>
    </section>

    <!-- Sección de características de ejemplo -->
    <section class="features section" id="caracteristicas" aria-labelledby="features-title">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">LO ESENCIAL, BIEN ORGANIZADO</p>
                <h2 id="features-title">Un punto de partida flexible</h2>
                <p>Los componentes están separados para facilitar el mantenimiento y la personalización.</p>
            </div>
            <div class="feature-grid">
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">⌘</div>
                    <h3>Estructura ordenada</h3>
                    <p>Vistas, configuración, recursos y endpoints organizados en carpetas independientes.</p>
                </article>
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">◇</div>
                    <h3>Diseño adaptable</h3>
                    <p>HTML semántico y CSS moderno con variables, Grid, Flexbox y puntos de quiebre.</p>
                </article>
                <article class="feature-card">
                    <div class="feature-card__icon" aria-hidden="true">↗</div>
                    <h3>Lista para crecer</h3>
                    <p>PHP preparado para procesar solicitudes y JavaScript modular para interactuar con la API.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- Demostración de comunicación asíncrona con PHP -->
    <section class="demo section" id="demostracion" aria-labelledby="demo-title">
        <div class="container demo__inner">
            <div>
                <p class="eyebrow">PRUEBA DE INTEGRACIÓN</p>
                <h2 id="demo-title">Frontend conectado al backend</h2>
                <p>Presiona el botón para consultar el endpoint PHP mediante Fetch API, sin recargar la página.</p>
            </div>
            <div class="demo-panel">
                <button class="button button--primary" id="apiButton" type="button">
                    Consultar API <span aria-hidden="true">→</span>
                </button>
                <p class="demo-panel__status" id="apiStatus" role="status" aria-live="polite">
                    Esperando una consulta…
                </p>
                <pre class="api-result" id="apiResult" aria-label="Respuesta de la API">La respuesta aparecerá aquí.</pre>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>

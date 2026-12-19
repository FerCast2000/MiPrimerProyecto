<?php
// Carga la configuración y los componentes reutilizables.
require_once __DIR__ . '/config/config.php';
$pageTitle = APP_NAME . ' | Inicio';

// Capturamos el header para inyectar los estilos propios de esta vista en el <head>.
ob_start();
require __DIR__ . '/includes/header.php';
$headerHtml = ob_get_clean();

$inlineStyles = <<<'CSS'
/* =========================================================
   Estilos de la vista de inicio (index.php)
   Paleta esmeralda + ámbar y componentes propios de esta página.
   ========================================================= */
:root {
    --color-bg: #f3f8f6;
    --color-text: #0f1f1a;
    --color-muted: #566579;
    --color-primary: #059669;
    --color-primary-dark: #047857;
    --color-border: rgba(15, 23, 42, .08);
    --shadow: 0 24px 60px rgba(31, 60, 50, .12);
}
html { scroll-padding-top: 92px; }
body {
    background:
        radial-gradient(900px 480px at 88% -8%, rgba(16, 185, 129, .16), transparent 62%),
        radial-gradient(720px 420px at -5% 12%, rgba(245, 158, 11, .12), transparent 58%),
        var(--color-bg);
    overflow-x: clip;
}

/* ---------- Header ---------- */
.site-header {
    position: sticky;
    top: 0;
    z-index: 50;
    background: rgba(255, 255, 255, .72);
    -webkit-backdrop-filter: blur(16px) saturate(180%);
    backdrop-filter: blur(16px) saturate(180%);
    border-bottom: 1px solid rgba(15, 23, 42, .07);
}
.navbar { min-height: 72px; }
.brand { letter-spacing: -.03em; }
.brand__mark {
    width: 36px;
    height: 36px;
    border-radius: 11px;
    background: linear-gradient(135deg, #059669, #10b981);
    box-shadow: 0 6px 16px rgba(5, 150, 105, .32);
}
.nav-links { font-size: .92rem; font-weight: 500; }
.nav-links a { transition: color .2s ease; }
.site-header .nav-cta {
    color: #fff !important;
    padding: 10px 18px;
    border-radius: 999px;
    font-weight: 700;
    background: linear-gradient(135deg, #059669, #10b981);
    box-shadow: 0 8px 20px rgba(5, 150, 105, .28);
    transition: transform .2s ease, box-shadow .2s ease;
}
.site-header .nav-cta:hover,
.site-header .nav-cta:focus-visible {
    color: #fff !important;
    transform: translateY(-1px);
    box-shadow: 0 12px 24px rgba(5, 150, 105, .36);
}

/* ---------- Hero ---------- */
.hero {
    position: relative;
    grid-template-columns: 1.05fr .95fr;
    gap: 56px;
    min-height: 600px;
    padding-block: 76px 88px;
}
.hero__badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 22px;
    padding: 7px 14px;
    border: 1px solid rgba(5, 150, 105, .22);
    border-radius: 999px;
    background: rgba(255, 255, 255, .75);
    box-shadow: 0 4px 14px rgba(31, 60, 50, .06);
    color: var(--color-primary-dark);
    font-size: .74rem;
    font-weight: 800;
    letter-spacing: .1em;
    text-transform: uppercase;
}
.hero__badge-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #f59e0b;
    box-shadow: 0 0 0 4px rgba(245, 158, 11, .18);
    animation: badge-pulse 2.4s ease-in-out infinite;
}
@keyframes badge-pulse {
    0%, 100% { box-shadow: 0 0 0 3px rgba(245, 158, 11, .18); }
    50% { box-shadow: 0 0 0 6px rgba(245, 158, 11, .07); }
}
.hero h1 {
    max-width: 640px;
    margin: 0;
    font-size: clamp(2.6rem, 5vw, 4.4rem);
    font-weight: 800;
    line-height: 1.05;
    letter-spacing: -.055em;
    color: #0b1a16;
}
.hero h1 span {
    color: transparent;
    background: linear-gradient(120deg, #047857 0%, #10b981 45%, #f59e0b 100%);
    -webkit-background-clip: text;
    background-clip: text;
}
.hero__description {
    max-width: 530px;
    margin: 22px 0 30px;
    color: var(--color-muted);
    font-size: 1.08rem;
    line-height: 1.7;
}
.hero__actions { display: flex; flex-wrap: wrap; gap: 14px; }
.button {
    min-height: 52px;
    padding: 0 24px;
    border-radius: 14px;
    font-weight: 700;
    letter-spacing: -.01em;
}
.button--primary {
    background: linear-gradient(135deg, #059669, #10b981);
    color: #fff;
    box-shadow: 0 12px 28px rgba(5, 150, 105, .32);
}
.button--primary:hover {
    background: linear-gradient(135deg, #047857, #059669);
    box-shadow: 0 16px 34px rgba(5, 150, 105, .4);
}
.button--ghost {
    background: rgba(255, 255, 255, .8);
    border: 1px solid rgba(15, 23, 42, .10);
    color: var(--color-text);
    box-shadow: 0 4px 14px rgba(31, 60, 50, .05);
}
.button--ghost:hover {
    border-color: rgba(5, 150, 105, .35);
    color: var(--color-primary-dark);
    background: #fff;
}
.hero__stats {
    display: flex;
    flex-wrap: wrap;
    gap: 28px;
    margin-top: 34px;
    padding-top: 24px;
    border-top: 1px solid rgba(15, 23, 42, .08);
}
.stat { display: flex; flex-direction: column; gap: 2px; }
.stat strong { font-size: 1.35rem; font-weight: 800; letter-spacing: -.03em; color: #0b1a16; }
.stat span { font-size: .82rem; color: var(--color-muted); }

/* ---------- Hero: visual ---------- */
.hero__visual { min-height: 400px; }
.hero__orb { filter: blur(6px); }
.hero__orb--one {
    width: 320px;
    height: 320px;
    right: -2%;
    top: -4%;
    background: radial-gradient(circle at 35% 35%, rgba(16, 185, 129, .5), rgba(5, 150, 105, .12) 58%, transparent 72%);
}
.hero__orb--two {
    width: 200px;
    height: 200px;
    left: -2%;
    bottom: -2%;
    background: radial-gradient(circle at 40% 40%, rgba(245, 158, 11, .45), transparent 68%);
}
.code-card {
    position: relative;
    z-index: 2;
    width: min(100%, 430px);
    border: 1px solid rgba(255, 255, 255, .08);
    border-radius: 22px;
    background: linear-gradient(180deg, #102420, #0a1714);
    box-shadow: 0 32px 70px rgba(8, 28, 22, .38), inset 0 1px 0 rgba(255, 255, 255, .07);
    transform: rotate(-1.5deg);
}
.code-card__top {
    height: 46px;
    background: rgba(255, 255, 255, .02);
    border-bottom: 1px solid rgba(255, 255, 255, .07);
    color: #9db0aa;
}
.code-card pre { padding: 28px 30px; font-size: .9rem; line-height: 2.05; }
.code-purple { color: #6ee7b7; }
.code-green { color: #fcd34d; }
.hero__chip {
    position: absolute;
    z-index: 3;
    right: 0;
    bottom: 4px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 13px 16px;
    border: 1px solid rgba(255, 255, 255, .9);
    border-radius: 16px;
    background: rgba(255, 255, 255, .86);
    -webkit-backdrop-filter: blur(10px);
    backdrop-filter: blur(10px);
    box-shadow: 0 20px 45px rgba(31, 60, 50, .16);
    color: #44564f;
    font: .72rem/1.6 ui-monospace, SFMono-Regular, Consolas, monospace;
    transform: rotate(1.5deg);
}
.hero__chip-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #f59e0b;
    box-shadow: 0 0 0 4px rgba(245, 158, 11, .18);
}
.hero__chip-key { color: #d97706; }

/* ---------- Secciones ---------- */
.section { padding-block: 96px; }
.features {
    background: #fff;
    border-block: 1px solid rgba(15, 23, 42, .06);
}
.section-heading { max-width: 640px; margin: 0 auto 48px; }
.section-heading .eyebrow { color: var(--color-primary); letter-spacing: .16em; }
.section-heading h2 {
    font-size: clamp(2rem, 3.2vw, 2.9rem);
    font-weight: 800;
    letter-spacing: -.045em;
    color: #0b1a16;
}
.section-heading > p:last-child { margin-top: 16px; color: var(--color-muted); line-height: 1.7; }
.feature-grid { gap: 22px; }
.feature-card {
    position: relative;
    padding: 30px;
    border: 1px solid rgba(15, 23, 42, .07);
    border-radius: 20px;
    background: #fff;
    box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
}
.feature-card:hover {
    transform: translateY(-4px);
    border-color: rgba(5, 150, 105, .25);
    box-shadow: 0 22px 45px rgba(31, 60, 50, .10);
}
.feature-card__index {
    position: absolute;
    top: 24px;
    right: 26px;
    color: #c7d2ce;
    font-size: .74rem;
    font-weight: 800;
    letter-spacing: .08em;
}
.feature-card__icon {
    width: 48px;
    height: 48px;
    margin-bottom: 20px;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(5, 150, 105, .14), rgba(16, 185, 129, .10));
    color: var(--color-primary-dark);
    font-size: 1.35rem;
}
.feature-card:nth-child(2) .feature-card__icon {
    background: linear-gradient(135deg, rgba(245, 158, 11, .18), rgba(251, 191, 36, .08));
    color: #b45309;
}
.feature-card:nth-child(3) .feature-card__icon {
    background: linear-gradient(135deg, rgba(13, 148, 136, .16), rgba(5, 150, 105, .10));
    color: #0f766e;
}
.feature-card h3 { margin: 0 0 10px; font-size: 1.1rem; font-weight: 700; letter-spacing: -.02em; color: #0b1a16; }
.feature-card p { color: var(--color-muted); line-height: 1.65; }

/* ---------- Demo (sección oscura) ---------- */
.demo {
    background:
        radial-gradient(820px 420px at 85% 0%, rgba(245, 158, 11, .20), transparent 62%),
        radial-gradient(600px 320px at 0% 100%, rgba(16, 185, 129, .26), transparent 60%),
        #0a1714;
    color: #e7f0ec;
}
.demo .eyebrow { color: #6ee7b7; letter-spacing: .16em; }
.demo h2 { color: #fff; font-weight: 800; letter-spacing: -.045em; }
.demo__inner { grid-template-columns: .95fr 1.05fr; gap: 56px; }
.demo__description { max-width: 440px; margin: 16px 0 0; color: #9fb3ab; line-height: 1.7; }
.demo__steps { list-style: none; display: grid; gap: 16px; margin: 30px 0 0; padding: 0; }
.demo__steps li {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    color: #c6d4cf;
    font-size: .94rem;
    line-height: 1.55;
}
.demo__steps strong { color: #fff; font-weight: 700; }
.demo__steps code {
    padding: 2px 7px;
    border-radius: 6px;
    background: rgba(110, 231, 183, .14);
    color: #a7f3d0;
    font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
    font-size: .82em;
}
.demo__step-num {
    flex: none;
    display: grid;
    place-items: center;
    width: 27px;
    height: 27px;
    margin-top: 1px;
    border-radius: 9px;
    background: linear-gradient(135deg, #6ee7b7, #fcd34d);
    color: #0a1714;
    font-size: .76rem;
    font-weight: 800;
}
.demo-panel {
    padding: 0;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, .12);
    border-radius: 22px;
    background: rgba(255, 255, 255, .055);
    -webkit-backdrop-filter: blur(14px);
    backdrop-filter: blur(14px);
    box-shadow: 0 30px 70px rgba(0, 0, 0, .35);
}
.demo-panel__bar {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 14px 18px;
    border-bottom: 1px solid rgba(255, 255, 255, .08);
    color: #9db0aa;
    font: .74rem ui-monospace, SFMono-Regular, Consolas, monospace;
}
.demo-panel__bar i { width: 8px; height: 8px; border-radius: 50%; background: rgba(255, 255, 255, .22); }
.demo-panel__bar i:nth-child(1) { background: #f87171; }
.demo-panel__bar i:nth-child(2) { background: #fbbf24; }
.demo-panel__bar i:nth-child(3) { background: #34d399; }
.demo-panel__bar span { margin-left: 8px; }
.demo-panel__body { padding: 26px; }
.demo-panel__status {
    display: flex;
    align-items: center;
    gap: 10px;
    min-height: 24px;
    margin: 16px 0 12px;
    color: #c6d4cf;
    font-size: .9rem;
}
.demo-panel__status::before {
    content: "";
    flex: none;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #fbbf24;
    box-shadow: 0 0 0 4px rgba(251, 191, 36, .16);
}
.api-result {
    min-height: 92px;
    margin: 0;
    padding: 18px;
    border: 1px solid rgba(255, 255, 255, .08);
    border-radius: 14px;
    background: rgba(4, 10, 9, .72);
    color: #a7f3d0;
    font-size: .85rem;
    line-height: 1.65;
}

/* ---------- Footer ---------- */
.site-footer {
    padding-block: 30px;
    background: #07110f;
    color: #8b9c96;
    border-top: 1px solid rgba(255, 255, 255, .06);
}
.footer__links a { transition: color .2s ease; }
.footer__links a:hover { color: #fff; }

/* ---------- Responsive ---------- */
@media (max-width: 860px) {
    .hero { grid-template-columns: 1fr; gap: 36px; min-height: auto; padding-block: 56px 72px; }
    .hero__visual { min-height: 340px; }
    .hero__orb--one { width: 240px; height: 240px; }
    .hero__chip { right: 6px; }
    .feature-grid { grid-template-columns: 1fr; }
    .demo__inner { grid-template-columns: 1fr; gap: 36px; }
    .section { padding-block: 72px; }
}
@media (max-width: 560px) {
    .container { width: min(100% - 32px, var(--container)); }
    .navbar { min-height: 66px; }
    .site-header .nav-cta { padding: 8px 14px; font-size: .82rem; }
    .hero h1 { font-size: clamp(2.3rem, 11.5vw, 3.2rem); }
    .hero__stats { gap: 18px; }
    .stat strong { font-size: 1.2rem; }
    .code-card { transform: none; }
    .code-card pre { padding: 20px 22px; font-size: .8rem; }
    .hero__chip { right: 8px; bottom: -6px; padding: 10px 12px; font-size: .64rem; }
    .feature-card { padding: 24px; }
    .section-heading { margin-bottom: 34px; }
    .section { padding-block: 60px; }
    .demo-panel__body { padding: 20px; }
    .site-footer { padding-block: 24px; }
}
@media (prefers-reduced-motion: reduce) {
    .hero__badge-dot { animation: none; }
    .button, .feature-card { transition: none; }
}
CSS;

echo str_replace('</head>', "<style>\n{$inlineStyles}\n</style>\n</head>", $headerHtml);
?>

<main id="contenido">
    <!-- Hero principal -->
    <section class="hero container" aria-labelledby="hero-title">
        <div class="hero__content">
            <p class="hero__badge">
                <span class="hero__badge-dot" aria-hidden="true"></span>
                Plantilla inicial · PHP + JavaScript
            </p>
            <h1 id="hero-title">Tu próximo gran proyecto web <span>empieza aquí.</span></h1>
            <p class="hero__description">
                Una estructura ligera, adaptable y fácil de ampliar. Empieza con lo esencial
                y agrega funcionalidades conforme crezca tu aplicación.
            </p>
            <div class="hero__actions">
                <a class="button button--primary" href="#demostracion">
                    Probar la conexión <span aria-hidden="true">→</span>
                </a>
                <a class="button button--ghost" href="#caracteristicas">Ver características</a>
            </div>
            <div class="hero__stats">
                <div class="stat"><strong>0</strong><span>dependencias externas</span></div>
                <div class="stat"><strong>PHP 8+</strong><span>sin frameworks</span></div>
                <div class="stat"><strong>100%</strong><span>adaptable a móvil</span></div>
            </div>
        </div>
        <div class="hero__visual" aria-hidden="true">
            <div class="code-card">
                <div class="code-card__top"><i></i><i></i><i></i><span>proyecto.php</span></div>
                <pre><code><b>&lt;?php</b>
<span class="code-purple">$proyecto</span> = <span class="code-green">'Tu idea'</span>;

<span class="code-purple">echo</span> <span class="code-green">'¡A construir!'</span>;
<b>?&gt;</b></code></pre>
            </div>
            <div class="hero__chip">
                <span class="hero__chip-dot"></span>
                <div>
                    <span class="hero__chip-key">"success":</span> true<br>
                    <span class="hero__chip-key">"status":</span> 200 OK
                </div>
            </div>
            <div class="hero__orb hero__orb--one"></div>
            <div class="hero__orb hero__orb--two"></div>
        </div>
    </section>

    <!-- Sección de características de ejemplo -->
    <section class="features section" id="caracteristicas" aria-labelledby="features-title">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Lo esencial, bien organizado</p>
                <h2 id="features-title">Un punto de partida flexible</h2>
                <p>Los componentes están separados para facilitar el mantenimiento y la personalización.</p>
            </div>
            <div class="feature-grid">
                <article class="feature-card">
                    <span class="feature-card__index" aria-hidden="true">01</span>
                    <div class="feature-card__icon" aria-hidden="true">⌘</div>
                    <h3>Estructura ordenada</h3>
                    <p>Vistas, configuración, recursos y endpoints organizados en carpetas independientes.</p>
                </article>
                <article class="feature-card">
                    <span class="feature-card__index" aria-hidden="true">02</span>
                    <div class="feature-card__icon" aria-hidden="true">◇</div>
                    <h3>Diseño adaptable</h3>
                    <p>HTML semántico y CSS moderno con variables, Grid, Flexbox y puntos de quiebre.</p>
                </article>
                <article class="feature-card">
                    <span class="feature-card__index" aria-hidden="true">03</span>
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
                <p class="eyebrow">Prueba de integración</p>
                <h2 id="demo-title">Frontend conectado al backend</h2>
                <p class="demo__description">
                    Presiona el botón para consultar el endpoint PHP mediante Fetch API, sin recargar la página.
                </p>
                <ol class="demo__steps">
                    <li>
                        <span class="demo__step-num" aria-hidden="true">1</span>
                        <span>Pulsa <strong>Consultar API</strong> para lanzar una petición <code>GET</code>.</span>
                    </li>
                    <li>
                        <span class="demo__step-num" aria-hidden="true">2</span>
                        <span>PHP procesa la solicitud y responde en formato <code>JSON</code>.</span>
                    </li>
                    <li>
                        <span class="demo__step-num" aria-hidden="true">3</span>
                        <span>La respuesta se muestra aquí mismo, sin recargar la página.</span>
                    </li>
                </ol>
            </div>
            <div class="demo-panel">
                <div class="demo-panel__bar" aria-hidden="true">
                    <i></i><i></i><i></i><span>GET /api/ejemplo.php</span>
                </div>
                <div class="demo-panel__body">
                    <button class="button button--primary" id="apiButton" type="button">
                        Consultar API <span aria-hidden="true">→</span>
                    </button>
                    <p class="demo-panel__status" id="apiStatus" role="status" aria-live="polite">
                        Esperando una consulta…
                    </p>
                    <pre class="api-result" id="apiResult" aria-label="Respuesta de la API">La respuesta aparecerá aquí.</pre>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>

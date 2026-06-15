<?php
require_once BASE_PATH . '/src/controllers/HomeController.php';
$controller  = new HomeController($pdo);
$data        = $controller->getData();
$servicios   = $data['servicios'];
$testimonios = $data['testimonios'];
$noticias    = $data['noticias'];
?>

<section class="hero">
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <div class="hero-badge">✨ Inscripciones Abiertas 2026</div>
                <h1>Aprende, Crea y <span>Crece</span> con Nosotros</h1>
                <p>Espacio de aprendizaje creativo para niños y jóvenes. Talleres y programas diseñados para despertar el talento de cada estudiante.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#contacto" class="btn-hero">📝 Inscríbete Ahora</a>
                    <a href="#servicios" class="btn-hero-outline">Ver Programas</a>
                </div>
                <div class="stat-bar">
                    <div class="stat-item"><span class="stat-num">500+</span><span class="stat-label">Estudiantes</span></div>
                    <div class="stat-item"><span class="stat-num">12</span><span class="stat-label">Programas</span></div>
                    <div class="stat-item"><span class="stat-num">8</span><span class="stat-label">Años de experiencia</span></div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-emoji-grid">
                    <div class="emoji-card float-1"><div class="emoji">🎨</div><p>Arte y Dibujo</p></div>
                    <div class="emoji-card float-2"><div class="emoji">🎭</div><p>Teatro</p></div>
                    <div class="emoji-card float-3"><div class="emoji">🎵</div><p>Música</p></div>
                    <div class="emoji-card float-2"><div class="emoji">🤸</div><p>Danza</p></div>
                    <div class="emoji-card float-1"><div class="emoji">💻</div><p>Programación</p></div>
                    <div class="emoji-card float-3"><div class="emoji">📚</div><p>Académico</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="servicios" id="servicios">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Nuestros <span>Servicios</span></h2>
            <div class="title-line bg-warning mx-auto"></div>
            <p class="text-muted mt-3 fs-5">Programas diseñados para cada edad y talento</p>
        </div>
        <div class="row g-4">
            <?php if (!empty($servicios)): ?>
                <?php foreach ($servicios as $s): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="service-card">
                            <div class="service-icon"><i class="<?= htmlspecialchars($s['icon_class'] ?? 'bi bi-star') ?> fs-2"></i></div>
                            <h5><?= htmlspecialchars($s['name']) ?></h5>
                            <p><?= htmlspecialchars($s['description'] ?? '') ?></p>
                            <?php if (!empty($s['schedule_info'])): ?>
                                <span class="service-schedule">📅 <?= htmlspecialchars($s['schedule_info']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-md-6 col-lg-4"><div class="service-card"><div class="service-icon">🎨</div><h5>Arte y Pintura</h5><p>Desarrolla tu creatividad con técnicas de dibujo y pintura.</p><span class="service-schedule">📅 Lunes y Miércoles · 3pm–5pm</span></div></div>
                <div class="col-md-6 col-lg-4"><div class="service-card"><div class="service-icon">🎵</div><h5>Taller de Música</h5><p>Aprende guitarra, piano y teoría musical en un ambiente divertido.</p><span class="service-schedule">📅 Martes y Jueves · 4pm–6pm</span></div></div>
                <div class="col-md-6 col-lg-4"><div class="service-card"><div class="service-icon">💻</div><h5>Programación Creativa</h5><p>Introducción al pensamiento computacional y Python para niños.</p><span class="service-schedule">📅 Sábados · 9am–12pm</span></div></div>
                <div class="col-md-6 col-lg-4"><div class="service-card"><div class="service-icon">🤸</div><h5>Danza y Movimiento</h5><p>Ballet, danza moderna y folclor para todas las edades.</p><span class="service-schedule">📅 Lunes, Miér y Vie · 5pm–7pm</span></div></div>
                <div class="col-md-6 col-lg-4"><div class="service-card"><div class="service-icon">🎭</div><h5>Teatro y Expresión</h5><p>Oratoria y actuación. Vence el miedo a hablar en público.</p><span class="service-schedule">📅 Viernes · 3pm–6pm</span></div></div>
                <div class="col-md-6 col-lg-4"><div class="service-card"><div class="service-icon">📚</div><h5>Refuerzo Académico</h5><p>Matemáticas, Ciencias e Inglés con metodología lúdica.</p><span class="service-schedule">📅 Lunes a Viernes · 2pm–4pm</span></div></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="testimonios" id="testimonios">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Lo que dicen las <span>Familias</span></h2>
            <div class="title-line bg-primary mx-auto"></div>
            <p class="text-muted mt-3 fs-5">Opiniones reales de nuestros estudiantes y padres</p>
        </div>
        <div class="row g-4">
            <?php if (!empty($testimonios)): ?>
                <?php foreach ($testimonios as $t): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="testimonial-card">
                            <div class="quote-icon">"</div>
                            <div class="stars"><?= str_repeat('★', $t['rating'] ?? 5) ?></div>
                            <p class="testimonial-text"><?= htmlspecialchars($t['comment']) ?></p>
                            <div class="testimonial-author">
                                <div class="author-avatar">👤</div>
                                <div><div class="author-name"><?= htmlspecialchars($t['author_name']) ?></div><div class="author-role"><?= htmlspecialchars($t['author_role'] ?? '') ?></div></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-md-6 col-lg-4"><div class="testimonial-card"><div class="quote-icon">"</div><div class="stars">★★★★★</div><p class="testimonial-text">Mi hija ha cambiado desde que empezó el taller de arte. Ahora tiene más confianza y pasa horas pintando en casa.</p><div class="testimonial-author"><div class="author-avatar">👩</div><div><div class="author-name">María González</div><div class="author-role">Mamá de estudiante · Arte</div></div></div></div></div>
                <div class="col-md-6 col-lg-4"><div class="testimonial-card"><div class="quote-icon">"</div><div class="stars">★★★★★</div><p class="testimonial-text">El taller de programación fue lo mejor. Mi hijo aprendió a crear sus propios juegos y ahora quiere estudiar ingeniería.</p><div class="testimonial-author"><div class="author-avatar">👨</div><div><div class="author-name">Carlos Rodríguez</div><div class="author-role">Papá de estudiante · Programación</div></div></div></div></div>
                <div class="col-md-6 col-lg-4"><div class="testimonial-card"><div class="quote-icon">"</div><div class="stars">★★★★★</div><p class="testimonial-text">Llevo 2 años en danza y es lo mejor de mi semana. Las profes son muy buenas y el ambiente es súper bonito.</p><div class="testimonial-author"><div class="author-avatar">👧</div><div><div class="author-name">Sofía Martínez</div><div class="author-role">Estudiante · Danza</div></div></div></div></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="noticias" id="noticias">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Noticias y <span>Eventos</span></h2>
            <div class="title-line bg-warning mx-auto"></div>
            <p class="text-muted mt-3 fs-5">Mantente al día con todo lo que pasa en Manitas Creativas</p>
        </div>
        <div class="row g-4">
            <?php if (!empty($noticias)): ?>
                <?php foreach ($noticias as $n): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="news-card">
                            <div class="news-img" style="background: linear-gradient(135deg, #667eea, #764ba2);">📰</div>
                            <div class="news-body">
                                <span class="news-tag <?= $n['post_type'] === 'event' ? 'tag-evento' : 'tag-noticia' ?>"><?= $n['post_type'] === 'event' ? '🗓 Evento' : '📰 Noticia' ?></span>
                                <div class="news-title"><?= htmlspecialchars($n['title']) ?></div>
                                <p class="news-excerpt"><?= htmlspecialchars(substr($n['content'], 0, 120)) ?>...</p>
                                <div class="news-date">📅 <?= date('d M, Y', strtotime($n['published_at'])) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-md-6 col-lg-4"><div class="news-card"><div class="news-img" style="background: linear-gradient(135deg, #667eea, #764ba2);">🎨</div><div class="news-body"><span class="news-tag tag-evento">🗓 Evento</span><div class="news-title">Festival de Arte Fin de Año 2026</div><p class="news-excerpt">Exhibición de los trabajos más destacados del año. ¡Familias bienvenidas!</p><div class="news-date">📅 15 de Diciembre, 2026</div></div></div></div>
                <div class="col-md-6 col-lg-4"><div class="news-card"><div class="news-img" style="background: linear-gradient(135deg, #f093fb, #f5576c);">🎭</div><div class="news-body"><span class="news-tag tag-noticia">📰 Noticia</span><div class="news-title">Nuevos Cupos Disponibles para Semestre II</div><p class="news-excerpt">Abrimos inscripciones para el segundo semestre de 2026. ¡Cupos limitados!</p><div class="news-date">📅 1 de Junio, 2026</div></div></div></div>
                <div class="col-md-6 col-lg-4"><div class="news-card"><div class="news-img" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">💻</div><div class="news-body"><span class="news-tag tag-evento">🗓 Evento</span><div class="news-title">Hackathon Infantil: Crea tu App</div><p class="news-excerpt">Competencia de programación para niños de 8 a 15 años. ¡Premios para los ganadores!</p><div class="news-date">📅 20 de Julio, 2026</div></div></div></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="contacto" id="contacto">
    <div class="container">
        <div class="row gy-5 align-items-center">
            <div class="col-lg-5">
                <h2 class="section-title">¿Listo para <span>Inscribirte</span>?</h2>
                <div class="title-line bg-warning" style="margin: 12px 0 0;"></div>
                <p style="color:rgba(255,255,255,0.8); margin-top:1rem; margin-bottom:2rem;">Déjanos tus datos y te contactamos para explicarte todo sobre nuestros programas.</p>
                <div class="d-flex align-items-center gap-3 mb-4"><div class="contact-icon">📍</div><div class="contact-info-text"><strong>Dirección</strong><span>Calle 45 #12-30, Colombia</span></div></div>
                <div class="d-flex align-items-center gap-3 mb-4"><div class="contact-icon">📞</div><div class="contact-info-text"><strong>Teléfono</strong><span>+57 (601) 234-5678</span></div></div>
                <div class="d-flex align-items-center gap-3 mb-4"><div class="contact-icon">📧</div><div class="contact-info-text"><strong>Correo</strong><span>info@manitascreativas.com</span></div></div>
                <div class="d-flex align-items-center gap-3"><div class="contact-icon">🕐</div><div class="contact-info-text"><strong>Horario</strong><span>Lunes a Sábado · 8am – 7pm</span></div></div>
            </div>
            <div class="col-lg-7">
                <div class="contact-form-wrap">
                    <h4 style="font-weight:800; margin-bottom:24px;">📝 Solicitar Información</h4>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Nombre del Padre/Madre *</label><input type="text" class="form-control" placeholder="Ej: Ana Martínez" id="parent_name"></div>
                        <div class="col-md-6"><label class="form-label">Teléfono *</label><input type="tel" class="form-control" placeholder="Ej: 300 123 4567" id="phone"></div>
                        <div class="col-12"><label class="form-label">Correo Electrónico *</label><input type="email" class="form-control" placeholder="ejemplo@correo.com" id="email"></div>
                        <div class="col-12">
                            <label class="form-label">Programa de Interés</label>
                            <select class="form-select" id="target_level_id">
                                <option value="">Selecciona un programa...</option>
                                <option value="1">Arte y Pintura</option>
                                <option value="2">Taller de Música</option>
                                <option value="3">Programación Creativa</option>
                                <option value="4">Danza y Movimiento</option>
                                <option value="5">Teatro y Expresión</option>
                                <option value="6">Refuerzo Académico</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label">Mensaje (opcional)</label><textarea class="form-control" rows="3" placeholder="Cuéntanos sobre tu hijo/a, edad, experiencia previa..." id="message"></textarea></div>
                        <div class="col-12"><button class="btn-submit" onclick="enviarFormulario()">🚀 Enviar Solicitud</button></div>
                    </div>
                    <div id="form-msg" class="mt-3" style="display:none;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ManúCash - Soluciones Financieras al Instante</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0C0F50',
                        secondary: '#FEBF02',
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .sparkle {
            animation: sparkle 1.5s infinite;
        }
        @keyframes sparkle {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.8; }
            100% { transform: scale(1); opacity: 1; }
        }
        .hero-bg {
            background-image: linear-gradient(rgba(12, 15, 80, 0.8), rgba(12, 15, 80, 0.7)), url('Img/hero_bg_v3.jpg');
            background-size: cover;
            background-position: center top;
        }
    </style>
</head>
<body class="font-sans text-gray-800 antialiased">

    <!-- Navigation -->
    <nav id="navbar" class="fixed w-full z-50 transition-all duration-300 bg-primary shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center">
                    <!-- Logo placeholder - Replace src with actual path if needed, currently using the file provided in prompt context logic -->
                    <img src="Img/Logo.png" alt="ManúCash Logo" class="h-12 w-auto"> 
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#inicio" class="text-white hover:text-secondary font-medium transition">Inicio</a>
                    <a href="#nosotros" class="text-white hover:text-secondary font-medium transition">Nosotros</a>
                    <a href="#productos" class="text-white hover:text-secondary font-medium transition">Productos</a>
                    <a href="#salud" class="text-white hover:text-secondary font-medium transition">Salud</a>
                    <a href="#preguntas" class="text-white hover:text-secondary font-medium transition">Preguntas</a>
                    <a href="#contacto" class="bg-secondary text-primary px-6 py-2 rounded-full font-bold hover:bg-yellow-400 transition shadow-lg transform hover:-translate-y-0.5">
                        Pide tu préstamo
                    </a>
                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-white hover:text-secondary focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="#inicio" class="block px-3 py-2 text-primary hover:bg-gray-50">Inicio</a>
                <a href="#nosotros" class="block px-3 py-2 text-primary hover:bg-gray-50">Nosotros</a>
                <a href="#productos" class="block px-3 py-2 text-primary hover:bg-gray-50">Productos</a>
                <a href="#salud" class="block px-3 py-2 text-primary hover:bg-gray-50">Salud</a>
                <a href="#preguntas" class="block px-3 py-2 text-primary hover:bg-gray-50">Preguntas</a>
                <a href="#contacto" class="block px-3 py-2 text-secondary font-bold">Pide tu préstamo</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="inicio" class="hero-bg h-screen flex items-center justify-center text-white pt-20">
        <div class="text-center px-4 max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                ManúCash <span class="text-secondary">te da la mano</span>
            </h1>
            <p class="text-xl md:text-2xl mb-10 text-gray-200">
                Otorgamos préstamos ágiles y personalizados para respaldar tus objetivos.
            </p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="#contacto" class="bg-secondary text-primary px-8 py-4 rounded-full font-bold text-lg hover:bg-yellow-400 transition shadow-xl transform hover:-translate-y-1">
                    Solicitar Préstamo
                </a>
                <a href="#salud" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white hover:text-primary transition">
                    Ver Planes de Salud
                </a>
            </div>
        </div>
    </section>

    <!-- Nosotros -->
    <section id="nosotros" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12">
                <div class="h-full">
                    <img src="Img/nosotros_v2.jpg" alt="Equipo ManúCash" class="rounded-2xl shadow-2xl w-full h-full object-cover">
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-primary mb-6">Sobre Nosotros</h2>
                    <div class="space-y-6 text-gray-600">
                        <div>
                            <h3 class="text-xl font-bold text-secondary mb-2">Misión</h3>
                            <p>Satisfacer necesidades de financiamiento de forma ágil.</p>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-secondary mb-2">Visión</h3>
                            <p>Ser una institución financiera sostenible, competitiva y reconocida.</p>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-secondary mb-2">Valores</h3>
                            <ul class="list-disc list-inside">
                                <li><strong>Transparencia:</strong> Claridad y honestidad.</li>
                                <li><strong>Eficiencia:</strong> Soluciones rápidas, valorando el tiempo del cliente.</li>
                                <li><strong>Respeto:</strong> Trato digno a clientes y colaboradores.</li>
                                <li><strong>Pasión:</strong> Compromiso con el éxito y la mejora continua.</li>
                                <li><strong>Humildad:</strong> Apertura para aprender y mejorar.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Productos -->
    <section id="productos" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-primary">Nuestros Productos</h2>
                <p class="mt-4 text-gray-600">Diseñados para cada etapa de tu vida</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Card 1: Emprendedor -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-2 border border-gray-100">
                    <div class="h-48 overflow-hidden">
                        <img src="Img/producto_emprendedor.jpg" alt="Crédito Emprendedor" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-primary mb-2">Crédito Emprendedor</h3>
                        <div class="text-4xl font-bold text-primary mb-2">S/ 500 - S/ 4,000</div>
                        <p class="text-sm text-gray-500 mb-4">Plazos: 1 a 15 meses (Semanal, Quincenal o Mensual)</p>
                        <ul class="space-y-3 text-gray-600">
                            <li class="flex items-start"><i class="fas fa-check text-secondary mt-1 mr-2"></i> <span>Negocio propio (antigüedad min. 6 meses)</span></li>
                            <li class="flex items-start"><i class="fas fa-check text-secondary mt-1 mr-2"></i> <span>DNI y ser dueño del negocio</span></li>
                            <li class="flex items-start"><i class="fas fa-check text-secondary mt-1 mr-2"></i> <span>Recibo de luz o agua y sustento de ingresos</span></li>
                        </ul>
                        <a href="#contacto" class="block w-full text-center bg-primary text-white mt-8 py-3 rounded-lg font-bold hover:bg-blue-900 transition">Solicitar Ahora</a>
                    </div>
                </div>

                <!-- Card 2: Personal -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-2 border-2 border-secondary relative">
                    <div class="absolute top-0 right-0 bg-secondary text-primary text-xs font-bold px-3 py-1 rounded-bl-lg">POPULAR</div>
                    <div class="h-48 overflow-hidden">
                        <img src="Img/producto_personal.png" alt="Crédito Personal" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-primary mb-2">Crédito Personal</h3>
                        <div class="text-4xl font-bold text-primary mb-2">S/ 500 - S/ 4,000</div>
                        <p class="text-sm text-gray-500 mb-4">Plazos: 1 a 15 meses. Libre disponibilidad.</p>
                        <ul class="space-y-3 text-gray-600">
                            <li class="flex items-start"><i class="fas fa-check text-secondary mt-1 mr-2"></i> <span>Buen historial crediticio</span></li>
                            <li class="flex items-start"><i class="fas fa-check text-secondary mt-1 mr-2"></i> <span>DNI y recibo de luz o agua</span></li>
                            <li class="flex items-start"><i class="fas fa-check text-secondary mt-1 mr-2"></i> <span>Boletas de pago o sustento de ingresos</span></li>
                            <li class="flex items-start"><i class="fas fa-check text-secondary mt-1 mr-2"></i> <span>Casa propia o familiar</span></li>
                        </ul>
                        <a href="#contacto" class="block w-full text-center bg-secondary text-primary mt-8 py-3 rounded-lg font-bold hover:bg-yellow-400 transition">Solicitar Ahora</a>
                    </div>
                </div>

                <!-- Card 3: Garantía -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-2 border border-gray-100">
                    <div class="h-48 overflow-hidden">
                        <img src="Img/producto_garantia.png" alt="Crédito Con Garantía" class="w-full h-full object-cover">
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-primary mb-2">Crédito Con Garantía</h3>
                        <div class="text-4xl font-bold text-primary mb-2">S/ 200 - S/ 1,000</div>
                        <p class="text-sm text-gray-500 mb-4">Plazo: Único de 1 mes. (Celular, Tablet, Laptop)</p>
                        <ul class="space-y-3 text-gray-600">
                            <li class="flex items-start"><i class="fas fa-check text-secondary mt-1 mr-2"></i> <span>Dispositivo operativo y en buenas condiciones</span></li>
                            <li class="flex items-start"><i class="fas fa-check text-secondary mt-1 mr-2"></i> <span>DNI y vivir en Trujillo</span></li>
                            <li class="flex items-start"><i class="fas fa-check text-secondary mt-1 mr-2"></i> <span>El dispositivo se devuelve al pagar</span></li>
                        </ul>
                        <a href="#contacto" class="block w-full text-center bg-primary text-white mt-8 py-3 rounded-lg font-bold hover:bg-blue-900 transition">Solicitar Ahora</a>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Salud -->
    <section id="salud" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-12">
                <!-- Image Side -->
                <div class="w-full lg:w-5/12">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl h-full">
                        <img src="Img/doctor.png" alt="Asistencia Médica" class="w-full h-full object-cover transform hover:scale-105 transition duration-700">
                        <div class="absolute bottom-0 left-0 bg-gradient-to-t from-primary/90 to-transparent p-8 w-full">
                            <p class="text-white text-lg font-bold">"Tu salud en buenas manos"</p>
                        </div>
                    </div>
                </div>

                <!-- Content Side -->
                <div class="w-full lg:w-7/12">
                    <div class="text-left mb-10">
                        <h2 class="text-3xl font-bold text-primary">Asistencias Médicas</h2>
                        <p class="mt-4 text-gray-600 text-lg">Protege a tus seres queridos. Accede a nuestros planes de asistencias médicas y atiéndete en las mejores clínicas a nivel nacional. En alianza con <strong>IGS</strong>.</p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Plan 6 Meses -->
                        <div class="bg-white p-6 rounded-2xl shadow-lg border-t-4 border-primary hover:shadow-xl transition">
                            <h3 class="text-xl font-bold text-primary mb-2">Plan 6 Meses</h3>
                            <div class="text-3xl font-bold text-secondary mb-4">S/ 79<span class="text-sm text-gray-500 font-normal"> (Único)</span></div>
                            <ul class="space-y-2 text-gray-600 mb-6 text-sm">
                                <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-2"></i> Aló Doctor (Ilimitado)</li>
                                <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-2"></i> Consulta Médica (1)</li>
                                <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-2"></i> Telemedicina (2)</li>
                                <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-2"></i> Emergencia (1)</li>
                            </ul>
                            <a href="#contacto" class="block w-full text-center border-2 border-primary text-primary py-2 rounded-lg font-bold hover:bg-primary hover:text-white transition">Elegir Plan</a>
                        </div>

                        <!-- Plan 12 Meses -->
                        <div class="bg-white p-6 rounded-2xl shadow-lg border-t-4 border-secondary hover:shadow-xl transition relative">
                            <div class="absolute top-0 right-0 bg-secondary text-primary text-[10px] font-bold px-2 py-1 rounded-bl-lg">MEJOR OPCIÓN</div>
                            <h3 class="text-xl font-bold text-primary mb-2">Plan 12 Meses</h3>
                            <div class="text-3xl font-bold text-secondary mb-4">S/ 149<span class="text-sm text-gray-500 font-normal"> (Único)</span></div>
                            <ul class="space-y-2 text-gray-600 mb-6 text-sm">
                                <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-2"></i> Aló Doctor (Ilimitado)</li>
                                <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-2"></i> Consulta Médica (3)</li>
                                <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-2"></i> Telemedicina (4)</li>
                                <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-2"></i> Emergencia (2)</li>
                            </ul>
                            <a href="#contacto" class="block w-full text-center bg-secondary text-primary py-2 rounded-lg font-bold hover:bg-yellow-400 transition">Elegir Plan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="preguntas" class="py-20 bg-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-primary text-center mb-12">Condiciones y Ayuda</h2>
            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div class="border rounded-lg overflow-hidden">
                    <button class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 flex justify-between items-center focus:outline-none" onclick="toggleFAQ(this)">
                        <span class="font-bold text-primary">¿Cuáles son las condiciones de las Asistencias Médicas?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </button>
                    <div class="hidden px-6 py-4 bg-white text-gray-600 border-t">
                        <ul class="list-disc list-inside">
                            <li>Es un solo pago y las asistencias no tienen límite de monto.</li>
                            <li>Cobertura a nivel nacional en clínicas especializadas.</li>
                            <li>Válido para mayores de 18 años (nacionales o extranjeros con DNI/CE).</li>
                            <li>Activación en 7 días hábiles; servicios se solicitan por teléfono.</li>
                        </ul>
                    </div>
                </div>
                <!-- FAQ Item 2 -->
                <div class="border rounded-lg overflow-hidden">
                    <button class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 flex justify-between items-center focus:outline-none" onclick="toggleFAQ(this)">
                        <span class="font-bold text-primary">¿Cuánto demoran en desembolsar el crédito?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </button>
                    <div class="hidden px-6 py-4 bg-white text-gray-600 border-t">
                        El desembolso es rápido, aproximadamente en 12 horas, con asesoría personalizada.
                    </div>
                </div>
                <!-- FAQ Item 3 -->
                <div class="border rounded-lg overflow-hidden">
                    <button class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 flex justify-between items-center focus:outline-none" onclick="toggleFAQ(this)">
                        <span class="font-bold text-primary">Libro de Reclamaciones</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </button>
                    <div class="hidden px-6 py-4 bg-white text-gray-600 border-t">
                        Disponible vía formulario online y físico para gestionar insatisfacciones con el servicio.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonios -->
    <section class="py-20 bg-gray-100 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-primary text-center mb-12">Lo que dicen nuestros clientes</h2>
            
            <div class="max-w-5xl mx-auto">
                <!-- Card Container -->
                <div id="testimonial-slider" class="relative bg-white rounded-3xl shadow-2xl overflow-hidden min-h-[500px] md:h-[450px]">
                    
                    <!-- Slide 1: Vendedora de Mercado -->
                    <div class="testimonial-slide absolute inset-0 w-full h-full transition-opacity duration-700 opacity-100 flex flex-col md:flex-row">
                        <!-- Image Side -->
                        <div class="w-full md:w-5/12 h-64 md:h-full relative">
                            <img src="Img/testimonio_mercado.png" alt="Janneth Sanchez" class="absolute inset-0 w-full h-full object-cover">
                        </div>
                        <!-- Content Side -->
                        <div class="w-full md:w-7/12 p-8 md:p-12 flex flex-col justify-center text-left bg-white">
                            <i class="fas fa-quote-left text-5xl text-secondary/40 mb-6"></i>
                            <p class="text-xl md:text-2xl text-gray-600 italic mb-8 leading-relaxed">"Gracias a ManúCash pude renovar la mercadería de mi puesto en el mercado. La rapidez fue clave para no perder la campaña escolar."</p>
                            <div>
                                <h4 class="text-2xl font-bold text-primary">Janneth Sanchez</h4>
                                <span class="text-secondary font-bold uppercase tracking-wide text-sm">Comerciante de Mercado</span>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2: Vendedor de Abarrotes -->
                    <div class="testimonial-slide absolute inset-0 w-full h-full transition-opacity duration-700 opacity-0 flex flex-col md:flex-row">
                        <!-- Image Side -->
                        <div class="w-full md:w-5/12 h-64 md:h-full relative">
                            <img src="Img/testimonio_bodega.png" alt="Carlos Mendez" class="absolute inset-0 w-full h-full object-cover">
                        </div>
                        <!-- Content Side -->
                        <div class="w-full md:w-7/12 p-8 md:p-12 flex flex-col justify-center text-left bg-white">
                            <i class="fas fa-quote-left text-5xl text-secondary/40 mb-6"></i>
                            <p class="text-xl md:text-2xl text-gray-600 italic mb-8 leading-relaxed">"Surtir mi bodega nunca fue tan fácil. Con el crédito emprendedor crecí mi negocio de abarrotes y ahora tengo dos locales."</p>
                            <div>
                                <h4 class="text-2xl font-bold text-primary">Carlos Mendez</h4>
                                <span class="text-secondary font-bold uppercase tracking-wide text-sm">Dueño de Bodega</span>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 3: Oficinista -->
                    <div class="testimonial-slide absolute inset-0 w-full h-full transition-opacity duration-700 opacity-0 flex flex-col md:flex-row">
                        <!-- Image Side -->
                        <div class="w-full md:w-5/12 h-64 md:h-full relative">
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Maria Fernandez" class="absolute inset-0 w-full h-full object-cover">
                        </div>
                        <!-- Content Side -->
                        <div class="w-full md:w-7/12 p-8 md:p-12 flex flex-col justify-center text-left bg-white">
                            <i class="fas fa-quote-left text-5xl text-secondary/40 mb-6"></i>
                            <p class="text-xl md:text-2xl text-gray-600 italic mb-8 leading-relaxed">"Como oficinista, valoro la seriedad. El plan de salud y el crédito personal fueron la solución perfecta para mis vacaciones."</p>
                            <div>
                                <h4 class="text-2xl font-bold text-primary">Maria Fernandez</h4>
                                <span class="text-secondary font-bold uppercase tracking-wide text-sm">Analista Administrativa</span>
                            </div>
                        </div>
                    </div>

                </div>
                
                <!-- Dots Indicator -->
                <div class="flex justify-center mt-8 gap-3">
                    <div class="dot w-3 h-3 rounded-full bg-secondary cursor-pointer transition-all hover:scale-125"></div>
                    <div class="dot w-3 h-3 rounded-full bg-gray-300 cursor-pointer transition-all hover:scale-125"></div>
                    <div class="dot w-3 h-3 rounded-full bg-gray-300 cursor-pointer transition-all hover:scale-125"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contacto -->
    <section id="contacto" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <h2 class="text-3xl font-bold text-primary mb-6">Contáctanos</h2>
                    <p class="text-gray-600 mb-8">Estamos listos para ayudarte a alcanzar tus metas. Escríbenos o visítanos.</p>
                    
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="bg-secondary p-3 rounded-full text-primary mr-4">
                                <i class="fas fa-map-marker-alt text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary">Dirección</h4>
                                <p class="text-gray-600">Jr. San Martín 271-A, Centro Histórico, Trujillo</p>
                                <p class="text-sm text-gray-500">Lun-Vie: 9am-1pm y 3pm-6pm | Sáb: 9am-1pm</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="bg-secondary p-3 rounded-full text-primary mr-4">
                                <i class="fas fa-phone text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary">Teléfono / WhatsApp</h4>
                                <p class="text-gray-600">(044) 252368 / 971950758</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="bg-secondary p-3 rounded-full text-primary mr-4">
                                <i class="fas fa-envelope text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary">Correo</h4>
                                <p class="text-gray-600">contacto@manucashperu.com</p>
                            </div>
                        </div>
                    </div>

                    <!-- Map Placeholder -->
                    <div class="mt-8 h-64 bg-gray-300 rounded-xl overflow-hidden relative">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3901.666!2d-77.0!3d-12.0!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTLCsDAwJzAwLjAiUyA3N8KwMDAnMDAuMCJX!5e0!3m2!1sen!2spe!4v1600000000000!5m2!1sen!2spe" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-xl">
                    <form action="procesar_formulario.php" method="POST" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre Completo</label>
                                <input type="text" name="nombre" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">DNI</label>
                                <input type="text" name="dni" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition">
                            </div>
                        </div>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                                <input type="tel" name="telefono" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico</label>
                                <input type="email" name="correo" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Asunto</label>
                            <select name="asunto" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition">
                                <option>Solicitud de Préstamo</option>
                                <option>Información de Salud</option>
                                <option>Consulta General</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mensaje</label>
                            <textarea name="mensaje" rows="4" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-primary text-white py-3 rounded-lg font-bold text-lg hover:bg-blue-900 transition shadow-lg">
                            Enviar Mensaje
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2025 ManúCash. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Chatbot Widget -->
    <div id="chatbot-container" class="fixed bottom-6 right-6 z-50 flex flex-col items-end font-sans">
        <!-- Chat Window (Hidden by default) -->
        <div id="chat-window" class="hidden bg-white w-[350px] h-[500px] rounded-3xl shadow-2xl mb-4 flex flex-col overflow-hidden border border-gray-100 transition-all duration-300 transform origin-bottom-right">
            <!-- Header -->
            <div class="bg-[#0C0F50] text-white p-5 flex justify-between items-center rounded-t-3xl">
                <div class="flex items-center gap-3">
                    <div class="text-2xl">🤖</div>
                    <div>
                        <h3 class="font-bold text-lg leading-tight">ManúBot ✨</h3>
                        <p class="text-xs text-gray-300 font-light">Asistente Inteligente</p>
                    </div>
                </div>
                <button onclick="toggleChat()" class="text-white/80 hover:text-white transition"><i class="fas fa-times text-lg"></i></button>
            </div>
            
            <!-- Messages Area -->
            <div id="chat-messages" class="flex-1 p-5 overflow-y-auto space-y-4 bg-gray-50">
                <!-- Welcome Message -->
                <div class="bg-white p-4 rounded-2xl rounded-tl-none shadow-sm text-gray-700 text-[15px] leading-relaxed border border-gray-100">
                    ¡Hola! Soy ManúBot. 🤖 ✨<br><br>
                    Cuéntame, ¿buscas un préstamo para tu negocio o algo personal? ¡Estoy aquí para ayudarte a elegir!
                </div>
            </div>
            
            <!-- Input Area -->
            <div class="p-4 bg-white border-t border-gray-100">
                <div class="flex gap-2 items-center">
                    <input type="text" id="user-input" placeholder="Escribe tu consulta aquí..." class="flex-1 px-4 py-3 border border-gray-200 rounded-full text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition text-gray-600 placeholder-gray-400" onkeypress="handleEnter(event)">
                    <button onclick="sendMessage()" class="bg-[#0C0F50] text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-blue-900 transition shadow-md transform hover:scale-105">
                        <i class="fas fa-paper-plane text-sm"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Chat Button -->
        <button onclick="toggleChat()" class="bg-secondary text-primary w-16 h-16 rounded-full shadow-2xl flex items-center justify-center text-3xl hover:scale-110 transition duration-300 relative group">
            <i class="fas fa-robot"></i>
            <span class="absolute top-0 right-0 -mt-1 -mr-1 flex h-4 w-4">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                <span class="relative inline-flex rounded-full h-4 w-4 bg-white"></span>
            </span>
            <!-- Sparkles decoration -->
            <span class="absolute -top-2 -right-2 text-xl animate-pulse">✨</span>
        </button>
    </div>

    <script>
        // Mobile Menu Toggle
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });

        // FAQ Toggle
        function toggleFAQ(button) {
            const content = button.nextElementSibling;
            const icon = button.querySelector('i');
            content.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }

        // Testimonial Slider
        let currentSlide = 0;
        const slides = document.querySelectorAll('.testimonial-slide');
        
        function showSlide(index) {
            slides.forEach((slide, i) => {
                if (i === index) {
                    slide.classList.remove('opacity-0');
                    slide.classList.add('opacity-100');
                } else {
                    slide.classList.remove('opacity-100');
                    slide.classList.add('opacity-0');
                }
            });
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        setInterval(nextSlide, 5000);

        // Chatbot Logic
        const apiKey = "AIzaSyBvhJ_Z8pT9SzYVVDotDkA5Tddryc2vmqk"; // CONFIGURAR API KEY AQUÍ
        const chatMessages = document.getElementById('chat-messages');
        const userInput = document.getElementById('user-input');

        function toggleChat() {
            document.getElementById('chat-window').classList.toggle('hidden');
        }

        function handleEnter(e) {
            if (e.key === 'Enter') sendMessage();
        }

        function addMessage(text, isUser) {
            const div = document.createElement('div');
            div.className = isUser 
                ? 'bg-primary text-white p-3 rounded-lg rounded-tr-none shadow-sm max-w-[80%] ml-auto text-sm'
                : 'bg-white text-gray-800 p-3 rounded-lg rounded-tl-none shadow-sm max-w-[80%] text-sm';
            div.textContent = text;
            chatMessages.appendChild(div);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        async function sendMessage() {
            const text = userInput.value.trim();
            if (!text) return;

            addMessage(text, true);
            userInput.value = '';

            if (!apiKey) {
                setTimeout(() => addMessage("Lo siento, el sistema de chat no está configurado (Falta API Key).", false), 500);
                return;
            }

            // Show typing indicator
            const loadingDiv = document.createElement('div');
            loadingDiv.className = 'bg-white text-gray-500 p-3 rounded-lg rounded-tl-none shadow-sm max-w-[80%] text-sm italic';
            loadingDiv.textContent = 'Escribiendo...';
            loadingDiv.id = 'loading-msg';
            chatMessages.appendChild(loadingDiv);

            try {
                const response = await fetch(`https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=${apiKey}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        contents: [{
                            parts: [{
                                text: `Eres un experto asesor financiero de ManúCash. 
                                Contexto: ManúCash ofrece préstamos (Emprendedor, Personal, Garantía) y planes de salud.
                                Usa la información disponible en la web para responder.
                                Usuario dice: ${text}`
                            }]
                        }]
                    })
                });

                const data = await response.json();
                const reply = data.candidates[0].content.parts[0].text;
                
                document.getElementById('loading-msg').remove();
                addMessage(reply, false);

            } catch (error) {
                document.getElementById('loading-msg').remove();
                addMessage("Hubo un error al conectar con el asistente.", false);
                console.error(error);
            }
        }
    </script>
    <script>
        // Christmas Animations (Active until Dec 27, 2025)
        // Christmas Animations (Active until Dec 27, 2025)
        (function() {
            const endDate = new Date('2025-12-27T23:59:59');
            if (new Date() > endDate) return;

            // Add styles
            const style = document.createElement('style');
            style.textContent = `
                .snowflake {
                    position: fixed;
                    top: -20px;
                    z-index: 9999;
                    color: #FFF;
                    font-size: 1em;
                    user-select: none;
                    pointer-events: none;
                    text-shadow: 0 0 5px #000;
                    animation-name: fall;
                    animation-timing-function: linear;
                    animation-iteration-count: infinite;
                }
                @keyframes fall {
                    to { transform: translateY(105vh); }
                }
                /* Christmas Pop-up */
                .christmas-modal {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.7);
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    z-index: 10000;
                    opacity: 0;
                    pointer-events: none;
                    transition: opacity 0.5s ease;
                }
                .christmas-modal.active {
                    opacity: 1;
                    pointer-events: auto;
                }
                .christmas-content {
                    background: white;
                    padding: 2rem;
                    border-radius: 20px;
                    text-align: center;
                    max-width: 90%;
                    width: 400px;
                    position: relative;
                    border: 4px solid #FEBF02; /* Secondary color */
                    box-shadow: 0 0 20px rgba(254, 191, 2, 0.5);
                    transform: scale(0.8);
                    transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                }
                .christmas-modal.active .christmas-content {
                    transform: scale(1);
                }
                .christmas-title {
                    color: #0C0F50; /* Primary color */
                    font-size: 1.8rem;
                    font-weight: bold;
                    margin-bottom: 1rem;
                }
                .christmas-message {
                    color: #333;
                    font-size: 1.1rem;
                    margin-bottom: 1.5rem;
                    line-height: 1.5;
                }
                .christmas-close {
                    background: #0C0F50;
                    color: white;
                    border: none;
                    padding: 10px 25px;
                    border-radius: 50px;
                    font-weight: bold;
                    cursor: pointer;
                    transition: transform 0.2s, background 0.2s;
                }
                .christmas-close:hover {
                    background: #FEBF02;
                    color: #0C0F50;
                    transform: scale(1.05);
                }
                .christmas-icon {
                    font-size: 3rem;
                    margin-bottom: 1rem;
                    animation: bounce 2s infinite;
                }
                @keyframes bounce {
                    0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
                    40% {transform: translateY(-10px);}
                    60% {transform: translateY(-5px);}
                }
            `;
            document.head.appendChild(style);

            // Create snowflakes
            function createSnowflake() {
                const snowflake = document.createElement('div');
                snowflake.classList.add('snowflake');
                snowflake.textContent = '❄';
                snowflake.style.left = Math.random() * 100 + 'vw';
                const duration = Math.random() * 3 + 2; // 2-5s
                snowflake.style.animationDuration = duration + 's';
                snowflake.style.opacity = Math.random();
                // Increased size: 15px to 35px (was 10px to 20px)
                snowflake.style.fontSize = (Math.random() * 20 + 15) + 'px';
                
                document.body.appendChild(snowflake);
                
                // Remove after animation
                setTimeout(() => {
                    snowflake.remove();
                }, duration * 1000);
            }

            setInterval(createSnowflake, 200);

            // Create Pop-up
            const modal = document.createElement('div');
            modal.className = 'christmas-modal';
            modal.innerHTML = `
                <div class="christmas-content">
                    <div class="christmas-icon">🎄🎅</div>
                    <h2 class="christmas-title">¡Feliz Navidad!</h2>
                    <p class="christmas-message">ManúCash les desea a todos sus clientes una Feliz Navidad llena de paz y prosperidad.</p>
                    <button class="christmas-close">Gracias, cerrar</button>
                </div>
            `;
            document.body.appendChild(modal);

            // Show pop-up with delay
            setTimeout(() => {
                modal.classList.add('active');
            }, 1000);

            // Close logic
            modal.querySelector('.christmas-close').addEventListener('click', () => {
                modal.classList.remove('active');
                setTimeout(() => modal.remove(), 500); // Remove from DOM after transition
            });
        })();
    </script>
</body>
</html>

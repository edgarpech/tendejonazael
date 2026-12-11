/*
 * Traductor ES -> EN del sitio público (sin servicios externos).
 * Se descarga solo cuando la persona elige inglés (ver resources/views/components/i18n.blade.php).
 *
 * Cómo funciona: recorre los nodos de texto y atributos (placeholder, aria-label, title, alt) de la
 * página y reemplaza cada texto en español por su equivalente de DICT. También vigila los cambios
 * de la página (Alpine.js pinta filtros, paginación, etc.) para traducir lo nuevo.
 * No se traducen: nombres de productos, reseñas de clientes ni el contenido de los artículos del blog.
 *
 * Para agregar o corregir una traducción edita DICT: la llave es el texto en español tal como
 * aparece en pantalla (espacios colapsados), el valor es el inglés.
 */
(function () {
	'use strict';

	var DICT = {
 "Tendejón Azael | Tienda de Abarrotes en Chabihau, Yucatán": "Tendejón Azael | Grocery Store in Chabihau, Yucatán",
 "Inicio": "Home",
 "Nuestros Productos": "Our Products",
 "Marcas": "Brands",
 "Contacto": "Contact",
 "Blog": "Blog",
 "Sobre Nosotros": "About Us",
 "Tienda de abarrotes en Chabihau, Yucatán": "Grocery store in Chabihau, Yucatán",
 "Calidad y confianza en cada compra": "Quality and trust in every purchase",
 "Tu tendejón familiar desde 2005. Los mejores productos al alcance de tu mano.": "Your family corner store since 2005. The best products within arm's reach.",
 "Ver productos": "View products",
 "Cómo llegar": "Get directions",
 "Desde 2005": "Since 2005",
 "21 años de experiencia": "21 years of experience",
 "+1000 Productos": "+1000 Products",
 "Gran variedad": "Wide variety",
 "Mejores Precios": "Best Prices",
 "Siempre competitivos": "Always competitive",
 "Atención Familiar": "Family Service",
 "Servicio personalizado": "Personalized service",
 "Todos": "All",
 "ABARROTES": "GROCERIES",
 "ACCESORIOS": "ACCESSORIES",
 "BOTANAS": "SNACKS",
 "CARNES FRIAS": "COLD CUTS",
 "CONDIMENTOS": "SEASONINGS",
 "CUIDADO PERSONAL": "PERSONAL CARE",
 "DULCES": "CANDY",
 "FRUTAS Y VERDURAS": "FRUITS AND VEGETABLES",
 "GALLETAS": "COOKIES",
 "GOLOSINAS": "TREATS",
 "JUEGOS": "GAMES",
 "LIMPIEZA": "CLEANING",
 "LÁCTEOS": "DAIRY",
 "MAQUILLAJE": "MAKEUP",
 "MEDICAMENTOS": "MEDICINE",
 "PAGO DE SERVICIOS": "BILL PAYMENTS",
 "PAN Y GALLETAS": "BREAD AND COOKIES",
 "PAPELERIA": "STATIONERY",
 "PESCA": "FISHING",
 "REFRESCOS": "SODAS",
 "ROPA": "CLOTHING",
 "TELEFONIA": "PHONE & TELECOM",
 "Ver Todos los Productos": "View All Products",
 "Marcas que manejamos": "Brands we carry",
 "Lo que dicen nuestros clientes": "What our customers say",
 "Tu opinión nos ayuda a mejorar. ¡Déjanos una reseña en Google!": "Your opinion helps us improve. Leave us a review on Google!",
 "Dejar Reseña en Google": "Leave a Google Review",
 "¿Vienes de visita?": "Visiting?",
 "Lee nuestra guía de la playa y el puerto de Chabihau": "Read our guide to the beach and port of Chabihau",
 "Dirección": "Address",
 "Calle 21 #88E entre 14 y 16": "Calle 21 #88E between 14 and 16",
 "Calle principal rumbo a Santa Clara": "Main street toward Santa Clara",
 "Teléfonos": "Phone numbers",
 "Horario de Atención": "Business Hours",
 "Lunes a Domingo": "Monday to Sunday",
 "Ver ubicación en Google Maps": "View location on Google Maps",
 "Tu tienda de abarrotes de confianza desde 2005.": "Your trusted grocery store since 2005.",
 "Enlaces Rápidos": "Quick Links",
 "Preguntas Frecuentes": "Frequently Asked Questions",
 "Aviso de Privacidad": "Privacy Notice",
 "Síguenos": "Follow us",
 "Usamos cookies para el funcionamiento del sitio y para medir las visitas. Si continúas navegando, aceptas nuestro": "We use cookies for the site to work and to measure visits. By continuing to browse, you accept our",
 "Rechazar": "Reject",
 "Aceptar": "Accept",
 "Cambiar modo oscuro": "Toggle dark mode",
 "Traducir página": "Change language",
 "Abrir menú de navegación": "Open navigation menu",
 "Volver arriba": "Back to top",
 "Buscar productos...": "Search products...",
 "QR Reseña Google": "Google review QR code",
 "Ubicación de Tendejón Azael en Google Maps": "Location of Tendejón Azael on Google Maps",
 "Productos y precios | Abarrotes en Chabihau, Yucatán": "Products and prices | Groceries in Chabihau, Yucatán",
 "Productos": "Products",
 "Catálogo de Productos": "Product Catalog",
 "Explora todo nuestro catálogo de productos": "Explore our entire product catalog",
 "En": "At",
 "encontrarás todo lo que necesitas para tus vacaciones en Chabihau y la costa norte de Yucatán. Nuestro catálogo incluye más de 1000 productos: desde los": "you'll find everything you need for your vacation in Chabihau and the north coast of Yucatán. Our catalog includes more than 1000 products: from",
 "abarrotes básicos": "basic groceries",
 "para armar tu despensa, hasta": "to stock your pantry, to",
 "bebidas frías, snacks, hielo y agua purificada": "cold drinks, snacks, ice and purified water",
 "— esenciales para disfrutar un día de playa. También contamos con productos de": "— essentials for enjoying a day at the beach. We also carry products for",
 "limpieza, higiene personal, lácteos y dulces": "cleaning, personal hygiene, dairy and candy",
 "de las marcas que más te gustan. Usa los filtros para encontrar exactamente lo que buscas, o simplemente explora las categorías para descubrir nuestra variedad. Todos los precios que ves aquí son los mismos que manejamos en la tienda física, actualizados regularmente para tu comodidad.": "from the brands you like most. Use the filters to find exactly what you're looking for, or simply browse the categories to discover our variety. All the prices you see here are the same as in our physical store, updated regularly for your convenience.",
 "Filtros": "Filters",
 "Buscar": "Search",
 "Categorías": "Categories",
 "Todas las categorías": "All categories",
 "Ordenar por": "Sort by",
 "Nombre A-Z": "Name A-Z",
 "Menor precio": "Lowest price",
 "Mayor precio": "Highest price",
 "Limpiar Filtros": "Clear Filters",
 "A-Z": "A-Z",
 "Menor $": "Low $",
 "Mayor $": "High $",
 "× Limpiar": "× Clear",
 "Todas": "All",
 "producto(s) encontrado(s)": "product(s) found",
 "No se encontraron productos": "No products found",
 "Intenta con otros filtros de búsqueda": "Try other search filters",
 "Ver todos los productos": "View all products",
 "Página": "Page",
 "de": "of",
 "productos)": "products)",
 "Preguntar disponibilidad": "Ask about availability",
 "Disponible": "Available",
 "Pocas piezas": "Few left",
 "Agotado": "Out of stock",
 "Listado de productos": "Product list",
 "Catálogo completo de Tendejón Azael en Chabihau, Yucatán. Para usar los filtros, búsqueda y paginación necesitas activar JavaScript.": "Complete catalog of Tendejón Azael in Chabihau, Yucatán. To use filters, search and pagination you need to enable JavaScript.",
 "Nombre del producto...": "Product name...",
 "Buscar producto...": "Search product...",
 "Ver detalles del producto": "View product details",
 "Cerrar": "Close",
 "Sin categoría": "Uncategorized",
 "Sobre Nosotros | Tienda en Chabihau, Yucatán desde 2005": "About Us | Store in Chabihau, Yucatán since 2005",
 "Volver al inicio": "Back to home",
 "Más que una tienda, somos parte de la comunidad de Chabihau": "More than a store, we are part of the Chabihau community",
 "Nuestra Historia": "Our Story",
 "Tendejón Azael nació en": "Tendejón Azael was born in",
 "como un pequeño puesto de Coca-Cola en el corazón de Chabihau, un tranquilo puerto pesquero en la costa norte de Yucatán. En": "as a small Coca-Cola stand in the heart of Chabihau, a quiet fishing port on the north coast of Yucatán. In",
 "formalizamos el negocio con un alta oficial. Lo que comenzó como un modesto puesto de refrescos se ha convertido en un punto de referencia para los habitantes del pueblo y los miles de visitantes que llegan cada temporada vacacional.": "we made the business official with a formal registration. What began as a modest soda stand has become a landmark for the people of the town and the thousands of visitors who arrive every vacation season.",
 "El nombre \"Tendejón\" refleja nuestras raíces yucatecas — así es como en la península llamamos a las tiendas de la esquina, esas donde encuentras de todo, desde lo básico para la despensa hasta ese antojito que no puede faltar.": "The name \"Tendejón\" reflects our Yucatecan roots — it's what we call corner stores on the peninsula, the places where you find everything, from pantry basics to that treat you can't go without.",
 "Azael": "Azael",
 ", el nombre de uno de los hijos de la familia fundadora, le da ese toque personal que nos caracteriza.": ", the name of one of the founding family's sons, gives it the personal touch that defines us.",
 "A lo largo de los años hemos crecido para ofrecer un catálogo cada vez más amplio: abarrotes, bebidas frías, snacks, hielo, productos de higiene, artículos de limpieza y mucho más. Todo pensado para que nuestros clientes — ya sean vecinos del pueblo o familias de vacaciones — encuentren lo que necesitan sin tener que desplazarse hasta Motul o Mérida.": "Over the years we have grown to offer an ever wider catalog: groceries, cold drinks, snacks, ice, hygiene products, cleaning supplies and much more. All designed so that our customers — whether locals or families on vacation — find what they need without having to travel to Motul or Mérida.",
 "Nuestra Misión": "Our Mission",
 "Ser la tienda de confianza de Chabihau, ofreciendo productos de calidad a precios accesibles, con un servicio cálido y cercano que haga sentir a cada cliente como en casa. Queremos que tanto los vecinos como los visitantes tengan la tranquilidad de encontrar todo lo que necesitan a la vuelta de la esquina.": "To be Chabihau's trusted store, offering quality products at affordable prices, with warm and friendly service that makes every customer feel at home. We want locals and visitors alike to have the peace of mind of finding everything they need right around the corner.",
 "Nuestra Visión": "Our Vision",
 "Convertirnos en el mejor punto de abastecimiento de la costa norte de Yucatán, incorporando tecnología para mejorar la experiencia de compra sin perder la esencia de tienda de barrio que nos define. Buscamos crecer de manera sustentable, apoyando siempre a nuestra comunidad.": "To become the best supply point on the north coast of Yucatán, adding technology to improve the shopping experience without losing the neighborhood-store essence that defines us. We aim to grow sustainably, always supporting our community.",
 "¿Por qué elegirnos?": "Why choose us?",
 "Horario Amplio": "Long Hours",
 "Abiertos todos los días de 7:00 AM a 9:00 PM. Horario extendido en temporada vacacional.": "Open every day from 7:00 AM to 9:00 PM. Extended hours during vacation season.",
 "Fácil de Encontrar": "Easy to Find",
 "En la calle principal de Chabihau, a dos calles del centro rumbo a Santa Clara y a pocos minutos de la playa.": "On Chabihau's main street, two blocks from the center toward Santa Clara and a few minutes from the beach.",
 "Variedad": "Variety",
 "Más de 1000 productos: abarrotes, bebidas, snacks, hielo, limpieza, higiene y más.": "More than 1000 products: groceries, drinks, snacks, ice, cleaning, hygiene and more.",
 "Trato Familiar": "Family Treatment",
 "Somos una familia que atiende con calidez. Aquí te conocemos por tu nombre y te ayudamos con gusto.": "We are a family that serves with warmth. Here we know you by name and are happy to help.",
 "Compromiso con Chabihau": "Commitment to Chabihau",
 "Para nosotros, Chabihau no es solo donde está nuestra tienda — es nuestro hogar. Por eso nos importa el bienestar de la comunidad. Colaboramos con las iniciativas locales, apoyamos las festividades del pueblo y procuramos ofrecer empleo a jóvenes de la zona.": "For us, Chabihau is not just where our store is — it's our home. That's why we care about the well-being of the community. We collaborate with local initiatives, support the town's festivities and try to offer jobs to young people in the area.",
 "Creemos firmemente que una tienda de barrio puede ser un motor de cambio positivo. Cada compra que haces con nosotros apoya directamente a una familia yucateca y contribuye a la economía local de este hermoso rincón de la costa norte.": "We firmly believe a neighborhood store can be a driver of positive change. Every purchase you make with us directly supports a Yucatecan family and contributes to the local economy of this beautiful corner of the north coast.",
 "Chabihau, playa y puerto: guías y consejos | Tendejón Azael": "Chabihau beach and port: guides and tips | Tendejón Azael",
 "Blog de Tendejón Azael": "Tendejón Azael Blog",
 "Guías de viaje, recomendaciones, recetas y todo lo que necesitas saber sobre Chabihau y la costa norte de Yucatán.": "Travel guides, recommendations, recipes and everything you need to know about Chabihau and the north coast of Yucatán.",
 "turismo": "tourism",
 "Leer más": "Read more",
 "comunidad": "community",
 "guias": "guides",
 "recomendaciones": "recommendations",
 "¿Vienes a Chabihau?": "Coming to Chabihau?",
 "Encuentra tu hospedaje ideal en la costa norte": "Find your ideal lodging on the north coast",
 "Casas de playa, cabañas y hoteles cerca de Chabihau, Telchac Puerto y la Riviera Maya. Reserva con la mejor tarifa garantizada.": "Beach houses, cabins and hotels near Chabihau, Telchac Puerto and the Riviera Maya. Book with the best guaranteed rate.",
 "Ver hospedajes": "View lodgings",
 "Preguntas frecuentes | Tienda en Chabihau, Yucatán": "FAQ | Store in Chabihau, Yucatán",
 "Resolvemos tus dudas más comunes sobre nuestra tienda y servicios": "We answer your most common questions about our store and services",
 "Información General": "General Information",
 "¿Cuál es el horario de Tendejón Azael?": "What are Tendejón Azael's hours?",
 "Estamos abiertos": "We are open",
 "todos los días del año": "every day of the year",
 ", de": ", from",
 "7:00 de la mañana a 9:00 de la noche": "7:00 in the morning to 9:00 at night",
 "(21:00 hrs). En": "(21:00). During",
 "temporada vacacional": "vacation season",
 "(Semana Santa, verano) extendemos nuestro horario": "(Holy Week, summer) we extend our hours",
 "hasta las 10:00 u 11:00 de la noche": "until 10:00 or 11:00 at night",
 ". Sabemos que en la playa los horarios son diferentes, por eso nos adaptamos para que siempre tengas donde comprar lo que necesitas.": ". We know that hours are different at the beach, so we adapt so you always have somewhere to buy what you need.",
 "¿Dónde se encuentra la tienda?": "Where is the store located?",
 "Nos ubicamos en la": "We are located at",
 "Calle 21 entre 14 y 16": "Calle 21 between 14 and 16",
 "en Chabihau, municipio de Yobaín, Yucatán. Estamos en la calle principal, a dos calles del centro rumbo a Santa Clara y a pocos minutos caminando de la playa. Si vienes por la carretera desde Yobaín, la tienda es fácil de encontrar, a mano derecha a dos cuadras — cualquier vecino te puede indicar dónde estamos.": "in Chabihau, municipality of Yobaín, Yucatán. We are on the main street, two blocks from the center toward Santa Clara and a few minutes' walk from the beach. If you come by the road from Yobaín, the store is easy to find, on the right-hand side two blocks in — any neighbor can tell you where we are.",
 "¿Desde cuándo existe Tendejón Azael?": "Since when has Tendejón Azael existed?",
 "Todo comenzó en": "It all began in",
 "como un pequeño puesto de Coca-Cola, y en": "as a small Coca-Cola stand, and in",
 "formalizamos el negocio con un alta oficial. Llevamos dos décadas sirviendo a la comunidad de Chabihau y a todos los visitantes que llegan a disfrutar de este hermoso puerto yucateco. Lo que empezó como un modesto puesto se ha convertido en un referente del pueblo.": "we made the business official with a formal registration. We have spent two decades serving the Chabihau community and all the visitors who come to enjoy this beautiful Yucatecan port. What started as a modest stand has become a landmark of the town.",
 "Productos y Servicios": "Products and Services",
 "¿Qué tipo de productos venden?": "What kinds of products do you sell?",
 "Ofrecemos un catálogo amplio que incluye:": "We offer a wide catalog that includes:",
 "abarrotes": "groceries",
 "(aceite, arroz, frijol, enlatados, pasta, café, galletas),": "(oil, rice, beans, canned goods, pasta, coffee, cookies),",
 "bebidas": "drinks",
 "frías y calientes (refrescos, agua, jugos),": "cold and hot (sodas, water, juices),",
 "snacks y frituras": "snacks and chips",
 "dulces": "candy",
 "bolsitas de hielo de 1 kg": "1 kg ice bags",
 "agua purificada": "purified water",
 "lácteos": "dairy",
 "productos de limpieza": "cleaning products",
 "artículos de higiene personal": "personal hygiene items",
 "y productos frescos según disponibilidad. Puedes consultar nuestro": "and fresh products depending on availability. You can browse our",
 "catálogo completo en línea": "full catalog online",
 "¿Tienen hielo disponible?": "Do you have ice available?",
 "¡Sí! Sabemos que en la playa el hielo es": "Yes! We know that at the beach ice is",
 "esencial": "essential",
 ". Siempre tenemos": ". We always have",
 "disponibles, perfectas para tu hielera. Durante la temporada alta (Semana Santa, verano y fin de año) nos aseguramos de tener inventario suficiente para que nunca te quedes sin hielo.": "available, perfect for your cooler. During high season (Holy Week, summer and year-end) we make sure to have enough stock so you never run out of ice.",
 "¿Los precios del sitio web son los mismos que en tienda?": "Are the website prices the same as in the store?",
 "Sí, los precios que ves en nuestra página web son los mismos que manejamos en la tienda física. Actualizamos los precios regularmente para que siempre tengas información confiable. Sin embargo, algunos precios pueden variar por promociones especiales o cambios de los proveedores.": "Yes, the prices you see on our website are the same ones we use in the physical store. We update prices regularly so you always have reliable information. However, some prices may vary due to special promotions or supplier changes.",
 "Pagos y Entregas": "Payments and Delivery",
 "¿Aceptan pagos con tarjeta?": "Do you accept card payments?",
 "Aceptamos": "We accept",
 "efectivo": "cash",
 "tarjeta de débito y crédito": "debit and credit cards",
 ". Los pagos con tarjeta tienen un": ". Card payments have a",
 "5% de comisión": "5% fee",
 ". Sabemos que no siempre es fácil encontrar un cajero automático en Chabihau, así que ofrecemos la opción de pago con tarjeta para tu comodidad.": ". We know it's not always easy to find an ATM in Chabihau, so we offer card payment for your convenience.",
 "¿Hacen entregas a domicilio?": "Do you offer home delivery?",
 "No realizamos entregas a domicilio.": "We do not offer home delivery.",
 "Te invitamos a visitarnos directamente en la tienda, en la": "We invite you to visit us directly at the store, at",
 "en Chabihau. Estamos abiertos todos los días de 7:00 AM a 9:00 PM (horario extendido en temporada vacacional).": "in Chabihau. We are open every day from 7:00 AM to 9:00 PM (extended hours during vacation season).",
 "¿Puedo hacer pedidos por anticipado para mis vacaciones?": "Can I place orders in advance for my vacation?",
 "No realizamos pedidos anticipados.": "We do not take advance orders.",
 "Te recomendamos visitarnos directamente al llegar a Chabihau para surtir tu despensa. Estamos bien surtidos todo el año, y en temporada alta reforzamos nuestro inventario para atenderte mejor.": "We recommend visiting us directly when you arrive in Chabihau to stock your pantry. We are well stocked all year round, and in high season we reinforce our inventory to serve you better.",
 "Sobre Chabihau": "About Chabihau",
 "¿Cómo llego a Chabihau?": "How do I get to Chabihau?",
 "En carro, Chabihau está a aproximadamente": "By car, Chabihau is about",
 "1 hora": "1 hour",
 "de Mérida. Recomendamos ir por": "from Mérida. We recommend going via",
 "Motul, Telchac Pueblo, Telchac Puerto y San Crisanto": "Motul, Telchac Pueblo, Telchac Puerto and San Crisanto",
 ", o tomar rumbo a": ", or heading toward",
 "Cansahcab": "Cansahcab",
 "y seguir por Yobaín. También hay": "and continuing through Yobaín. There is also a",
 "autobús": "bus",
 "desde la terminal de Autobuses del Noreste (Calle 67 núm. 529, Centro de Mérida). Si usas GPS, busca \"Chabihau, Yucatán\". Una vez en el pueblo, nuestra tienda está en la calle principal a dos calles del centro rumbo a Santa Clara, en la": "from the Autobuses del Noreste terminal (Calle 67 No. 529, Downtown Mérida). If you use GPS, search for \"Chabihau, Yucatán\". Once in town, our store is on the main street, two blocks from the center toward Santa Clara, at",
 "Consulta horarios de autobús y más en la guía de playa y puerto": "Check bus schedules and more in the beach and port guide",
 "¿Qué actividades hay en Chabihau?": "What activities are there in Chabihau?",
 "Chabihau es un destino ideal para quienes buscan": "Chabihau is an ideal destination for those looking for",
 "tranquilidad y naturaleza": "peace and nature",
 ". Puedes pasear en": ". You can go",
 "lancha o kayak": "boating or kayaking",
 "por los manglares,": "through the mangroves,",
 "pescar": "fish",
 "desde el puente, ver": "from the bridge, watch",
 "flamencos": "flamingos",
 "en la ciénaga (sobre todo entre septiembre y octubre y en Semana Santa) y pasar el día en las palapas": "in the wetlands (especially between September and October and during Holy Week) and spend the day at the palapas",
 "Sol, Mar y Arena": "Sol, Mar y Arena",
 ". El mar cambia según la temporada: en invierno suele haber oleaje fuerte y sargazo, y en las vacaciones de marzo y abril suele estar en mejor momento. También puedes visitar pueblos cercanos como Santa Clara, San Crisanto, Telchac Puerto y Dzilam de Bravo.": ". The sea changes with the season: in winter there are usually strong waves and sargassum, and during the March and April vacations it is usually at its best. You can also visit nearby towns such as Santa Clara, San Crisanto, Telchac Puerto and Dzilam de Bravo.",
 "¿Hay cajeros automáticos o bancos en Chabihau?": "Are there ATMs or banks in Chabihau?",
 "En Chabihau": "In Chabihau",
 "no hay cajeros automáticos ni sucursales bancarias": "there are no ATMs or bank branches",
 ". El cajero más cercano se encuentra en Yobaín (Bienestar, a 15 minutos) o en Motul (BBVA, Banamex, a 30 minutos). Por eso, te recomendamos traer efectivo suficiente o utilizar nuestros métodos de pago electrónico. En Tendejón Azael aceptamos tarjeta (con 5% de comisión) para tu comodidad.": ". The nearest ATM is in Yobaín (Bienestar, 15 minutes away) or in Motul (BBVA, Banamex, 30 minutes away). So we recommend bringing enough cash or using our electronic payment methods. At Tendejón Azael we accept cards (with a 5% fee) for your convenience.",
 "¿Hay gasolinera en Chabihau?": "Is there a gas station in Chabihau?",
 "No hay gasolinera en Chabihau.": "There is no gas station in Chabihau.",
 "Las más cercanas están en Telchac Puerto, Telchac Pueblo, Dzidzantún y a las afueras de Cansahcab, sobre el periférico. Si vienes en carro o moto, carga antes de llegar.": "The nearest ones are in Telchac Puerto, Telchac Pueblo, Dzidzantún and on the outskirts of Cansahcab, on the ring road. If you come by car or motorcycle, fill up before arriving.",
 "¿Tienes otra pregunta?": "Have another question?",
 "Escríbenos por WhatsApp y con gusto te ayudamos.": "Message us on WhatsApp and we'll gladly help.",
 "Enviar mensaje": "Send message",
 "Aviso de Privacidad | Tendejón Azael": "Privacy Notice | Tendejón Azael",
 "Última actualización: 28 de noviembre de 2026": "Last updated: November 28, 2026",
 "1. Responsable de los datos": "1. Data controller",
 ", con domicilio en Chabihau, Yobaín, Yucatán, México, es responsable del tratamiento de los datos personales que pudieran recopilarse a través de este sitio web.": ", with address in Chabihau, Yobaín, Yucatán, Mexico, is responsible for the processing of personal data that may be collected through this website.",
 "2. Datos que recopilamos": "2. Data we collect",
 "Este sitio web es de carácter": "This website is",
 "informativo": "informational",
 "y no requiere registro ni recopila datos personales directamente. Sin embargo, de forma automática podemos recibir:": "in nature and does not require registration or directly collect personal data. However, we may automatically receive:",
 "Datos de navegación:": "Browsing data:",
 "dirección IP, tipo de navegador, sistema operativo, páginas visitadas, tiempo de permanencia y fecha/hora de acceso.": "IP address, browser type, operating system, pages visited, time spent and date/time of access.",
 "Cookies:": "Cookies:",
 "pequeños archivos de texto almacenados en tu dispositivo para recordar tus preferencias y medir las visitas.": "small text files stored on your device to remember your preferences and measure visits.",
 "3. Finalidad del tratamiento": "3. Purpose of processing",
 "Los datos recopilados se utilizan para:": "The collected data is used to:",
 "Analizar el tráfico y comportamiento de navegación para mejorar el sitio web (Google Analytics).": "Analyze traffic and browsing behavior to improve the website (Google Analytics).",
 "Garantizar el correcto funcionamiento del sitio web.": "Ensure the website works properly.",
 "4. Política de Cookies": "4. Cookie Policy",
 "Este sitio utiliza los siguientes tipos de cookies:": "This site uses the following types of cookies:",
 "Tipo": "Type",
 "Finalidad": "Purpose",
 "Duración": "Duration",
 "Esenciales": "Essential",
 "Funcionamiento básico del sitio (modo oscuro, preferencias de idioma).": "Basic site operation (dark mode, language preferences).",
 "Sesión / Persistentes": "Session / Persistent",
 "Analíticas": "Analytics",
 "Google Analytics: estadísticas de uso y tráfico del sitio.": "Google Analytics: site usage and traffic statistics.",
 "Hasta 2 años": "Up to 2 years",
 "Puedes configurar tu navegador para rechazar cookies o eliminar las existentes. Ten en cuenta que desactivar cookies puede afectar la funcionalidad del sitio.": "You can configure your browser to reject cookies or delete existing ones. Keep in mind that disabling cookies may affect the site's functionality.",
 "5. Servicios de terceros": "5. Third-party services",
 "Este sitio utiliza los siguientes servicios de terceros que pueden recopilar información:": "This site uses the following third-party services that may collect information:",
 "Google Analytics:": "Google Analytics:",
 "para análisis de tráfico web.": "for web traffic analysis.",
 "Política de privacidad de Google": "Google's privacy policy",
 "Google Maps:": "Google Maps:",
 "para mostrar la ubicación de nuestra tienda.": "to show the location of our store.",
 "6. Derechos ARCO": "6. ARCO Rights",
 "De acuerdo con la Ley Federal de Protección de Datos Personales en Posesión de los Particulares (LFPDPPP), tienes derecho a:": "In accordance with the Federal Law on the Protection of Personal Data Held by Private Parties (LFPDPPP), you have the right to:",
 "Acceder": "Access",
 "a tus datos personales.": "your personal data.",
 "Rectificar": "Rectify",
 "datos inexactos o incompletos.": "inaccurate or incomplete data.",
 "Cancelar": "Cancel",
 "el tratamiento de tus datos.": "the processing of your data.",
 "Oponerte": "Object",
 "al tratamiento de tus datos para fines específicos.": "to the processing of your data for specific purposes.",
 "Para ejercer estos derechos, puedes contactarnos a través de nuestro WhatsApp:": "To exercise these rights, you can contact us through our WhatsApp:",
 "7. Cambios al aviso de privacidad": "7. Changes to the privacy notice",
 "Nos reservamos el derecho de modificar este aviso de privacidad en cualquier momento. Cualquier cambio será publicado en esta misma página con la fecha de actualización correspondiente.": "We reserve the right to modify this privacy notice at any time. Any changes will be published on this same page with the corresponding update date.",
 "8. Consentimiento": "8. Consent",
 "Al navegar en este sitio web, aceptas el uso de cookies y el tratamiento de datos conforme a lo descrito en este aviso de privacidad. Si eliges «Rechazar» en el aviso de cookies, no se activa Google Analytics. También puedes configurar tu navegador para bloquear las cookies.": "By browsing this website, you accept the use of cookies and the processing of data as described in this privacy notice. If you choose \"Reject\" on the cookie notice, Google Analytics is not activated. You can also configure your browser to block cookies.",
 "Cambiar idioma": "Change language",
 "Comparte este artículo:": "Share this article:",
 "Artículos relacionados": "Related articles",
 "Compartir en Facebook": "Share on Facebook",
 "Compartir en WhatsApp": "Share on WhatsApp",
 "Copiar enlace": "Copy link",
 "¡Enlace copiado!": "Link copied!",
 "Ver más": "See more",
 "Principal": "Main",
 "Menú móvil": "Mobile menu",
 "Tendejón Azael, inicio": "Tendejón Azael, home"
};

	// Textos con partes variables (números, categorías, marcas).
	var PATTERNS = [
		[/^Categoría: (.+)$/, function (m) { return 'Category: ' + lookup(m[1]); }],
		[/^hace (un|una|\d+) (año|años|mes|meses|semana|semanas|día|días|hora|horas|minuto|minutos)$/, function (m) {
			var units = { 'año': 'year', 'años': 'year', 'mes': 'month', 'meses': 'month', 'semana': 'week', 'semanas': 'week', 'día': 'day', 'días': 'day', 'hora': 'hour', 'horas': 'hour', 'minuto': 'minute', 'minutos': 'minute' };
			var n = /^un/.test(m[1]) ? 1 : parseInt(m[1], 10);
			return n + ' ' + units[m[2]] + (n === 1 ? '' : 's') + ' ago';
		}],
		[/^Marca: (.+)$/, function (m) { return 'Brand: ' + m[1]; }],
		[/^Y ([\d.,]+) productos más disponibles en tienda\.$/, function (m) { return 'And ' + m[1] + ' more products available in store.'; }],
		[/^© (\d{4})-(\d{4}) Tendejón Azael\. Todos los derechos reservados\.$/, function (m) { return '© ' + m[1] + '-' + m[2] + ' Tendejón Azael. All rights reserved.'; }]
	];

	var ATTRS = ['placeholder', 'aria-label', 'title', 'alt'];
	var ATTR_SELECTOR = '[placeholder],[aria-label],[title],[alt]';
	var SKIP = { SCRIPT: 1, STYLE: 1, NOSCRIPT: 1, TEXTAREA: 1, CODE: 1 };

	var textStore = new WeakMap();   // nodo de texto -> { o: original, t: traducido }
	var attrStore = new WeakMap();   // elemento -> { atributo: { o, t } }
	var observer = null;
	var originalTitle = null;
	var pending = new Set();
	var scheduled = false;
	var active = false;

	function norm(s) { return s.replace(/\s+/g, ' ').trim(); }

	function lookup(text) {
		var key = norm(text);
		if (!key) return text;
		if (Object.prototype.hasOwnProperty.call(DICT, key)) return DICT[key];
		for (var i = 0; i < PATTERNS.length; i++) {
			var m = key.match(PATTERNS[i][0]);
			if (m) return PATTERNS[i][1](m);
		}
		return text;
	}

	function translateText(node) {
		var value = node.nodeValue;
		var saved = textStore.get(node);
		if (saved && saved.t === value) return;       // ya traducido
		var key = norm(value);
		if (!key) return;
		var result = lookup(key);
		if (result === key) return;                    // sin traducción: se deja en español
		var lead = value.match(/^\s*/)[0];
		var trail = value.match(/\s*$/)[0];
		var next = lead + result + trail;
		textStore.set(node, { o: value, t: next });
		node.nodeValue = next;
	}

	function translateAttrs(el) {
		var saved = attrStore.get(el) || {};
		ATTRS.forEach(function (attr) {
			if (!el.hasAttribute(attr)) return;
			var value = el.getAttribute(attr);
			if (saved[attr] && saved[attr].t === value) return;
			var result = lookup(value);
			if (result === norm(value)) return;
			saved[attr] = { o: value, t: result };
			el.setAttribute(attr, result);
		});
		attrStore.set(el, saved);
	}

	function walk(root) {
		if (root.nodeType === 3) {
			if (!SKIP[root.parentNode && root.parentNode.nodeName]) translateText(root);
			return;
		}
		if (root.nodeType !== 1 || SKIP[root.nodeName]) return;
		var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT | NodeFilter.SHOW_ELEMENT, {
			acceptNode: function (n) {
				return n.nodeType === 1 && SKIP[n.nodeName] ? NodeFilter.FILTER_REJECT : NodeFilter.FILTER_ACCEPT;
			}
		});
		if (root.matches && root.matches(ATTR_SELECTOR)) translateAttrs(root);
		var n;
		while ((n = walker.nextNode())) {
			if (n.nodeType === 3) translateText(n);
			else if (n.matches(ATTR_SELECTOR)) translateAttrs(n);
		}
	}

	function flush() {
		scheduled = false;
		if (!active) return;
		var nodes = Array.from(pending);
		pending.clear();
		// Nuestros propios cambios también disparan el observador; translateText/Attrs los ignoran.
		nodes.forEach(walk);
	}

	function queue(node) {
		pending.add(node);
		if (!scheduled) {
			scheduled = true;
			requestAnimationFrame(flush);
		}
	}

	function translateHead() {
		if (originalTitle === null) originalTitle = document.title;
		document.title = lookup(originalTitle);
		var meta = document.querySelector('meta[name="description"]');
		if (meta && !meta.dataset.o) {
			meta.dataset.o = meta.content;
			meta.content = lookup(meta.content);
		}
	}

	function on() {
		if (active) return;
		active = true;
		document.documentElement.lang = 'en';
		translateHead();
		walk(document.body);
		observer = new MutationObserver(function (records) {
			records.forEach(function (r) {
				if (r.type === 'childList') r.addedNodes.forEach(queue);
				else if (r.type === 'characterData') queue(r.target);
				else if (r.type === 'attributes') queue(r.target);
			});
		});
		observer.observe(document.body, {
			childList: true, subtree: true, characterData: true,
			attributes: true, attributeFilter: ATTRS
		});
	}

	function restoreNode(root) {
		var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT | NodeFilter.SHOW_ELEMENT);
		var n;
		while ((n = walker.nextNode())) {
			if (n.nodeType === 3) {
				var t = textStore.get(n);
				if (t && n.nodeValue === t.t) n.nodeValue = t.o;
				textStore.delete(n);
			} else {
				var a = attrStore.get(n);
				if (a) {
					Object.keys(a).forEach(function (attr) {
						if (n.getAttribute(attr) === a[attr].t) n.setAttribute(attr, a[attr].o);
					});
					attrStore.delete(n);
				}
			}
		}
	}

	function off() {
		if (!active) return;
		active = false;
		if (observer) { observer.disconnect(); observer = null; }
		pending.clear();
		document.documentElement.lang = 'es';
		if (originalTitle !== null) document.title = originalTitle;
		var meta = document.querySelector('meta[name="description"]');
		if (meta && meta.dataset.o) { meta.content = meta.dataset.o; delete meta.dataset.o; }
		restoreNode(document.body);
	}

	window.__i18n = { on: on, off: off };
})();

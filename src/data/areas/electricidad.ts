import type { Especialidad } from "./types";
import imgBombas from "@/assets/img/electricidad/Operacion-y-mantencion-de-bombas.jpg";
import imgControlComando from "@/assets/img/electricidad/Control-y-comando-electrico.jpg";
import imgElectronicaIndustrial from "@/assets/img/electricidad/Electricidad-y-electronica-industrial.jpg";
import imgAireAcondicionado from "@/assets/img/electricidad/Aire-acondicionado-Mantencion-reparacion-e-insta.jpg";
import imgAutomatizacion from "@/assets/img/electricidad/Electricidad-y-automatizacion-industrial___.jpg";
import imgAseoIndustrial from "@/assets/img/electricidad/Aseo-industrial-tecnica-y-manipulacion-de-liquidos-limpiadoes-1.jpg";
import imgCubicacion from "@/assets/img/electricidad/Cubicacion-de-presupuestos-de-obras.jpg";
import imgElectronicaAplicada from "@/assets/img/electricidad/Electricidad-y-electronica-aplicada-en-equipos-electricos-1.jpg";
import imgElectromecanica from "@/assets/img/electricidad/Electromecanica-industrial.jpg";
import imgClimatizacion from "@/assets/img/electricidad/Fundamentos-teoricos-de-la-climatizacion.jpg";

export const ELECTRICIDAD_ESPECIALIDADES: Especialidad[] = [
  // ===== CURSOS DESTACADOS =====
  {
    id: "operacion-y-mantencion-de-bombas",
    title: "Operación y Mantención de Bombas",
    shortDesc:
      "Curso orientado a que los participantes operen y mantengan bombas centrífugas de forma segura y eficiente, distinguiendo tipos, componentes y parámetros de operación.",
    image: imgBombas,
    target:
      "Técnicos, operadores, mantenedores, supervisores de planta e integrantes de áreas de operación y mantenimiento industrial.",
    benefits: [
      "Reconocer los principales tipos de bombas, sus componentes y aplicaciones habituales en la industria.",
      "Aplicar procedimientos de operación segura, controlando presiones, caudales y parámetros críticos de funcionamiento.",
      "Ejecutar tareas básicas de mantención preventiva y correctiva para aumentar la disponibilidad de los equipos.",
      "Detectar condiciones anómalas (ruidos, vibraciones, fugas) y activar acciones de control antes de fallas mayores."
    ],
    featured: true
  },
  {
    id: "control-y-comando-electrico",
    title: "Control y Comando Eléctrico",
    shortDesc:
      "Programa que entrega bases teóricas y prácticas para instalar, interpretar y mantener circuitos de control y comando en instalaciones eléctricas industriales.",
    image: imgControlComando,
    target:
      "Técnicos eléctricos, electromecánicos, personal de mantenimiento, supervisores de plantas y profesionales ligados a sistemas de control.",
    benefits: [
      "Comprender el funcionamiento de los circuitos de mando, protección y control en sistemas eléctricos industriales.",
      "Interpretar planos, esquemas y simbología eléctrica para diagnóstico y trabajo en terreno.",
      "Aplicar buenas prácticas en la instalación, reparación y mantención de tableros de control y comando.",
      "Reducir fallas y paradas no programadas mediante una intervención eléctrica más segura y ordenada."
    ],
    featured: true
  },
  {
    id: "electricidad-y-electronica-industrial",
    title: "Electricidad y Electrónica Industrial",
    shortDesc:
      "Curso que permite analizar, montar y diagnosticar circuitos eléctricos y electrónicos industriales, integrando conceptos de potencia y control.",
    image: imgElectronicaIndustrial,
    target:
      "Técnicos, operarios calificados, electromecánicos, personal de mantenimiento y estudiantes de especialidades técnicas.",
    benefits: [
      "Reforzar conceptos esenciales de electricidad y electrónica aplicados a entornos industriales.",
      "Armar y desarmar circuitos eléctricos simples y combinados, identificando fallas frecuentes.",
      "Interpretar planos, diagramas y fichas técnicas para apoyar el diagnóstico en terreno.",
      "Mejorar la coordinación entre mantenimiento eléctrico y operación para disminuir tiempos de detención."
    ],
    featured: true
  },

  // ===== RESTO DE CURSOS ÁREA ELECTRICIDAD E INDUSTRIAS =====
  {
    id: "aire-acondicionado",
    title: "Aire Acondicionado",
    shortDesc:
      "Curso que entrega fundamentos de climatización y operación básica de sistemas de aire acondicionado para su uso seguro y eficiente.",
    image: imgAireAcondicionado,
    target:
      "Técnicos de mantenimiento, personal de servicios generales, operadores de edificios e instaladores de sistemas de climatización básica.",
    benefits: [
      "Comprender principios básicos de climatización y funcionamiento de equipos de aire acondicionado.",
      "Reconocer componentes principales de los sistemas y su función en el ciclo de refrigeración.",
      "Aplicar prácticas de operación y mantención básica que extiendan la vida útil de los equipos.",
      "Mejorar el confort ambiental reduciendo riesgos asociados a un uso inadecuado de los sistemas."
    ],
    featured: false
  },
  {
    id: "electricidad-y-automatizacion-industrial",
    title: "Electricidad y Automatización Industrial",
    shortDesc:
      "Programa que introduce a la integración de sistemas eléctricos con automatización, controlando procesos mediante equipos y tecnologías industriales.",
    image: imgAutomatizacion,
    target:
      "Técnicos, operadores de planta, personal de mantenimiento y profesionales que participan en proyectos de automatización.",
    benefits: [
      "Entender la relación entre sistemas eléctricos, elementos de campo y dispositivos de automatización.",
      "Reconocer tecnologías típicas de automatización (sensores, actuadores, PLC, variadores) y su rol en el proceso.",
      "Identificar puntos críticos de control para mejorar la continuidad operacional.",
      "Apoyar la implementación de mejoras de automatización con foco en seguridad y eficiencia."
    ],
    featured: false
  },
  {
    id: "aseo-industrial-tecnica-y-manipulacion-de-liquidos-limpiadores",
    title: "Aseo Industrial, Técnica y Manipulación de Líquidos Limpiadores",
    shortDesc:
      "Curso orientado a profesionalizar el aseo industrial, reforzando técnicas, seguridad y correcta manipulación de productos químicos de limpieza.",
    image: imgAseoIndustrial,
    target:
      "Personal de limpieza industrial, auxiliares de aseo, supervisores de servicios generales y encargados de higiene en plantas y edificios.",
    benefits: [
      "Aplicar técnicas adecuadas de limpieza según tipo de superficie e instalación.",
      "Identificar peligros asociados al uso de productos químicos y medidas de control necesarias.",
      "Leer y utilizar correctamente fichas de datos de seguridad (FDS) de los líquidos limpiadores.",
      "Contribuir a un entorno de trabajo más seguro, ordenado e higiénico para trabajadores y usuarios."
    ],
    featured: false
  },
  {
    id: "cubicacion-de-presupuestos-de-obras",
    title: "Cubicación de Presupuestos de Obras",
    shortDesc:
      "Curso que entrega herramientas para cubicación y elaboración de presupuestos de obras, apoyando la planificación y control de costos.",
    image: imgCubicacion,
    target:
      "Maestros de obra, técnicos en construcción, prevencionistas ligados a proyectos, jefes de terreno y administrativos de presupuestos.",
    benefits: [
      "Reconocer los elementos clave de un presupuesto de obra y su impacto en el proyecto.",
      "Realizar cubicaciones básicas de materiales y recursos asociados a partidas de construcción o montaje.",
      "Mejorar la trazabilidad entre planos, metrados y costos estimados.",
      "Apoyar decisiones de compra y contratación con información más sólida y ordenada."
    ],
    featured: false
  },
  {
    id: "electricidad-y-electronica-aplicada-en-equipos-electricos",
    title: "Electricidad y Electrónica Aplicada en Equipos Eléctricos",
    shortDesc:
      "Programa centrado en el análisis y mantenimiento de equipos eléctricos que integran componentes electrónicos de control y protección.",
    image: imgElectronicaAplicada,
    target:
      "Técnicos eléctricos, electromecánicos y personal de mantenimiento que interviene equipos eléctricos industriales y comerciales.",
    benefits: [
      "Distinguir componentes eléctricos y electrónicos presentes en equipos modernos.",
      "Interpretar esquemas y diagramas para apoyar el diagnóstico de fallas.",
      "Aplicar rutinas básicas de prueba, medición y verificación de funcionamiento.",
      "Reducir daños por intervenciones inadecuadas y mejorar tiempos de respuesta en mantenciones."
    ],
    featured: false
  },
  {
    id: "electromecanica-industrial",
    title: "Electromecánica Industrial",
    shortDesc:
      "Curso que integra conceptos eléctricos y mecánicos para la operación y mantención de equipos y sistemas electromecánicos en la industria.",
    image: imgElectromecanica,
    target:
      "Electromecánicos, técnicos de mantenimiento, operadores de planta y personal de servicios industriales.",
    benefits: [
      "Comprender la interacción entre componentes mecánicos y eléctricos en sistemas industriales.",
      "Reconocer modos de falla típicos y sus síntomas en equipos electromecánicos.",
      "Aplicar rutinas de inspección y mantención básica alineadas a buenas prácticas.",
      "Aportar a la continuidad operacional reduciendo la frecuencia de fallas por causas combinadas."
    ],
    featured: false
  },
  {
    id: "fundamentos-teoricos-de-la-climatizacion",
    title: "Fundamentos Teóricos de la Climatización",
    shortDesc:
      "Programa que entrega bases teóricas de climatización, transferencia de calor y confort térmico, útiles para quienes trabajan con sistemas HVAC.",
    image: imgClimatizacion,
    target:
      "Técnicos de climatización, supervisores de mantenimiento, proyectistas y personal que participa en el diseño u operación de sistemas HVAC.",
    benefits: [
      "Comprender los principios de transferencia de calor y comportamiento del aire en sistemas de climatización.",
      "Conocer conceptos de carga térmica, confort y eficiencia energética.",
      "Entender cómo influyen diseño, instalación y operación en el desempeño del sistema.",
      "Mejorar la comunicación técnica con proveedores, diseñadores y clientes internos."
    ],
    featured: false
  }
];
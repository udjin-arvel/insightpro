import type { NavItem } from "@/lib/landing-data";

export const EXCURSION_ASSETS = {
  kvantLogo: "/assets/excursion/kvant-logo.png",
  heroLaptop: "/assets/excursion/hero-laptop.png",
  aboutInterface: "/assets/excursion/about-interface.webp",
  changes: "/assets/excursion/changes-before-after.png",
  reviewsQr: "/assets/excursion/reviews-qr.png",
  formQr: "/assets/excursion/form-qr.png",
  video: "/assets/excursion/formula-rosta.mp4",
} as const;

export const EXCURSION_REVIEWS_URL = "https://insightpro.kvant-partner.ru/reviews";

export const EXCURSION_HEADER_NAV: NavItem[] = [
  { label: "О системе", href: "#about" },
  { label: "Экскурсия", href: "#program" },
  { label: "Видео", href: "#video" },
  { label: "Отзывы", href: "#reviews" },
];

export const EXCURSION_FOOTER_NAV: NavItem[] = [
  { label: "О системе", href: "#about" },
  { label: "КВАНТ", href: "#program" },
  { label: "Видео", href: "#video" },
  { label: "Отзывы", href: "#reviews" },
  { label: "Записаться на экскурсию", href: "#request" },
];

export const EXCURSION_FORM_SECTION_ID = "request";

export const EXCURSION_GOAL_OPTIONS = [
  "Снизить операционную нагрузку собственника",
  "Наладить выполнение задач",
  "Систематизировать процессы и регламенты",
  "Повысить самостоятельность сотрудников",
  "Повысить прозрачность управления",
  "Другое",
] as const;

export const EXCURSION_HERO_FEATURES = [
  { title: "Задачи и ответственность", text: "зафиксированы в системе" },
  { title: "Команда работает", text: "по понятным правилам" },
  { title: "Процессы и результаты", text: "прозрачнее для руководителя" },
  { title: "Больше внимания", text: "развитию бизнеса" },
] as const;

export const EXCURSION_ABOUT_POINTS = [
  "Функции компании и зоны ответственности описаны.",
  "Регулярные действия оформлены как повторяющиеся задачи.",
  "Инструкции и регламенты доступны сотрудникам в работе.",
  "Руководитель видит исполнение и проблемные места.",
] as const;

export const EXCURSION_PROGRAM_STEPS = [
  {
    step: "01 · СТРУКТУРА",
    title: "Функциональная схема",
    text: "Как описать функции компании, распределить ответственность и закрепить зоны работы.",
  },
  {
    step: "02 · ИСПОЛНЕНИЕ",
    title: "Задачи и регламенты",
    text: "Как организовать регулярные действия, сохранять рабочие правила и вводить новых сотрудников в процессы.",
  },
  {
    step: "03 · КОНТРОЛЬ",
    title: "Коммуникатор и отчёты",
    text: "Как отслеживать сроки, возвращать внимание к задачам и видеть ход исполнения.",
  },
] as const;

export interface ExcursionSlide {
  src: string;
  eyebrow: string;
  title: string;
  description: string;
}

export const EXCURSION_SLIDES: ExcursionSlide[] = [
  {
    src: "/assets/excursion/slide-03.jpg",
    eyebrow: "СЛАЙД 3 · ПРЕЗЕНТАЦИЯ КВАНТ",
    title: "Система КВАНТ целиком",
    description:
      "Методика управления, цифровая платформа и контроль исполнения работают как единое решение.",
  },
  {
    src: "/assets/excursion/slide-08.jpg",
    eyebrow: "СЛАЙД 8 · ПРЕЗЕНТАЦИЯ КВАНТ",
    title: "Функциональная структура",
    description:
      "Компания строится вокруг функций и результатов, а не только вокруг конкретных сотрудников.",
  },
  {
    src: "/assets/excursion/slide-10.jpg",
    eyebrow: "СЛАЙД 10 · ПРЕЗЕНТАЦИЯ КВАНТ",
    title: "Повторяющиеся задачи",
    description: "Регулярные действия оформляются как задачи с понятным исполнителем и сроками.",
  },
  {
    src: "/assets/excursion/slide-12.jpg",
    eyebrow: "СЛАЙД 12 · ПРЕЗЕНТАЦИЯ КВАНТ",
    title: "Регламенты и знания",
    description: "Инструкции и правила доступны команде в момент выполнения работы.",
  },
  {
    src: "/assets/excursion/slide-06a.jpg",
    eyebrow: "СЛАЙД 6 · ПРЕЗЕНТАЦИЯ КВАНТ",
    title: "Коммуникатор и контроль",
    description: "Связь по задачам и возврат внимания к важным действиям внутри системы.",
  },
  {
    src: "/assets/excursion/slide-06b.jpg",
    eyebrow: "СЛАЙД 6 · ПРЕЗЕНТАЦИЯ КВАНТ",
    title: "Основные инструменты платформы",
    description: "Ключевые модули, с которыми вы познакомитесь на экскурсии.",
  },
  {
    src: "/assets/excursion/slide-05.jpg",
    eyebrow: "СЛАЙД 5 · ПРЕЗЕНТАЦИЯ КВАНТ",
    title: "Управление функциями",
    description:
      "Ответственность закрепляется за функциями и результатами, а не только за должностями.",
  },
];

export const EXCURSION_BONUSES = [
  {
    label: "МАТЕРИАЛ 01",
    title: "Регламент выхода собственника из операционки",
    text: "Материал о передаче задач и ответственности команде.",
  },
  {
    label: "МАТЕРИАЛ 02",
    title: "Регламент работы команды с решениями",
    text: "Подход к обсуждению проблем и подготовке вариантов решений.",
  },
  {
    label: "МАТЕРИАЛ 03",
    title: "Таблица потерь времени и денег",
    text: "Инструмент для оценки потерь ресурсов в ежедневной работе.",
  },
  {
    label: "МАТЕРИАЛ 04",
    title: "Подборка «25 полезных файлов»",
    text: "Дополнительные материалы по организации работы компании.",
  },
] as const;

export const EXCURSION_REVIEW_CARDS = [
  {
    eyebrow: "ОТЗЫВЫ КЛИЕНТОВ",
    title: "Опыт предпринимателей",
    text: "Истории компаний о внедрении системы управления, работе команды и организации процессов.",
    linkLabel: "Перейти к отзывам ↗",
  },
  {
    eyebrow: "ПРАКТИКА",
    title: "Решения для разных компаний",
    text: "Посмотрите, какие задачи решали предприниматели и как они описывают свой опыт.",
    linkLabel: "Читать истории ↗",
  },
  {
    eyebrow: "ПЕРЕД РЕШЕНИЕМ",
    title: "Оцените опыт до экскурсии",
    text: "Изучите отзывы и подготовьте вопросы, которые хотите разобрать на встрече.",
    linkLabel: "Открыть страницу отзывов ↗",
  },
] as const;

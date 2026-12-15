export interface NavItem {
  label: string;
  href: string;
}

export interface DirectionItem {
  id: string;
  title: string;
  subtitle: string;
  shortDescription: string;
  details: string[];
  isKvant?: boolean;
  iconKey: "kvant" | "clients" | "sales" | "robot";
}

export interface ApproachStage {
  title: string;
  description: string;
  iconKey: "management" | "sales" | "team" | "automation" | "scaling";
}

export interface AdvantageItem {
  title: string;
  description: string;
  iconKey: "practical" | "system" | "experience" | "partnership";
}

export interface OutcomeItem {
  title: string;
  iconKey: "transparent" | "tasks" | "team" | "sales" | "scale";
}

export const NAV_ITEMS: NavItem[] = [
  { label: "КВАНТ", href: "/excursion" },
  { label: "О компании", href: "#about" },
  { label: "Обучение продажам", href: "#sales-training" },
  { label: "Привлечение клиентов", href: "#client-acquisition" },
  { label: "Голосовой робот", href: "#voice-robot" },
  { label: "Контакты", href: "#contacts" },
];

export const DIRECTIONS: DirectionItem[] = [
  {
    id: "kvant",
    title: "КВАНТ",
    subtitle: "Система управления бизнесом.",
    shortDescription:
      "Помогаем выстроить прозрачную систему управления, распределить ответственность, организовать выполнение задач и контролировать результаты.",
    details: [
      "Прозрачная структура процессов и понятное распределение зон ответственности в компании.",
      "Системная постановка и контроль выполнения задач без постоянного ручного управления.",
      "Единая управленческая картина для руководителя и синхронная работа подразделений.",
    ],
    isKvant: true,
    iconKey: "kvant",
  },
  {
    id: "client-acquisition",
    title: "Привлечение клиентов",
    subtitle: "Поток целевой аудитории и рост продаж.",
    shortDescription: "Разрабатываем технологии поиска и привлечения потенциальных клиентов.",
    details: [
      "Выстраивание системного поиска и привлечения целевой аудитории под задачи бизнеса.",
      "Настройка стабильного потока потенциальных обращений для отдела продаж.",
      "Увязка привлечения клиентов с этапами дальнейшей обработки и продаж.",
    ],
    iconKey: "clients",
  },
  {
    id: "sales-training",
    title: "Обучение продажам",
    subtitle: "Развитие навыков и результативности команды.",
    shortDescription:
      "Обучаем сотрудников эффективным переговорам, работе с потребностями клиентов и повышению результативности продаж.",
    details: [
      "Практическое обучение сотрудников проведению результативных переговоров.",
      "Развитие навыков выявления потребностей клиентов и качественной аргументации.",
      "Усиление профессиональных компетенций отдела продаж и руководителей.",
    ],
    iconKey: "sales",
  },
  {
    id: "voice-robot",
    title: "Голосовой робот",
    subtitle: "Автоматизация коммуникаций и обработки обращений.",
    shortDescription:
      "Помогаем автоматизировать телефонные коммуникации, первичные контакты, квалификацию и повторные обращения.",
    details: [
      "Автоматизация первичных телефонных контактов и обработки входящих и исходящих обращений.",
      "Квалификация обращений по заданным критериям с передачей целевых контактов менеджерам.",
      "Поддержка повторных касаний и снижение рутинной нагрузки на сотрудников.",
    ],
    iconKey: "robot",
  },
];

export const APPROACH_STAGES: ApproachStage[] = [
  { title: "Системное управление", description: "порядок в процессах", iconKey: "management" },
  { title: "Рост продаж", description: "привлечение и работа с клиентами", iconKey: "sales" },
  { title: "Эффективная команда", description: "развитие компетенций сотрудников", iconKey: "team" },
  { title: "Автоматизация процессов", description: "снижение рутинной нагрузки", iconKey: "automation" },
  { title: "Масштабирование бизнеса", description: "увеличение возможностей для роста", iconKey: "scaling" },
];

export const ADVANTAGES: AdvantageItem[] = [
  {
    title: "Практический подход",
    description: "Решения, которые направлены на конкретные задачи бизнеса.",
    iconKey: "practical",
  },
  {
    title: "Единая система",
    description: "Объединяем управление, клиентов, продажи и технологии.",
    iconKey: "system",
  },
  {
    title: "Опыт и экспертиза",
    description: "Практический опыт в продажах, управлении и развитии команд.",
    iconKey: "experience",
  },
  {
    title: "Партнёрство в развитии",
    description: "Помогаем внедрять решения и двигаться к долгосрочным результатам.",
    iconKey: "partnership",
  },
];

export const BUSINESS_OUTCOMES: OutcomeItem[] = [
  { title: "Прозрачные процессы", iconKey: "transparent" },
  { title: "Больше выполненных задач", iconKey: "tasks" },
  { title: "Рост эффективности команды", iconKey: "team" },
  { title: "Увеличение результативности продаж", iconKey: "sales" },
  { title: "Возможности для масштабирования", iconKey: "scale" },
];

export const COMPANY_INFO = {
  brand: "ИНСАЙТПРО",
  slogan: "Создаём систему. Помогаем расти.",
  subtitle: "Технологии и решения для системного управления и роста бизнеса.",
  fullName: "Общество с ограниченной ответственностью «ИНСАЙТПРО»",
  shortName: "ООО «ИНСАЙТПРО»",
  phoneDisplay: "+7 (913) 804-85-80",
  phoneHref: "tel:+79138048580",
  email: "info@insightsales.pro",
  emailHref: "mailto:info@insightsales.pro",
  address: "г. Томск, пр. Кирова, 51А, стр. 15, офис 210",
  inn: "7000031361",
  kpp: "700001001",
  ogrn: "1257000008770",
  domain: "insightsales.pro",
} as const;

export interface ApplicationFormValues {
  name: string;
  company: string;
  phone: string;
  email: string;
  task: string;
  consent: boolean;
  website: string; // honeypot anti-spam field
}

export interface ApplicationFormErrors {
  name?: string;
  phone?: string;
  email?: string;
  consent?: string;
  spam?: string;
  form?: string;
}

export function validateApplicationForm(values: ApplicationFormValues): ApplicationFormErrors {
  const errors: ApplicationFormErrors = {};

  if (values.website.trim().length > 0) {
    errors.spam = "Обнаружена автоматическая отправка.";
    return errors;
  }

  if (values.name.trim().length < 2) {
    errors.name = "Укажите ваше имя (минимум 2 символа).";
  }

  const digits = values.phone.replace(/\D/g, "");
  if (digits.length < 10 || digits.length > 15) {
    errors.phone = "Укажите корректный номер телефона.";
  }

  const trimmedEmail = values.email.trim();
  if (trimmedEmail.length > 0 && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(trimmedEmail)) {
    errors.email = "Укажите корректный адрес электронной почты.";
  }

  if (!values.consent) {
    errors.consent = "Необходимо согласие на обработку персональных данных.";
  }

  return errors;
}
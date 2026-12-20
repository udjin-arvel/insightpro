import { ArrowRight, CheckCircle2 } from "lucide-react";
import { ClientAcquisitionCalculator } from "@/components/client-acquisition/ClientAcquisitionCalculator";
import {
  CA_CASES,
  CA_DIAGNOSIS_PREVIEW,
  CA_HERO_STATS,
  CA_MODELS,
  CA_PROCESS_STEPS,
  CA_TECHNOLOGIES,
} from "@/lib/client-acquisition-data";
import { COMPANY_INFO } from "@/lib/landing-data";

interface ClientAcquisitionSectionsProps {
  onScrollToContacts: () => void;
  onOpenDiagnostic: () => void;
}

export function ClientAcquisitionSections({
  onScrollToContacts,
  onOpenDiagnostic,
}: ClientAcquisitionSectionsProps) {
  return (
    <>
      <section
        id="top"
        className="relative overflow-hidden bg-navy-deep pt-12 pb-10 text-on-dark sm:pt-16 sm:pb-12"
      >
        <div
          aria-hidden="true"
          className="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_15%_10%,oklch(0.42_0.1_220/0.4),transparent_50%)]"
        />
        <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 items-center gap-12 lg:grid-cols-[1.15fr_0.85fr]">
            <div>
              <p className="text-xs text-on-dark-muted">
                <a href="/" className="transition-colors hover:text-cyan-glow">
                  ИНСАЙТПРО
                </a>
                <span> / Привлечение клиентов</span>
              </p>
              <p className="mt-8 text-xs font-extrabold tracking-[0.22em] text-cyan-glow uppercase">
                INSIGHT OUTBOUND SALES SYSTEM
              </p>
              <h1 className="font-display mt-5 text-4xl font-extrabold leading-[1.06] tracking-tight sm:text-5xl lg:text-[3.4rem]">
                Новые клиенты.
                <br />
                <span className="text-cyan-glow">
                  Новые возможности
                  <br />
                  для продаж.
                </span>
              </h1>
              <div className="mt-6 h-0.5 w-14 bg-brand-red" aria-hidden="true" />
              <p className="mt-5 max-w-xl text-lg leading-relaxed text-on-dark-muted">
                Создаём дополнительный канал привлечения клиентов: от выявления потенциального спроса
                до квалифицированных переговоров с вашим отделом продаж.
              </p>
              <div className="mt-8 flex flex-wrap gap-3">
                <button
                  type="button"
                  onClick={onScrollToContacts}
                  className="cta-button inline-flex cursor-pointer items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold sm:text-base"
                >
                  Обсудить задачи компании
                </button>
                <button
                  type="button"
                  onClick={onOpenDiagnostic}
                  className="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-on-dark/25 bg-on-dark/10 px-6 py-3.5 text-sm font-semibold transition-colors hover:border-cyan-glow/40 sm:text-base"
                >
                  Пройти диагностику
                  <ArrowRight className="h-4 w-4" aria-hidden="true" />
                </button>
              </div>
            </div>

            <div className="rounded-2xl border border-cyan-glow/25 bg-linear-to-br from-navy-mid/90 to-navy-deep/90 p-6 shadow-xl backdrop-blur-sm">
              <p className="flex items-center gap-2 text-sm font-bold text-on-dark">
                <span className="h-2 w-2 rounded-full bg-cyan-glow shadow-[0_0_12px_var(--cyan-glow)]" />
                Система активного привлечения
              </p>
              <div className="mt-5 grid grid-cols-2 gap-2.5">
                <HeroMiniCard symbol="◎" title="Собственный трафик" text="Возврат интереса" />
                <HeroMiniCard symbol="◉" title="Внешний спрос" text="Новая аудитория" />
              </div>
              <FlowStep
                num="01"
                title="Потенциальные клиенты"
                text="Согласованные критерии аудитории"
              />
              <FlowStep
                num="02"
                title="Обработка и квалификация"
                text="Контакт-центр · Голосовой робот"
              />
              <FlowStep
                num="03"
                title="Переговоры отдела продаж"
                text="Подтверждённая потребность и экономика"
                featured
              />
            </div>
          </div>

          <div className="mt-10 grid grid-cols-1 gap-6 border-t border-on-dark/20 pt-8 sm:grid-cols-3">
            {CA_HERO_STATS.map((item) => (
              <div key={item.title}>
                <strong className="block font-display text-lg text-on-dark">{item.title}</strong>
                <span className="mt-1 block text-sm text-on-dark-muted">{item.text}</span>
              </div>
            ))}
          </div>
        </div>
      </section>

      <section id="opportunity" className="bg-background py-16 sm:py-20">
        <div className="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
          <div>
            <p className="text-xs font-extrabold tracking-widest text-electric uppercase">
              Потенциал вашего рынка
            </p>
            <h2 className="font-display mt-4 text-3xl font-extrabold leading-tight text-foreground sm:text-4xl">
              Не только ждать заявки.
              <br />
              <span className="text-electric">Работать со спросом.</span>
            </h2>
            <p className="mt-5 text-base leading-relaxed text-muted-foreground">
              Реклама привлекает внимание, но многие посетители сайта уходят, не оставив заявку.
              Другие потенциальные клиенты изучают рынок, сравнивают предложения и ещё не приняли
              решение.
            </p>
            <p className="mt-3 text-base leading-relaxed text-foreground">
              Мы помогаем расширить работу с доступной для коммуникации частью аудитории и создать
              дополнительный источник переговоров.
            </p>
          </div>
          <div className="rounded-2xl border border-border bg-surface-light p-7">
            <p className="font-display text-lg font-bold text-foreground">Два пути привлечения</p>
            <div className="mt-6 space-y-5">
              <CompareRow label="Традиционная реклама" width={28} note="Работа с входящими заявками" />
              <CompareRow
                label="Активное привлечение"
                width={100}
                note="Входящий поток + дополнительные возможности"
                gradient
              />
            </div>
            <p className="mt-4 text-xs leading-relaxed text-muted-foreground">
              Схема иллюстрирует принцип работы системы, а не гарантированный результат.
            </p>
          </div>
        </div>
      </section>

      <section id="technologies" className="border-t border-border/60 bg-surface-light/70 py-16 sm:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <p className="text-xs font-extrabold tracking-widest text-electric uppercase">
            Технологии и решения
          </p>
          <h2 className="font-display mt-4 max-w-3xl text-3xl font-extrabold leading-tight sm:text-4xl">
            Четыре инструмента.
            <br />
            <span className="text-electric">Одна система продаж.</span>
          </h2>
          <p className="mt-4 max-w-3xl text-lg text-muted-foreground">
            Подключаем то, что соответствует задачам, бюджету и возможностям вашего бизнеса.
          </p>
          <div className="mt-10 grid grid-cols-1 gap-5 md:grid-cols-2">
            {CA_TECHNOLOGIES.map((tech) => (
              <article
                key={tech.title}
                className="rounded-2xl border border-border bg-background p-7 shadow-xs"
              >
                <div className="flex h-12 w-12 items-center justify-center rounded-xl bg-navy-deep text-2xl text-cyan-glow">
                  {tech.icon}
                </div>
                <p className="mt-5 text-xs font-extrabold tracking-wide text-electric">{tech.tag}</p>
                <h3 className="font-display mt-2 text-xl font-bold text-foreground">{tech.title}</h3>
                <p className="mt-2 text-sm leading-relaxed text-muted-foreground">{tech.description}</p>
                <ul className="mt-4 space-y-2">
                  {tech.points.map((point) => (
                    <li key={point} className="flex items-start gap-2 text-sm text-foreground">
                      <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-cyan-glow" aria-hidden />
                      <span>{point}</span>
                    </li>
                  ))}
                </ul>
                <details className="mt-5 border-t border-border pt-4">
                  <summary className="cursor-pointer text-sm font-semibold text-electric">
                    Как это работает
                  </summary>
                  <p className="mt-3 text-sm leading-relaxed text-muted-foreground">{tech.details}</p>
                </details>
              </article>
            ))}
          </div>
        </div>
      </section>

      <section id="how" className="bg-navy-deep py-16 text-on-dark sm:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <p className="text-xs font-extrabold tracking-widest text-cyan-glow uppercase">
            Как мы работаем
          </p>
          <h2 className="font-display mt-4 text-3xl font-extrabold sm:text-4xl">
            От диагностики
            <br />
            <span className="text-cyan-glow">до новых переговоров</span>
          </h2>
          <div className="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            {CA_PROCESS_STEPS.map((step) => (
              <article key={step.num} className="border-t-2 border-cyan-glow/60 pt-4">
                <span className="font-display text-2xl font-extrabold text-cyan-glow">{step.num}</span>
                <h3 className="mt-3 font-display text-lg font-bold">{step.title}</h3>
                <p className="mt-2 text-sm leading-relaxed text-on-dark-muted">{step.text}</p>
              </article>
            ))}
          </div>
          <div className="mt-8 rounded-xl border border-cyan-glow/25 bg-navy-mid/50 p-5 text-sm leading-relaxed text-on-dark-muted">
            <strong className="text-on-dark">Не просто контакты.</strong> Подтверждённая потребность,
            понятная воронка, контроль качества и экономика привлечения.
          </div>
        </div>
      </section>

      <section id="diagnostic-promo" className="border-y border-border/60 bg-background py-16 sm:py-20">
        <div className="mx-auto grid max-w-7xl grid-cols-1 items-start gap-10 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
          <div>
            <p className="text-xs font-extrabold tracking-widest text-electric uppercase">
              Первый шаг к новым клиентам
            </p>
            <h2 className="font-display mt-4 text-3xl font-extrabold sm:text-4xl">
              Оцените потенциал
              <br />
              <span className="text-electric">вашей системы привлечения</span>
            </h2>
            <p className="mt-4 text-base leading-relaxed text-muted-foreground">
              Заполните диагностический опросник. Мы изучим вашу целевую аудиторию, действующие
              каналы привлечения и возможности отдела продаж, чтобы предложить подходящий вариант
              запуска.
            </p>
            <button
              type="button"
              onClick={onOpenDiagnostic}
              className="cta-button mt-6 inline-flex cursor-pointer items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold"
            >
              Пройти диагностический опросник
              <ArrowRight className="h-4 w-4" aria-hidden="true" />
            </button>
            <p className="mt-3 text-xs text-muted-foreground">
              Ориентировочно 10–15 минут. Неизвестные показатели можно пропустить.
            </p>
          </div>
          <div className="rounded-2xl border border-border bg-surface-light p-6">
            <h3 className="font-display text-lg font-bold text-foreground">Что мы оценим</h3>
            <div className="mt-5 space-y-4">
              {CA_DIAGNOSIS_PREVIEW.map((row, index) => (
                <div key={row.title} className="flex gap-4">
                  <span className="font-display text-sm font-bold text-electric">
                    {String(index + 1).padStart(2, "0")}
                  </span>
                  <div>
                    <b className="block text-sm text-foreground">{row.title}</b>
                    <small className="text-xs text-muted-foreground">{row.text}</small>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      <section id="cases" className="bg-background py-16 sm:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <p className="text-xs font-extrabold tracking-widest text-electric uppercase">
            Практика применения
          </p>
          <h2 className="font-display mt-4 text-3xl font-extrabold sm:text-4xl">
            Результаты <span className="text-electric">технологий</span>
          </h2>
          <p className="mt-4 max-w-3xl text-muted-foreground">
            Исторические кейсы технологического партнёра MediaPro. Показатели новых проектов
            индивидуальны.
          </p>
          <div className="mt-10 grid grid-cols-1 gap-5 md:grid-cols-3">
            {CA_CASES.map((item) => (
              <article
                key={item.title}
                className="flex flex-col rounded-2xl border border-border bg-background p-7 shadow-xs"
              >
                <p className="text-xs font-extrabold tracking-wide text-electric">{item.tag}</p>
                <h3 className="font-display mt-2 text-xl font-bold">{item.title}</h3>
                <p className="font-display mt-4 text-4xl font-extrabold text-electric">{item.big}</p>
                <p className="text-sm text-muted-foreground">{item.subtitle}</p>
                <div className="mt-4 grid grid-cols-2 gap-3">
                  {item.stats.map((stat) => (
                    <div key={stat.label}>
                      <b className="block text-xl font-bold text-foreground">{stat.value}</b>
                      <small className="text-xs text-muted-foreground">{stat.label}</small>
                    </div>
                  ))}
                </div>
                <p className="mt-auto border-t border-border pt-4 text-sm text-muted-foreground">
                  {item.footer}
                </p>
              </article>
            ))}
          </div>
        </div>
      </section>

      <section id="calculator" className="border-t border-border/60 bg-surface-light/70 py-16 sm:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <p className="text-xs font-extrabold tracking-widest text-electric uppercase">
            Экономика канала
          </p>
          <h2 className="font-display mt-4 text-3xl font-extrabold sm:text-4xl">
            Рассчитайте потенциал
            <br />
            <span className="text-electric">для вашей компании</span>
          </h2>
          <p className="mt-4 max-w-3xl text-muted-foreground">
            Настройте параметры и оцените, при какой конверсии новое направление сможет окупаться.
          </p>
          <div className="mt-10">
            <ClientAcquisitionCalculator />
          </div>
        </div>
      </section>

      <section className="bg-background py-16 sm:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <p className="text-xs font-extrabold tracking-widest text-electric uppercase">
            Варианты сотрудничества
          </p>
          <h2 className="font-display mt-4 text-3xl font-extrabold sm:text-4xl">
            Подберём модель <span className="text-electric">под ваш бизнес</span>
          </h2>
          <div className="mt-10 grid grid-cols-1 gap-5 md:grid-cols-3">
            {CA_MODELS.map((model) => (
              <div
                key={model.title}
                className="rounded-2xl border border-border bg-surface-light p-6"
              >
                <h3 className="font-display text-lg font-bold text-foreground">{model.title}</h3>
                <p className="mt-3 text-sm leading-relaxed text-muted-foreground">{model.text}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      <section
        id="contacts"
        className="bg-navy-deep py-16 text-on-dark sm:py-20"
      >
        <div className="mx-auto max-w-4xl px-4 text-center sm:px-6">
          <p className="text-xs font-extrabold tracking-widest text-cyan-glow uppercase">
            Начнём с диагностики
          </p>
          <h2 className="font-display mt-4 text-3xl font-extrabold sm:text-4xl">
            Обсудим потенциал
            <br />
            <span className="text-cyan-glow">вашего бизнеса?</span>
          </h2>
          <p className="mx-auto mt-4 max-w-2xl text-on-dark-muted">
            Изучим ваши задачи, действующие источники привлечения и предложим подходящую модель
            запуска.
          </p>
          <div className="mt-8 flex flex-wrap items-center justify-center gap-3">
            <button
              type="button"
              onClick={onOpenDiagnostic}
              className="cta-button inline-flex cursor-pointer items-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold"
            >
              Пройти диагностический опросник
            </button>
            <a
              href="/#application-form"
              className="inline-flex items-center gap-2 rounded-xl border border-on-dark/25 px-6 py-3.5 text-sm font-semibold transition-colors hover:border-cyan-glow/40"
            >
              Записаться на консультацию
            </a>
          </div>
          <div className="mt-8 flex flex-wrap items-center justify-center gap-6 text-sm">
            <a href={COMPANY_INFO.phoneHref} className="text-cyan-glow hover:underline">
              {COMPANY_INFO.phoneDisplay}
            </a>
            <a href={COMPANY_INFO.emailHref} className="text-cyan-glow hover:underline">
              {COMPANY_INFO.email}
            </a>
          </div>
        </div>
      </section>
    </>
  );
}

function HeroMiniCard({ symbol, title, text }: { symbol: string; title: string; text: string }) {
  return (
    <div className="rounded-lg border border-on-dark/20 bg-navy-mid/60 p-3.5">
      <div className="text-2xl text-cyan-glow">{symbol}</div>
      <b className="mt-1 block text-sm">{title}</b>
      <small className="text-xs text-on-dark-muted">{text}</small>
    </div>
  );
}

function FlowStep({
  num,
  title,
  text,
  featured,
}: {
  num: string;
  title: string;
  text: string;
  featured?: boolean;
}) {
  return (
    <>
      <div className="mx-auto my-2 h-4 w-px bg-cyan-glow/50" aria-hidden="true" />
      <div
        className={`flex items-center gap-3 rounded-lg border px-4 py-3 ${
          featured
            ? "border-cyan-glow/50 bg-navy-mid/80 shadow-[0_0_20px_oklch(0.75_0.12_220/0.15)]"
            : "border-on-dark/20 bg-navy-mid/50"
        }`}
      >
        <span className="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-navy-deep text-sm font-extrabold text-cyan-glow">
          {num}
        </span>
        <div>
          <b className="block text-sm">{title}</b>
          <small className="text-xs text-on-dark-muted">{text}</small>
        </div>
      </div>
    </>
  );
}

function CompareRow({
  label,
  width,
  note,
  gradient,
}: {
  label: string;
  width: number;
  note: string;
  gradient?: boolean;
}) {
  return (
    <div>
      <span className="text-sm font-bold text-foreground">{label}</span>
      <div className="mt-2 flex h-8 overflow-hidden rounded-md bg-border">
        {gradient ? (
          <>
            <div className="bg-muted-foreground/50" style={{ width: "28%" }} />
            <div
              className="bg-linear-to-r from-electric to-cyan-glow"
              style={{ width: "72%" }}
            />
          </>
        ) : (
          <div className="bg-muted-foreground/50" style={{ width: `${width}%` }} />
        )}
      </div>
      <small className="mt-1 block text-xs text-muted-foreground">{note}</small>
    </div>
  );
}

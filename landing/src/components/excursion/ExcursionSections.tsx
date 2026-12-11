import { useState } from "react";
import {
  ArrowRight,
  CheckCircle2,
  Clock,
  ExternalLink,
  Layers,
  ListChecks,
  Play,
} from "lucide-react";
import {
  EXCURSION_ABOUT_POINTS,
  EXCURSION_ASSETS,
  EXCURSION_BONUSES,
  EXCURSION_HERO_FEATURES,
  EXCURSION_PROGRAM_STEPS,
  EXCURSION_REVIEW_CARDS,
  EXCURSION_REVIEWS_URL,
  EXCURSION_SLIDES,
  type ExcursionSlide,
} from "@/lib/excursion-data";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";

interface ExcursionSectionsProps {
  onScrollToRequest: () => void;
  onScrollToVideo: () => void;
}

export function ExcursionSections({ onScrollToRequest, onScrollToVideo }: ExcursionSectionsProps) {
  const [lightboxSlide, setLightboxSlide] = useState<ExcursionSlide | null>(null);

  return (
    <>
      <section
        id="top"
        className="relative overflow-hidden bg-navy-deep pt-12 pb-14 text-on-dark sm:pt-16 sm:pb-16 lg:pt-20 lg:pb-20"
      >
        <div
          aria-hidden="true"
          className="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_20%_20%,oklch(0.45_0.12_220/0.35),transparent_55%)]"
        />
        <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 items-center gap-10 lg:grid-cols-2 lg:gap-14">
            <div>
              <p className="text-xs font-extrabold tracking-[0.2em] text-cyan-glow uppercase">
                Бесплатная онлайн-экскурсия
              </p>
              <h1 className="font-display mt-4 text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl">
                <span className="block">Создаём систему.</span>
                <span className="block text-cyan-glow">Помогаем расти.</span>
              </h1>
              <div className="accent-bar mt-6" aria-hidden="true" />
              <p className="mt-5 max-w-xl text-base leading-relaxed text-on-dark-muted sm:text-lg">
                Посмотрите, как выстроить управление компанией, чтобы задачи выполнялись, команда
                работала самостоятельнее, а собственник мог сосредоточиться на развитии.
              </p>
              <div className="mt-8 flex flex-wrap items-center gap-4">
                <button
                  type="button"
                  onClick={onScrollToRequest}
                  className="cta-button inline-flex cursor-pointer items-center gap-2.5 rounded-xl px-6 py-3.5 text-base font-semibold"
                >
                  <span>Записаться на экскурсию</span>
                  <ArrowRight className="h-5 w-5" aria-hidden="true" />
                </button>
                <button
                  type="button"
                  onClick={onScrollToVideo}
                  className="group inline-flex cursor-pointer items-center gap-3 text-left text-on-dark transition-colors hover:text-cyan-glow"
                >
                  <span className="flex h-11 w-11 items-center justify-center rounded-full border border-on-dark/25 bg-on-dark/10 transition-colors group-hover:border-cyan-glow/50">
                    <Play className="h-5 w-5 fill-current" aria-hidden="true" />
                  </span>
                  <span>
                    <span className="block text-sm font-semibold">Смотреть видео</span>
                    <span className="block text-sm text-on-dark-muted">«Формула роста»</span>
                  </span>
                </button>
              </div>
              <div className="mt-10 flex items-center gap-3">
                <img
                  src={EXCURSION_ASSETS.kvantLogo}
                  alt="КВАНТ"
                  className="h-10 w-auto object-contain"
                />
                <div>
                  <p className="font-display text-sm font-bold">КВАНТ</p>
                  <p className="text-xs text-on-dark-muted">Система управления бизнесом</p>
                </div>
              </div>
              <ul className="mt-8 grid gap-3 sm:grid-cols-2">
                {EXCURSION_HERO_FEATURES.map((item) => (
                  <li
                    key={item.title}
                    className="flex gap-3 rounded-xl border border-on-dark/15 bg-on-dark/5 p-3.5"
                  >
                    <CheckCircle2
                      className="mt-0.5 h-5 w-5 shrink-0 text-cyan-glow"
                      aria-hidden="true"
                    />
                    <div>
                      <p className="text-sm font-semibold">{item.title}</p>
                      <p className="text-xs text-on-dark-muted">{item.text}</p>
                    </div>
                  </li>
                ))}
              </ul>
            </div>
            <div className="relative">
              <div className="overflow-hidden rounded-2xl border border-cyan-glow/30 bg-navy-mid/50 p-2 shadow-2xl">
                <img
                  src={EXCURSION_ASSETS.heroLaptop}
                  alt="Ноутбук с открытым интерфейсом системы управления КВАНТ"
                  className="w-full rounded-xl object-cover"
                />
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="about" className="bg-background py-14 sm:py-16 lg:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 items-center gap-10 lg:grid-cols-2">
            <div>
              <p className="text-xs font-extrabold tracking-[0.2em] text-electric uppercase">
                Технология роста
              </p>
              <h2 className="font-display mt-3 text-2xl font-extrabold leading-tight text-foreground sm:text-3xl">
                Управление, которое не держится{" "}
                <span className="text-electric">только на собственнике</span>
              </h2>
              <div className="accent-bar mt-4" aria-hidden="true" />
              <p className="mt-4 text-sm leading-relaxed text-muted-foreground sm:text-base">
                КВАНТ объединяет методику управления и цифровые инструменты, чтобы структура
                компании, обязанности, задачи, регламенты и показатели были связаны в единую
                систему.
              </p>
              <ul className="mt-6 space-y-3">
                {EXCURSION_ABOUT_POINTS.map((point) => (
                  <li key={point} className="flex gap-2.5 text-sm text-foreground">
                    <CheckCircle2 className="h-5 w-5 shrink-0 text-brand-red" aria-hidden="true" />
                    <span>{point}</span>
                  </li>
                ))}
              </ul>
              <button
                type="button"
                onClick={onScrollToRequest}
                className="mt-8 inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-electric transition-colors hover:text-brand-red"
              >
                Посмотреть, как это работает
                <ArrowRight className="h-4 w-4" aria-hidden="true" />
              </button>
            </div>
            <div className="overflow-hidden rounded-2xl border border-border shadow-lg">
              <img
                src={EXCURSION_ASSETS.aboutInterface}
                alt="Фрагмент интерфейса КВАНТ"
                className="w-full object-cover"
              />
            </div>
          </div>
        </div>
      </section>

      <section id="program" className="bg-navy-deep py-14 text-on-dark sm:py-16 lg:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <p className="text-xs font-extrabold tracking-[0.2em] text-cyan-glow uppercase">
            План встречи
          </p>
          <h2 className="font-display mt-3 text-2xl font-extrabold sm:text-3xl">
            Что покажем <span className="text-cyan-glow">на экскурсии</span>
          </h2>
          <p className="mt-3 max-w-2xl text-sm text-on-dark-muted sm:text-base">
            За 60 минут познакомитесь с логикой системы и увидите инструменты на примере интерфейса
            КВАНТ.
          </p>
          <div className="mt-10 grid gap-4 md:grid-cols-3">
            {EXCURSION_PROGRAM_STEPS.map((step, index) => (
              <article
                key={step.title}
                className="rounded-2xl border border-on-dark/15 bg-on-dark/5 p-5"
              >
                <p className="text-[11px] font-bold tracking-wide text-cyan-glow">{step.step}</p>
                <div className="mt-3 flex items-center gap-2">
                  {index === 0 && <Layers className="h-5 w-5 text-cyan-glow" aria-hidden="true" />}
                  {index === 1 && (
                    <ListChecks className="h-5 w-5 text-cyan-glow" aria-hidden="true" />
                  )}
                  {index === 2 && <Clock className="h-5 w-5 text-cyan-glow" aria-hidden="true" />}
                  <h3 className="font-display text-lg font-bold">{step.title}</h3>
                </div>
                <p className="mt-2 text-sm leading-relaxed text-on-dark-muted">{step.text}</p>
              </article>
            ))}
          </div>
          <div className="mt-14">
            <p className="text-xs font-extrabold tracking-[0.2em] text-cyan-glow uppercase">
              Как это устроено
            </p>
            <h3 className="font-display mt-2 text-xl font-bold sm:text-2xl">
              Посмотрите на реальные инструменты КВАНТ
            </h3>
            <p className="mt-2 max-w-2xl text-sm text-on-dark-muted">
              Фрагменты официальной презентации — чтобы во время экскурсии было проще представить
              систему в работе.
            </p>
            <div className="mt-6 flex gap-3 overflow-x-auto pb-2 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
              {EXCURSION_SLIDES.map((slide) => (
                <button
                  key={slide.src}
                  type="button"
                  onClick={() => setLightboxSlide(slide)}
                  className="w-[155px] shrink-0 cursor-pointer text-left sm:w-[180px]"
                >
                  <div className="overflow-hidden rounded-xl border border-cyan-glow/25 bg-navy-mid">
                    <img
                      src={slide.src}
                      alt={slide.title}
                      className="h-[92px] w-full object-cover object-top sm:h-[108px]"
                    />
                  </div>
                  <p className="mt-2 text-[10px] font-bold tracking-wide text-cyan-glow">
                    {slide.eyebrow}
                  </p>
                  <p className="mt-0.5 text-xs font-semibold leading-snug">{slide.title}</p>
                </button>
              ))}
            </div>
          </div>
        </div>
      </section>

      <section id="changes" className="bg-background py-12 sm:py-14">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <p className="text-xs font-extrabold tracking-[0.2em] text-electric uppercase">
            Изменения в управлении
          </p>
          <h2 className="font-display mt-3 text-2xl font-extrabold text-foreground sm:text-3xl">
            Что меняется, когда <span className="text-electric">система выстроена</span>
          </h2>
          <p className="mt-3 max-w-2xl text-sm text-muted-foreground">
            Пример того, как может измениться организация ежедневной работы после описания процессов
            и распределения ответственности.
          </p>
          <div className="mt-8 overflow-hidden rounded-2xl border border-border shadow-md">
            <img
              src={EXCURSION_ASSETS.changes}
              alt="Сравнение работы компании до систематизации и после"
              className="w-full object-contain"
            />
          </div>
        </div>
      </section>

      <section id="video" className="bg-navy-deep py-14 text-on-dark sm:py-16">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 items-center gap-10 lg:grid-cols-2">
            <div>
              <p className="text-xs font-extrabold tracking-[0.2em] text-cyan-glow uppercase">
                Партнёр КВАНТ · видеоэкскурсия
              </p>
              <h2 className="font-display mt-3 text-2xl font-extrabold sm:text-3xl">
                Формула роста <span className="text-cyan-glow">бизнеса</span>
              </h2>
              <p className="mt-4 text-sm leading-relaxed text-on-dark-muted sm:text-base">
                Посмотрите, как КВАНТ помогает выстроить управление компанией: распределить
                ответственность, организовать выполнение задач и сделать рабочие процессы
                прозрачнее.
              </p>
              <button
                type="button"
                onClick={onScrollToRequest}
                className="cta-button mt-6 inline-flex cursor-pointer items-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold"
              >
                Записаться на экскурсию
                <ArrowRight className="h-4 w-4" aria-hidden="true" />
              </button>
              <p className="mt-4 text-xs text-on-dark-muted">Онлайн · Бесплатная экскурсия</p>
            </div>
            <div className="overflow-hidden rounded-2xl border border-cyan-glow/35 bg-navy-mid/60 p-2">
              <video
                controls
                playsInline
                preload="metadata"
                poster="/assets/excursion/slide-03.jpg"
                className="w-full rounded-xl"
              >
                <source src={EXCURSION_ASSETS.video} type="video/mp4" />
                Ваш браузер не поддерживает встроенное видео.
              </video>
              <p className="mt-2 px-1 text-center text-xs text-on-dark-muted">
                Формула роста — смотрите прямо на странице
              </p>
            </div>
          </div>
        </div>
      </section>

      <section className="bg-background py-14 sm:py-16">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <p className="text-xs font-extrabold tracking-[0.2em] text-electric uppercase">
            Бонусы за регистрацию
          </p>
          <h2 className="font-display mt-3 text-2xl font-extrabold text-foreground sm:text-3xl">
            Полезные материалы <span className="text-electric">для собственника</span>
          </h2>
          <p className="mt-3 max-w-2xl text-sm text-muted-foreground">
            В исходном предложении экскурсии заявлена подборка практических материалов. Уточните
            условия их получения при регистрации.
          </p>
          <div className="mt-8 grid gap-4 sm:grid-cols-2">
            {EXCURSION_BONUSES.map((item) => (
              <article
                key={item.title}
                className="rounded-xl border border-border bg-surface-light p-5"
              >
                <p className="text-[11px] font-bold tracking-wide text-electric">{item.label}</p>
                <h3 className="font-display mt-2 text-base font-bold text-foreground">
                  {item.title}
                </h3>
                <p className="mt-2 text-sm text-muted-foreground">{item.text}</p>
              </article>
            ))}
          </div>
          <p className="mt-6 text-xs text-muted-foreground">
            Материалы не скачиваются автоматически с этой страницы. Оставьте заявку, чтобы уточнить
            порядок и условия получения подборки.
          </p>
          <button
            type="button"
            onClick={onScrollToRequest}
            className="mt-4 inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-electric hover:text-brand-red"
          >
            Уточнить получение материалов
            <ArrowRight className="h-4 w-4" aria-hidden="true" />
          </button>
        </div>
      </section>

      <section id="reviews" className="bg-navy-deep py-14 text-on-dark sm:py-16">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <p className="text-xs font-extrabold tracking-[0.2em] text-cyan-glow uppercase">
            Опыт предпринимателей
          </p>
          <h2 className="font-display mt-3 text-2xl font-extrabold sm:text-3xl">
            Отзывы о работе с <span className="text-cyan-glow">КВАНТ</span>
          </h2>
          <p className="mt-3 max-w-2xl text-sm text-on-dark-muted">
            Посмотрите опубликованные истории клиентов и примеры использования системы на странице
            отзывов.
          </p>
          <div className="mt-8 grid gap-4 md:grid-cols-3">
            {EXCURSION_REVIEW_CARDS.map((card) => (
              <article
                key={card.title}
                className="flex flex-col rounded-2xl border border-on-dark/15 bg-on-dark/5 p-5"
              >
                <p className="text-[11px] font-bold tracking-wide text-cyan-glow">{card.eyebrow}</p>
                <h3 className="font-display mt-2 text-lg font-bold">{card.title}</h3>
                <p className="mt-2 flex-1 text-sm text-on-dark-muted">{card.text}</p>
                <a
                  href={EXCURSION_REVIEWS_URL}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-cyan-glow hover:underline"
                >
                  {card.linkLabel}
                </a>
              </article>
            ))}
          </div>
          <div className="mt-10 flex flex-col items-start gap-6 rounded-2xl border border-on-dark/15 bg-on-dark/5 p-6 sm:flex-row sm:items-center">
            <img
              src={EXCURSION_ASSETS.reviewsQr}
              alt="QR-код для перехода на страницу отзывов КВАНТ"
              className="h-28 w-28 rounded-lg bg-white p-2"
            />
            <div>
              <p className="font-display font-bold">Все отзывы клиентов КВАНТ</p>
              <p className="mt-1 text-sm text-on-dark-muted">
                Откройте страницу с историями предпринимателей.
              </p>
              <a
                href={EXCURSION_REVIEWS_URL}
                target="_blank"
                rel="noopener noreferrer"
                className="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-cyan-glow hover:underline"
              >
                Все отзывы клиентов
                <ExternalLink className="h-4 w-4" aria-hidden="true" />
              </a>
            </div>
          </div>
        </div>
      </section>

      <Dialog
        open={lightboxSlide !== null}
        onOpenChange={(open) => !open && setLightboxSlide(null)}
      >
        <DialogContent className="max-w-4xl border-border bg-background p-4 sm:p-6">
          {lightboxSlide && (
            <>
              <DialogHeader>
                <DialogTitle className="font-display text-lg">{lightboxSlide.title}</DialogTitle>
                <DialogDescription>{lightboxSlide.description}</DialogDescription>
              </DialogHeader>
              <img
                src={lightboxSlide.src}
                alt={lightboxSlide.title}
                className="max-h-[70vh] w-full rounded-lg object-contain"
              />
            </>
          )}
        </DialogContent>
      </Dialog>
    </>
  );
}

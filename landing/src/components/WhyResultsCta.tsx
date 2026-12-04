import {
  ArrowRight,
  CalendarCheck,
  CalendarDays,
  Database,
  Gem,
  Layers,
  Rocket,
  TrendingUp,
  Users,
  Zap,
} from "lucide-react";
import heroMountains from "@/assets/hero-mountains.jpg";
import { InsightProWordmark } from "@/components/BrandLogos";
import {
  ADVANTAGES,
  BUSINESS_OUTCOMES,
  type AdvantageItem,
  type OutcomeItem,
} from "@/lib/landing-data";

interface WhyResultsCtaProps {
  onCtaClick: () => void;
}

function AdvantageIcon({ iconKey }: { iconKey: AdvantageItem["iconKey"] }) {
  const cls = "h-8 w-8 text-on-dark";
  switch (iconKey) {
    case "practical":
      return <Gem className={cls} aria-hidden="true" />;
    case "system":
      return <Layers className={cls} aria-hidden="true" />;
    case "experience":
      return <Users className={cls} aria-hidden="true" />;
    case "partnership":
      return <TrendingUp className={cls} aria-hidden="true" />;
  }
}

function OutcomeIcon({ iconKey }: { iconKey: OutcomeItem["iconKey"] }) {
  const cls = "h-7 w-7 text-brand-red";
  switch (iconKey) {
    case "transparent":
      return <CalendarCheck className={cls} aria-hidden="true" />;
    case "tasks":
      return <Zap className={cls} aria-hidden="true" />;
    case "team":
      return <Database className={cls} aria-hidden="true" />;
    case "sales":
      return <TrendingUp className={cls} aria-hidden="true" />;
    case "scale":
      return <Rocket className={cls} aria-hidden="true" />;
  }
}

export function WhyResultsCta({ onCtaClick }: WhyResultsCtaProps) {
  return (
    <>
      <section className="why-band relative overflow-hidden py-14 text-on-dark sm:py-16 lg:py-20">
        <div
          aria-hidden="true"
          className="pointer-events-none absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-cyan-glow/60 to-transparent"
        />

        <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
            <div className="lg:col-span-4">
              <h2 className="font-display text-2xl font-extrabold leading-tight sm:text-3xl">
                <span className="block text-on-dark">Почему выбирают</span>
                <InsightProWordmark className="mt-1 block text-3xl sm:text-[2.1rem]" />
              </h2>
              <div className="accent-bar mt-4" aria-hidden="true" />
            </div>

            <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:col-span-8 lg:grid-cols-4 lg:gap-0">
              {ADVANTAGES.map((item, index) => (
                <div
                  key={item.title}
                  className={`flex flex-col ${
                    index > 0 ? "lg:border-l lg:border-on-dark/15 lg:pl-6" : ""
                  } ${index < ADVANTAGES.length - 1 ? "lg:pr-5" : ""}`}
                >
                  <AdvantageIcon iconKey={item.iconKey} />
                  <h3 className="mt-4 font-display text-base font-bold leading-snug text-on-dark">
                    {item.title}
                  </h3>
                  <p className="mt-2 text-sm leading-relaxed text-on-dark-muted">
                    {item.description}
                  </p>
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      <section className="bg-background py-14 sm:py-16">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="rounded-2xl bg-surface-light p-6 shadow-xs sm:p-8">
            <div className="flex flex-col justify-between gap-3 md:flex-row md:items-end">
              <div>
                <h2 className="font-display text-2xl font-extrabold leading-tight text-foreground sm:text-3xl">
                  Результат для вашего бизнеса
                </h2>
                <div className="accent-bar mt-3.5" aria-hidden="true" />
              </div>
              <p className="max-w-md text-sm text-muted-foreground">
                Целевые ориентиры, к которым помогают прийти комплексные решения ИНСАЙТПРО
              </p>
            </div>

            <div className="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
              {BUSINESS_OUTCOMES.map((outcome) => (
                <div
                  key={outcome.title}
                  className="flex flex-col items-start rounded-xl bg-background p-5 shadow-2xs ring-1 ring-border/70"
                >
                  <OutcomeIcon iconKey={outcome.iconKey} />
                  <h3 className="mt-3.5 font-display text-sm font-bold leading-snug text-foreground sm:text-[15px]">
                    {outcome.title}
                  </h3>
                </div>
              ))}
            </div>
          </div>

          <div className="relative mt-10 overflow-hidden rounded-2xl bg-navy-deep px-6 py-8 text-on-dark shadow-md sm:px-10 sm:py-10">
            <img
              src={heroMountains}
              alt="Горный пейзаж на рассвете"
              className="pointer-events-none absolute inset-0 h-full w-full object-cover object-right opacity-55"
            />
            <div
              aria-hidden="true"
              className="pointer-events-none absolute inset-0"
              style={{
                background:
                  "linear-gradient(95deg, oklch(0.215 0.068 254.5 / 0.96) 0%, oklch(0.288 0.088 252.5 / 0.85) 55%, oklch(0.215 0.068 254.5 / 0.45) 100%)",
              }}
            />

            <div className="relative flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
              <div className="flex items-start gap-4">
                <span className="hidden h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-cyan-glow/35 bg-navy-mid/70 sm:flex">
                  <CalendarDays className="h-6 w-6 text-on-dark" aria-hidden="true" />
                </span>
                <div>
                  <h2 className="font-display text-2xl font-extrabold leading-tight text-on-dark sm:text-[1.75rem]">
                    Обсудим задачи вашей компании?
                  </h2>
                  <p className="mt-2 max-w-2xl text-sm leading-relaxed text-on-dark-muted sm:text-base">
                    Проведём разбор, выявим точки роста и предложим решения, подходящие для задач
                    вашего бизнеса.
                  </p>
                </div>
              </div>

              <button
                type="button"
                onClick={onCtaClick}
                className="cta-button inline-flex shrink-0 cursor-pointer items-center gap-2.5 rounded-xl px-6 py-3.5 text-sm font-semibold sm:text-base"
              >
                <span>Записаться на консультацию</span>
                <ArrowRight className="h-5 w-5" aria-hidden="true" />
              </button>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
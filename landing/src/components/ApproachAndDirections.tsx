import {
  ArrowDown,
  ArrowRight,
  BarChart3,
  CheckCircle2,
  Cog,
  GraduationCap,
  Headphones,
  Layers,
  Rocket,
  Target,
  Users,
} from "lucide-react";
import {
  APPROACH_STAGES,
  DIRECTIONS,
  type ApproachStage,
  type DirectionItem,
} from "@/lib/landing-data";

interface ApproachAndDirectionsProps {
  onCtaClick: () => void;
}

function StageIcon({ iconKey }: { iconKey: ApproachStage["iconKey"] }) {
  const cls = "h-8 w-8 text-brand-red";
  switch (iconKey) {
    case "management":
      return <Target className={cls} aria-hidden="true" />;
    case "sales":
      return <BarChart3 className={cls} aria-hidden="true" />;
    case "team":
      return <Users className={cls} aria-hidden="true" />;
    case "automation":
      return <Cog className={cls} aria-hidden="true" />;
    case "scaling":
      return <Rocket className={cls} aria-hidden="true" />;
  }
}

function DetailIcon({ iconKey }: { iconKey: DirectionItem["iconKey"] }) {
  const cls = "h-6 w-6 text-electric";
  switch (iconKey) {
    case "kvant":
      return <Layers className={cls} aria-hidden="true" />;
    case "clients":
      return <Users className={cls} aria-hidden="true" />;
    case "sales":
      return <GraduationCap className={cls} aria-hidden="true" />;
    case "robot":
      return <Headphones className={cls} aria-hidden="true" />;
  }
}

export function ApproachAndDirections({ onCtaClick }: ApproachAndDirectionsProps) {
  return (
    <>
      <section id="about" className="bg-background py-14 sm:py-16 lg:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 items-start gap-6 lg:grid-cols-12 lg:gap-10">
            <div className="lg:col-span-5">
              <h2 className="font-display text-2xl font-extrabold leading-tight text-foreground sm:text-3xl lg:text-[2rem]">
                Комплексный подход к росту вашего бизнеса
              </h2>
              <div className="accent-bar mt-4" aria-hidden="true" />
            </div>

            <div className="space-y-3 border-border lg:col-span-7 lg:border-l lg:pl-8">
              <p className="text-base leading-relaxed text-foreground sm:text-lg">
                Объединяем управленческие инструменты, технологии привлечения клиентов, развитие
                команды и автоматизацию коммуникаций, чтобы бизнес работал слаженно, эффективно и
                масштабировался.
              </p>
              <p className="text-sm leading-relaxed text-muted-foreground sm:text-base">
                ИНСАЙТПРО помогает компаниям выстраивать эффективную систему управления, привлекать
                целевых клиентов, автоматизировать коммуникации и развивать продажи — чтобы
                руководители меньше зависели от ручного контроля, а компания получала возможности
                для дальнейшего роста.
              </p>
            </div>
          </div>

          <div className="mt-10 rounded-2xl bg-surface-light p-5 shadow-xs sm:p-7">
            <div className="flex flex-col items-stretch gap-3 lg:flex-row lg:items-center lg:gap-2">
              {APPROACH_STAGES.map((stage, index) => (
                <div key={stage.title} className="contents">
                  <div className="flex flex-1 flex-col items-center rounded-xl bg-background/80 px-4 py-5 text-center shadow-2xs ring-1 ring-border/60">
                    <StageIcon iconKey={stage.iconKey} />
                    <h3 className="mt-3 font-display text-sm font-bold leading-snug text-foreground sm:text-[15px]">
                      {stage.title}
                    </h3>
                    <p className="mt-1.5 text-xs leading-relaxed text-muted-foreground">
                      {stage.description}
                    </p>
                  </div>
                  {index < APPROACH_STAGES.length - 1 && (
                    <div
                      className="flex shrink-0 items-center justify-center text-electric/70"
                      aria-hidden="true"
                    >
                      <ArrowRight className="hidden h-5 w-5 lg:block" />
                      <ArrowDown className="h-5 w-5 lg:hidden" />
                    </div>
                  )}
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      <section
        aria-label="Направления работы ИНСАЙТПРО"
        className="border-t border-border/60 bg-surface-light/70 py-14 sm:py-16"
      >
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="max-w-2xl">
            <h2 className="font-display text-2xl font-extrabold leading-tight text-foreground sm:text-3xl">
              Четыре направления единой системы
            </h2>
            <div className="accent-bar mt-4" aria-hidden="true" />
          </div>

          <div className="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2">
            {DIRECTIONS.map((dir) => (
              <article
                key={dir.id}
                id={dir.id}
                className="flex flex-col justify-between rounded-2xl border border-border/80 bg-background p-6 shadow-xs sm:p-7"
              >
                <div>
                  <div className="flex items-center gap-3">
                    <span className="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-surface-light ring-1 ring-electric/20">
                      <DetailIcon iconKey={dir.iconKey} />
                    </span>
                    <div>
                      <h3 className="font-display text-xl font-bold text-foreground">
                        {dir.title}
                      </h3>
                      <p className="text-sm font-medium text-electric">{dir.subtitle}</p>
                    </div>
                  </div>

                  <p className="mt-4 text-sm leading-relaxed text-foreground sm:text-base">
                    {dir.shortDescription}
                  </p>

                  <ul className="mt-4 space-y-2.5">
                    {dir.details.map((point) => (
                      <li
                        key={point}
                        className="flex items-start gap-2.5 text-sm leading-relaxed text-muted-foreground"
                      >
                        <CheckCircle2
                          className="mt-0.5 h-4 w-4 shrink-0 text-brand-red"
                          aria-hidden="true"
                        />
                        <span>{point}</span>
                      </li>
                    ))}
                  </ul>
                </div>

                <div className="mt-6 border-t border-border/60 pt-4">
                  <button
                    type="button"
                    onClick={onCtaClick}
                    className="inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-electric transition-colors hover:text-brand-red"
                  >
                    <span>Обсудить внедрение для вашей компании</span>
                    <ArrowRight className="h-4 w-4" aria-hidden="true" />
                  </button>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>
    </>
  );
}
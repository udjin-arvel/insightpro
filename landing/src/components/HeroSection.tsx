import { useState } from "react";
import { ArrowRight, GraduationCap, Headphones, Play, Users } from "lucide-react";
import heroMountains from "@/assets/hero-mountains.jpg";
import { KvantLogo } from "@/components/BrandLogos";
import { COMPANY_INFO, DIRECTIONS, type DirectionItem } from "@/lib/landing-data";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";

interface HeroSectionProps {
  onCtaClick: () => void;
}

function DirectionIcon({ iconKey }: { iconKey: DirectionItem["iconKey"] }) {
  if (iconKey === "clients") return <Users className="h-7 w-7 text-on-dark" aria-hidden="true" />;
  if (iconKey === "sales") return <GraduationCap className="h-7 w-7 text-on-dark" aria-hidden="true" />;
  return <Headphones className="h-7 w-7 text-on-dark" aria-hidden="true" />;
}

export function HeroSection({ onCtaClick }: HeroSectionProps) {
  const [videoOpen, setVideoOpen] = useState(false);

  return (
    <section
      id="top"
      className="relative overflow-hidden bg-navy-deep pt-12 pb-14 text-on-dark sm:pt-16 sm:pb-16 lg:pt-20 lg:pb-20"
    >
      <img
        src={heroMountains}
        alt="Горный рассвет и светящаяся дорога к вершине — символ системного роста бизнеса"
        className="pointer-events-none absolute inset-0 h-full w-full object-cover object-center opacity-90"
      />
      <div
        aria-hidden="true"
        className="pointer-events-none absolute inset-0"
        style={{
          background:
            "linear-gradient(95deg, oklch(0.215 0.068 254.5 / 0.94) 0%, oklch(0.215 0.068 254.5 / 0.78) 46%, oklch(0.215 0.068 254.5 / 0.25) 100%)",
        }}
      />
      <div
        aria-hidden="true"
        className="pointer-events-none absolute inset-x-0 bottom-0 h-44"
        style={{
          background:
            "linear-gradient(to top, oklch(0.215 0.068 254.5) 0%, oklch(0.215 0.068 254.5 / 0.65) 55%, transparent 100%)",
        }}
      />

      <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="max-w-2xl">
          <h1 className="font-display text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-[3.5rem]">
            <span className="block text-on-dark">Создаём систему.</span>
            <span className="block text-cyan-glow">Помогаем расти.</span>
          </h1>

          <div className="accent-bar mt-6" aria-hidden="true" />

          <p className="mt-5 max-w-xl text-base leading-relaxed text-on-dark-muted sm:text-lg">
            {COMPANY_INFO.subtitle}
          </p>

          <div className="mt-8 flex flex-wrap items-center gap-5">
            <button
              type="button"
              onClick={onCtaClick}
              className="cta-button inline-flex cursor-pointer items-center gap-2.5 rounded-xl px-6 py-3.5 text-base font-semibold"
            >
              <span>Обсудить задачи компании</span>
              <ArrowRight className="h-5 w-5" aria-hidden="true" />
            </button>

            <button
              type="button"
              onClick={() => setVideoOpen(true)}
              className="group inline-flex cursor-pointer items-center gap-3 text-left text-on-dark transition-colors hover:text-cyan-glow"
            >
              <span className="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border-2 border-on-dark/80 bg-navy-deep/40 transition-colors group-hover:border-cyan-glow group-hover:bg-electric/30">
                <Play className="ml-0.5 h-5 w-5 fill-current" aria-hidden="true" />
              </span>
              <span className="text-sm font-medium leading-snug">
                О компании
                <br />
                за 1 минуту
              </span>
            </button>
          </div>
        </div>

        <div className="mt-12 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:mt-16 lg:grid-cols-4">
          {DIRECTIONS.map((dir) => (
            <a
              key={dir.id}
              href={`#${dir.id}`}
              className={`group flex flex-col justify-between rounded-2xl p-5 ${
                dir.isKvant ? "hero-card-featured" : "hero-card"
              }`}
            >
              <div>
                {dir.isKvant ? (
                  <div className="mb-3">
                    <span className="inline-block rounded-md bg-brand-red px-2.5 py-0.5 font-display text-[11px] font-bold tracking-wider uppercase text-on-dark">
                      ПАРТНЁР
                    </span>
                    <div className="mt-2.5">
                      <KvantLogo />
                    </div>
                  </div>
                ) : (
                  <div className="mb-3 flex items-start gap-3">
                    <span className="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-electric/30 ring-1 ring-cyan-glow/30">
                      <DirectionIcon iconKey={dir.iconKey} />
                    </span>
                    <h2 className="font-display text-lg font-bold leading-snug text-on-dark">
                      {dir.title}
                    </h2>
                  </div>
                )}

                <p className="text-sm font-semibold text-on-dark">{dir.subtitle}</p>
                <p className="mt-1.5 text-xs leading-relaxed text-on-dark-muted">
                  {dir.shortDescription}
                </p>
              </div>

              <div className="mt-4 flex items-center justify-between pt-2 text-xs font-semibold text-cyan-glow">
                <span>Подробнее</span>
                <ArrowRight
                  className="h-4 w-4 transition-transform group-hover:translate-x-1"
                  aria-hidden="true"
                />
              </div>
            </a>
          ))}
        </div>
      </div>

      <Dialog open={videoOpen} onOpenChange={setVideoOpen}>
        <DialogContent className="border-on-dark/15 bg-navy-deep text-on-dark sm:max-w-lg">
          <DialogHeader>
            <DialogTitle className="font-display text-xl font-bold text-on-dark">
              О компании ИНСАЙТПРО за 1 минуту
            </DialogTitle>
            <DialogDescription className="text-on-dark-muted">
              Видеопрезентация компании находится в подготовке и появится здесь после публикации.
            </DialogDescription>
          </DialogHeader>
          <div className="space-y-3 rounded-xl border border-cyan-glow/25 bg-navy-mid/60 p-5 text-sm leading-relaxed text-on-dark-muted">
            <p className="font-semibold text-on-dark">
              ИНСАЙТПРО — технологии и решения для системного управления и роста бизнеса.
            </p>
            <p>
              Мы помогаем компаниям выстраивать эффективную систему управления, привлекать целевых
              клиентов, автоматизировать коммуникации и развивать продажи.
            </p>
            <p>
              Объединяем управленческие инструменты, технологии и развитие компетенций команды,
              чтобы бизнес работал слаженно, а руководители меньше зависели от ручного контроля.
            </p>
          </div>
          <div className="flex justify-end pt-1">
            <button
              type="button"
              onClick={() => {
                setVideoOpen(false);
                onCtaClick();
              }}
              className="cta-button inline-flex cursor-pointer items-center gap-2 rounded-lg px-5 py-2.5 text-sm font-semibold"
            >
              <span>Обсудить задачи компании</span>
              <ArrowRight className="h-4 w-4" aria-hidden="true" />
            </button>
          </div>
        </DialogContent>
      </Dialog>
    </section>
  );
}
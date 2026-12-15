import { useState } from "react";
import { Menu, MessageSquare } from "lucide-react";
import { InsightProWordmark } from "@/components/BrandLogos";
import { NAV_ITEMS, type NavItem } from "@/lib/landing-data";
import {
  Sheet,
  SheetContent,
  SheetHeader,
  SheetTitle,
  SheetTrigger,
} from "@/components/ui/sheet";

interface LandingHeaderProps {
  onCtaClick: () => void;
  navItems?: NavItem[];
  ctaLabel?: string;
  logoHref?: string;
}

export function LandingHeader({
  onCtaClick,
  navItems = NAV_ITEMS,
  ctaLabel = "Обсудить задачи",
  logoHref = "/excursion",
}: LandingHeaderProps) {
  const [mobileOpen, setMobileOpen] = useState(false);

  const handleMobileNav = (href: string) => {
    setMobileOpen(false);
    const target = document.querySelector(href);
    if (target) {
      target.scrollIntoView({ behavior: "smooth" });
    }
  };

  return (
    <header className="sticky top-0 z-50 border-b border-on-dark/10 bg-navy-deep/92 backdrop-blur-md">
      <div className="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:h-[4.5rem] sm:px-6 lg:px-6 xl:px-8">
        <div className="flex shrink-0 items-center gap-2.5">
          <a
            href="/overview"
            aria-label="Обзор материалов обучения"
            className="flex shrink-0 items-center rounded-lg ring-offset-navy-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-glow"
          >
            <img
              src="/_site/favicon.png"
              alt=""
              width={36}
              height={36}
              aria-hidden="true"
              className="h-8 w-8 shrink-0 object-contain sm:h-9 sm:w-9"
            />
          </a>
          <a
            href={logoHref}
            aria-label="ИНСАЙТПРО — на главную"
            className="flex shrink-0 items-center rounded-lg ring-offset-navy-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-glow"
          >
            <InsightProWordmark className="text-lg sm:text-xl" />
          </a>
        </div>

        <nav
          aria-label="Основная навигация"
          className="hidden min-w-0 flex-1 items-center justify-center gap-3 lg:flex xl:gap-5"
        >
          <span className="h-5 w-px shrink-0 bg-on-dark/20" aria-hidden="true" />
          {navItems.map((item) => (
            <a
              key={item.href}
              href={item.href}
              className="whitespace-nowrap text-[13px] font-medium text-on-dark/90 transition-colors hover:text-cyan-glow xl:text-sm"
            >
              {item.label}
            </a>
          ))}
        </nav>

        <div className="flex shrink-0 items-center gap-3">
          <button
            type="button"
            onClick={onCtaClick}
            className="cta-button hidden cursor-pointer items-center gap-2 whitespace-nowrap rounded-lg px-4 py-2.5 text-sm font-semibold sm:inline-flex"
          >
            <MessageSquare className="h-4 w-4" aria-hidden="true" />
            <span>{ctaLabel}</span>
          </button>

          <Sheet open={mobileOpen} onOpenChange={setMobileOpen}>
            <SheetTrigger asChild>
              <button
                type="button"
                aria-label="Открыть меню"
                className="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-lg border border-on-dark/20 text-on-dark transition-colors hover:border-cyan-glow lg:hidden"
              >
                <Menu className="h-5 w-5" />
              </button>
            </SheetTrigger>
            <SheetContent
              side="right"
              className="w-72 border-l border-on-dark/15 bg-navy-deep text-on-dark"
            >
              <SheetHeader className="border-b border-on-dark/10 pb-4 text-left">
                <SheetTitle className="font-display text-base font-bold text-on-dark">
                  Навигация
                </SheetTitle>
              </SheetHeader>
              <nav aria-label="Мобильная навигация" className="mt-6 flex flex-col gap-1">
                {navItems.map((item) => (
                  <a
                    key={item.href}
                    href={item.href}
                    onClick={(e) => {
                      if (!item.href.startsWith("#")) {
                        setMobileOpen(false);
                        return;
                      }
                      e.preventDefault();
                      handleMobileNav(item.href);
                    }}
                    className="rounded-lg px-3 py-2.5 text-base font-medium text-on-dark/90 transition-colors hover:bg-navy-mid hover:text-cyan-glow"
                  >
                    {item.label}
                  </a>
                ))}
              </nav>
              <div className="mt-6 border-t border-on-dark/10 pt-5">
                <button
                  type="button"
                  onClick={() => {
                    setMobileOpen(false);
                    onCtaClick();
                  }}
                  className="cta-button flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-semibold"
                >
                  <MessageSquare className="h-4 w-4" aria-hidden="true" />
                  <span>{ctaLabel}</span>
                </button>
              </div>
            </SheetContent>
          </Sheet>
        </div>
      </div>
    </header>
  );
}
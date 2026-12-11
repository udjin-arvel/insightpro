import { createFileRoute } from "@tanstack/react-router";
import { useCallback, useRef, useState } from "react";
import { ArrowRight } from "lucide-react";
import { LandingHeader } from "@/components/LandingHeader";
import { LandingFooter, type LegalDocType } from "@/components/LandingFooter";
import { ExcursionFormSection } from "@/components/excursion/ExcursionFormSection";
import { ExcursionSections } from "@/components/excursion/ExcursionSections";
import {
  EXCURSION_FOOTER_NAV,
  EXCURSION_FORM_SECTION_ID,
  EXCURSION_HEADER_NAV,
} from "@/lib/excursion-data";

export const Route = createFileRoute("/excursion")({
  head: () => ({
    meta: [
      { title: "Экскурсия в КВАНТ — ИНСАЙТПРО" },
      {
        name: "description",
        content:
          "Бесплатная онлайн-экскурсия по системе управления КВАНТ: инструменты, логика внедрения и запись на встречу с ИНСАЙТПРО.",
      },
      { property: "og:title", content: "Экскурсия в КВАНТ — ИНСАЙТПРО" },
      {
        property: "og:description",
        content:
          "Посмотрите, как выстроить управление компанией с системой КВАНТ. Запишитесь на бесплатную онлайн-экскурсию.",
      },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
  }),
  component: ExcursionPage,
});

function ExcursionPage() {
  const nameInputRef = useRef<HTMLInputElement | null>(null);
  const [legalDoc, setLegalDoc] = useState<LegalDocType>(null);

  const scrollToRequest = useCallback(() => {
    const section = document.getElementById(EXCURSION_FORM_SECTION_ID);
    if (section) {
      section.scrollIntoView({ behavior: "smooth" });
    }
    window.setTimeout(() => {
      nameInputRef.current?.focus({ preventScroll: true });
    }, 450);
  }, []);

  const scrollToVideo = useCallback(() => {
    const section = document.getElementById("video");
    if (section) {
      section.scrollIntoView({ behavior: "smooth" });
    }
  }, []);

  return (
    <div className="min-h-screen bg-background pb-20 text-foreground lg:pb-0">
      <LandingHeader
        onCtaClick={scrollToRequest}
        navItems={EXCURSION_HEADER_NAV}
        ctaLabel="Обсудить задачи ↗"
        logoHref="#top"
      />
      <main>
        <ExcursionSections onScrollToRequest={scrollToRequest} onScrollToVideo={scrollToVideo} />
        <ExcursionFormSection
          nameInputRef={nameInputRef}
          onOpenPolicy={() => setLegalDoc("policy")}
        />
      </main>
      <LandingFooter
        legalDoc={legalDoc}
        onOpenLegalDoc={setLegalDoc}
        navItems={EXCURSION_FOOTER_NAV}
        showEducationLink={false}
      />
      <div className="fixed inset-x-0 bottom-0 z-40 border-t border-on-dark/15 bg-navy-deep/95 p-3 backdrop-blur-md lg:hidden">
        <button
          type="button"
          onClick={scrollToRequest}
          className="cta-button flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold"
        >
          Записаться на экскурсию
          <ArrowRight className="h-4 w-4" aria-hidden="true" />
        </button>
      </div>
    </div>
  );
}

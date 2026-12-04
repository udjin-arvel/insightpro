import { createFileRoute } from "@tanstack/react-router";
import { useCallback, useRef, useState } from "react";
import { LandingHeader } from "@/components/LandingHeader";
import { HeroSection } from "@/components/HeroSection";
import { ApproachAndDirections } from "@/components/ApproachAndDirections";
import { WhyResultsCta } from "@/components/WhyResultsCta";
import { ApplicationFormSection } from "@/components/ApplicationFormSection";
import { LandingFooter, type LegalDocType } from "@/components/LandingFooter";

export const Route = createFileRoute("/")({
  head: () => ({
    meta: [
      { title: "ИНСАЙТПРО — Создаём систему. Помогаем расти." },
      {
        name: "description",
        content:
          "ИНСАЙТПРО — технологии и решения для системного управления и роста бизнеса: система управления КВАНТ, привлечение клиентов, обучение продажам и голосовой робот.",
      },
      { property: "og:title", content: "ИНСАЙТПРО — Создаём систему. Помогаем расти." },
      {
        property: "og:description",
        content:
          "Технологии и решения для системного управления и роста бизнеса: КВАНТ, привлечение клиентов, обучение продажам и голосовой робот.",
      },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
  }),
  component: Index,
});

function Index() {
  const nameInputRef = useRef<HTMLInputElement | null>(null);
  const [legalDoc, setLegalDoc] = useState<LegalDocType>(null);

  const scrollToForm = useCallback(() => {
    const section = document.getElementById("application-form");
    if (section) {
      section.scrollIntoView({ behavior: "smooth" });
    }
    window.setTimeout(() => {
      nameInputRef.current?.focus({ preventScroll: true });
    }, 450);
  }, []);

  return (
    <div className="min-h-screen bg-background text-foreground">
      <LandingHeader onCtaClick={scrollToForm} />
      <main>
        <HeroSection onCtaClick={scrollToForm} />
        <ApproachAndDirections onCtaClick={scrollToForm} />
        <WhyResultsCta onCtaClick={scrollToForm} />
        <ApplicationFormSection
          nameInputRef={nameInputRef}
          onOpenPolicy={() => setLegalDoc("policy")}
        />
      </main>
      <LandingFooter legalDoc={legalDoc} onOpenLegalDoc={setLegalDoc} />
    </div>
  );
}

import { createFileRoute } from "@tanstack/react-router";
import { useCallback, useState } from "react";
import { ClientAcquisitionDiagnosticForm } from "@/components/client-acquisition/ClientAcquisitionDiagnosticForm";
import { ClientAcquisitionSections } from "@/components/client-acquisition/ClientAcquisitionSections";
import { LandingFooter, type LegalDocType } from "@/components/LandingFooter";
import { LandingHeader } from "@/components/LandingHeader";
import { useClientAcquisitionHash } from "@/hooks/use-client-acquisition-hash";
import { CA_FOOTER_NAV, CA_HEADER_NAV } from "@/lib/client-acquisition-data";

export const Route = createFileRoute("/client-acquisition")({
  head: () => ({
    meta: [
      { title: "Привлечение клиентов — ИНСАЙТПРО" },
      {
        name: "description",
        content:
          "ИНСАЙТПРО — система активного привлечения клиентов: технологии, диагностика, калькулятор экономики канала и консультация.",
      },
      { property: "og:title", content: "Привлечение клиентов — ИНСАЙТПРО" },
      {
        property: "og:description",
        content:
          "Дополнительный канал привлечения клиентов: от выявления спроса до квалифицированных переговоров с отделом продаж.",
      },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
  }),
  component: ClientAcquisitionPage,
});

function ClientAcquisitionPage() {
  const [legalDoc, setLegalDoc] = useState<LegalDocType>(null);
  const { isDiagnostic, openDiagnostic, backToLanding } = useClientAcquisitionHash();

  const scrollToContacts = useCallback(() => {
    const section = document.getElementById("contacts");
    if (section) {
      section.scrollIntoView({ behavior: "smooth" });
    } else {
      window.location.hash = "contacts";
    }
  }, []);

  if (isDiagnostic) {
    return (
      <div className="min-h-screen bg-background text-foreground">
        <LandingHeader
          onCtaClick={scrollToContacts}
          navItems={CA_HEADER_NAV}
          ctaLabel="Обсудить задачи"
          logoHref="/"
        />
        <ClientAcquisitionDiagnosticForm onBackToLanding={backToLanding} />
        <LandingFooter
          legalDoc={legalDoc}
          onOpenLegalDoc={setLegalDoc}
          navItems={CA_FOOTER_NAV}
          showEducationLink={false}
        />
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-background text-foreground">
      <LandingHeader
        onCtaClick={scrollToContacts}
        navItems={CA_HEADER_NAV}
        ctaLabel="Обсудить задачи"
        logoHref="/"
      />
      <main>
        <ClientAcquisitionSections
          onScrollToContacts={scrollToContacts}
          onOpenDiagnostic={openDiagnostic}
        />
      </main>
      <LandingFooter
        legalDoc={legalDoc}
        onOpenLegalDoc={setLegalDoc}
        navItems={CA_FOOTER_NAV}
        showEducationLink={false}
      />
    </div>
  );
}
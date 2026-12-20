import { useCallback, useEffect, useState } from "react";

export function isDiagnosticHash(hash: string): boolean {
  const target = hash.replace(/^#/, "");
  return target === "diagnostic" || /^section-[1-5]$/.test(target);
}

export function useClientAcquisitionHash() {
  const [hash, setHash] = useState(() =>
    typeof window !== "undefined" ? window.location.hash : "",
  );

  useEffect(() => {
    const onHashChange = () => setHash(window.location.hash);
    window.addEventListener("hashchange", onHashChange);
    return () => window.removeEventListener("hashchange", onHashChange);
  }, []);

  const isDiagnostic = isDiagnosticHash(hash);

  useEffect(() => {
    document.title = isDiagnostic
      ? "Диагностический опросник — ИНСАЙТПРО"
      : "Привлечение клиентов — ИНСАЙТПРО";

    const target = hash.replace(/^#/, "");
    if (target === "diagnostic") {
      window.scrollTo({ top: 0, behavior: "auto" });
      return;
    }
    if (target && isDiagnostic) {
      requestAnimationFrame(() => {
        const el = document.getElementById(target);
        if (el) {
          el.scrollIntoView({ behavior: "auto", block: "start" });
        }
      });
      return;
    }
    if (!isDiagnostic && !target) {
      return;
    }
    if (target && !isDiagnostic) {
      requestAnimationFrame(() => {
        const el = document.getElementById(target);
        if (el) {
          el.scrollIntoView({ behavior: "smooth", block: "start" });
        }
      });
    }
  }, [hash, isDiagnostic]);

  const openDiagnostic = useCallback(() => {
    window.location.hash = "diagnostic";
  }, []);

  const backToLanding = useCallback(() => {
    window.location.hash = "top";
  }, []);

  return { isDiagnostic, openDiagnostic, backToLanding };
}
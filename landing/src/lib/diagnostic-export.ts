import { DIAGNOSTIC_SECTIONS } from "@/lib/client-acquisition-data";

export type DiagnosticAnswers = Record<string, string | string[]>;

export function gatherDiagnosticReport(answers: DiagnosticAnswers): string {
  const lines = [
    "ИНСАЙТПРО — Диагностический опросник",
    "Система активного привлечения клиентов",
    "",
  ];

  for (const section of DIAGNOSTIC_SECTIONS) {
    lines.push(section.title);
    for (const field of section.fields) {
      const raw = answers[field.id];
      let value = "Не указано";
      if (field.kind === "textarea") {
        const text = typeof raw === "string" ? raw.trim() : "";
        if (text) value = text;
      } else if (Array.isArray(raw) && raw.length > 0) {
        value = raw.join("; ");
      }
      lines.push(`${field.label}: ${value}`);
    }
    lines.push("");
  }

  return lines.join("\n");
}

export function downloadDiagnosticAnswers(answers: DiagnosticAnswers): void {
  const blob = new Blob(["\ufeff", gatherDiagnosticReport(answers)], {
    type: "text/plain;charset=utf-8",
  });
  const url = URL.createObjectURL(blob);
  const anchor = document.createElement("a");
  anchor.href = url;
  anchor.download = "ИНСАЙТПРО_Ответы_на_опросник.txt";
  document.body.appendChild(anchor);
  anchor.click();
  anchor.remove();
  window.setTimeout(() => URL.revokeObjectURL(url), 2000);
}
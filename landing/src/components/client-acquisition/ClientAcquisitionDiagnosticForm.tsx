import { useCallback, useState } from "react";
import { ArrowLeft, Download, Printer } from "lucide-react";
import {
  DIAGNOSTIC_SECTIONS,
  type DiagnosticField,
} from "@/lib/client-acquisition-data";
import {
  downloadDiagnosticAnswers,
  gatherDiagnosticReport,
  type DiagnosticAnswers,
} from "@/lib/diagnostic-export";

interface ClientAcquisitionDiagnosticFormProps {
  onBackToLanding: () => void;
}

export function ClientAcquisitionDiagnosticForm({
  onBackToLanding,
}: ClientAcquisitionDiagnosticFormProps) {
  const [answers, setAnswers] = useState<DiagnosticAnswers>({});
  const [status, setStatus] = useState("");

  const setText = useCallback((id: string, value: string) => {
    setAnswers((prev) => ({ ...prev, [id]: value }));
  }, []);

  const toggleCheckbox = useCallback((id: string, option: string, checked: boolean) => {
    setAnswers((prev) => {
      const current = Array.isArray(prev[id]) ? [...(prev[id] as string[])] : [];
      const next = checked
        ? current.includes(option)
          ? current
          : [...current, option]
        : current.filter((v) => v !== option);
      return { ...prev, [id]: next };
    });
  }, []);

  const handleDownload = () => {
    downloadDiagnosticAnswers(answers);
    setStatus("Файл ответов подготовлен. Отправьте его вашему менеджеру.");
  };

  const handlePrint = () => {
    const printable = gatherDiagnosticReport(answers);
    const w = window.open("", "_blank", "noopener,noreferrer,width=800,height=600");
    if (!w) {
      window.print();
      return;
    }
    w.document.write(
      `<!DOCTYPE html><html lang="ru"><head><meta charset="utf-8"><title>Диагностический опросник</title>` +
        `<style>body{font-family:Arial,sans-serif;padding:24px;white-space:pre-wrap;font-size:12pt;line-height:1.5}</style></head>` +
        `<body>${printable.replace(/</g, "&lt;")}</body></html>`,
    );
    w.document.close();
    w.focus();
    w.print();
  };

  return (
    <div className="min-h-screen bg-background pb-16 text-foreground">
      <section className="border-b border-border bg-navy-deep py-10 text-on-dark sm:py-14">
        <div className="mx-auto max-w-4xl px-4 sm:px-6">
          <button
            type="button"
            onClick={onBackToLanding}
            className="mb-6 inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-cyan-glow transition-colors hover:text-on-dark"
          >
            <ArrowLeft className="h-4 w-4" aria-hidden="true" />
            Привлечение клиентов
          </button>
          <h1 className="font-display text-3xl font-extrabold leading-tight sm:text-4xl">
            Диагностический <span className="text-cyan-glow">опросник</span>
          </h1>
          <p className="mt-4 max-w-2xl text-base leading-relaxed text-on-dark-muted">
            Оценим потенциал привлечения новых клиентов и подберём оптимальную модель запуска для
            вашего бизнеса.
          </p>
          <p className="mt-2 text-sm text-on-dark-muted">5 разделов · ориентировочно 10–15 минут</p>
        </div>
      </section>

      <div className="mx-auto grid max-w-6xl grid-cols-1 gap-8 px-4 py-8 sm:px-6 lg:grid-cols-[240px_minmax(0,1fr)]">
        <aside className="lg:sticky lg:top-24 lg:self-start">
          <div className="rounded-xl border border-border bg-surface-light p-4">
            <h2 className="font-display text-sm font-bold">Разделы опросника</h2>
            <nav className="mt-3 flex flex-col gap-1" aria-label="Разделы опросника">
              {DIAGNOSTIC_SECTIONS.map((section) => (
                <a
                  key={section.id}
                  href={`#${section.id}`}
                  className="rounded-lg px-2 py-2 text-sm text-muted-foreground transition-colors hover:bg-background hover:text-foreground"
                >
                  {section.num.replace(/^0/, "")}. {section.title}
                </a>
              ))}
            </nav>
          </div>
        </aside>

        <hgroup className="sr-only">
          <h2>Форма диагностики</h2>
        </hgroup>

        <div className="min-w-0 space-y-6">
          <div className="rounded-xl border border-electric/30 border-l-4 border-l-cyan-glow bg-surface-light p-5 text-sm leading-relaxed text-muted-foreground">
            <strong className="block text-foreground">Как заполнить</strong>
            Ответьте на вопросы, сохраните результаты и направьте файл вашему менеджеру ИНСАЙТПРО
            или на корпоративную почту. Ответы не отправляются автоматически.
          </div>

          <form
            id="diagnostic-form"
            className="space-y-6"
            onSubmit={(e) => e.preventDefault()}
          >
            {DIAGNOSTIC_SECTIONS.map((section) => (
              <section
                key={section.id}
                id={section.id}
                className="scroll-mt-24 rounded-2xl border border-border bg-background p-6 shadow-xs sm:p-8"
              >
                <div className="mb-6 flex gap-4">
                  <span className="flex h-9 shrink-0 items-center justify-center rounded-md bg-navy-deep px-2.5 text-sm font-bold text-on-dark">
                    {section.num}
                  </span>
                  <div>
                    <h2 className="font-display text-xl font-bold text-foreground">{section.title}</h2>
                    <p className="mt-1 text-sm text-muted-foreground">{section.description}</p>
                  </div>
                </div>
                <div className="space-y-5">
                  {section.fields.map((field) => (
                    <FieldBlock
                      key={field.id}
                      field={field}
                      answers={answers}
                      onText={setText}
                      onToggle={toggleCheckbox}
                    />
                  ))}
                </div>
              </section>
            ))}
          </form>

          <section
            className="rounded-2xl border border-border bg-navy-deep p-6 text-on-dark sm:p-8"
            aria-label="Сохранение результатов"
          >
            <h2 className="font-display text-2xl font-bold">
              Сохраните <span className="text-cyan-glow">результаты</span>
            </h2>
            <p className="mt-3 text-sm leading-relaxed text-on-dark-muted">
              Мы подготовим индивидуальную модель привлечения, критерии целевого контакта и
              параметры пилотного запуска на основе ваших ответов.
            </p>
            <div className="mt-6 flex flex-wrap gap-3">
              <button
                type="button"
                onClick={handleDownload}
                className="cta-button inline-flex cursor-pointer items-center gap-2 rounded-lg px-5 py-3 text-sm font-semibold"
              >
                <Download className="h-4 w-4" aria-hidden="true" />
                Скачать ответы
              </button>
              <button
                type="button"
                onClick={handlePrint}
                className="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-on-dark/25 bg-on-dark/10 px-5 py-3 text-sm font-semibold transition-colors hover:border-cyan-glow/40"
              >
                <Printer className="h-4 w-4" aria-hidden="true" />
                Печать / сохранить PDF
              </button>
            </div>
            <p className="mt-4 text-xs text-on-dark-muted">
              После скачивания прикрепите файл к письму на{" "}
              <a href="mailto:info@insightsales.pro" className="text-cyan-glow hover:underline">
                info@insightsales.pro
              </a>
              . Данные остаются в вашем браузере до закрытия страницы.
            </p>
            {status ? (
              <p className="mt-3 text-sm text-cyan-glow" role="status">
                {status}
              </p>
            ) : null}
          </section>
        </div>
      </div>
    </div>
  );
}

function FieldBlock({
  field,
  answers,
  onText,
  onToggle,
}: {
  field: DiagnosticField;
  answers: DiagnosticAnswers;
  onText: (id: string, value: string) => void;
  onToggle: (id: string, option: string, checked: boolean) => void;
}) {
  if (field.kind === "textarea") {
    const value = typeof answers[field.id] === "string" ? (answers[field.id] as string) : "";
    return (
      <label className="block" htmlFor={field.id}>
        <span className="text-sm font-semibold text-foreground">{field.label}</span>
        <textarea
          id={field.id}
          rows={field.rows ?? 2}
          placeholder="Ваш ответ"
          value={value}
          onChange={(e) => onText(field.id, e.target.value)}
          className="mt-2 w-full resize-y rounded-lg border border-border bg-surface-light px-3 py-2.5 text-sm text-foreground outline-none focus:border-cyan-glow focus:ring-2 focus:ring-cyan-glow/25"
        />
      </label>
    );
  }

  const checked = Array.isArray(answers[field.id]) ? (answers[field.id] as string[]) : [];
  return (
    <fieldset className="border-0 p-0">
      <legend className="mb-3 text-sm font-semibold text-foreground">{field.label}</legend>
      <div className="grid grid-cols-1 gap-2 sm:grid-cols-2">
        {field.options.map((option) => (
          <label
            key={option}
            className="flex cursor-pointer items-start gap-2 rounded-lg border border-transparent px-1 py-1 text-sm text-muted-foreground hover:text-foreground"
          >
            <input
              type="checkbox"
              name={field.id}
              value={option}
              checked={checked.includes(option)}
              onChange={(e) => onToggle(field.id, option, e.target.checked)}
              className="mt-0.5 accent-cyan-glow"
            />
            <span>{option}</span>
          </label>
        ))}
      </div>
    </fieldset>
  );
}

import { useRef, useState, type FormEvent } from "react";
import { CheckCircle2, Mail, MapPin, Phone, Send } from "lucide-react";
import {
  COMPANY_INFO,
  validateApplicationForm,
  type ApplicationFormErrors,
  type ApplicationFormValues,
} from "@/lib/landing-data";

interface ApplicationFormSectionProps {
  nameInputRef: React.RefObject<HTMLInputElement | null>;
  onOpenPolicy: () => void;
}

const INITIAL_VALUES: ApplicationFormValues = {
  name: "",
  company: "",
  phone: "",
  email: "",
  task: "",
  consent: false,
  website: "",
};

export function ApplicationFormSection({
  nameInputRef,
  onOpenPolicy,
}: ApplicationFormSectionProps) {
  const [values, setValues] = useState<ApplicationFormValues>(INITIAL_VALUES);
  const [errors, setErrors] = useState<ApplicationFormErrors>({});
  const [submitted, setSubmitted] = useState(false);
  const [submitting, setSubmitting] = useState(false);
  const mountedAtRef = useRef<number>(Date.now());

  const updateField = <K extends keyof ApplicationFormValues>(
    key: K,
    value: ApplicationFormValues[K],
  ) => {
    setValues((prev) => ({ ...prev, [key]: value }));
    if (key in errors) {
      setErrors((prev) => {
        const next = { ...prev };
        delete next[key as keyof ApplicationFormErrors];
        return next;
      });
    }
  };

  const handleSubmit = async (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    const nextErrors = validateApplicationForm(values);

    if (Date.now() - mountedAtRef.current < 1200) {
      nextErrors.spam = "Пожалуйста, подождите секунду и отправьте заявку повторно.";
    }

    if (Object.keys(nextErrors).length > 0) {
      setErrors(nextErrors);
      return;
    }

    setSubmitting(true);
    setErrors({});

    try {
      const response = await fetch("/api/lead", {
        method: "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json" },
        body: JSON.stringify({
          ...values,
          formStartedAt: mountedAtRef.current,
        }),
      });

      const payload = (await response.json().catch(() => ({}))) as {
        ok?: boolean;
        errors?: ApplicationFormErrors & { form?: string };
      };

      if (!response.ok || !payload.ok) {
        const serverErrors = payload.errors ?? {};
        if (serverErrors.form) {
          setErrors({ spam: serverErrors.form });
        } else {
          setErrors(serverErrors);
        }
        return;
      }

      setSubmitted(true);
      setValues(INITIAL_VALUES);
      mountedAtRef.current = Date.now();
    } catch {
      setErrors({
        spam: "Не удалось отправить заявку. Проверьте соединение и попробуйте снова.",
      });
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <section
      id="application-form"
      className="border-t border-border/60 bg-surface-light py-14 sm:py-16 lg:py-20"
    >
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 gap-10 lg:grid-cols-12">
          <div className="lg:col-span-5">
            <h2 className="font-display text-2xl font-extrabold leading-tight text-foreground sm:text-3xl">
              Обсудим развитие вашего бизнеса
            </h2>
            <div className="accent-bar mt-4" aria-hidden="true" />
            <p className="mt-4 text-sm leading-relaxed text-muted-foreground sm:text-base">
              Оставьте заявку — мы свяжемся с вами, чтобы обсудить задачи вашей компании и подобрать
              подходящие решения по управлению, привлечению клиентов, обучению продажам и
              автоматизации коммуникаций.
            </p>

            <div className="mt-7 space-y-3.5 text-sm text-foreground">
              <a
                href={COMPANY_INFO.phoneHref}
                className="flex items-center gap-3 font-medium transition-colors hover:text-electric"
              >
                <Phone className="h-4 w-4 shrink-0 text-brand-red" aria-hidden="true" />
                <span>{COMPANY_INFO.phoneDisplay}</span>
              </a>
              <a
                href={COMPANY_INFO.emailHref}
                className="flex items-center gap-3 font-medium transition-colors hover:text-electric"
              >
                <Mail className="h-4 w-4 shrink-0 text-brand-red" aria-hidden="true" />
                <span>{COMPANY_INFO.email}</span>
              </a>
              <div className="flex items-start gap-3 text-muted-foreground">
                <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-brand-red" aria-hidden="true" />
                <span>{COMPANY_INFO.address}</span>
              </div>
            </div>
          </div>

          <div className="lg:col-span-7">
            <div className="rounded-2xl border border-border bg-background p-6 shadow-xs sm:p-8">
              {submitted ? (
                <div
                  role="status"
                  className="flex flex-col items-center py-8 text-center"
                >
                  <span className="flex h-14 w-14 items-center justify-center rounded-full bg-surface-light text-electric">
                    <CheckCircle2 className="h-8 w-8" aria-hidden="true" />
                  </span>
                  <h3 className="mt-4 font-display text-xl font-bold text-foreground">
                    Спасибо! Ваша заявка отправлена. Мы свяжемся с вами
                  </h3>
                  <p className="mt-2 max-w-md text-sm text-muted-foreground">
                    Вы также можете связаться с нами напрямую по телефону{" "}
                    <a href={COMPANY_INFO.phoneHref} className="font-semibold text-electric">
                      {COMPANY_INFO.phoneDisplay}
                    </a>{" "}
                    или написать на{" "}
                    <a href={COMPANY_INFO.emailHref} className="font-semibold text-electric">
                      {COMPANY_INFO.email}
                    </a>
                    .
                  </p>
                  <button
                    type="button"
                    onClick={() => setSubmitted(false)}
                    className="mt-6 cursor-pointer rounded-lg border border-border px-4 py-2 text-sm font-medium text-foreground transition-colors hover:bg-surface-light"
                  >
                    Отправить ещё одну заявку
                  </button>
                </div>
              ) : (
                <form onSubmit={handleSubmit} noValidate className="space-y-4">
                  {/* Honeypot anti-spam field hidden from real users */}
                  <div className="hidden" aria-hidden="true">
                    <label htmlFor="lead-website">Ваш сайт</label>
                    <input
                      id="lead-website"
                      name="website"
                      type="text"
                      tabIndex={-1}
                      autoComplete="off"
                      value={values.website}
                      onChange={(e) => updateField("website", e.target.value)}
                    />
                  </div>

                  <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                      <label
                        htmlFor="lead-name"
                        className="mb-1.5 block text-sm font-medium text-foreground"
                      >
                        Имя <span className="text-brand-red">*</span>
                      </label>
                      <input
                        ref={nameInputRef}
                        id="lead-name"
                        name="name"
                        type="text"
                        required
                        autoComplete="name"
                        placeholder="Иван Петров"
                        value={values.name}
                        onChange={(e) => updateField("name", e.target.value)}
                        aria-invalid={Boolean(errors.name)}
                        className="w-full rounded-lg border border-input bg-background px-3.5 py-2.5 text-sm text-foreground outline-none transition-colors focus:border-electric focus:ring-2 focus:ring-electric/20"
                      />
                      {errors.name && (
                        <p className="mt-1 text-xs text-brand-red">{errors.name}</p>
                      )}
                    </div>

                    <div>
                      <label
                        htmlFor="lead-company"
                        className="mb-1.5 block text-sm font-medium text-foreground"
                      >
                        Компания
                      </label>
                      <input
                        id="lead-company"
                        name="company"
                        type="text"
                        autoComplete="organization"
                        placeholder="Название компании"
                        value={values.company}
                        onChange={(e) => updateField("company", e.target.value)}
                        className="w-full rounded-lg border border-input bg-background px-3.5 py-2.5 text-sm text-foreground outline-none transition-colors focus:border-electric focus:ring-2 focus:ring-electric/20"
                      />
                    </div>
                  </div>

                  <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                      <label
                        htmlFor="lead-phone"
                        className="mb-1.5 block text-sm font-medium text-foreground"
                      >
                        Телефон <span className="text-brand-red">*</span>
                      </label>
                      <input
                        id="lead-phone"
                        name="phone"
                        type="tel"
                        required
                        autoComplete="tel"
                        placeholder="+7 (999) 000-00-00"
                        value={values.phone}
                        onChange={(e) => updateField("phone", e.target.value)}
                        aria-invalid={Boolean(errors.phone)}
                        className="w-full rounded-lg border border-input bg-background px-3.5 py-2.5 text-sm text-foreground outline-none transition-colors focus:border-electric focus:ring-2 focus:ring-electric/20"
                      />
                      {errors.phone && (
                        <p className="mt-1 text-xs text-brand-red">{errors.phone}</p>
                      )}
                    </div>

                    <div>
                      <label
                        htmlFor="lead-email"
                        className="mb-1.5 block text-sm font-medium text-foreground"
                      >
                        Электронная почта
                      </label>
                      <input
                        id="lead-email"
                        name="email"
                        type="email"
                        autoComplete="email"
                        placeholder="name@company.ru"
                        value={values.email}
                        onChange={(e) => updateField("email", e.target.value)}
                        aria-invalid={Boolean(errors.email)}
                        className="w-full rounded-lg border border-input bg-background px-3.5 py-2.5 text-sm text-foreground outline-none transition-colors focus:border-electric focus:ring-2 focus:ring-electric/20"
                      />
                      {errors.email && (
                        <p className="mt-1 text-xs text-brand-red">{errors.email}</p>
                      )}
                    </div>
                  </div>

                  <div>
                    <label
                      htmlFor="lead-task"
                      className="mb-1.5 block text-sm font-medium text-foreground"
                    >
                      Описание задачи
                    </label>
                    <textarea
                      id="lead-task"
                      name="task"
                      rows={3}
                      placeholder="Коротко расскажите о вашей задаче или интересующем направлении"
                      value={values.task}
                      onChange={(e) => updateField("task", e.target.value)}
                      className="w-full resize-y rounded-lg border border-input bg-background px-3.5 py-2.5 text-sm text-foreground outline-none transition-colors focus:border-electric focus:ring-2 focus:ring-electric/20"
                    />
                  </div>

                  <div>
                    <label className="flex cursor-pointer items-start gap-2.5 text-xs leading-relaxed text-muted-foreground">
                      <input
                        type="checkbox"
                        checked={values.consent}
                        onChange={(e) => updateField("consent", e.target.checked)}
                        className="mt-0.5 h-4 w-4 shrink-0 rounded border-input accent-brand-red"
                      />
                      <span>
                        Я согласен(на) на обработку персональных данных в соответствии с{" "}
                        <button
                          type="button"
                          onClick={onOpenPolicy}
                          className="cursor-pointer font-medium text-electric underline underline-offset-2 hover:text-brand-red"
                        >
                          Политикой обработки персональных данных
                        </button>
                        . <span className="text-brand-red">*</span>
                      </span>
                    </label>
                    {errors.consent && (
                      <p className="mt-1 text-xs text-brand-red">{errors.consent}</p>
                    )}
                  </div>

                  {errors.spam && <p className="text-xs text-brand-red">{errors.spam}</p>}

                  <div className="pt-1">
                    <button
                      type="submit"
                      disabled={submitting || !values.consent}
                      className="cta-button inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold disabled:cursor-not-allowed disabled:opacity-70 sm:w-auto sm:text-base"
                    >
                      <span>{submitting ? "Отправка…" : "Отправить заявку"}</span>
                      <Send className="h-4 w-4" aria-hidden="true" />
                    </button>
                  </div>
                </form>
              )}
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
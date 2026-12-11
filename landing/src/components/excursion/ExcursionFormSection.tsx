import { useRef, useState, type FormEvent } from "react";
import { ArrowRight, CheckCircle2, ExternalLink, Mail, Phone } from "lucide-react";
import {
  EXCURSION_ASSETS,
  EXCURSION_FORM_SECTION_ID,
  EXCURSION_GOAL_OPTIONS,
  EXCURSION_REVIEWS_URL,
} from "@/lib/excursion-data";
import {
  COMPANY_INFO,
  validateApplicationForm,
  type ApplicationFormErrors,
  type ApplicationFormValues,
} from "@/lib/landing-data";

interface ExcursionFormSectionProps {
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

export function ExcursionFormSection({ nameInputRef, onOpenPolicy }: ExcursionFormSectionProps) {
  const [values, setValues] = useState<ApplicationFormValues>(INITIAL_VALUES);
  const [goal, setGoal] = useState("");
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
    const taskText = goal.trim();
    const payloadValues = { ...values, task: taskText };
    const nextErrors = validateApplicationForm(payloadValues);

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
          ...payloadValues,
          formStartedAt: mountedAtRef.current,
          source: "excursion",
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
      setGoal("");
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
      id={EXCURSION_FORM_SECTION_ID}
      className="border-t border-border/60 bg-surface-light py-14 sm:py-16 lg:py-20"
    >
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 gap-10 lg:grid-cols-12">
          <div className="lg:col-span-5">
            <p className="text-xs font-extrabold tracking-[0.2em] text-electric uppercase">
              Бесплатная онлайн-экскурсия
            </p>
            <h2 className="font-display mt-3 text-2xl font-extrabold leading-tight text-foreground sm:text-3xl">
              Давайте обсудим задачи вашей компании
            </h2>
            <div className="accent-bar mt-4" aria-hidden="true" />
            <p className="mt-4 text-sm leading-relaxed text-muted-foreground sm:text-base">
              Оставьте контакты. Представитель ИНСАЙТПРО сможет связаться с вами, уточнить задачу и
              согласовать удобное время онлайн-встречи.
            </p>
            <ul className="mt-6 space-y-2 text-sm text-foreground">
              <li className="flex gap-2">
                <CheckCircle2 className="h-5 w-5 shrink-0 text-brand-red" aria-hidden="true" />
                Бесплатно и онлайн
              </li>
              <li className="flex gap-2">
                <CheckCircle2 className="h-5 w-5 shrink-0 text-brand-red" aria-hidden="true" />
                Для собственников и руководителей
              </li>
              <li className="flex gap-2">
                <CheckCircle2 className="h-5 w-5 shrink-0 text-brand-red" aria-hidden="true" />С
                демонстрацией инструментов платформы
              </li>
            </ul>
            <p className="mt-6 text-sm text-muted-foreground">
              Перед встречей можно{" "}
              <a
                href={EXCURSION_REVIEWS_URL}
                target="_blank"
                rel="noopener noreferrer"
                className="font-medium text-electric hover:underline"
              >
                посмотреть отзывы клиентов
                <ExternalLink className="ml-0.5 inline h-3.5 w-3.5" aria-hidden="true" />
              </a>
            </p>
            <div className="mt-6 hidden items-center gap-4 sm:flex">
              <img
                src={EXCURSION_ASSETS.formQr}
                alt=""
                aria-hidden="true"
                className="h-20 w-20 rounded-lg border border-border bg-white p-1"
              />
              <div className="space-y-2 text-sm">
                <a
                  href={COMPANY_INFO.phoneHref}
                  className="flex items-center gap-2 font-medium hover:text-electric"
                >
                  <Phone className="h-4 w-4 text-brand-red" aria-hidden="true" />
                  {COMPANY_INFO.phoneDisplay}
                </a>
                <a
                  href={COMPANY_INFO.emailHref}
                  className="flex items-center gap-2 font-medium hover:text-electric"
                >
                  <Mail className="h-4 w-4 text-brand-red" aria-hidden="true" />
                  {COMPANY_INFO.email}
                </a>
              </div>
            </div>
          </div>

          <div className="lg:col-span-7">
            <div className="rounded-2xl border border-border bg-background p-6 shadow-xs sm:p-8">
              <h3 className="font-display text-xl font-bold text-foreground">
                Записаться на экскурсию
              </h3>
              <p className="mt-1 text-sm text-muted-foreground">
                Заполните короткую форму — это займёт меньше минуты.
              </p>

              {submitted ? (
                <div role="status" className="mt-6 flex flex-col items-center py-8 text-center">
                  <span className="flex h-14 w-14 items-center justify-center rounded-full bg-surface-light text-electric">
                    <CheckCircle2 className="h-8 w-8" aria-hidden="true" />
                  </span>
                  <h3 className="mt-4 font-display text-xl font-bold text-foreground">
                    Спасибо! Ваша заявка отправлена. Мы свяжемся с вами
                  </h3>
                  <button
                    type="button"
                    onClick={() => setSubmitted(false)}
                    className="mt-6 cursor-pointer rounded-lg border border-border px-4 py-2 text-sm font-medium text-foreground transition-colors hover:bg-surface-light"
                  >
                    Отправить ещё одну заявку
                  </button>
                </div>
              ) : (
                <form onSubmit={handleSubmit} noValidate className="mt-6 space-y-4">
                  <div className="hidden" aria-hidden="true">
                    <label htmlFor="excursion-website">Ваш сайт</label>
                    <input
                      id="excursion-website"
                      name="website"
                      type="text"
                      tabIndex={-1}
                      autoComplete="off"
                      value={values.website}
                      onChange={(e) => updateField("website", e.target.value)}
                    />
                  </div>

                  <div>
                    <label htmlFor="excursion-name" className="mb-1.5 block text-sm font-medium">
                      Ваше имя <span className="text-brand-red">*</span>
                    </label>
                    <input
                      ref={nameInputRef}
                      id="excursion-name"
                      name="name"
                      type="text"
                      required
                      autoComplete="name"
                      placeholder="Как к вам обращаться"
                      value={values.name}
                      onChange={(e) => updateField("name", e.target.value)}
                      aria-invalid={Boolean(errors.name)}
                      className="w-full rounded-lg border border-input bg-background px-3.5 py-2.5 text-sm outline-none focus:border-electric focus:ring-2 focus:ring-electric/20"
                    />
                    {errors.name && <p className="mt-1 text-xs text-brand-red">{errors.name}</p>}
                  </div>

                  <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                      <label htmlFor="excursion-phone" className="mb-1.5 block text-sm font-medium">
                        Телефон <span className="text-brand-red">*</span>
                      </label>
                      <input
                        id="excursion-phone"
                        name="phone"
                        type="tel"
                        required
                        autoComplete="tel"
                        placeholder="+7 (___) ___-__-__"
                        value={values.phone}
                        onChange={(e) => updateField("phone", e.target.value)}
                        aria-invalid={Boolean(errors.phone)}
                        className="w-full rounded-lg border border-input bg-background px-3.5 py-2.5 text-sm outline-none focus:border-electric focus:ring-2 focus:ring-electric/20"
                      />
                      {errors.phone && (
                        <p className="mt-1 text-xs text-brand-red">{errors.phone}</p>
                      )}
                    </div>
                    <div>
                      <label htmlFor="excursion-email" className="mb-1.5 block text-sm font-medium">
                        Электронная почта{" "}
                        <span className="font-normal text-muted-foreground">(необязательно)</span>
                      </label>
                      <input
                        id="excursion-email"
                        name="email"
                        type="email"
                        autoComplete="email"
                        placeholder="name@example.com"
                        value={values.email}
                        onChange={(e) => updateField("email", e.target.value)}
                        aria-invalid={Boolean(errors.email)}
                        className="w-full rounded-lg border border-input bg-background px-3.5 py-2.5 text-sm outline-none focus:border-electric focus:ring-2 focus:ring-electric/20"
                      />
                      {errors.email && (
                        <p className="mt-1 text-xs text-brand-red">{errors.email}</p>
                      )}
                    </div>
                  </div>

                  <div>
                    <label htmlFor="excursion-company" className="mb-1.5 block text-sm font-medium">
                      Название компании{" "}
                      <span className="font-normal text-muted-foreground">(необязательно)</span>
                    </label>
                    <input
                      id="excursion-company"
                      name="company"
                      type="text"
                      autoComplete="organization"
                      placeholder="Название компании"
                      value={values.company}
                      onChange={(e) => updateField("company", e.target.value)}
                      className="w-full rounded-lg border border-input bg-background px-3.5 py-2.5 text-sm outline-none focus:border-electric focus:ring-2 focus:ring-electric/20"
                    />
                  </div>

                  <div>
                    <label htmlFor="excursion-goal" className="mb-1.5 block text-sm font-medium">
                      Что хотите улучшить в управлении?
                    </label>
                    <select
                      id="excursion-goal"
                      name="goal"
                      value={goal}
                      onChange={(e) => setGoal(e.target.value)}
                      className="w-full rounded-lg border border-input bg-background px-3.5 py-2.5 text-sm outline-none focus:border-electric focus:ring-2 focus:ring-electric/20"
                    >
                      <option value="">Выберите вариант</option>
                      {EXCURSION_GOAL_OPTIONS.map((option) => (
                        <option key={option} value={option}>
                          {option}
                        </option>
                      ))}
                    </select>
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

                  <button
                    type="submit"
                    disabled={submitting || !values.consent}
                    className="cta-button inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold disabled:cursor-not-allowed disabled:opacity-70 sm:w-auto"
                  >
                    <span>{submitting ? "Отправка…" : "Отправить заявку"}</span>
                    <ArrowRight className="h-4 w-4" aria-hidden="true" />
                  </button>
                </form>
              )}
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}

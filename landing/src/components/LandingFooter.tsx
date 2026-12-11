import { Mail, MapPin, Phone } from "lucide-react";
import { InsightProWordmark } from "@/components/BrandLogos";
import { COMPANY_INFO, NAV_ITEMS, type NavItem } from "@/lib/landing-data";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";

export type LegalDocType = "policy" | "consent" | null;

interface LandingFooterProps {
  legalDoc: LegalDocType;
  onOpenLegalDoc: (doc: LegalDocType) => void;
  navItems?: NavItem[];
  showEducationLink?: boolean;
}

export function LandingFooter({
  legalDoc,
  onOpenLegalDoc,
  navItems = NAV_ITEMS,
  showEducationLink = true,
}: LandingFooterProps) {
  const currentYear = new Date().getFullYear();

  return (
    <footer id="contacts" className="bg-navy-deep text-on-dark">
      <div className="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14">
        <div className="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-12 lg:gap-6">
          <div className="lg:col-span-4 lg:pr-6">
            <InsightProWordmark className="text-2xl" />
            <p className="mt-3 text-sm font-semibold text-on-dark">{COMPANY_INFO.slogan}</p>
            <p className="mt-2 max-w-xs text-sm leading-relaxed text-on-dark-muted">
              {COMPANY_INFO.subtitle}
            </p>
          </div>

          <div className="border-on-dark/15 lg:col-span-2 lg:border-l lg:pl-6">
            <h3 className="font-display text-sm font-bold text-on-dark">Навигация</h3>
            <ul className="mt-3.5 space-y-2 text-sm text-on-dark-muted">
              {navItems.map((item) => (
                <li key={`${item.href}-${item.label}`}>
                  <a href={item.href} className="transition-colors hover:text-cyan-glow">
                    {item.label}
                  </a>
                </li>
              ))}
              {showEducationLink && (
                <li>
                  <a href="/education" className="transition-colors hover:text-cyan-glow">
                    Курс менеджеров
                  </a>
                </li>
              )}
            </ul>
          </div>

          <div className="border-on-dark/15 lg:col-span-3 lg:border-l lg:pl-6">
            <h3 className="font-display text-sm font-bold text-on-dark">Контакты</h3>
            <ul className="mt-3.5 space-y-3 text-sm text-on-dark-muted">
              <li>
                <a
                  href={COMPANY_INFO.phoneHref}
                  className="inline-flex items-center gap-2.5 text-on-dark transition-colors hover:text-cyan-glow"
                >
                  <Phone className="h-4 w-4 shrink-0 text-cyan-glow" aria-hidden="true" />
                  <span>{COMPANY_INFO.phoneDisplay}</span>
                </a>
              </li>
              <li>
                <a
                  href={COMPANY_INFO.emailHref}
                  className="inline-flex items-center gap-2.5 text-on-dark transition-colors hover:text-cyan-glow"
                >
                  <Mail className="h-4 w-4 shrink-0 text-cyan-glow" aria-hidden="true" />
                  <span>{COMPANY_INFO.email}</span>
                </a>
              </li>
              <li className="flex items-start gap-2.5">
                <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-cyan-glow" aria-hidden="true" />
                <span>{COMPANY_INFO.address}</span>
              </li>
            </ul>
          </div>

          <div className="border-on-dark/15 lg:col-span-3 lg:border-l lg:pl-6">
            <h3 className="font-display text-sm font-bold text-on-dark">Реквизиты</h3>
            <div className="mt-3.5 space-y-1.5 text-sm text-on-dark-muted">
              <p className="text-xs leading-relaxed text-on-dark/90">{COMPANY_INFO.fullName}</p>
              <p>{COMPANY_INFO.shortName}</p>
              <p>ИНН: {COMPANY_INFO.inn}</p>
              <p>КПП: {COMPANY_INFO.kpp}</p>
              <p>ОГРН: {COMPANY_INFO.ogrn}</p>
            </div>
          </div>
        </div>

        <div className="mt-10 flex flex-col items-start justify-between gap-3 border-t border-on-dark/15 pt-6 text-xs text-on-dark-muted sm:flex-row sm:items-center">
          <p>
            © {currentYear} {COMPANY_INFO.shortName}. Все права защищены.
          </p>
          <div className="flex flex-wrap items-center gap-x-4 gap-y-2">
            <button
              type="button"
              onClick={() => onOpenLegalDoc("policy")}
              className="cursor-pointer underline underline-offset-4 transition-colors hover:text-on-dark"
            >
              Политика обработки персональных данных
            </button>
            <span className="hidden text-on-dark/30 sm:inline" aria-hidden="true">
              |
            </span>
            <button
              type="button"
              onClick={() => onOpenLegalDoc("consent")}
              className="cursor-pointer underline underline-offset-4 transition-colors hover:text-on-dark"
            >
              Согласие на обработку персональных данных
            </button>
          </div>
        </div>
      </div>

      <Dialog open={legalDoc !== null} onOpenChange={(open) => !open && onOpenLegalDoc(null)}>
        <DialogContent className="max-h-[82vh] overflow-y-auto bg-background text-foreground sm:max-w-xl">
          <DialogHeader>
            <DialogTitle className="font-display text-lg font-bold text-foreground">
              {legalDoc === "policy"
                ? "Политика обработки персональных данных"
                : "Согласие на обработку персональных данных"}
            </DialogTitle>
            <DialogDescription className="text-muted-foreground">
              {COMPANY_INFO.fullName} (ИНН {COMPANY_INFO.inn}, ОГРН {COMPANY_INFO.ogrn})
            </DialogDescription>
          </DialogHeader>

          {legalDoc === "policy" ? (
            <div className="space-y-3 text-sm leading-relaxed text-muted-foreground">
              <p>
                Настоящая Политика определяет порядок обработки и защиты персональных данных
                пользователей сайта {COMPANY_INFO.domain}, осуществляемой {COMPANY_INFO.fullName} (
                {COMPANY_INFO.address}).
              </p>
              <p>
                <strong className="text-foreground">1. Состав данных:</strong> имя, название
                компании, номер телефона, адрес электронной почты и сведения, указанные в описании
                задачи при заполнении формы обратной связи.
              </p>
              <p>
                <strong className="text-foreground">2. Цели обработки:</strong> обработка обращений,
                проведение консультаций и подготовка предложений по решениям ИНСАЙТПРО.
              </p>
              <p>
                <strong className="text-foreground">3. Права субъекта данных:</strong> пользователь
                вправе запросить уточнение, блокирование или удаление своих персональных данных,
                направив обращение на адрес{" "}
                <a href={COMPANY_INFO.emailHref} className="font-medium text-electric underline">
                  {COMPANY_INFO.email}
                </a>
                .
              </p>
            </div>
          ) : (
            <div className="space-y-3 text-sm leading-relaxed text-muted-foreground">
              <p>
                Отправляя заявку на сайте {COMPANY_INFO.domain}, я даю своё согласие{" "}
                {COMPANY_INFO.fullName} (ИНН {COMPANY_INFO.inn}, КПП {COMPANY_INFO.kpp}, ОГРН{" "}
                {COMPANY_INFO.ogrn}, адрес: {COMPANY_INFO.address}) на обработку указанных мной
                персональных данных: имени, названия компании, номера телефона, адреса электронной
                почты и текста обращения.
              </p>
              <p>
                Обработка осуществляется в целях обратной связи, организации консультации и
                информирования о решениях ИНСАЙТПРО в соответствии с Федеральным законом № 152-ФЗ
                «О персональных данных».
              </p>
              <p>
                Согласие действует до достижения целей обработки или до момента его отзыва путём
                направления уведомления на электронную почту{" "}
                <a href={COMPANY_INFO.emailHref} className="font-medium text-electric underline">
                  {COMPANY_INFO.email}
                </a>
                .
              </p>
            </div>
          )}
        </DialogContent>
      </Dialog>
    </footer>
  );
}
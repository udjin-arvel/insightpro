import { useMemo, useState } from "react";
import {
  computeCalcResults,
  DEFAULT_CALC_INPUTS,
  formatPercent,
  formatRub,
  type CalcInputs,
} from "@/lib/client-acquisition-calc";

const FIELDS: { key: keyof CalcInputs; label: string; max?: number }[] = [
  { key: "contactsN", label: "Количество контактов", max: 1_000_000 },
  { key: "price", label: "Цена контакта, ₽" },
  { key: "reach", label: "Состоявшиеся диалоги, %", max: 100 },
  { key: "dialogPrice", label: "Цена диалога, ₽" },
  { key: "qual", label: "Конверсия диалогов в лиды, %", max: 100 },
  { key: "close", label: "Конверсия лидов в сделки, %", max: 100 },
  { key: "avg", label: "Средний чек, ₽" },
  { key: "margin", label: "Валовая маржа, %", max: 100 },
];

export function ClientAcquisitionCalculator() {
  const [inputs, setInputs] = useState<CalcInputs>(DEFAULT_CALC_INPUTS);
  const results = useMemo(() => computeCalcResults(inputs), [inputs]);
  const maxFunnel = results.funnel[0]?.value ?? 1;

  const update = (key: keyof CalcInputs, value: string) => {
    const num = Number(value);
    setInputs((prev) => ({ ...prev, [key]: Number.isFinite(num) ? num : 0 }));
  };

  return (
    <div className="overflow-hidden rounded-2xl border border-border bg-background shadow-sm">
      <div className="grid grid-cols-1 lg:grid-cols-2">
        <form
          className="space-y-4 p-6 sm:p-8"
          onSubmit={(e) => e.preventDefault()}
          onReset={() => setInputs(DEFAULT_CALC_INPUTS)}
        >
          <h3 className="font-display text-xl font-bold text-foreground">Параметры проекта</h3>
          <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
            {FIELDS.map(({ key, label, max }) => (
              <label key={key} className="flex flex-col gap-2 text-sm font-semibold text-foreground">
                {label}
                <input
                  type="number"
                  min={0}
                  max={max}
                  value={inputs[key]}
                  onChange={(e) => update(key, e.target.value)}
                  className="min-h-11 rounded-lg border border-border bg-background px-3 font-bold text-foreground outline-none focus:border-cyan-glow focus:ring-2 focus:ring-cyan-glow/30"
                />
              </label>
            ))}
          </div>
          <button
            type="reset"
            className="cursor-pointer rounded-lg border border-border bg-background px-4 py-2 text-sm font-semibold text-foreground transition-colors hover:border-cyan-glow/50"
          >
            Сбросить параметры
          </button>
          <p className="text-xs leading-relaxed text-muted-foreground">
            Иллюстративные параметры, не тарифы и не обещание результата.
          </p>
        </form>

        <div className="bg-navy-deep p-6 text-on-dark sm:p-8">
          <h3 className="font-display text-xl font-bold">Прогнозная воронка</h3>
          <div className="mt-5 space-y-3">
            {results.funnel.map((stage) => (
              <div key={stage.label}>
                <div className="flex justify-between gap-3 text-sm">
                  <span>{stage.label}</span>
                  <b>
                    {stage.value.toLocaleString("ru-RU", { maximumFractionDigits: 1 })}
                  </b>
                </div>
                <div className="mt-1.5 h-3 overflow-hidden rounded bg-navy-mid">
                  <div
                    className="h-full rounded bg-cyan-glow transition-all"
                    style={{
                      width: `${maxFunnel ? (stage.value / maxFunnel) * 100 : 0}%`,
                    }}
                  />
                </div>
              </div>
            ))}
          </div>

          <div className="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
            <Metric label="Затраты на канал" value={formatRub(results.cost)} />
            <Metric label="Ожидаемая выручка" value={formatRub(results.revenue)} />
            <Metric label="Стоимость лида" value={results.cpl !== null ? formatRub(results.cpl) : "—"} />
            <Metric label="Стоимость покупателя" value={results.cac !== null ? formatRub(results.cac) : "—"} />
            <Metric
              label="Валовая прибыль минус расходы на канал"
              value={formatRub(results.profit)}
              accent={results.profit >= 0 ? "positive" : "negative"}
            />
            <Metric
              label="ROMI по валовой прибыли"
              value={results.romi !== null ? formatPercent(results.romi) : "—"}
            />
          </div>
          <p className="mt-4 text-xs leading-relaxed text-on-dark-muted">
            Без прочих внутренних расходов и налогов. Сделки — математическое ожидание, не фактический
            результат.
          </p>
        </div>
      </div>
    </div>
  );
}

function Metric({
  label,
  value,
  accent,
}: {
  label: string;
  value: string;
  accent?: "positive" | "negative";
}) {
  return (
    <div className="border-t border-on-dark/20 pt-3">
      <small className="block text-xs text-on-dark-muted">{label}</small>
      <b
        className={`mt-1 block text-lg font-bold ${
          accent === "negative" ? "text-brand-red" : accent === "positive" ? "text-cyan-glow" : "text-cyan-glow"
        }`}
      >
        {value}
      </b>
    </div>
  );
}
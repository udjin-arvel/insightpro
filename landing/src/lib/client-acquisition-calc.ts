import { CALC_DEFAULTS } from "@/lib/client-acquisition-data";

export interface CalcInputs {
  contactsN: number;
  price: number;
  reach: number;
  dialogPrice: number;
  qual: number;
  close: number;
  avg: number;
  margin: number;
}

export interface CalcFunnelStage {
  label: string;
  value: number;
}

export interface CalcResults {
  funnel: CalcFunnelStage[];
  cost: number;
  revenue: number;
  cpl: number | null;
  cac: number | null;
  profit: number;
  romi: number | null;
}

function clampNum(value: number, max = Infinity): number {
  return Math.min(max, Math.max(0, value));
}

export function computeCalcResults(inputs: CalcInputs): CalcResults {
  const contacts = clampNum(inputs.contactsN, 1_000_000);
  const reachPct = clampNum(inputs.reach, 100);
  const qualPct = clampNum(inputs.qual, 100);
  const closePct = clampNum(inputs.close, 100);
  const marginPct = clampNum(inputs.margin, 100);

  const dialogs = (contacts * reachPct) / 100;
  const leads = (dialogs * qualPct) / 100;
  const sales = (leads * closePct) / 100;
  const cost = contacts * inputs.price + dialogs * inputs.dialogPrice;
  const revenue = sales * inputs.avg;
  const profit = (revenue * marginPct) / 100 - cost;

  return {
    funnel: [
      { label: "Контакты", value: contacts },
      { label: "Состоявшиеся диалоги", value: dialogs },
      { label: "Целевые лиды", value: leads },
      { label: "Ожидаемые сделки", value: sales },
    ],
    cost,
    revenue,
    cpl: leads > 0 ? cost / leads : null,
    cac: sales > 0 ? cost / sales : null,
    profit,
    romi: cost > 0 ? (profit / cost) * 100 : null,
  };
}

export const DEFAULT_CALC_INPUTS: CalcInputs = { ...CALC_DEFAULTS };

export function formatRub(value: number): string {
  return `${Math.round(value).toLocaleString("ru-RU")} ₽`;
}

export function formatPercent(value: number): string {
  return `${Math.round(value).toLocaleString("ru-RU")}%`;
}
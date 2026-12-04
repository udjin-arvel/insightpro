export function InsightProLogo({ className }: { className?: string }) {
  return (
    <span className={`inline-flex items-center gap-2.5 select-none ${className ?? ""}`}>
      <img
        src="/assets/logo.webp"
        alt=""
        width="36"
        height="34"
        aria-hidden="true"
        className="h-[34px] w-9 shrink-0 object-contain lg:max-2xl:hidden"
      />
      <span className="font-display text-lg font-extrabold tracking-wide leading-none sm:text-xl">
        <span className="text-on-dark">ИНСАЙТ</span>
        <span className="text-brand-red">ПРО</span>
      </span>
    </span>
  );
}

export function InsightProWordmark({ className }: { className?: string }) {
  return (
    <span className={`font-display font-extrabold tracking-wide ${className ?? ""}`}>
      <span className="text-on-dark">ИНСАЙТ</span>
      <span className="text-brand-red">ПРО</span>
    </span>
  );
}

export function KvantLogo({ className }: { className?: string }) {
  return (
    <span className={`inline-flex items-center gap-2.5 select-none ${className ?? ""}`}>
      <svg
        width="34"
        height="30"
        viewBox="0 0 38 34"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
        className="shrink-0"
      >
        <rect
          x="3"
          y="3"
          width="32"
          height="28"
          rx="9"
          stroke="currentColor"
          strokeWidth="6"
          className="text-on-dark"
        />
      </svg>
      <span className="font-display text-xl font-extrabold tracking-wider text-on-dark leading-none">
        КВАНТ<sup className="ml-0.5 text-[10px] font-semibold align-super opacity-80">®</sup>
      </span>
    </span>
  );
}
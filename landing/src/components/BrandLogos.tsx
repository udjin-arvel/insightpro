export function InsightProLogo({ className }: { className?: string }) {
  return (
    <span className={`inline-flex items-center gap-2.5 select-none ${className ?? ""}`}>
      <img
        src="/_site/favicon.png"
        alt=""
        width="36"
        height="36"
        aria-hidden="true"
        className="h-8 w-8 shrink-0 object-contain sm:h-9 sm:w-9"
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
<style>
    body:has(.admin-panel) {
        align-items: start;
        padding-top: 32px;
        padding-bottom: 32px;
    }
    .card.admin-panel {
        width: min(1024px, 100%);
        max-width: 100%;
        padding: 0;
        overflow: hidden;
        border-radius: 16px;
    }
    .admin-panel svg {
        display: block;
        flex-shrink: 0;
    }
    .card.admin-panel--detail {
        width: min(768px, 100%);
    }
    .admin-header {
        padding: 24px 28px;
        border-bottom: 1px solid rgba(197, 211, 224, 0.85);
        background: rgba(238, 246, 251, 0.65);
    }
    .admin-header h1 {
        margin: 8px 0 0;
        font-size: 1.65rem;
        font-weight: 800;
        line-height: 1.2;
        color: #0d1b2a;
        word-break: break-word;
    }
    .admin-accent-bar {
        margin-top: 14px;
        height: 3px;
        width: 60px;
        border-radius: 999px;
        background: var(--red, #f20d1c);
    }
    .admin-nav {
        margin: 16px 0 0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px 10px;
        font-size: 14px;
        color: #667e96;
    }
    .admin-nav a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #027a94;
        font-weight: 600;
        text-decoration: none;
    }
    .admin-nav a:hover { color: #f20d1c; text-decoration: none; }
    .admin-nav .sep { color: rgba(102, 126, 150, 0.6); user-select: none; }
    .admin-body { padding: 24px 28px; }
    .admin-body--flush { padding: 0; }
    .admin-body--stack { display: flex; flex-direction: column; gap: 32px; }

    .role-badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.02em;
        text-transform: lowercase;
    }
    .role-badge.admin {
        background: #153b5c;
        color: #fff;
    }
    .role-badge.student {
        background: #eef6fb;
        color: #0d1b2a;
        box-shadow: inset 0 0 0 1px #d5e4ef;
    }

    .progress-cell { min-width: 6.5rem; }
    .progress-cell__nums {
        font-size: 14px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        color: #0d1b2a;
    }
    .progress-cell__nums span { font-weight: 400; color: #667e96; }
    .progress-track {
        margin-top: 6px;
        height: 6px;
        width: 100%;
        overflow: hidden;
        border-radius: 999px;
        background: #eef6fb;
        box-shadow: inset 0 0 0 1px rgba(197, 211, 224, 0.6);
    }
    .progress-track--lg { height: 8px; margin-top: 10px; background: #fff; }
    .progress-fill {
        height: 100%;
        border-radius: 999px;
        background: #027a94;
        transition: width 0.2s ease;
    }

    .admin-table-wrap { overflow-x: auto; }
    table.admin-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        text-align: left;
    }
    .admin-table thead tr {
        border-bottom: 1px solid rgba(197, 211, 224, 0.85);
        background: rgba(238, 246, 251, 0.45);
    }
    .admin-table th {
        padding: 14px 16px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #667e96;
        border: none;
        background: transparent;
    }
    .admin-table th:first-child { padding-left: 32px; }
    .admin-table th:last-child { padding-right: 32px; text-align: right; }
    .admin-table tbody tr {
        border-bottom: 1px solid rgba(213, 228, 239, 0.75);
        transition: background-color 0.15s ease;
    }
    .admin-table tbody tr:hover { background: rgba(238, 246, 251, 0.65); }
    .admin-table td {
        padding: 16px;
        vertical-align: top;
        border: none;
        background: transparent;
    }
    .admin-table td:first-child {
        padding-left: 32px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        color: #667e96;
    }
    .admin-table td:last-child { padding-right: 32px; text-align: right; white-space: nowrap; }
    .admin-table .contact-primary { font-weight: 600; color: #0d1b2a; }
    .admin-table .contact-secondary {
        display: block;
        margin-top: 2px;
        font-size: 12px;
        color: #667e96;
    }
    .admin-table .cell-date {
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
        color: #667e96;
    }
  .admin-table--inner { margin-top: 0; }
    .admin-table--inner th:first-child,
    .admin-table--inner td:first-child { padding-left: 16px; }
    .admin-table--inner th:last-child,
    .admin-table--inner td:last-child { padding-right: 16px; }

    .btn-card {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #027a94;
        background: #eef6fb;
        box-shadow: inset 0 0 0 1px rgba(197, 211, 224, 0.85);
        text-decoration: none;
        transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
    }
    .btn-card:hover {
        background: #027a94;
        color: #fff;
        box-shadow: inset 0 0 0 1px #027a94;
        text-decoration: none;
    }
    .btn-card--block {
        width: 100%;
        justify-content: center;
        padding: 10px 16px;
        border-radius: 12px;
    }

    .admin-mobile-list { display: none; }
    .admin-mobile-card {
        padding: 20px;
        border-bottom: 1px solid rgba(213, 228, 239, 0.75);
    }
    .admin-mobile-card__head { display: flex; align-items: flex-start; gap: 12px; }
    .admin-mobile-card__id {
        font-size: 12px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        color: #667e96;
    }
    .admin-mobile-card__email {
        margin-top: 6px;
        font-size: 14px;
        font-weight: 700;
        word-break: break-all;
        color: #0d1b2a;
    }
    .admin-mobile-card__phone {
        margin-top: 4px;
        font-size: 12px;
        color: #667e96;
    }
    .admin-mobile-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 14px;
        padding: 12px;
        border-radius: 12px;
        background: rgba(238, 246, 251, 0.8);
        font-size: 12px;
    }
    .admin-mobile-meta__label { color: #667e96; }
    .admin-mobile-meta__value {
        margin-top: 4px;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        color: #0d1b2a;
    }
    .admin-mobile-card .btn-card { margin-top: 14px; }

    .admin-empty {
        padding: 24px 32px;
        font-size: 14px;
        color: #667e96;
    }

    .meta-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
    }
    @media (min-width: 520px) {
        .meta-grid { grid-template-columns: 1fr 1fr; }
    }
    .meta-tile {
        padding: 14px 16px;
        border-radius: 12px;
        border: 1px solid rgba(213, 228, 239, 0.85);
        background: rgba(238, 246, 251, 0.65);
    }
    .meta-tile dt {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #667e96;
    }
    .meta-tile dd {
        margin: 6px 0 0;
        font-size: 14px;
        font-weight: 600;
        word-break: break-word;
        color: #0d1b2a;
    }
    .meta-tile--wide { grid-column: 1 / -1; }
    .meta-tile--wide .meta-tile__row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .admin-section-head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #0d1b2a;
    }
    .admin-section-head svg {
        flex-shrink: 0;
        width: 20px;
        height: 20px;
        color: #027a94;
    }
    .admin-empty-state {
        margin-top: 12px;
        padding: 20px 16px;
        border-radius: 12px;
        border: 1px dashed #d5e4ef;
        background: rgba(238, 246, 251, 0.45);
        font-size: 14px;
        color: #667e96;
    }
    .admin-bordered-list {
        margin-top: 12px;
        list-style: none;
        margin-left: 0;
        padding: 0;
        border-radius: 12px;
        border: 1px solid rgba(213, 228, 239, 0.85);
        overflow: hidden;
    }
    .admin-bordered-list > li {
        padding: 14px 16px;
        border-bottom: 1px solid rgba(213, 228, 239, 0.75);
    }
    .admin-bordered-list > li:last-child { border-bottom: none; }

    .lesson-block {
        margin: 0;
        padding: 0;
        border: none;
        background: transparent;
    }
    .lesson-block h3 {
        margin: 0 0 6px;
        font-size: 15px;
        font-weight: 700;
        color: #0d1b2a;
    }
    .lesson-block .meta {
        margin: 0 0 12px;
        font-size: 12px;
        color: #667e96;
    }
    .lesson-block .meta a { font-weight: 600; }
    .answer-block { margin-top: 10px; }
    .answer-block h4 {
        margin: 0 0 6px;
        font-size: 13px;
        font-weight: 700;
        color: #31527c;
    }
    .answer-row {
        margin: 6px 0;
        padding: 8px 10px;
        border-radius: 8px;
        background: #f7fafc;
        border: 1px solid #e4edf3;
    }
    .answer-row strong {
        display: block;
        font-size: 11px;
        color: #596675;
        margin-bottom: 4px;
    }
    .answer-row p {
        margin: 0;
        white-space: pre-wrap;
        word-break: break-word;
        font-size: 14px;
        color: #0d1b2a;
    }

    .files-panel {
        margin-top: 12px;
        border-radius: 12px;
        border: 1px solid rgba(213, 228, 239, 0.85);
        overflow: hidden;
    }

    .flash {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 4px;
        padding: 8px 12px;
        border-radius: 8px;
        background: #fff;
        border: 1px solid #d5e4ef;
        color: #0d1b2a;
        font-size: 13px;
        font-weight: 500;
    }
    .flash::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #027a94;
        flex-shrink: 0;
    }

    .danger-zone {
        margin: 0;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid rgba(242, 13, 28, 0.25);
        background: rgba(242, 13, 28, 0.04);
    }
    .danger-zone__head {
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }
    .danger-zone__icon {
        flex-shrink: 0;
        width: 20px;
        height: 20px;
        margin-top: 2px;
        color: #f20d1c;
    }
    .danger-zone h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #f20d1c;
    }
    .danger-zone p {
        margin: 8px 0 0;
        font-size: 14px;
        line-height: 1.55;
        color: #41566d;
    }
    .danger-zone code {
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        background: #eef6fb;
        box-shadow: inset 0 0 0 1px rgba(197, 211, 224, 0.7);
        color: #0d1b2a;
    }
    .btn-danger {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 16px;
        border: 1px solid rgba(242, 13, 28, 0.4);
        background: #fff;
        color: #f20d1c;
        border-radius: 12px;
        padding: 10px 16px;
        font: inherit;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .btn-danger:hover {
        background: #f20d1c;
        color: #fff;
    }

    .admin-dialog {
        width: min(420px, calc(100% - 32px));
        padding: 0;
        border: none;
        border-radius: 14px;
        background: #f7fafc;
        color: #0d1b2a;
        box-shadow: 0 24px 64px rgba(0, 0, 0, 0.35);
    }
    .admin-dialog::backdrop {
        background: rgba(6, 21, 43, 0.55);
    }
    .admin-dialog__inner { padding: 24px; }
    .admin-dialog__title {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #0d1b2a;
    }
    .admin-dialog__desc {
        margin: 10px 0 0;
        font-size: 14px;
        line-height: 1.5;
        color: #41566d;
    }
    .admin-dialog__actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }
    .admin-dialog__cancel {
        padding: 8px 16px;
        border-radius: 8px;
        border: 1px solid #d5e4ef;
        background: #fff;
        font: inherit;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        color: #0d1b2a;
    }
    .admin-dialog__cancel:hover { background: #eef6fb; }
    .admin-dialog__confirm {
        padding: 8px 16px;
        border-radius: 8px;
        border: none;
        background: #f20d1c;
        color: #fff;
        font: inherit;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 8px 24px -8px rgba(242, 13, 28, 0.45);
    }
    .admin-dialog__confirm:hover { background: #d90b19; }

    .admin-desktop-only { display: block; }
    .admin-mobile-list { display: none; }

    @media (max-width: 768px) {
        .admin-desktop-only { display: none; }
        .admin-mobile-list { display: block; }
        .admin-header { padding: 20px; }
        .admin-header h1 { font-size: 1.4rem; }
        .admin-body { padding: 20px; }
    }
    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        border: 0;
    }

    @media (max-width: 400px) {
        body { padding: 14px 12px; align-items: start; }
        .card.admin-panel { border-radius: 12px; }
        .admin-header { padding: 18px 16px; }
        .admin-body { padding: 18px 16px; }
        .btn-danger { width: 100%; justify-content: center; min-height: 44px; }
        .btn-card--block { min-height: 44px; }
    }
</style>
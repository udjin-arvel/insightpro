<style>
    .admin-wide { width: min(960px, 100%); }
    .admin-nav { margin-bottom: 16px; font-size: 14px; }
    .admin-nav a { color: #027a94; font-weight: 600; text-decoration: none; }
    .admin-nav a:hover { text-decoration: underline; }
    table.admin-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        margin-top: 12px;
    }
    .admin-table th, .admin-table td {
        border: 1px solid #d5e4ef;
        padding: 10px 12px;
        text-align: left;
        vertical-align: top;
    }
    .admin-table th { background: #eef6fb; color: #153b5c; font-size: 12px; text-transform: uppercase; letter-spacing: .04em; }
    .admin-table tr:nth-child(even) td { background: #fafcfd; }
    .pill-role { display: inline-block; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; }
    .pill-role.student { background: #e8f8ff; color: #027a94; }
    .pill-role.admin { background: #fff0f1; color: #b40f1c; }
    .lesson-block { margin: 18px 0; padding: 14px; border: 1px solid #d5e4ef; border-radius: 10px; background: #fff; }
    .lesson-block h3 { margin: 0 0 8px; font-size: 16px; color: #0a2545; }
    .lesson-block .meta { font-size: 12px; color: #667e96; margin-bottom: 10px; }
    .answer-block { margin-top: 10px; }
    .answer-block h4 { margin: 0 0 6px; font-size: 13px; color: #31527c; }
    .answer-row { margin: 6px 0; padding: 8px 10px; border-radius: 8px; background: #f7fafc; border: 1px solid #e4edf3; }
    .answer-row strong { display: block; font-size: 11px; color: #596675; margin-bottom: 4px; }
    .answer-row p { margin: 0; white-space: pre-wrap; word-break: break-word; font-size: 14px; }
    .flash { margin: 12px 0; padding: 10px 12px; border-radius: 8px; background: #eefaf4; border: 1px solid #9bd6b7; color: #16794b; font-size: 14px; }
    .danger-zone { margin-top: 24px; padding-top: 16px; border-top: 1px solid #e8c4c8; }
    .btn-danger {
        width: auto;
        border: 1px solid #e50c1d;
        background: #fff;
        color: #b40f1c;
        border-radius: 10px;
        padding: 10px 14px;
        font: inherit;
        font-weight: 700;
        cursor: pointer;
    }
    .btn-danger:hover { background: #fff5f5; }
    @media(max-width: 700px) {
        .admin-table { font-size: 13px; }
        .admin-table th, .admin-table td { padding: 8px; }
    }
    @media(max-width: 400px) {
        .admin-wide.card { padding: 22px 16px; }
        table.admin-table {
            display: block;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .btn-danger { width: 100%; min-height: 44px; }
    }
</style>
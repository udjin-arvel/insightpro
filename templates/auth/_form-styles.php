<style>
    .form-grid { display: grid; gap: 16px; margin-top: 20px; }
    label.field {
        display: block;
        margin-bottom: 6px;
        font-size: 14px;
        font-weight: 500;
        color: var(--foreground, #0d1b2a);
    }
    label.field .req { color: var(--brand-red, #f20d1c); }
    input[type=text],
    input[type=email],
    input[type=tel],
    input[type=password] {
        width: 100%;
        border: 1px solid var(--border, #d8e0ea);
        border-radius: 10px;
        padding: 10px 14px;
        font: inherit;
        font-size: 14px;
        color: var(--foreground, #0d1b2a);
        background: #fff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    input:focus {
        outline: none;
        border-color: var(--electric, #00bfe7);
        box-shadow: 0 0 0 3px rgba(0, 191, 231, 0.2);
    }
    .checkline {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        font-size: 12px;
        line-height: 1.5;
        color: var(--muted, #5d6f84);
    }
    .checkline input {
        margin-top: 3px;
        height: 16px;
        width: 16px;
        flex-shrink: 0;
        accent-color: var(--brand-red, #f20d1c);
        border-radius: 4px;
    }
    .btn {
        display: inline-flex;
        width: 100%;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 0;
        border-radius: 12px;
        padding: 14px 24px;
        font: inherit;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        color: #fff;
        background: var(--brand-red, #f20d1c);
        box-shadow: 0 8px 24px -8px rgba(242, 13, 28, 0.45);
        transition: background-color 0.18s ease, transform 0.18s ease, opacity 0.18s ease;
    }
    .btn:hover:not(:disabled) {
        background: var(--brand-red-hover, #d90b19);
    }
    .btn:active:not(:disabled) {
        transform: scale(0.99);
    }
    .btn:disabled {
        opacity: 0.55;
        cursor: not-allowed;
        box-shadow: none;
    }
    .errors {
        margin: 0 0 4px;
        padding: 12px 14px;
        border-radius: 10px;
        background: rgba(242, 13, 28, 0.08);
        border: 1px solid rgba(242, 13, 28, 0.22);
        color: #9a1020;
        font-size: 14px;
    }
    .errors ul { margin: 6px 0 0; padding-left: 18px; }
    .alt-link { margin-top: 18px; font-size: 14px; text-align: center; color: var(--muted, #5d6f84); }
    .hint { font-size: 12px; color: var(--muted, #5d6f84); margin-top: 4px; }
    .split-hint {
        margin-top: 4px;
        padding: 10px 12px;
        border-radius: 10px;
        background: rgba(0, 191, 231, 0.08);
        font-size: 12px;
        color: #356177;
    }
    @media (max-width: 400px) {
        input[type=text],
        input[type=email],
        input[type=tel],
        input[type=password] {
            min-height: 44px;
            font-size: 16px;
        }
        .btn { min-height: 48px; }
    }
</style>
<style>
    .card .form-grid {
        display: grid;
        gap: 16px;
        margin-top: 18px;
    }
    .card .field-group {
        display: block;
        width: 100%;
    }
    .card label.field {
        display: block;
        margin-bottom: 6px;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.35;
        color: #0d1b2a;
    }
    .card label.field .req {
        color: #f20d1c;
    }
    .card .field-input {
        display: block;
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #c5d3e0;
        border-radius: 10px;
        padding: 10px 14px;
        font: inherit;
        font-size: 14px;
        line-height: 1.4;
        color: #0d1b2a;
        background: #fff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .card .field-input::placeholder {
        color: #94a3b8;
    }
    .card .field-input:focus {
        outline: none;
        border-color: #00bfe7;
        box-shadow: 0 0 0 3px rgba(0, 191, 231, 0.2);
    }
    .card label.checkline {
        display: flex;
        gap: 8px;
        align-items: center;
        font-size: 12px;
        line-height: 1.5;
        color: #41566d;
        cursor: pointer;
    }
    .card label.checkline input[type="checkbox"] {
        margin-top: 3px;
        height: 16px;
        width: 16px;
        flex-shrink: 0;
        accent-color: #f20d1c;
        border-radius: 4px;
    }
    .card button.btn {
        display: flex;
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
        line-height: 1.2;
        cursor: pointer;
        color: #fff;
        background: #f20d1c;
        box-shadow: 0 8px 24px -8px rgba(242, 13, 28, 0.45);
        transition: background-color 0.18s ease, transform 0.18s ease, opacity 0.18s ease;
        -webkit-appearance: none;
        appearance: none;
    }
    .card button.btn:hover:not(:disabled) {
        background: #d90b19;
    }
    .card button.btn:active:not(:disabled) {
        transform: scale(0.99);
    }
    .card button.btn:disabled {
        opacity: 0.55;
        cursor: not-allowed;
        box-shadow: none;
    }
    .card .errors {
        margin: 12px 0 0;
        padding: 12px 14px;
        border-radius: 10px;
        background: rgba(242, 13, 28, 0.08);
        border: 1px solid rgba(242, 13, 28, 0.22);
        color: #9a1020;
        font-size: 14px;
    }
    .card .errors ul { margin: 6px 0 0; padding-left: 18px; }
    .card .alt-link { margin-top: 16px; font-size: 14px; text-align: center; }
    .card .hint { font-size: 12px; color: #667e96; margin-top: 4px; }
    .card .split-hint {
        margin-top: 0;
        padding: 10px 12px;
        border-radius: 10px;
        background: rgba(0, 191, 231, 0.08);
        font-size: 12px;
        color: #356177;
    }
    @media (max-width: 400px) {
        .card .field-input {
            min-height: 44px;
            font-size: 16px;
        }
        .card button.btn {
            min-height: 48px;
        }
    }
</style>
import { describe, expect, it } from "vitest";
import { validateApplicationForm, type ApplicationFormValues } from "@/lib/landing-data";

const VALID_VALUES: ApplicationFormValues = {
  name: "Алексей Смирнов",
  company: "ООО Альфа",
  phone: "+7 (913) 804-85-80",
  email: "info@insightsales.pro",
  task: "Внедрение системы управления КВАНТ",
  consent: true,
  website: "",
};

describe("validateApplicationForm", () => {
  it("accepts valid submission with required fields and consent", () => {
    expect(validateApplicationForm(VALID_VALUES)).toEqual({});
  });

  it("allows optional fields (company, email, task) to be empty", () => {
    expect(
      validateApplicationForm({
        ...VALID_VALUES,
        company: "",
        email: "",
        task: "",
      }),
    ).toEqual({});
  });

  it("requires name, valid phone, and personal data consent", () => {
    const errors = validateApplicationForm({
      ...VALID_VALUES,
      name: " ",
      phone: "123",
      consent: false,
    });
    expect(errors.name).toBeDefined();
    expect(errors.phone).toBeDefined();
    expect(errors.consent).toBeDefined();
  });

  it("rejects malformed email when provided", () => {
    const errors = validateApplicationForm({
      ...VALID_VALUES,
      email: "invalid-email",
    });
    expect(errors.email).toBeDefined();
  });

  it("rejects submission when anti-spam honeypot field is filled", () => {
    const errors = validateApplicationForm({
      ...VALID_VALUES,
      website: "https://spam.example",
    });
    expect(errors.spam).toBeDefined();
  });
});
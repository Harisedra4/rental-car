export const phoneRegexp = /^\+?[0-9 ]{3,}$/;
export const phoneValidator = (value) => !value || phoneRegexp.test(value);

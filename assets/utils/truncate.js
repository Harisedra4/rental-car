/**
 * @param {string} text
 * @param {number} characterCountLimit
 * @param {string} restPlaceholder
 */
function truncate(text, characterCountLimit = 50, restPlaceholder = '...') {
  if (typeof text !== 'string') {
    throw new Error(`string value expected, got ${typeof text}`);
  }

  if (text.length <= characterCountLimit) {
    return text;
  }

  return `${text.substr(0, characterCountLimit)} ${restPlaceholder}`;
}

/**
 * @property {string} fullText
 * @property {boolean} isTruncated
 * @property {string} truncatedText
 */
export class TruncatableText {
  /**
   * @param {string} text
   * @param {number} characterCountLimit
   * @param {string} restPlaceholder
   */
  constructor(text, characterCountLimit = 30, restPlaceholder = '...') {
    if (typeof text !== 'string') {
      throw new Error(`string value expected, got ${typeof text}`);
    }

    this.fullText = text;
    this.isTruncated = text.length >= characterCountLimit;
    this.truncatedText = truncate(text, characterCountLimit, restPlaceholder);
  }
}

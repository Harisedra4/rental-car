import shortid from 'shortid';

export default function generateIdentifier() {
  return shortid.generate();
}

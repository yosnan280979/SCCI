const crypto = require("crypto");

/**
 * Genera un hash seguro de la contraseña.
 * Usa SHA-256 y añade el secreto JWT como "sal" para mayor seguridad.
 * 
 * @param {string} plain - Contraseña en texto plano
 * @returns {string} hash de 64 caracteres
 */
const hashPWD = (plain) => {
  return crypto
    .createHash("sha256")
    .update(plain + process.env.JWT_SECRET)
    .digest("hex");
};

module.exports = { hashPWD };

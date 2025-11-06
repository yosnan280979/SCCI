// src/controllers/auth.controller.js
const jwt = require("jsonwebtoken");
const Usuario = require("../models/usuario");

exports.login = async (req, res) => {
  const { usuario, password } = req.body;

  try {
    // Buscar el usuario en la tabla
    const user = await Usuario.findOne({ where: { Usuario: usuario } });
    if (!user) {
      return res.status(401).json({ error: "Usuario no encontrado" });
    }

    // Validar contraseña (texto plano o bcrypt)
    let isMatch = false;
    if (user.PWD.startsWith("$2a$") || user.PWD.startsWith("$2b$")) {
      const bcrypt = require("bcryptjs");
      isMatch = await bcrypt.compare(password, user.PWD);
    } else {
      isMatch = password === user.PWD;
    }

    if (!isMatch) {
      return res.status(401).json({ error: "Clave incorrecta" });
    }

    // ?? Aquí es donde va tu bloque de token
    const token = jwt.sign(
      {
        usuario: user.Usuario,
        tipo: user.IdTipoUsuario,
        area: user.IdArea,
        especialista: user.IdEspecialista,
        nombre: user.NombreCompleto
      },
      process.env.JWT_SECRET,
      { expiresIn: "1h" }
    );

    // Respuesta al frontend
    res.json({ token });
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: "Error en el servidor" });
  }
};

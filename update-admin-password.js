// backend/scripts/update-admin-password.js
const bcrypt = require("bcryptjs");
const { Sequelize, DataTypes } = require("sequelize");

// Ajusta con tus credenciales reales de MariaDB
const sequelize = new Sequelize("scci", "root", "I* 1m3c0 *", {
  host: "localhost",
  dialect: "mariadb"
});

// Definición del modelo apuntando a la tabla real
const Usuario = sequelize.define("Usuario", {
  Usuario: {
    type: DataTypes.STRING,
    allowNull: false,
    unique: true
  },
  PWD: {
    type: DataTypes.STRING,
    allowNull: false
  }
}, {
  tableName: "`Nomenclador Usuarios`", // ?? nombre exacto con espacio
  timestamps: false
});

async function updateAdminPassword() {
  try {
    await sequelize.authenticate();
    console.log("? Conexión establecida");

    // Generar hash bcrypt para la nueva contraseña
    const newPassword = "Pfs3ns3234";
    const hash = await bcrypt.hash(newPassword, 10);

    // Actualizar el usuario administrador
    const [rowsUpdated] = await Usuario.update(
      { PWD: hash },
      { where: { Usuario: "administrador" } }
    );

    if (rowsUpdated > 0) {
      console.log("? Contraseña del administrador actualizada");
    } else {
      console.log("?? Usuario administrador no encontrado");
    }

    await sequelize.close();
  } catch (err) {
    console.error("? Error:", err);
  }
}

updateAdminPassword();
